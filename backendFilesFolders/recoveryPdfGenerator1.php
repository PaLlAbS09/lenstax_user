<?php
/**
 * Standalone High-Performance Pure PHP PDF Generator for Demand Notices & Ledger Statements
 * Built for PHP 8.2+ without Composer dependencies.
 * Produces clean, professional, A4 vector PDFs compliant with standard accounting & legal notice requirements.
 */

// If FPDF is not globally available, define a lightweight, standards-compliant FPDF engine
if (!class_exists('FPDF')) {
    // We include standard FPDF 1.86 implementation
    require_once __DIR__ . '/fpdf/fpdf.php';
}

class RecoveryNoticePdf extends FPDF {
    public $companyDetails = [];
    public $noticeData = [];
    public $isDraft = false;
    public $totalPagesPlaceholder = '{nb}';
    public $isLedgerSection = false;
    public $snapshotHash = '';

    function Header() {
        if ($this->isDraft) {
            $this->SetFont('Arial', 'B', 38);
            $this->SetTextColor(240, 240, 240);
            $this->RotatedText(35, 190, 'DRAFT PREVIEW - NOT ISSUED', 45);
            $this->SetTextColor(0, 0, 0);
        }

        // Header on Page 1 (Formal Letterhead)
        if ($this->PageNo() == 1) {
            $logoPath = dirname(__DIR__) . '/uploads/mini-logo.png';
            if (file_exists($logoPath)) {
                $this->Image($logoPath, 14, 10, 30);
            }

            // Company Title and Address Header
            $this->SetFont('Arial', 'B', 14);
            $this->SetTextColor(30, 41, 59);
            $this->SetXY(48, 11);
            $this->Cell(148, 6, $this->companyDetails['company_name'] ?? 'LENSTAX SOLUTIONS PRIVATE LIMITED', 0, 1, 'L');

            $this->SetFont('Arial', '', 8.5);
            $this->SetTextColor(71, 85, 105);
            $this->SetX(48);
            $this->MultiCell(148, 4, ($this->companyDetails['company_address'] ?? '20/1C Motilal Basak Lane, Kolkata, West Bengal 700054') . 
                "\nEmail: " . ($this->companyDetails['company_email'] ?? 'accounts@lenstax.com') . " | Phone: " . ($this->companyDetails['company_phone'] ?? '+91 70019 04793'), 0, 'L');

            $this->SetDrawColor(37, 99, 235);
            $this->SetLineWidth(0.8);
            $this->Line(14, 30, 196, 30);
            $this->SetDrawColor(203, 213, 225);
            $this->SetLineWidth(0.2);
            $this->Line(14, 31, 196, 31);
            $this->Ln(6);
        } else {
            // Header for Page 2 onward (Client Ledger Statement Header)
            $this->SetFont('Arial', 'B', 10);
            $this->SetTextColor(30, 41, 59);
            $this->Cell(120, 5, 'CLIENT VERIFIED LEDGER STATEMENT - ' . ($this->noticeData['organization_name'] ?? ''), 0, 0, 'L');
            $this->SetFont('Arial', '', 8.5);
            $this->SetTextColor(100, 116, 139);
            $this->Cell(62, 5, 'Client ID: LENS' . ($this->noticeData['organization_id'] ?? '') . ' | Cutoff: ' . ($this->noticeData['ledger_cutoff_date'] ?? date('d-m-Y')), 0, 1, 'R');
            
            $this->SetDrawColor(203, 213, 225);
            $this->Line(14, 18, 196, 18);
            $this->Ln(4);

            // Repeat Ledger Table Header on every ledger page
            if ($this->isLedgerSection) {
                $this->PrintLedgerTableHeader();
            }
        }
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', '', 7.5);
        $this->SetTextColor(148, 163, 184);
        $this->SetDrawColor(226, 232, 240);
        $this->Line(14, $this->GetY() - 2, 196, $this->GetY() - 2);

        $hashStamp = !empty($this->snapshotHash) ? 'Snapshot Hash: ' . substr($this->snapshotHash, 0, 16) . '...' : 'Lenstax Certified Document';
        $this->Cell(95, 6, $hashStamp . ' | Ref: ' . ($this->noticeData['notice_number'] ?? ''), 0, 0, 'L');
        $this->Cell(87, 6, 'Page ' . $this->PageNo() . ' of {nb}', 0, 0, 'R');
    }

    function PrintLedgerTableHeader() {
        $this->SetFont('Arial', 'B', 7.5);
        $this->SetFillColor(241, 245, 249);
        $this->SetTextColor(30, 41, 59);
        $this->SetDrawColor(203, 213, 225);
        
        $this->Cell(18, 6, 'Tx Date', 1, 0, 'C', true);
        $this->Cell(20, 6, 'Ref ID', 1, 0, 'C', true);
        $this->Cell(18, 6, 'Type', 1, 0, 'C', true);
        $this->Cell(64, 6, 'Particulars / Service Details', 1, 0, 'L', true);
        $this->Cell(20, 6, 'Debit (Rs)', 1, 0, 'R', true);
        $this->Cell(20, 6, 'Credit (Rs)', 1, 0, 'R', true);
        $this->Cell(22, 6, 'Balance (Rs)', 1, 1, 'R', true);
        $this->SetFont('Arial', '', 7.5);
        $this->SetTextColor(15, 23, 42);
    }

    function RotatedText($x, $y, $txt, $angle) {
        $angle = $angle * M_PI / 180;
        $c = cos($angle);
        $s = sin($angle);
        $cx = $x * $this->k;
        $cy = ($this->h - $y) * $this->k;
        $this->_out(sprintf('q %.5F %.5F %.5F %.5F %.2F %.2F cm 1 0 0 1 %.2F %.2F cm', $c, $s, -$s, $c, $cx, $cy, -$cx, -$cy));
        $this->Text($x, $y, $txt);
        $this->_out('Q');
    }
}

/**
 * Notice & Ledger Combined Document Builder
 */
class RecoveryPdfBuilder {
    public static function generateCombinedPdf($conn, $noticeId, $outputPath = '', $isDraft = false) {
        $noticeId = (int)$noticeId;
        require_once __DIR__ . '/recoveryCore.php';

        // 1. Fetch Notice Record
        $q = mysqli_query($conn, "SELECT n.*, o.organization_name, o.organization_address, o.organization_pan, o.organization_gst,
                                         c.first_name, c.middle_name, c.last_name, c.email as cust_email, c.mobile as cust_mobile,
                                         c.address as cust_addr, d.district_name, s.state_name, c.pin,
                                         ls.ledger_data_json, ls.snapshot_hash
                                  FROM recovery_notices n
                                  JOIN organization_master o ON n.organization_id = o.organization_id
                                  LEFT JOIN customer_master c ON o.customer_id = c.customer_id
                                  LEFT JOIN district_details d ON c.city = d.district_id
                                  LEFT JOIN state_master s ON c.state = s.state_id
                                  LEFT JOIN recovery_ledger_snapshots ls ON n.snapshot_id = ls.snapshot_id
                                  WHERE n.notice_id = '{$noticeId}' LIMIT 1");

        if (!$q || mysqli_num_rows($q) == 0) {
            return ['status' => false, 'message' => 'Notice record not found.'];
        }

        $notice = mysqli_fetch_assoc($q);
        $companySettings = getRecoverySettings($conn);
        $ledgerSnapshot = json_decode($notice['ledger_data_json'], true);

        // Client Details
        $clientName = trim($notice['organization_name']);
        $spocName = trim(($notice['first_name'] ?? '') . ' ' . ($notice['middle_name'] ?? '') . ' ' . ($notice['last_name'] ?? ''));
        $clientAddress = !empty($notice['organization_address']) ? $notice['organization_address'] : 
            trim(($notice['cust_addr'] ?? '') . ' ' . ($notice['district_name'] ?? '') . ' ' . ($notice['state_name'] ?? '') . ' ' . ($notice['pin'] ?? ''));
        $clientMobile = $notice['cust_mobile'] ?? '';
        $clientEmail = $notice['cust_email'] ?? '';
        $amount = (float)$notice['total_demand_amount'];
        $amountWords = numberToWordsIndian($amount);

        // Initialize PDF
        $pdf = new RecoveryNoticePdf('P', 'mm', 'A4');
        $pdf->companyDetails = $companySettings;
        $pdf->noticeData = $notice;
        $pdf->isDraft = $isDraft;
        $pdf->snapshotHash = $notice['snapshot_hash'] ?? '';
        $pdf->AliasNbPages();
        $pdf->SetMargins(14, 12, 14);
        $pdf->SetAutoPageBreak(true, 18);

        // ==========================================
        // PAGE 1: DEMAND NOTICE
        // ==========================================
        $pdf->AddPage();
        $pdf->SetY(34);

        // Notice Header Metadata Box
        $pdf->SetFillColor(248, 250, 252);
        $pdf->SetDrawColor(226, 232, 240);
        $pdf->Rect(14, $pdf->GetY(), 182, 14, 'DF');

        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->SetTextColor(30, 41, 59);
        $pdf->SetXY(18, $pdf->GetY() + 2);
        $pdf->Cell(90, 5, 'NOTICE NUMBER: ' . $notice['notice_number'], 0, 0, 'L');
        $pdf->Cell(84, 5, 'DATE OF ISSUE: ' . date('d-m-Y', strtotime($notice['notice_date'])), 0, 1, 'R');

        $pdf->SetFont('Arial', '', 8);
        $pdf->SetTextColor(71, 85, 105);
        $pdf->SetX(18);
        $pdf->Cell(90, 4, 'CLIENT ID: LENS' . $notice['organization_id'], 0, 0, 'L');
        $pdf->Cell(84, 4, 'PAYMENT DUE ON OR BEFORE: ' . date('d-m-Y', strtotime($notice['payment_due_date'])), 0, 1, 'R');
        $pdf->Ln(6);

        // Recipient Address
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetTextColor(30, 41, 59);
        $pdf->Cell(182, 4.5, 'TO,', 0, 1, 'L');
        $pdf->SetFont('Arial', 'B', 9.5);
        $pdf->Cell(182, 5, $clientName, 0, 1, 'L');

        $pdf->SetFont('Arial', '', 8.5);
        $pdf->SetTextColor(51, 65, 85);
        if (!empty($spocName) && $spocName != $clientName) {
            $pdf->Cell(182, 4.5, 'Kind Attn: ' . $spocName, 0, 1, 'L');
        }
        $pdf->MultiCell(182, 4.2, $clientAddress, 0, 'L');
        $contactStr = 'Contact: ' . (!empty($clientMobile) ? $clientMobile : 'N/A') . ' | Email: ' . (!empty($clientEmail) ? $clientEmail : 'N/A');
        $pdf->Cell(182, 4.5, $contactStr, 0, 1, 'L');
        $pdf->Ln(3);

        // Subject Line
        $pdf->SetFillColor(239, 246, 255);
        $pdf->SetDrawColor(191, 219, 254);
        $pdf->Rect(14, $pdf->GetY(), 182, 8, 'DF');
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetTextColor(30, 64, 175);
        $pdf->SetXY(16, $pdf->GetY() + 1.5);
        $pdf->Cell(178, 5, 'SUBJECT: DEMAND FOR PAYMENT OF OUTSTANDING DUES OF RS. ' . number_format($amount, 2), 0, 1, 'L');
        $pdf->Ln(4);

        // Notice Body
        $pdf->SetFont('Arial', '', 8.5);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->Cell(182, 4.5, 'Dear Sir/Madam,', 0, 1, 'L');
        $pdf->Ln(1);

        $p1 = "As per the verified books of accounts and ledger maintained by " . $companySettings['company_name'] . 
              ", an aggregate amount of Rs. " . number_format($amount, 2) . " (" . $amountWords . " Only) remains unpaid, overdue, and outstanding against your account (Client ID: LENS" . 
              $notice['organization_id'] . ") as of the verified ledger cutoff date " . date('d-m-Y', strtotime($notice['ledger_cutoff_date'])) . ".";
        $pdf->MultiCell(182, 4.2, $p1, 0, 'J');
        $pdf->Ln(2);

        $p2 = "The outstanding balance relates to professional services rendered, statutory government filing fees paid on your behalf, and financial transactions recorded during your business association with our company.";
        $pdf->MultiCell(182, 4.2, $p2, 0, 'J');
        $pdf->Ln(2);

        $p3 = "You are hereby formally called upon to settle and clear the outstanding sum of Rs. " . number_format($amount, 2) . 
              " within 15 (fifteen) calendar days from receipt of this notice, on or before " . date('d-m-Y', strtotime($notice['payment_due_date'])) . ".";
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->MultiCell(182, 4.2, $p3, 0, 'J');
        $pdf->SetFont('Arial', '', 8.5);
        $pdf->Ln(3);

        // Bank Details Box
        $pdf->SetFillColor(248, 250, 252);
        $pdf->SetDrawColor(203, 213, 225);
        $boxY = $pdf->GetY();
        $pdf->Rect(14, $boxY, 182, 28, 'DF');

        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->SetTextColor(30, 41, 59);
        $pdf->SetXY(18, $boxY + 2);
        $pdf->Cell(174, 4.5, 'BANK ACCOUNT DETAILS FOR REMITTANCE:', 0, 1, 'L');

        $pdf->SetFont('Arial', '', 8);
        $pdf->SetTextColor(51, 65, 85);
        $pdf->SetX(18);
        $pdf->Cell(85, 4.2, 'Account Name: ' . $companySettings['company_name'], 0, 0, 'L');
        $pdf->Cell(85, 4.2, 'Bank Name: ' . $companySettings['bank_name'], 0, 1, 'L');
        $pdf->SetX(18);
        $pdf->Cell(85, 4.2, 'Account Number: ' . $companySettings['bank_account_number'], 0, 0, 'L');
        $pdf->Cell(85, 4.2, 'Branch: ' . $companySettings['bank_branch'], 0, 1, 'L');
        $pdf->SetX(18);
        $pdf->Cell(85, 4.2, 'IFSC Code: ' . $companySettings['bank_ifsc_code'], 0, 0, 'L');
        $pdf->Cell(85, 4.2, 'UPI ID: ' . $companySettings['bank_upi_id'], 0, 1, 'L');
        $pdf->SetX(18);
        $pdf->Cell(170, 4.2, 'Payment Proof Submission: Email deposit receipt/UTR to ' . $companySettings['company_email'], 0, 1, 'L');
        $pdf->SetY($boxY + 31);

        $p4 = "If the said payment has already been remitted or you dispute any portion of this balance, kindly share the bank transaction proof, UTR number, or written clarification with our accounts department within the stipulated 15 days for immediate reconciliation.";
        $pdf->MultiCell(182, 4.2, $p4, 0, 'J');
        $pdf->Ln(2);

        $p5 = "Please note that failure to clear the dues or provide a satisfactory response within the notice period may compel our company to initiate appropriate lawful recovery actions, in accordance with applicable contractual terms and governing laws.";
        $pdf->MultiCell(182, 4.2, $p5, 0, 'J');
        $pdf->Ln(2);

        $pdf->Cell(182, 4.2, 'We trust in your cooperation and look forward to an amicable settlement.', 0, 1, 'L');
        $pdf->Ln(4);

        // Signatory & Enclosure
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->Cell(182, 4.5, 'For ' . $companySettings['company_name'], 0, 1, 'L');
        $pdf->Ln(12); // Space for physical signature / seal
        $pdf->Cell(182, 4.5, 'Authorised Signatory', 0, 1, 'L');
        $pdf->SetFont('Arial', 'I', 8);
        $pdf->SetTextColor(100, 116, 139);
        $pdf->Cell(182, 4, 'Enclosure: Annexed Client Verified Ledger Statement (Pages 2 onward)', 0, 1, 'L');

        // ==========================================
        // PAGE 2 ONWARD: CLIENT LEDGER STATEMENT
        // ==========================================
        $pdf->isLedgerSection = true;
        $pdf->AddPage();

        // Ledger Summary Top Cards
        $pdf->SetFillColor(241, 245, 249);
        $pdf->SetDrawColor(203, 213, 225);
        $pdf->Rect(14, $pdf->GetY(), 182, 16, 'DF');

        $openingBal = (float)($ledgerSnapshot['opening_balance'] ?? 0);
        $totalDebit = (float)($ledgerSnapshot['total_debit'] ?? 0);
        $totalCredit = (float)($ledgerSnapshot['total_credit'] ?? 0);
        $closingBal = (float)($ledgerSnapshot['closing_balance'] ?? $amount);

        $cardY = $pdf->GetY() + 2;
        $pdf->SetFont('Arial', '', 7.5);
        $pdf->SetTextColor(71, 85, 105);

        $pdf->SetXY(18, $cardY);
        $pdf->Cell(42, 3.5, 'Opening Balance', 0, 0, 'C');
        $pdf->Cell(42, 3.5, 'Total Debits (+)', 0, 0, 'C');
        $pdf->Cell(42, 3.5, 'Total Credits (-)', 0, 0, 'C');
        $pdf->Cell(48, 3.5, 'Net Verified Closing Due', 0, 1, 'C');

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->SetXY(18, $cardY + 5);
        $pdf->Cell(42, 5, 'Rs. ' . number_format($openingBal, 2), 0, 0, 'C');
        $pdf->Cell(42, 5, 'Rs. ' . number_format($totalDebit, 2), 0, 0, 'C');
        $pdf->Cell(42, 5, 'Rs. ' . number_format($totalCredit, 2), 0, 0, 'C');
        $pdf->SetTextColor(185, 28, 28);
        $pdf->Cell(48, 5, 'Rs. ' . number_format($closingBal, 2), 0, 1, 'C');
        $pdf->SetTextColor(15, 23, 42);

        $pdf->SetY($cardY + 18);
        $pdf->PrintLedgerTableHeader();

        // Print Opening Balance Row
        $pdf->SetFont('Arial', 'I', 7.5);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Cell(18, 5.5, '-', 1, 0, 'C');
        $pdf->Cell(20, 5.5, 'OPENING', 1, 0, 'C');
        $pdf->Cell(18, 5.5, 'Balance', 1, 0, 'C');
        $pdf->Cell(64, 5.5, 'Opening Verified Ledger Balance', 1, 0, 'L');
        $pdf->Cell(20, 5.5, number_format($openingBal, 2), 1, 0, 'R');
        $pdf->Cell(20, 5.5, '0.00', 1, 0, 'R');
        $pdf->Cell(22, 5.5, number_format($openingBal, 2), 1, 1, 'R');

        // Print Transaction Rows
        $transactions = $ledgerSnapshot['transactions'] ?? [];
        $pdf->SetFont('Arial', '', 7);

        foreach ($transactions as $idx => $tx) {
            // Check if page break is needed
            if ($pdf->GetY() > 270) {
                $pdf->AddPage();
            }

            $txDate = !empty($tx['transaction_date']) ? date('d-m-Y', strtotime($tx['transaction_date'])) : '-';
            $refId = substr((string)($tx['transaction_id'] ?? '-'), 0, 12);
            $txType = substr((string)($tx['transaction_type'] ?? '-'), 0, 10);
            
            // Clean particulars string
            $part = strip_tags(str_replace(['<br>', '<br/>', '<br />'], ' | ', $tx['particular_details'] ?? ''));
            if (strlen($part) > 42) {
                $part = substr($part, 0, 39) . '...';
            }

            $debitStr = ((float)$tx['debit_amount'] > 0) ? number_format((float)$tx['debit_amount'], 2) : '-';
            $creditStr = ((float)$tx['credit_amount'] > 0) ? number_format((float)$tx['credit_amount'], 2) : '-';
            $runBalStr = number_format((float)$tx['running_balance'], 2);

            $fill = ($idx % 2 == 1);
            $pdf->SetFillColor(248, 250, 252);

            $pdf->Cell(18, 5, $txDate, 1, 0, 'C', $fill);
            $pdf->Cell(20, 5, $refId, 1, 0, 'C', $fill);
            $pdf->Cell(18, 5, $txType, 1, 0, 'C', $fill);
            $pdf->Cell(64, 5, ' ' . $part, 1, 0, 'L', $fill);
            $pdf->Cell(20, 5, $debitStr, 1, 0, 'R', $fill);
            $pdf->Cell(20, 5, $creditStr, 1, 0, 'R', $fill);
            $pdf->Cell(22, 5, $runBalStr, 1, 1, 'R', $fill);
        }

        // Ledger Final Total Row
        if ($pdf->GetY() > 265) {
            $pdf->AddPage();
        }
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetFillColor(241, 245, 249);
        $pdf->Cell(120, 6, 'Total Outstanding Balance Due as on ' . date('d-m-Y', strtotime($notice['ledger_cutoff_date'])), 1, 0, 'R', true);
        $pdf->Cell(20, 6, number_format($totalDebit + $openingBal, 2), 1, 0, 'R', true);
        $pdf->Cell(20, 6, number_format($totalCredit, 2), 1, 0, 'R', true);
        $pdf->SetTextColor(185, 28, 28);
        $pdf->Cell(22, 6, number_format($closingBal, 2), 1, 1, 'R', true);
        $pdf->SetTextColor(15, 23, 42);

        // Security & Snapshot Hash Seal Box
        $pdf->Ln(4);
        $pdf->SetFont('Arial', '', 6.5);
        $pdf->SetTextColor(100, 116, 139);
        $pdf->MultiCell(182, 3.5, "This document is electronically generated by Lenstax CRM from immutable ledger snapshot ID #" . 
            ($notice['snapshot_id'] ?? '') . ". Full SHA-256 verification hash: " . ($notice['snapshot_hash'] ?? 'N/A') . 
            ". The records contained herein are an accurate reflection of the client account ledgers at the cutoff date.", 0, 'L');

        // Save or Output
        if (empty($outputPath)) {
            $storageDir = dirname(__DIR__) . '/uploads/recovery_notices';
            if (!file_exists($storageDir)) {
                mkdir($storageDir, 0777, true);
            }
            $cleanNoticeNum = preg_replace('/[^A-Za-z0-9_-]/', '_', $notice['notice_number']);
            $outputPath = $storageDir . '/DEMAND_NOTICE_' . $notice['organization_id'] . '_' . $cleanNoticeNum . '.pdf';
        }

        $pdf->Output('F', $outputPath);

        // Update notice record with file path
        $relPath = 'uploads/recovery_notices/' . basename($outputPath);
        $fileName = basename($outputPath);
        $escRel = mysqli_real_escape_string($conn, $relPath);
        $escFile = mysqli_real_escape_string($conn, $fileName);
        mysqli_query($conn, "UPDATE recovery_notices 
                             SET pdf_file_path = '{$escRel}', pdf_file_name = '{$escFile}', pdf_generated_at = NOW() 
                             WHERE notice_id = '{$noticeId}'");

        return [
            'status' => true,
            'file_path' => $outputPath,
            'relative_path' => $relPath,
            'file_name' => $fileName
        ];
    }
}

