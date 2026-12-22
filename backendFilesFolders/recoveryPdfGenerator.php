<?php
/**
 * Standalone High-Performance Pure PHP PDF Generator for Demand Notices & Ledger Statements
 * Built for PHP 8.2+ without Composer dependencies.
 * Produces clean, professional, A4 vector PDFs compliant with standard accounting & legal notice requirements.
 */

// If FPDF is not globally available, include our standards-compliant FPDF engine
if (!class_exists('FPDF')) {
    require_once __DIR__ . '/fpdf/fpdf.php';
}

require_once __DIR__ . '/recoveryCore.php';

class RecoveryNoticePdf extends FPDF {
    public $companyDetails = [];
    public $noticeData = [];
    public $isDraft = false;
    public $totalPagesPlaceholder = '{nb}';
    public $isLedgerSection = false;
    public $snapshotHash = '';

    public static function cleanText($text) {
        if (empty($text)) return '';
        $replacements = [
            '₹' => 'Rs. ',
            "\xE2\x82\xB9" => 'Rs. ',
            "\xE2\x80\x93" => '-',
            "\xE2\x80\x94" => '--',
            "\xE2\x80\x98" => "'",
            "\xE2\x80\x99" => "'",
            "\xE2\x80\x9C" => '"',
            "\xE2\x80\x9D" => '"',
            "\xE2\x80\xA2" => '*',
            "\xC2\xA0"     => ' ',
        ];
        $text = strtr((string)$text, $replacements);
        if (function_exists('mb_convert_encoding')) {
            $text = mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
        } else if (function_exists('iconv')) {
            $text = @iconv('UTF-8', 'ISO-8859-1//TRANSLIT//IGNORE', $text);
        }
        return $text;
    }

    function Cell($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='') {
        parent::Cell($w, $h, self::cleanText($txt), $border, $ln, $align, $fill, $link);
    }

    function MultiCell($w, $h, $txt, $border=0, $align='J', $fill=false) {
        parent::MultiCell($w, $h, self::cleanText($txt), $border, $align, $fill);
    }

    /**
     * Accurately calculate the exact number of lines a MultiCell will wrap into.
     * Defined directly on RecoveryNoticePdf so it works regardless of external FPDF library versions.
     */
    function getMultiCellLines($w, $txt) {
        $txt = self::cleanText($txt);
        if (!isset($this->CurrentFont)) {
            return max(1, (int)ceil(strlen((string)$txt) / max(1, (int)($w / 1.8))));
        }
        $cw = &$this->CurrentFont['cw'];
        if ($w == 0) {
            $w = $this->w - $this->rMargin - $this->x;
        }
        $wmax = ($w - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r", '', (string)$txt);
        $nb = strlen($s);
        if ($nb > 0 && $s[$nb - 1] == "\n") {
            $nb--;
        }
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $nl = 1;
        while ($i < $nb) {
            $c = $s[$i];
            if ($c == "\n") {
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
                continue;
            }
            if ($c == ' ') {
                $sep = $i;
            }
            $l += $cw[$c] ?? ($this->CurrentFont['desc']['MissingWidth'] ?? 500);
            if ($l > $wmax) {
                if ($sep == -1) {
                    if ($i == $j) {
                        $i++;
                    }
                } else {
                    $i = $sep + 1;
                }
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
            } else {
                $i++;
            }
        }
        return max(1, $nl);
    }

    function Header() {
        if ($this->isDraft) {
            $this->SetFont('Arial', 'B', 36);
            $this->SetTextColor(235, 235, 235);
            $this->RotatedText(35, 190, 'DRAFT PREVIEW - NOT ISSUED', 45);
            $this->SetTextColor(0, 0, 0);
        }

        // Header on Page 1 (Formal Letterhead)
        if ($this->PageNo() == 1) {
            $logoPath = self::resolveLogoImage(dirname(__DIR__));
            if ($logoPath && file_exists($logoPath)) {
                try {
                    $info = @getimagesize($logoPath);
                    if ($info !== false && in_array($info[2], [IMAGETYPE_PNG, IMAGETYPE_JPEG, IMAGETYPE_GIF])) {
                        $this->Image($logoPath, 16, 9.5, 18, 17);
                    }
                } catch (Throwable $imgErr) {
                    // Suppress image error and continue with vector letterhead
                }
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
            $this->SetFont('Arial', 'B', 9.5);
            $this->SetTextColor(30, 41, 59);
            $this->Cell(182, 5, 'CLIENT VERIFIED LEDGER STATEMENT - ' . ($this->noticeData['organization_name'] ?? ''), 0, 1, 'L');
            
            $this->SetDrawColor(203, 213, 225);
            $this->Line(14, 18, 196, 18);
            $this->Ln(3);

            // Repeat Ledger Table Header on continuation pages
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
        $this->Cell(22, 6, 'Ref ID', 1, 0, 'C', true);
        $this->Cell(18, 6, 'Type', 1, 0, 'C', true);
        $this->Cell(60, 6, 'Particulars / Service Details', 1, 0, 'L', true);
        $this->Cell(20, 6, 'Debit (Rs)', 1, 0, 'R', true);
        $this->Cell(20, 6, 'Credit (Rs)', 1, 0, 'R', true);
        $this->Cell(24, 6, 'Balance (Rs)', 1, 1, 'R', true);
        $this->SetFont('Arial', '', 7);
        $this->SetTextColor(15, 23, 42);
    }

    function PrintLedgerRow($txDate, $refId, $txType, $particulars, $debitStr, $creditStr, $runBalStr, $fill = false) {
        $cleanPart = self::cleanText($particulars);
        $numLines = max(1, $this->getMultiCellLines(58, $cleanPart));
        $lineHeight = 3.8;
        $rowHeight = max(5.5, ($numLines * $lineHeight) + 1.6);

        // Check page break
        if ($this->GetY() + $rowHeight > 275) {
            $this->AddPage();
        }

        $startX = 14;
        $startY = $this->GetY();

        // Background fill if alternate row
        if ($fill) {
            $this->SetFillColor(248, 250, 252);
            $this->Rect($startX, $startY, 182, $rowHeight, 'F');
        }

        $this->SetDrawColor(203, 213, 225);
        $this->SetFont('Arial', '', 7);
        $this->SetTextColor(15, 23, 42);

        // Col 1: Date (18mm)
        $this->Rect($startX, $startY, 18, $rowHeight);
        $this->SetXY($startX, $startY);
        $this->Cell(18, $rowHeight, $txDate, 0, 0, 'C');

        // Col 2: Ref ID (22mm)
        $this->Rect($startX + 18, $startY, 22, $rowHeight);
        $this->SetXY($startX + 18, $startY);
        $this->Cell(22, $rowHeight, $refId, 0, 0, 'C');

        // Col 3: Type (18mm)
        $this->Rect($startX + 40, $startY, 18, $rowHeight);
        $this->SetXY($startX + 40, $startY);
        $this->Cell(18, $rowHeight, $txType, 0, 0, 'C');

        // Col 4: Particulars (60mm)
        $this->Rect($startX + 58, $startY, 60, $rowHeight);
        $this->SetXY($startX + 59, $startY + 0.8);
        $this->MultiCell(58, $lineHeight, $cleanPart, 0, 'L');

        // Col 5: Debit (20mm)
        $this->Rect($startX + 118, $startY, 20, $rowHeight);
        $this->SetXY($startX + 118, $startY);
        $this->Cell(20, $rowHeight, $debitStr, 0, 0, 'R');

        // Col 6: Credit (20mm)
        $this->Rect($startX + 138, $startY, 20, $rowHeight);
        $this->SetXY($startX + 138, $startY);
        $this->Cell(20, $rowHeight, $creditStr, 0, 0, 'R');

        // Col 7: Balance (24mm)
        $this->Rect($startX + 158, $startY, 24, $rowHeight);
        $this->SetXY($startX + 158, $startY);
        $this->Cell(24, $rowHeight, $runBalStr, 0, 0, 'R');

        // Advance to next row
        $this->SetXY($startX, $startY + $rowHeight);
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

    protected function _putheader() {
        $this->_put('%PDF-' . $this->PDFVersion);
        $this->_put("%\xE2\xE3\xCF\xD3");
    }

    protected function _putpages() {
        $nb = $this->page;
        for ($n = 1; $n <= $nb; $n++) {
            $this->_newobj();
            $this->_put('<</Type /Page');
            $this->_put('/Parent 1 0 R');
            $this->_put(sprintf('/MediaBox [0 0 %.2F %.2F]', $this->wPt, $this->hPt));
            $this->_put('/Resources 2 0 R');
            $this->_put('/Contents ' . ($this->n + 1) . ' 0 R>>');
            $this->_put('endobj');
            
            // Page content
            $p = ($this->compress) ? gzcompress($this->pages[$n]) : $this->pages[$n];
            $this->_newobj();
            $this->_put('<<' . ($this->compress ? '/Filter /FlateDecode ' : '') . '/Length ' . strlen($p) . '>>');
            $this->_putstream($p);
            $this->_put('endobj');
        }
        // Pages root (Object 1)
        $this->offsets[1] = strlen($this->buffer);
        $this->_put('1 0 obj');
        $this->_put('<</Type /Pages');
        $kids = '/Kids [';
        for ($n = 1; $n <= $nb; $n++) {
            $kids .= (3 + 2 * ($n - 1)) . ' 0 R ';
        }
        $this->_put($kids . ']');
        $this->_put('/Count ' . $nb);
        $this->_put('>>');
        $this->_put('endobj');
    }

    protected function _putcatalog() {
        $this->_newobj();
        $this->_put('<</Type /Catalog');
        $this->_put('/Pages 1 0 R');
        if ($this->ZoomMode == 'fullpage') {
            $this->_put('/OpenAction [3 0 R /Fit]');
        } elseif ($this->ZoomMode == 'fullwidth') {
            $this->_put('/OpenAction [3 0 R /FitH null]');
        } elseif ($this->ZoomMode == 'real') {
            $this->_put('/OpenAction [3 0 R /Fit [0 0 1]]');
        } elseif (!is_string($this->ZoomMode)) {
            $this->_put('/OpenAction [3 0 R /XYZ null null ' . sprintf('%.2F', $this->ZoomMode / 100) . ']');
        }
        if ($this->LayoutMode == 'single') {
            $this->_put('/PageLayout /SinglePage');
        } elseif ($this->LayoutMode == 'continuous') {
            $this->_put('/PageLayout /OneColumn');
        } elseif ($this->LayoutMode == 'two') {
            $this->_put('/PageLayout /TwoColumnLeft');
        }
        $this->_put('>>');
        $this->_put('endobj');
    }

    protected function _enddoc() {
        $this->state = 1;
        $nb = $this->page;
        if (!empty($this->AliasNbPages)) {
            for ($n = 1; $n <= $nb; $n++) {
                $this->pages[$n] = str_replace($this->AliasNbPages, $nb, $this->pages[$n]);
            }
        }
        
        $this->_putheader();
        $this->_putpages();
        $this->_putresources();
        
        // Info object
        $this->_newobj();
        $infoObj = $this->n;
        $this->_put('<<');
        $this->_putinfo();
        $this->_put('>>');
        $this->_put('endobj');
        
        // Catalog object
        $this->_putcatalog();
        $catalogObj = $this->n;
        
        // XREF table
        $xrefOffset = strlen($this->buffer);
        $this->_put('xref');
        $this->_put('0 ' . ($this->n + 1));
        $this->_put('0000000000 65535 f ');
        for ($i = 1; $i <= $this->n; $i++) {
            $this->_put(sprintf('%010d 00000 n ', $this->offsets[$i]));
        }
        
        // Trailer
        $this->_put('trailer');
        $this->_put('<<');
        $this->_put('/Size ' . ($this->n + 1));
        $this->_put('/Root ' . $catalogObj . ' 0 R');
        $this->_put('/Info ' . $infoObj . ' 0 R');
        $this->_put('>>');
        $this->_put('startxref');
        $this->_put($xrefOffset);
        $this->_put('%%EOF');
        $this->state = 3;
    }

    /**
     * Resolves the verified Lenstax company logo.
     * Prioritizes app-assets/images/ico/favicon.ico, converting it to PNG if needed.
     */
    public static function resolveLogoImage($baseDir) {
        $icoPath = $baseDir . '/app-assets/images/ico/favicon.ico';
        $pngFromIco = $baseDir . '/app-assets/images/ico/favicon.png';
        
        // 1. If favicon.ico exists, ensure PNG version is available
        if (file_exists($icoPath)) {
            if (!file_exists($pngFromIco) || filemtime($pngFromIco) < filemtime($icoPath)) {
                self::convertIcoToPngFile($icoPath, $pngFromIco);
            }
            if (file_exists($pngFromIco) && filesize($pngFromIco) > 50) {
                return $pngFromIco;
            }
        }

        // 2. Fallbacks in app-assets/images/ico/ and uploads
        $candidates = [
            $pngFromIco,
            $baseDir . '/app-assets/images/ico/Invoice-Logo.png',
            $baseDir . '/app-assets/images/ico/logo.png',
            $baseDir . '/uploads/mini-logo.png',
            $baseDir . '/app-assets/images/logo/logo.png'
        ];

        foreach ($candidates as $cand) {
            if (file_exists($cand) && is_readable($cand) && filesize($cand) > 50) {
                return $cand;
            }
        }
        return null;
    }

    /**
     * Convert an ICO file into a clean 32-bit PNG with transparency for PDF embedding.
     */
    public static function convertIcoToPngFile($icoPath, $targetPngPath) {
        $content = @file_get_contents($icoPath);
        if (!$content || strlen($content) < 22) return false;

        // Check if ICO already contains an embedded PNG
        $pngPos = strpos($content, "\x89PNG\r\n\x1a\n");
        if ($pngPos !== false) {
            return @file_put_contents($targetPngPath, substr($content, $pngPos)) !== false;
        }

        if (!function_exists('imagecreatetruecolor') || !function_exists('imagepng')) {
            return false;
        }

        $header = @unpack('vreserved/vtype/vcount', substr($content, 0, 6));
        if (!$header || ($header['type'] ?? 0) != 1 || ($header['count'] ?? 0) < 1) return false;

        $entry = @unpack('Cwidth/Cheight/CcolorCount/Creserved/vplanes/vbpp/Vsize/Voffset', substr($content, 6, 16));
        if (!$entry) return false;

        $width = $entry['width'] == 0 ? 256 : $entry['width'];
        $height = $entry['height'] == 0 ? 256 : $entry['height'];
        $offset = $entry['offset'];

        $bih = @unpack('Vsize/Vwidth/Vheight/vplanes/vbitCount', substr($content, $offset, 16));
        $actualBpp = $bih['bitCount'] ?? $entry['bpp'];
        $dibHeight = ($bih['height'] ?? 0) / 2;
        $actualHeight = $dibHeight > 0 ? (int)$dibHeight : $height;

        $img = @imagecreatetruecolor($width, $actualHeight);
        if (!$img) return false;

        imagealphablending($img, false);
        imagesavealpha($img, true);

        $pixelOffset = $offset + 40;
        if ($actualBpp == 32 && strlen($content) >= $pixelOffset + ($width * $actualHeight * 4)) {
            for ($y = $actualHeight - 1; $y >= 0; $y--) {
                for ($x = 0; $x < $width; $x++) {
                    $b = ord($content[$pixelOffset++]);
                    $g = ord($content[$pixelOffset++]);
                    $r = ord($content[$pixelOffset++]);
                    $a = ord($content[$pixelOffset++]);
                    $gdAlpha = max(0, min(127, (int)(127 - ($a * 127 / 255))));
                    $color = imagecolorallocatealpha($img, $r, $g, $b, $gdAlpha);
                    imagesetpixel($img, $x, $y, $color);
                }
            }
        } else {
            imagedestroy($img);
            return false;
        }

        ob_start();
        imagepng($img);
        $pngBytes = ob_get_clean();
        imagedestroy($img);

        return @file_put_contents($targetPngPath, $pngBytes) !== false;
    }
}

/**
 * Notice & Ledger Combined Document Builder
 */
class RecoveryPdfBuilder {

    /**
     * Core renderer: builds a complete vector PDF document from data structures.
     */
    public static function buildDocument($companySettings, $notice, $ledgerSnapshot, $isDraft = false) {
        $clientName = trim($notice['organization_name'] ?? '');
        $spocName = trim(($notice['first_name'] ?? '') . ' ' . ($notice['middle_name'] ?? '') . ' ' . ($notice['last_name'] ?? ''));
        $clientAddress = !empty($notice['organization_address']) ? $notice['organization_address'] : 
            (!empty($notice['cust_addr']) ? $notice['cust_addr'] : 'Registered Address on File');
        $clientMobile = !empty($notice['cust_mobile']) ? $notice['cust_mobile'] : (!empty($notice['mobile']) ? $notice['mobile'] : '');
        $clientEmail = !empty($notice['cust_email']) ? $notice['cust_email'] : (!empty($notice['email']) ? $notice['email'] : '');

        $amount = (float)($notice['total_demand_amount'] ?? 0);
        $amountWords = numberToWordsIndian($amount);

        $graceDays = (int)($companySettings['default_payment_grace_days'] ?? 15);
        $deadline = calculateNoticeDeadline($notice['notice_date'] ?? date('Y-m-d'), $graceDays, $notice['delivery_date'] ?? null);

        // Initialize PDF
        $pdf = new RecoveryNoticePdf('P', 'mm', 'A4');
        $pdf->companyDetails = $companySettings;
        $pdf->noticeData = $notice;
        $pdf->isDraft = $isDraft;
        $pdf->snapshotHash = $notice['snapshot_hash'] ?? '';
        $pdf->AliasNbPages();
        $pdf->SetMargins(14, 12, 14);
        $pdf->SetAutoPageBreak(false); // Manual precise page breaks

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
        $pdf->Cell(88, 5, 'DATE OF ISSUE: ' . $deadline['notice_date_formatted'], 0, 1, 'R');

        $pdf->SetFont('Arial', '', 8);
        $pdf->SetTextColor(71, 85, 105);
        $pdf->SetX(18);
        $pdf->Cell(90, 4, 'CLIENT ID: LENS' . $notice['organization_id'], 0, 0, 'L');
        $pdf->Cell(88, 4, $deadline['header_label'], 0, 1, 'R');
        $pdf->Ln(6);

        // Recipient Address
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetTextColor(30, 41, 59);
        $pdf->Cell(182, 4.5, 'TO,', 0, 1, 'L');
        $pdf->SetFont('Arial', 'B', 9.5);
        $pdf->Cell(182, 5, $clientName, 0, 1, 'L');

        $pdf->SetFont('Arial', '', 8.5);
        $pdf->SetTextColor(51, 65, 85);
        if (!empty($spocName) && $spocName !== $clientName) {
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

        $cutoffFormatted = !empty($notice['ledger_cutoff_date']) ? date('d-m-Y', strtotime($notice['ledger_cutoff_date'])) : date('d-m-Y');
        $p1 = "As per the verified books of accounts and ledger maintained by " . $companySettings['company_name'] . 
              ", an aggregate amount of Rs. " . number_format($amount, 2) . " (" . $amountWords . ") remains unpaid, overdue, and outstanding against your account (Client ID: LENS" . 
              $notice['organization_id'] . ") as of the verified ledger cutoff date " . $cutoffFormatted . ".";
        $pdf->MultiCell(182, 4.2, $p1, 0, 'J');
        $pdf->Ln(2);

        $p2 = "The outstanding balance relates to professional services rendered, statutory government filing fees paid on your behalf, and financial transactions recorded during your business association with our company.";
        $pdf->MultiCell(182, 4.2, $p2, 0, 'J');
        $pdf->Ln(2);

        $p3 = "You are hereby formally called upon to settle and clear the outstanding sum of Rs. " . number_format($amount, 2) . 
              " " . $deadline['body_text'];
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
        $pdf->Cell(85, 4.2, 'Account Name: ' . ($companySettings['company_name'] ?? 'LENSTAX SOLUTIONS PRIVATE LIMITED'), 0, 0, 'L');
        $pdf->Cell(85, 4.2, 'Bank Name: ' . ($companySettings['bank_name'] ?? 'ICICI BANK'), 0, 1, 'L');
        $pdf->SetX(18);
        $pdf->Cell(85, 4.2, 'Account Number: ' . ($companySettings['bank_account_number'] ?? '026405003251'), 0, 0, 'L');
        $pdf->Cell(85, 4.2, 'Branch: ' . ($companySettings['bank_branch'] ?? 'BURDWAN BRANCH'), 0, 1, 'L');
        $pdf->SetX(18);
        $pdf->Cell(85, 4.2, 'IFSC Code: ' . ($companySettings['bank_ifsc_code'] ?? 'ICIC0000264'), 0, 0, 'L');
        $pdf->Cell(85, 4.2, 'UPI ID: ' . ('N/A'), 0, 1, 'L');
        $pdf->SetX(18);
        $pdf->Cell(170, 4.2, 'Payment Proof Submission: Email deposit receipt/UTR to ' . ($companySettings['company_email'] ?? 'accounts@lenstax.com'), 0, 1, 'L');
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
        // $pdf->Cell(182, 4, 'Enclosure: Annexed Client Verified Ledger Statement (Pages 2 onward)', 0, 1, 'L');

        // ==========================================
        // PAGE 2 ONWARD: CLIENT LEDGER STATEMENT
        // ==========================================
        $pdf->isLedgerSection = false; // Do not auto-print table header in Header() on page 2 yet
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
        $pdf->PrintLedgerRow('-', 'OPENING', 'Balance', 'Opening Verified Ledger Balance', number_format($openingBal, 2), '0.00', number_format($openingBal, 2), false);

        // Turn on auto-header for continuation pages (Page 3 onward)
        $pdf->isLedgerSection = true;

        // Print Transaction Rows
        $transactions = $ledgerSnapshot['transactions'] ?? [];

        foreach ($transactions as $idx => $tx) {
            $txDate = !empty($tx['transaction_date']) ? date('d-m-Y', strtotime($tx['transaction_date'])) : '-';
            $refId = (string)($tx['transaction_id'] ?? '-');
            $txType = (string)($tx['transaction_type'] ?? '-');
            
            // Clean particulars string without truncation
            $part = strip_tags(str_replace(['<br>', '<br/>', '<br />', "\r\n", "\r"], ["\n", "\n", "\n", "\n", "\n"], $tx['particular_details'] ?? ''));
            $part = trim(preg_replace('/[ \t]+/', ' ', $part));
            if (empty($part)) {
                $part = 'Transaction Record #' . ($tx['id'] ?? ($idx + 1));
            }

            $debitStr = ((float)$tx['debit_amount'] > 0) ? number_format((float)$tx['debit_amount'], 2) : '-';
            $creditStr = ((float)$tx['credit_amount'] > 0) ? number_format((float)$tx['credit_amount'], 2) : '-';
            $runBalStr = number_format((float)$tx['running_balance'], 2);

            $fill = ($idx % 2 == 1);
            $pdf->PrintLedgerRow($txDate, $refId, $txType, $part, $debitStr, $creditStr, $runBalStr, $fill);
        }

        // Ledger Final Total Row
        if ($pdf->GetY() + 8 > 275) {
            $pdf->AddPage();
        }
        $pdf->SetFont('Arial', 'B', 7.5);
        $pdf->SetFillColor(241, 245, 249);
        $pdf->SetDrawColor(203, 213, 225);
        $pdf->Cell(118, 6, 'Total Outstanding Balance Due as on ' . $cutoffFormatted, 1, 0, 'R', true);
        $pdf->Cell(20, 6, number_format($totalDebit + $openingBal, 2), 1, 0, 'R', true);
        $pdf->Cell(20, 6, number_format($totalCredit, 2), 1, 0, 'R', true);
        $pdf->SetTextColor(185, 28, 28);
        $pdf->Cell(24, 6, number_format($closingBal, 2), 1, 1, 'R', true);
        $pdf->SetTextColor(15, 23, 42);

        // Security & Snapshot Hash Seal Box
        $pdf->Ln(4);
        $pdf->SetFont('Arial', '', 6.5);
        $pdf->SetTextColor(100, 116, 139);
        $pdf->MultiCell(182, 3.5, "This document is electronically generated by Lenstax CRM from immutable ledger snapshot ID #" . 
            ($notice['snapshot_id'] ?? 'N/A') . ". Full SHA-256 verification hash: " . ($notice['snapshot_hash'] ?? 'N/A') . 
            ". The records contained herein are an accurate reflection of the client account ledgers at the cutoff date.", 0, 'L');

        return $pdf;
    }

    /**
     * Generate combined PDF for an existing notice ID (saves to disk cache & updates DB)
     */
    public static function generateCombinedPdf($conn, $noticeId, $outputPath = '', $isDraft = null) {
        $noticeId = (int)$noticeId;

        // 1. Fetch Notice Record
        $q = mysqli_query($conn, "SELECT n.*, o.organization_name, o.organization_address, o.organization_pan, o.organization_gst,
                                         c.first_name, c.middle_name, c.last_name, c.email as cust_email, c.mobile as cust_mobile,
                                         c.address as cust_addr,
                                         ls.ledger_data_json, ls.snapshot_hash
                                  FROM recovery_notices n
                                  JOIN organization_master o ON n.organization_id = o.organization_id
                                  LEFT JOIN customer_master c ON o.customer_id = c.customer_id
                                  LEFT JOIN recovery_ledger_snapshots ls ON n.snapshot_id = ls.snapshot_id
                                  WHERE n.notice_id = '{$noticeId}' LIMIT 1");

        if (!$q || mysqli_num_rows($q) == 0) {
            $err = $conn ? mysqli_error($conn) : 'No connection';
            return ['status' => false, 'message' => 'Notice record not found or query error: ' . $err];
        }

        $notice = mysqli_fetch_assoc($q);
        $companySettings = getRecoverySettings($conn);
        $ledgerSnapshot = !empty($notice['ledger_data_json']) ? json_decode($notice['ledger_data_json'], true) : [];
        if (!is_array($ledgerSnapshot) || empty($ledgerSnapshot['transactions'])) {
            $cutoff = !empty($notice['ledger_cutoff_date']) ? $notice['ledger_cutoff_date'] : date('Y-m-d');
            $calc = calculateClientLedger($conn, $notice['organization_id'], $cutoff);
            if (!empty($calc['status'])) {
                $ledgerSnapshot = $calc;
            }
        }

        // Determine draft status if not explicitly passed
        if ($isDraft === null) {
            $nStatus = strtoupper((string)($notice['notice_status'] ?? 'DRAFT'));
            $isDraft = in_array($nStatus, ['DRAFT', 'PENDING_APPROVAL']);
        }

        $pdf = self::buildDocument($companySettings, $notice, $ledgerSnapshot, $isDraft);
        $pdfContent = $pdf->Output('S');

        // Save to cache directory if accessible
        if (empty($outputPath)) {
            $baseDir = dirname(__DIR__);
            $uploadsDir = $baseDir . '/uploads';
            if (!is_dir($uploadsDir)) {
                @mkdir($uploadsDir, 0777, true);
                @chmod($uploadsDir, 0777);
            }
            $storageDir = $uploadsDir . '/recovery_notices';
            if (!is_dir($storageDir)) {
                @mkdir($storageDir, 0777, true);
                @chmod($storageDir, 0777);
            }
            $cleanNoticeNum = preg_replace('/[^A-Za-z0-9_-]/', '_', (string)($notice['notice_number'] ?? ('NOTICE_' . $noticeId)));
            $outputPath = $storageDir . '/DEMAND_NOTICE_' . ($notice['organization_id'] ?? 'ORG') . '_' . $cleanNoticeNum . '.pdf';
        }

        $savedBytes = @file_put_contents($outputPath, $pdfContent);
        if ($savedBytes === false || !file_exists($outputPath)) {
            error_log("Lenstax PDF Storage Warning: Could not write PDF file to {$outputPath}. Please ensure uploads/recovery_notices has write permissions (chmod 0777 or 0775).");
        }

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
            'pdf_content' => $pdfContent,
            'file_path' => $outputPath,
            'relative_path' => $relPath,
            'file_name' => $fileName
        ];
    }

    /**
     * Generate Live In-Memory Draft Preview PDF Stream (No Notice Record Required)
     */
    public static function generateLiveDraftPdfStream($conn, $orgId) {
        $orgId = (int)$orgId;

        $orgQ = mysqli_query($conn, "SELECT o.*, c.first_name, c.middle_name, c.last_name, c.email as cust_email, c.mobile as cust_mobile, c.address as cust_addr
                                     FROM organization_master o
                                     LEFT JOIN customer_master c ON o.customer_id = c.customer_id
                                     WHERE o.organization_id = '{$orgId}' LIMIT 1");
        if (!$orgQ || mysqli_num_rows($orgQ) == 0) {
            return false;
        }
        $org = mysqli_fetch_assoc($orgQ);

        $ledger = calculateClientLedger($conn, $orgId);
        $closingDue = (float)($ledger['closing_balance'] ?? 0);
        $companySettings = getRecoverySettings($conn);

        $clientName = trim($org['organization_name'] ?? '');

        $notice = [
            'notice_number' => 'DEMAND/PREVIEW/LENS' . $orgId,
            'organization_id' => $orgId,
            'organization_name' => $clientName,
            'organization_address' => $org['organization_address'] ?? '',
            'first_name' => $org['first_name'] ?? '',
            'middle_name' => $org['middle_name'] ?? '',
            'last_name' => $org['last_name'] ?? '',
            'cust_email' => $org['cust_email'] ?? '',
            'cust_mobile' => $org['cust_mobile'] ?? '',
            'cust_addr' => $org['cust_addr'] ?? '',
            'notice_date' => date('Y-m-d'),
            'ledger_cutoff_date' => date('Y-m-d'),
            'payment_due_date' => date('Y-m-d', strtotime('+15 days')),
            'total_demand_amount' => $closingDue,
            'snapshot_id' => 'PREVIEW',
            'snapshot_hash' => 'LIVE-LEDGER-PREVIEW'
        ];

        $pdf = self::buildDocument($companySettings, $notice, $ledger, true);
        return $pdf->Output('S');
    }
}
