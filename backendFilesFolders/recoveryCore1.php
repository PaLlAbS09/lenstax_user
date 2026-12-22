<?php
/**
 * Recovery Core Library
 * Handles ledger calculations, immutable snapshots, number-to-words,
 * notice generation, limitation screening, and audit logging.
 */

if (!function_exists('ensureRecoverySchema')) {
    function ensureRecoverySchema($conn) {
        if (!$conn) return;
        $check = mysqli_query($conn, "SHOW TABLES LIKE 'recovery_notices'");
        if ($check && mysqli_num_rows($check) > 0) {
            return; // Already initialized
        }
        
        $migrationFile = dirname(__DIR__) . '/database/migrations/003_recovery_management_system.sql';
        if (file_exists($migrationFile)) {
            $sql = file_get_contents($migrationFile);
            if (mysqli_multi_query($conn, $sql)) {
                do {
                    if ($res = mysqli_store_result($conn)) {
                        mysqli_free_result($res);
                    }
                } while (mysqli_more_results($conn) && mysqli_next_result($conn));
            }
        }
    }
}

if (!function_exists('getRecoverySettings')) {
    function getRecoverySettings($conn) {
        $settings = [];
        $res = mysqli_query($conn, "SELECT setting_key, setting_value FROM recovery_settings");
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        }
        
        // Defaults if table not yet seeded or key missing
        $defaults = [
            'company_name' => 'Lenstax Solutions Private Limited',
            'company_address' => '20/1C Motilal Basak Lane, Kolkata, West Bengal 700054',
            'company_email' => 'accounts@lenstax.com',
            'company_phone' => '+91 70019 04793',
            'bank_name' => 'ICICI BANK',
            'bank_branch' => 'BURDWAN BRANCH',
            'bank_account_number' => '026405003251',
            'bank_ifsc_code' => 'ICIC0000264',
            'bank_upi_id' => 'lenstax@icici',
            'authorised_signatory' => "For Lenstax Solutions Private Limited\nAuthorised Signatory",
            'default_payment_grace_days' => '15',
            'limitation_period_years' => '3'
        ];
        
        return array_merge($defaults, $settings);
    }
}

if (!function_exists('numberToWordsIndian')) {
    function numberToWordsIndian($number) {
        $decimal = round($number - ($no = floor($number)), 2) * 100;
        $hundred = null;
        $digits_length = strlen($no);
        $i = 0;
        $str = [];
        $words = [
            0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
            6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
            11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
            16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen', 20 => 'Twenty',
            30 => 'Thirty', 40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy',
            80 => 'Eighty', 90 => 'Ninety'
        ];
        $digits = ['', 'Hundred', 'Thousand', 'Lakh', 'Crore'];
        
        while ($i < $digits_length) {
            $divider = ($i == 2) ? 10 : 100;
            $number_part = floor($no % $divider);
            $no = floor($no / $divider);
            $i += ($divider == 10) ? 1 : 2;
            if ($number_part) {
                $plural = (($counter = count($str)) && $number_part > 9) ? '' : '';
                $hundred = ($counter == 1 && $str[0]) ? ' and ' : '';
                $str[] = ($number_part < 21) ? $words[$number_part] . ' ' . $digits[$counter] . $plural . ' ' . $hundred
                    : $words[floor($number_part / 10) * 10] . ' ' . $words[$number_part % 10] . ' ' . $digits[$counter] . $plural . ' ' . $hundred;
            } else {
                $str[] = null;
            }
        }
        
        $rupees = implode('', array_reverse($str));
        $paise = ($decimal > 0) ? " and " . ($words[$decimal / 10 * 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
        $result = trim($rupees) . $paise;
        return empty($result) ? 'Zero' : $result;
    }
}

if (!function_exists('calculateClientLedger')) {
    function calculateClientLedger($conn, $orgId) {
        $orgId = (int)$orgId;
        
        // 1. Fetch organization details
        $orgQ = mysqli_query($conn, "SELECT * FROM organization_master WHERE organization_id = '{$orgId}' LIMIT 1");
        if (!$orgQ || mysqli_num_rows($orgQ) == 0) {
            return ['status' => false, 'message' => 'Organization not found.'];
        }
        $org = mysqli_fetch_assoc($orgQ);
        
        // 2. Fetch contact/SPOC details
        $cust = [];
        if (!empty($org['customer_id'])) {
            $custQ = mysqli_query($conn, "SELECT c.*, d.district_name, s.state_name 
                                          FROM customer_master c 
                                          LEFT JOIN district_details d ON c.city = d.district_id 
                                          LEFT JOIN state_master s ON c.state = s.state_id 
                                          WHERE c.customer_id = '{$org['customer_id']}' LIMIT 1");
            if ($custQ && mysqli_num_rows($custQ) > 0) {
                $cust = mysqli_fetch_assoc($custQ);
            }
        }
        
        // 3. Opening balance
        $openingBalanceRaw = (float)($org['opening_balance'] ?? 0);
        $deductedAmount = (float)($org['deducted_amount'] ?? 0);
        $verifiedOpeningBalance = $openingBalanceRaw - $deductedAmount;
        
        // 4. Payment details dues (source 1)
        $profDue = 0.0;
        $govtDue = 0.0;
        $otherDue = 0.0;
        $lastPaymentDate = null;
        $lastInvoiceDate = null;
        
        $payQ = mysqli_query($conn, "SELECT * FROM payment_details WHERE organization_id = '{$orgId}' ORDER BY id ASC");
        if ($payQ) {
            while ($p = mysqli_fetch_assoc($payQ)) {
                $profDue += ((float)$p['total_professional_fees'] - (float)$p['paid_professional_fees']);
                $govtDue += ((float)$p['govt_fees'] - (float)$p['paid_govt_fees']);
                $otherDue += ((float)$p['other_fees'] - (float)$p['paid_other_fees']);
            }
        }
        $paymentDetailsTotalDue = round($profDue + $govtDue + $otherDue, 2);
        
        // 5. Ledger Statement transactions (source 2 & source of truth)
        $transactions = [];
        $runningBalance = $verifiedOpeningBalance;
        $totalDebit = 0.0;
        $totalCredit = 0.0;
        
        $ledgerQ = mysqli_query($conn, "SELECT * FROM organization_ledger_statement 
                                        WHERE organization_id = '{$orgId}' 
                                        ORDER BY transaction_date ASC, id ASC");
        
        if ($ledgerQ && mysqli_num_rows($ledgerQ) > 0) {
            while ($row = mysqli_fetch_assoc($ledgerQ)) {
                $debit = (float)($row['debit_amount'] ?? 0);
                $credit = (float)($row['credit_amount'] ?? 0);
                
                $totalDebit += $debit;
                $totalCredit += $credit;
                $runningBalance += ($debit - $credit);
                
                $txDate = $row['transaction_date'];
                if ($debit > 0 && (!$lastInvoiceDate || $txDate > $lastInvoiceDate)) {
                    $lastInvoiceDate = $txDate;
                }
                if ($credit > 0 && (!$lastPaymentDate || $txDate > $lastPaymentDate)) {
                    $lastPaymentDate = $txDate;
                }
                
                $transactions[] = [
                    'id' => $row['id'],
                    'transaction_id' => $row['transaction_id'],
                    'transaction_date' => $row['transaction_date'],
                    'particular_details' => $row['particular_details'],
                    'transaction_type' => $row['transaction_type'],
                    'debit_amount' => $debit,
                    'credit_amount' => $credit,
                    'running_balance' => round($runningBalance, 2)
                ];
            }
        } else {
            // Fallback: If organization_ledger_statement is empty for this client,
            // synthesize ledger transaction history directly from payment_details bills
            $runningBalance = $verifiedOpeningBalance;
            $payRowsQ = mysqli_query($conn, "SELECT * FROM payment_details WHERE organization_id = '{$orgId}' ORDER BY id ASC");
            if ($payRowsQ) {
                while ($p = mysqli_fetch_assoc($payRowsQ)) {
                    $itemDebit = (float)($p['total_professional_fees'] ?? 0) + (float)($p['govt_fees'] ?? 0) + (float)($p['other_fees'] ?? 0);
                    $itemCredit = (float)($p['paid_professional_fees'] ?? 0) + (float)($p['paid_govt_fees'] ?? 0) + (float)($p['paid_other_fees'] ?? 0);
                    
                    $totalDebit += $itemDebit;
                    $totalCredit += $itemCredit;
                    $runningBalance += ($itemDebit - $itemCredit);
                    
                    $txDate = !empty($p['created_at']) ? substr($p['created_at'], 0, 10) : date('Y-m-d');
                    if ($itemDebit > 0 && (!$lastInvoiceDate || $txDate > $lastInvoiceDate)) {
                        $lastInvoiceDate = $txDate;
                    }
                    if ($itemCredit > 0 && (!$lastPaymentDate || $txDate > $lastPaymentDate)) {
                        $lastPaymentDate = $txDate;
                    }

                    $part = 'Invoice / Bill Service Charges';
                    if (!empty($p['transaction_type'])) {
                        $part .= ' [' . $p['transaction_type'] . ']';
                    }
                    if ((float)($p['govt_fees'] ?? 0) > 0) {
                        $part .= ' (Govt: Rs. ' . number_format($p['govt_fees'], 2) . ')';
                    }

                    $transactions[] = [
                        'id' => $p['id'],
                        'transaction_id' => !empty($p['invoice_no']) ? $p['invoice_no'] : ('INV-' . $p['id']),
                        'transaction_date' => $txDate,
                        'particular_details' => $part,
                        'transaction_type' => $p['transaction_type'] ?? 'Invoice',
                        'debit_amount' => $itemDebit,
                        'credit_amount' => $itemCredit,
                        'running_balance' => round($runningBalance, 2)
                    ];
                }
            }
        }
        
        $closingLedgerBalance = round($verifiedOpeningBalance + $totalDebit - $totalCredit, 2);
        
        // 6. Reconciliation validation
        $reconciliationTolerance = 5.00; // 5 rupees tolerance for rounding differences
        $isReconciled = true;
        $discrepancyDetails = null;
        
        if ($closingLedgerBalance > 0) {
            $authoritativeOutstanding = $closingLedgerBalance;
        } else {
            $authoritativeOutstanding = $paymentDetailsTotalDue;
        }
        
        // Verify reconciliation only if both payment_details and ledger entries exist independently
        if ($paymentDetailsTotalDue > 0 && $closingLedgerBalance > 0 && abs($paymentDetailsTotalDue - $closingLedgerBalance) > $reconciliationTolerance) {
            // Check if ledger statement has partial entries
            $diff = abs($paymentDetailsTotalDue - $closingLedgerBalance);
            if ($diff > 100) {
                $isReconciled = false;
                $discrepancyDetails = "Discrepancy detected: Payment Details due (Rs. " . number_format($paymentDetailsTotalDue, 2) . 
                                      ") differs from Ledger Closing Balance (Rs. " . number_format($closingLedgerBalance, 2) . 
                                      ") by Rs. " . number_format($diff, 2) . ". Please verify before legal enforcement.";
            }
        }
        
        // 7. Limitation & Aging screening (3 years threshold = 1095 days)
        $latestActionDate = $lastPaymentDate ? $lastPaymentDate : ($lastInvoiceDate ? $lastInvoiceDate : $org['created_on']);
        $daysOverdue = 0;
        if ($latestActionDate) {
            $latestTs = strtotime($latestActionDate);
            $daysOverdue = max(0, floor((time() - $latestTs) / 86400));
        }
        
        $limitationStatus = 'NOT_REQUIRED';
        if ($daysOverdue >= 1095) {
            $limitationStatus = 'POTENTIAL_LIMITATION_ISSUE';
        }
        
        return [
            'status' => true,
            'organization_id' => $orgId,
            'organization_name' => $org['organization_name'],
            'organization_address' => $org['organization_address'],
            'organization_pan' => $org['organization_pan'],
            'organization_gst' => $org['organization_gst'],
            'customer_name' => trim(($cust['first_name'] ?? '') . ' ' . ($cust['middle_name'] ?? '') . ' ' . ($cust['last_name'] ?? '')),
            'customer_mobile' => $cust['mobile'] ?? ($cust['whatsapp'] ?? ''),
            'customer_email' => $cust['email'] ?? '',
            'customer_address' => trim(($cust['address'] ?? '') . ' ' . ($cust['sub_city'] ?? '') . ' ' . ($cust['district_name'] ?? '') . ' ' . ($cust['state_name'] ?? '') . ' ' . ($cust['pin'] ?? '')),
            'opening_balance' => $verifiedOpeningBalance,
            'total_debit' => round($totalDebit, 2),
            'total_credit' => round($totalCredit, 2),
            'closing_balance' => $closingLedgerBalance,
            'prof_due' => round($profDue, 2),
            'govt_due' => round($govtDue, 2),
            'other_due' => round($otherDue, 2),
            'payment_details_total' => $paymentDetailsTotalDue,
            'authoritative_outstanding' => $authoritativeOutstanding,
            'last_invoice_date' => $lastInvoiceDate,
            'last_payment_date' => $lastPaymentDate,
            'days_overdue' => $daysOverdue,
            'limitation_status' => $limitationStatus,
            'is_reconciled' => $isReconciled,
            'discrepancy_details' => $discrepancyDetails,
            'transactions' => $transactions,
            'transactions_count' => count($transactions),
            'cutoff_date' => date('Y-m-d')
        ];
    }
}

if (!function_exists('generateLedgerSnapshot')) {
    function generateLedgerSnapshot($conn, $orgId, $userId) {
        $ledgerData = calculateClientLedger($conn, $orgId);
        if (!$ledgerData['status']) {
            return $ledgerData;
        }
        
        $orgId = (int)$orgId;
        $cutoffDate = date('Y-m-d');
        $jsonPayload = json_encode($ledgerData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        $snapshotHash = hash('sha256', $jsonPayload);
        
        $openingBalance = $ledgerData['opening_balance'];
        $totalDebit = $ledgerData['total_debit'];
        $totalCredit = $ledgerData['total_credit'];
        $closingBalance = $ledgerData['closing_balance'];
        $profDue = $ledgerData['prof_due'];
        $govtDue = $ledgerData['govt_due'];
        $otherDue = $ledgerData['other_due'];
        $txCount = $ledgerData['transactions_count'];
        $isReconciled = $ledgerData['is_reconciled'] ? 1 : 0;
        $discrepancyEscaped = mysqli_real_escape_string($conn, $ledgerData['discrepancy_details'] ?? '');
        $jsonEscaped = mysqli_real_escape_string($conn, $jsonPayload);
        $userIdEscaped = mysqli_real_escape_string($conn, (string)$userId);
        
        $insertQ = "INSERT INTO recovery_ledger_snapshots 
            (organization_id, cutoff_date, opening_balance, total_debit, total_credit, 
             closing_balance, prof_due, govt_due, other_due, transactions_count, 
             ledger_data_json, snapshot_hash, is_reconciled, discrepancy_details, created_by)
            VALUES 
            ('{$orgId}', '{$cutoffDate}', '{$openingBalance}', '{$totalDebit}', '{$totalCredit}',
             '{$closingBalance}', '{$profDue}', '{$govtDue}', '{$otherDue}', '{$txCount}',
             '{$jsonEscaped}', '{$snapshotHash}', '{$isReconciled}', '{$discrepancyEscaped}', '{$userIdEscaped}')";
             
        if (mysqli_query($conn, $insertQ)) {
            $snapshotId = mysqli_insert_id($conn);
            return [
                'status' => true,
                'snapshot_id' => $snapshotId,
                'snapshot_hash' => $snapshotHash,
                'ledger_data' => $ledgerData
            ];
        } else {
            return ['status' => false, 'message' => 'Failed to save ledger snapshot: ' . mysqli_error($conn)];
        }
    }
}

if (!function_exists('generateNoticeNumber')) {
    function generateNoticeNumber($conn) {
        $prefix = "LENS/REC/" . date('Ym') . "/";
        $escapedPrefix = mysqli_real_escape_string($conn, $prefix);
        
        $q = mysqli_query($conn, "SELECT notice_number FROM recovery_notices 
                                  WHERE notice_number LIKE '{$escapedPrefix}%' 
                                  ORDER BY notice_id DESC LIMIT 1");
        $nextSeq = 1;
        if ($q && mysqli_num_rows($q) > 0) {
            $row = mysqli_fetch_assoc($q);
            $lastNum = $row['notice_number'];
            $parts = explode('/', $lastNum);
            $lastSeq = (int)end($parts);
            $nextSeq = $lastSeq + 1;
        }
        
        return $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('renderNoticeTokens')) {
    function renderNoticeTokens($templateText, $tokens) {
        foreach ($tokens as $key => $val) {
            $templateText = str_replace('{{' . $key . '}}', $val, $templateText);
        }
        return $templateText;
    }
}

if (!function_exists('logRecoveryAudit')) {
    function logRecoveryAudit($conn, $action, $orgId, $noticeId, $details, $oldValues = null, $newValues = null, $userId = '') {
        $action = mysqli_real_escape_string($conn, $action);
        $orgId = (int)$orgId;
        $noticeIdVal = $noticeId ? (int)$noticeId : 'NULL';
        $details = mysqli_real_escape_string($conn, $details);
        $oldVal = $oldValues !== null ? "'" . mysqli_real_escape_string($conn, json_encode($oldValues)) . "'" : 'NULL';
        $newVal = $newValues !== null ? "'" . mysqli_real_escape_string($conn, json_encode($newValues)) . "'" : 'NULL';
        $userId = mysqli_real_escape_string($conn, (string)$userId);
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        
        $sql = "INSERT INTO recovery_audit_logs 
                (notice_id, organization_id, action, details, old_values, new_values, performed_by, ip_address) 
                VALUES ({$noticeIdVal}, '{$orgId}', '{$action}', '{$details}', {$oldVal}, {$newVal}, '{$userId}', '{$ip}')";
        mysqli_query($conn, $sql);
    }
}

