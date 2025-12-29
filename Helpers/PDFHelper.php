<?php
namespace App\Helpers;

use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

class PDFHelper
{
    /**
     * Configuration de mPDF
     */
    private static function getMpdfConfig(): array
    {
        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];
        
        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];
        
        return [
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font_size' => 10,
            'default_font' => 'dejavusans',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 20,
            'margin_bottom' => 20,
            'margin_header' => 10,
            'margin_footer' => 10,
            'orientation' => 'P',
            'fontDir' => array_merge($fontDirs, [
                __DIR__ . '/../../assets/fonts/'
            ]),
            'fontdata' => $fontData + [
                'dejavusans' => [
                    'R' => 'DejaVuSans.ttf',
                    'B' => 'DejaVuSans-Bold.ttf',
                    'I' => 'DejaVuSans-Oblique.ttf',
                    'BI' => 'DejaVuSans-BoldOblique.ttf'
                ],
                'arial' => [
                    'R' => 'arial.ttf',
                    'B' => 'arialbd.ttf',
                    'I' => 'ariali.ttf',
                    'BI' => 'arialbi.ttf'
                ]
            ],
            'tempDir' => sys_get_temp_dir(),
            'debug' => false
        ];
    }
    
    /**
     * Générer une facture PDF
     */
    public static function generateInvoicePDF(array $invoice, array $client, array $company): string
    {
        $mpdf = new Mpdf(self::getMpdfConfig());
        
        // Configuration des métadonnées
        $mpdf->SetTitle('Facture ' . $invoice['invoice_number']);
        $mpdf->SetAuthor($company['company_name'] ?? 'InvoicePro');
        $mpdf->SetCreator('InvoicePro');
        $mpdf->SetSubject('Facture ' . $invoice['invoice_number']);
        
        // Styles CSS
        $styles = self::getInvoiceStyles();
        $mpdf->WriteHTML($styles, \Mpdf\HTMLParserMode::HEADER_CSS);
        
        // Contenu HTML
        $html = self::generateInvoiceHTML($invoice, $client, $company);
        $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
        
        // Pied de page
        $footer = self::generateInvoiceFooter($invoice, $company);
        $mpdf->SetFooter($footer);
        
        // Générer le PDF
        return $mpdf->Output('', 'S'); // Retourner en tant que string
    }
    
    /**
     * Styles CSS pour la facture
     */
    private static function getInvoiceStyles(): string
    {
        return '
        <style>
            @page {
                margin-top: 2.5cm;
                margin-bottom: 2.5cm;
                margin-header: 0.5cm;
                margin-footer: 1cm;
            }
            
            body {
                font-family: DejaVu Sans, Arial, sans-serif;
                font-size: 11pt;
                line-height: 1.4;
                color: #333;
            }
            
            .invoice-container {
                max-width: 800px;
                margin: 0 auto;
                padding: 20px;
            }
            
            .invoice-header {
                border-bottom: 3px solid #4361ee;
                padding-bottom: 20px;
                margin-bottom: 30px;
            }
            
            .company-info {
                float: left;
                width: 60%;
            }
            
            .invoice-details {
                float: right;
                width: 35%;
                background: #f8f9fa;
                padding: 15px;
                border-radius: 8px;
            }
            
            .client-info {
                clear: both;
                margin: 30px 0;
                padding: 20px;
                background: #f8f9fa;
                border-radius: 8px;
            }
            
            .invoice-title {
                color: #4361ee;
                font-size: 28px;
                font-weight: bold;
                margin: 0 0 10px 0;
            }
            
            .invoice-number {
                font-size: 18px;
                font-weight: bold;
                color: #333;
            }
            
            .section-title {
                color: #4361ee;
                font-size: 16px;
                font-weight: bold;
                margin: 25px 0 10px 0;
                padding-bottom: 5px;
                border-bottom: 2px solid #f0f0f0;
            }
            
            .items-table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
            }
            
            .items-table th {
                background: #4361ee;
                color: white;
                text-align: left;
                padding: 12px 10px;
                font-weight: bold;
            }
            
            .items-table td {
                padding: 10px;
                border-bottom: 1px solid #ddd;
            }
            
            .items-table tr:nth-child(even) {
                background: #f9f9f9;
            }
            
            .totals-table {
                width: 50%;
                float: right;
                margin: 20px 0;
                border-collapse: collapse;
            }
            
            .totals-table td {
                padding: 8px 10px;
                border-bottom: 1px solid #ddd;
            }
            
            .totals-table .label {
                font-weight: bold;
                text-align: right;
                width: 60%;
            }
            
            .totals-table .amount {
                text-align: right;
                font-weight: bold;
            }
            
            .total-row {
                font-size: 16px;
                font-weight: bold;
                background: #f8f9fa;
                border-top: 2px solid #4361ee;
            }
            
            .payment-info {
                clear: both;
                margin: 30px 0;
                padding: 20px;
                background: #f0f8ff;
                border-radius: 8px;
                border-left: 4px solid #4361ee;
            }
            
            .terms-conditions {
                margin: 30px 0;
                padding: 20px;
                background: #f8f9fa;
                border-radius: 8px;
            }
            
            .footer {
                text-align: center;
                font-size: 10px;
                color: #666;
                margin-top: 50px;
                padding-top: 20px;
                border-top: 1px solid #ddd;
            }
            
            .qr-code {
                float: right;
                margin: 20px;
                text-align: center;
            }
            
            .qr-code img {
                width: 100px;
                height: 100px;
            }
            
            .watermark {
                position: fixed;
                bottom: 50%;
                right: 50%;
                transform: translate(50%, 50%) rotate(-45deg);
                font-size: 60px;
                color: rgba(0,0,0,0.1);
                z-index: -1;
            }
            
            .clearfix::after {
                content: "";
                clear: both;
                display: table;
            }
            
            .text-right {
                text-align: right;
            }
            
            .text-center {
                text-align: center;
            }
            
            .text-bold {
                font-weight: bold;
            }
            
            .text-primary {
                color: #4361ee;
            }
            
            .page-break {
                page-break-before: always;
            }
            
            .no-print {
                display: none;
            }
        </style>
        ';
    }
    
    /**
     * Générer le HTML de la facture
     */
    private static function generateInvoiceHTML(array $invoice, array $client, array $company): string
    {
        $issueDate = date('d/m/Y', strtotime($invoice['issue_date']));
        $dueDate = $invoice['due_date'] ? date('d/m/Y', strtotime($invoice['due_date'])) : '';
        
        // Formater les montants
        $currencyHelper = new CurrencyHelper();
        $subtotalFormatted = $currencyHelper->format($invoice['subtotal'], $invoice['currency']);
        $taxFormatted = $currencyHelper->format($invoice['tax_amount'], $invoice['currency']);
        $discountFormatted = $currencyHelper->format($invoice['discount_amount'], $invoice['currency']);
        $totalFormatted = $currencyHelper->format($invoice['total'], $invoice['currency']);
        $amountPaidFormatted = $currencyHelper->format($invoice['amount_paid'], $invoice['currency']);
        $balanceDueFormatted = $currencyHelper->format($invoice['balance_due'], $invoice['currency']);
        
        // Générer le QR Code (base64)
        $qrCodeData = InvoiceHelper::generateQRCodeData($invoice, $client);
        $qrCodeBase64 = self::generateQRCodeBase64($qrCodeData['data']);
        
        $html = '
        <div class="invoice-container">
            <div class="invoice-header clearfix">
                <div class="company-info">
                    <h1 class="invoice-title">FACTURE</h1>';
        
        if (!empty($company['logo'])) {
            $html .= '<img src="' . $company['logo'] . '" alt="' . $company['company_name'] . '" style="max-width: 200px; margin-bottom: 15px;">';
        }
        
        $html .= '
                    <h2 class="text-primary">' . htmlspecialchars($company['company_name'] ?? '') . '</h2>
                    <p>' . nl2br(htmlspecialchars($company['address'] ?? '')) . '</p>
                    <p>' . htmlspecialchars($company['city'] ?? '') . ' - ' . htmlspecialchars($company['country'] ?? '') . '</p>
                    <p><strong>Tél:</strong> ' . htmlspecialchars($company['phone'] ?? '') . '</p>
                    <p><strong>Email:</strong> ' . htmlspecialchars($company['email'] ?? '') . '</p>';
        
        if (!empty($company['tax_id'])) {
            $html .= '<p><strong>N° Fiscal:</strong> ' . htmlspecialchars($company['tax_id']) . '</p>';
        }
        
        if (!empty($company['registration_number'])) {
            $html .= '<p><strong>RCCM:</strong> ' . htmlspecialchars($company['registration_number']) . '</p>';
        }
        
        $html .= '
                </div>
                
                <div class="invoice-details">
                    <div class="qr-code">
                        <img src="' . $qrCodeBase64 . '" alt="QR Code">
                        <br><small>Scan pour vérifier</small>
                    </div>
                    
                    <h3 class="invoice-number">' . htmlspecialchars($invoice['invoice_number']) . '</h3>
                    
                    <table style="width: 100%; margin-top: 15px;">
                        <tr>
                            <td><strong>Date d\'émission:</strong></td>
                            <td>' . $issueDate . '</td>
                        </tr>';
        
        if ($dueDate) {
            $html .= '
                        <tr>
                            <td><strong>Date d\'échéance:</strong></td>
                            <td>' . $dueDate . '</td>
                        </tr>';
        }
        
        $html .= '
                        <tr>
                            <td><strong>Référence:</strong></td>
                            <td>' . htmlspecialchars($invoice['reference'] ?? '') . '</td>
                        </tr>
                        <tr>
                            <td><strong>Statut:</strong></td>
                            <td>' . InvoiceHelper::getStatusBadge($invoice['status']) . '</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <div class="client-info clearfix">
                <h3 class="section-title">FACTURÉ À</h3>
                <div style="float: left; width: 60%;">
                    <h4>' . htmlspecialchars($client['name']) . '</h4>
                    <p>' . nl2br(htmlspecialchars($client['address'] ?? '')) . '</p>
                    <p>' . htmlspecialchars($client['city'] ?? '') . ' - ' . htmlspecialchars($client['country'] ?? '') . '</p>
                    <p><strong>Tél:</strong> ' . htmlspecialchars($client['phone'] ?? '') . '</p>
                    <p><strong>Email:</strong> ' . htmlspecialchars($client['email'] ?? '') . '</p>';
        
        if (!empty($client['tax_id'])) {
            $html .= '<p><strong>N° Fiscal:</strong> ' . htmlspecialchars($client['tax_id']) . '</p>';
        }
        
        $html .= '
                </div>
                
                <div style="float: right; width: 35%;">
                    <h4>Informations de paiement</h4>';
        
        if (!empty($company['bank_name'])) {
            $html .= '<p><strong>Banque:</strong> ' . htmlspecialchars($company['bank_name']) . '</p>';
        }
        
        if (!empty($company['bank_account'])) {
            $html .= '<p><strong>Compte:</strong> ' . htmlspecialchars($company['bank_account']) . '</p>';
        }
        
        $html .= '
                    <p><strong>Mode de paiement:</strong> Virement bancaire</p>
                    <p><strong>Devise:</strong> ' . htmlspecialchars($invoice['currency']) . '</p>
                </div>
            </div>
            
            <div class="clearfix">
                <h3 class="section-title">DÉTAIL DE LA FACTURE</h3>
                
                <table class="items-table">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="45%">Description</th>
                            <th width="10%" class="text-right">Qté</th>
                            <th width="15%" class="text-right">Prix unitaire</th>
                            <th width="10%" class="text-right">TVA</th>
                            <th width="15%" class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>';
        
        // Items de la facture
        $items = $invoice['items'] ?? [];
        $counter = 1;
        
        foreach ($items as $item) {
            $itemTotal = $currencyHelper->format($item['total'], $invoice['currency']);
            $unitPrice = $currencyHelper->format($item['unit_price'], $invoice['currency']);
            
            $html .= '
                        <tr>
                            <td>' . $counter++ . '</td>
                            <td>' . nl2br(htmlspecialchars($item['description'])) . '</td>
                            <td class="text-right">' . htmlspecialchars($item['quantity']) . '</td>
                            <td class="text-right">' . $unitPrice . '</td>
                            <td class="text-right">' . htmlspecialchars($item['tax_rate']) . '%</td>
                            <td class="text-right text-bold">' . $itemTotal . '</td>
                        </tr>';
        }
        
        $html .= '
                    </tbody>
                </table>
            </div>
            
            <div class="clearfix">
                <table class="totals-table">
                    <tr>
                        <td class="label">Sous-total:</td>
                        <td class="amount">' . $subtotalFormatted . '</td>
                    </tr>';
        
        if ($invoice['discount_amount'] > 0) {
            $html .= '
                    <tr>
                        <td class="label">Remise:</td>
                        <td class="amount">-' . $discountFormatted . '</td>
                    </tr>';
        }
        
        if ($invoice['tax_amount'] > 0) {
            $html .= '
                    <tr>
                        <td class="label">TVA/Taxes:</td>
                        <td class="amount">' . $taxFormatted . '</td>
                    </tr>';
        }
        
        $html .= '
                    <tr class="total-row">
                        <td class="label">TOTAL:</td>
                        <td class="amount text-primary">' . $totalFormatted . '</td>
                    </tr>';
        
        if ($invoice['amount_paid'] > 0) {
            $html .= '
                    <tr>
                        <td class="label">Montant payé:</td>
                        <td class="amount">-' . $amountPaidFormatted . '</td>
                    </tr>
                    <tr class="total-row">
                        <td class="label">SOLDE DÛ:</td>
                        <td class="amount text-primary">' . $balanceDueFormatted . '</td>
                    </tr>';
        }
        
        $html .= '
                </table>
            </div>';
        
        // Montant en toutes lettres
        $amountInWords = CurrencyHelper::amountToWords($invoice['total'], $invoice['currency']);
        $html .= '
            <div class="payment-info">
                <p><strong>Arrêtée la présente facture à la somme de:</strong></p>
                <p class="text-bold text-primary">' . ucfirst($amountInWords) . '</p>
                <p><strong>Mode de règlement:</strong> Virement bancaire sous ' . $invoice['payment_terms'] ?? 30 . ' jours</p>';
        
        if ($invoice['due_date']) {
            $html .= '<p><strong>Date limite de paiement:</strong> ' . $dueDate . '</p>';
        }
        
        $html .= '
            </div>';
        
        // Notes et conditions
        if (!empty($invoice['notes']) || !empty($invoice['terms'])) {
            $html .= '
            <div class="terms-conditions">
                <h3 class="section-title">NOTES ET CONDITIONS</h3>';
            
            if (!empty($invoice['notes'])) {
                $html .= '
                <p><strong>Notes:</strong><br>' . nl2br(htmlspecialchars($invoice['notes'])) . '</p>';
            }
            
            if (!empty($invoice['terms'])) {
                $html .= '
                <p><strong>Conditions générales:</strong><br>' . nl2br(htmlspecialchars($invoice['terms'])) . '</p>';
            }
            
            $html .= '
            </div>';
        }
        
        // Signature
        $html .= '
            <div style="margin-top: 50px; padding-top: 30px; border-top: 1px solid #ddd;">
                <div style="float: left; width: 45%; text-align: center;">
                    <p>_________________________</p>
                    <p><strong>Signature du client</strong></p>
                </div>
                <div style="float: right; width: 45%; text-align: center;">
                    <p>_________________________</p>
                    <p><strong>Signature et cachet</strong></p>
                    <p>' . htmlspecialchars($company['company_name'] ?? '') . '</p>
                </div>
            </div>
            
            <div class="clearfix"></div>
            
            <div class="footer">
                <p>' . htmlspecialchars($company['company_name'] ?? 'InvoicePro') . ' - ' . htmlspecialchars($company['address'] ?? '') . ' - ' . htmlspecialchars($company['phone'] ?? '') . '</p>
                <p>Facture générée le ' . date('d/m/Y à H:i') . ' via InvoicePro</p>
                <p>Ce document est une facture officielle. Merci de votre confiance.</p>
            </div>
        </div>
        
        <!-- Filigrane pour les brouillons -->
        ' . ($invoice['status'] === 'draft' ? '<div class="watermark">BROUILLON</div>' : '');
        
        return $html;
    }
    
    /**
     * Générer le pied de page du PDF
     */
    private static function generateInvoiceFooter(array $invoice, array $company): string
    {
        $pageCount = '{PAGENO}';
        
        return '
        <div style="text-align: center; font-size: 9pt; color: #666;">
            <table width="100%" style="border-top: 1px solid #ddd; padding-top: 5px;">
                <tr>
                    <td width="33%" style="text-align: left;">
                        ' . htmlspecialchars($company['company_name'] ?? 'InvoicePro') . '
                    </td>
                    <td width="34%" style="text-align: center;">
                        Page ' . $pageCount . '
                    </td>
                    <td width="33%" style="text-align: right;">
                        Facture ' . htmlspecialchars($invoice['invoice_number']) . '
                    </td>
                </tr>
            </table>
        </div>';
    }
    
    /**
     * Générer un QR Code en base64
     */
    private static function generateQRCodeBase64(string $data): string
    {
        // Utiliser une bibliothèque QR Code si disponible, sinon retourner un placeholder
        if (class_exists('Endroid\QrCode\QrCode')) {
            try {
                $qrCode = new \Endroid\QrCode\QrCode($data);
                $qrCode->setSize(100);
                $qrCode->setMargin(5);
                
                return 'data:image/png;base64,' . base64_encode($qrCode->writeString());
            } catch (\Exception $e) {
                // Fallback si la génération échoue
            }
        }
        
        // Fallback: utiliser un service en ligne ou générer un placeholder
        $encodedData = urlencode($data);
        return 'https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=' . $encodedData;
    }
    
    /**
     * Générer un reçu de paiement PDF
     */
    public static function generateReceiptPDF(array $payment, array $invoice, array $client, array $company): string
    {
        $mpdf = new Mpdf(self::getMpdfConfig());
        
        // Configuration
        $mpdf->SetTitle('Reçu ' . $payment['payment_number']);
        $mpdf->SetAuthor($company['company_name'] ?? 'InvoicePro');
        
        // Styles
        $styles = '
        <style>
            body { font-family: DejaVu Sans, Arial; font-size: 12pt; }
            .receipt-container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { text-align: center; margin-bottom: 30px; }
            .title { color: #28a745; font-size: 24px; font-weight: bold; }
            .details { margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 8px; }
            .amount { font-size: 28px; color: #28a745; font-weight: bold; text-align: center; margin: 20px 0; }
            .thank-you { text-align: center; font-style: italic; margin-top: 30px; }
        </style>
        ';
        
        $mpdf->WriteHTML($styles, \Mpdf\HTMLParserMode::HEADER_CSS);
        
        // Contenu
        $paymentDate = date('d/m/Y à H:i', strtotime($payment['created_at']));
        $amountFormatted = CurrencyHelper::format($payment['amount'], $payment['currency']);
        
        $html = '
        <div class="receipt-container">
            <div class="header">
                <h1 class="title">REÇU DE PAIEMENT</h1>
                <p><strong>N°:</strong> ' . htmlspecialchars($payment['payment_number']) . '</p>
            </div>
            
            <div class="details">
                <p><strong>Date:</strong> ' . $paymentDate . '</p>
                <p><strong>Facture:</strong> ' . htmlspecialchars($invoice['invoice_number']) . '</p>
                <p><strong>Client:</strong> ' . htmlspecialchars($client['name']) . '</p>
                <p><strong>Mode de paiement:</strong> ' . htmlspecialchars($payment['method']) . '</p>
                <p><strong>Transaction:</strong> ' . htmlspecialchars($payment['transaction_id'] ?? 'N/A') . '</p>
            </div>
            
            <div class="amount">
                ' . $amountFormatted . '
            </div>
            
            <div class="details">
                <p><strong>Émetteur:</strong> ' . htmlspecialchars($company['company_name'] ?? '') . '</p>
                <p>' . nl2br(htmlspecialchars($company['address'] ?? '')) . '</p>
                <p><strong>Tél:</strong> ' . htmlspecialchars($company['phone'] ?? '') . '</p>
                <p><strong>Email:</strong> ' . htmlspecialchars($company['email'] ?? '') . '</p>
            </div>
            
            <div class="thank-you">
                <p>Merci pour votre paiement !</p>
                <p>Ce reçu confirme la bonne réception de votre règlement.</p>
            </div>
            
            <div style="margin-top: 50px; text-align: center; font-size: 10pt; color: #666;">
                <p>Document généré le ' . date('d/m/Y à H:i') . '</p>
                <p>' . htmlspecialchars($company['company_name'] ?? 'InvoicePro') . '</p>
            </div>
        </div>';
        
        $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
        
        return $mpdf->Output('', 'S');
    }
    
    /**
     * Générer un rapport PDF
     */
    public static function generateReportPDF(array $reportData, string $title, array $company): string
    {
        $mpdf = new Mpdf(self::getMpdfConfig());
        
        $mpdf->SetTitle($title);
        $mpdf->SetAuthor($company['company_name'] ?? 'InvoicePro');
        
        $styles = '
        <style>
            body { font-family: DejaVu Sans, Arial; font-size: 11pt; }
            .report-container { max-width: 800px; margin: 0 auto; padding: 20px; }
            .report-header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #4361ee; padding-bottom: 20px; }
            .report-title { color: #4361ee; font-size: 24px; font-weight: bold; }
            .report-subtitle { color: #666; font-size: 14px; }
            .section { margin: 25px 0; }
            .section-title { color: #4361ee; font-size: 18px; font-weight: bold; margin-bottom: 15px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
            .table { width: 100%; border-collapse: collapse; margin: 15px 0; }
            .table th { background: #4361ee; color: white; padding: 10px; text-align: left; }
            .table td { padding: 8px 10px; border-bottom: 1px solid #ddd; }
            .table tr:nth-child(even) { background: #f9f9f9; }
            .total-row { font-weight: bold; background: #f8f9fa; }
            .chart { text-align: center; margin: 20px 0; }
            .footer { text-align: center; font-size: 10px; color: #666; margin-top: 50px; padding-top: 20px; border-top: 1px solid #ddd; }
        </style>
        ';
        
        $mpdf->WriteHTML($styles, \Mpdf\HTMLParserMode::HEADER_CSS);
        
        $html = '
        <div class="report-container">
            <div class="report-header">
                <h1 class="report-title">' . htmlspecialchars($title) . '</h1>
                <p class="report-subtitle">' . htmlspecialchars($company['company_name'] ?? '') . ' - ' . date('d/m/Y') . '</p>
            </div>';
        
        // Générer le contenu du rapport
        $html .= self::generateReportContent($reportData);
        
        $html .= '
            <div class="footer">
                <p>Rapport généré le ' . date('d/m/Y à H:i') . ' via InvoicePro</p>
                <p>' . htmlspecialchars($company['company_name'] ?? 'InvoicePro') . '</p>
            </div>
        </div>';
        
        $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
        
        return $mpdf->Output('', 'S');
    }
    
    /**
     * Générer le contenu du rapport
     */
    private static function generateReportContent(array $reportData): string
    {
        $html = '';
        
        foreach ($reportData as $section) {
            if (!isset($section['type'])) {
                continue;
            }
            
            $html .= '<div class="section">';
            
            if (!empty($section['title'])) {
                $html .= '<h2 class="section-title">' . htmlspecialchars($section['title']) . '</h2>';
            }
            
            switch ($section['type']) {
                case 'table':
                    $html .= self::generateTableHTML($section['data'], $section['columns'] ?? []);
                    break;
                    
                case 'summary':
                    $html .= self::generateSummaryHTML($section['data']);
                    break;
                    
                case 'text':
                    $html .= '<p>' . nl2br(htmlspecialchars($section['content'] ?? '')) . '</p>';
                    break;
                    
                case 'chart':
                    // Pour les rapports PDF, on ne peut pas afficher de graphiques interactifs
                    $html .= '<div class="chart">
                                <p><em>Graphique: ' . htmlspecialchars($section['title'] ?? '') . '</em></p>
                                <p>Consultez la version web pour voir les graphiques interactifs.</p>
                              </div>';
                    break;
            }
            
            $html .= '</div>';
        }
        
        return $html;
    }
    
    /**
     * Générer un tableau HTML pour le rapport
     */
    private static function generateTableHTML(array $data, array $columns): string
    {
        if (empty($data)) {
            return '<p>Aucune donnée à afficher.</p>';
        }
        
        $html = '<table class="table">';
        
        // En-têtes
        $html .= '<thead><tr>';
        foreach ($columns as $column) {
            $html .= '<th>' . htmlspecialchars($column['title']) . '</th>';
        }
        $html .= '</tr></thead>';
        
        // Données
        $html .= '<tbody>';
        foreach ($data as $row) {
            $html .= '<tr>';
            foreach ($columns as $key => $column) {
                $value = $row[$key] ?? '';
                
                // Formater les montants
                if (isset($column['type']) && $column['type'] === 'currency') {
                    $value = CurrencyHelper::format(floatval($value), $column['currency'] ?? 'XOF');
                }
                
                // Formater les dates
                if (isset($column['type']) && $column['type'] === 'date') {
                    $value = date('d/m/Y', strtotime($value));
                }
                
                $align = isset($column['align']) ? ' style="text-align: ' . $column['align'] . '"' : '';
                $html .= '<td' . $align . '>' . htmlspecialchars($value) . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';
        
        return $html;
    }
    
    /**
     * Générer un résumé HTML pour le rapport
     */
    private static function generateSummaryHTML(array $data): string
    {
        $html = '<div style="display: flex; flex-wrap: wrap; gap: 15px;">';
        
        foreach ($data as $item) {
            $color = $item['color'] ?? '#4361ee';
            $icon = $item['icon'] ?? 'fa-chart-bar';
            
            $html .= '
            <div style="flex: 1; min-width: 200px; background: white; border: 1px solid #ddd; border-radius: 8px; padding: 15px; text-align: center;">
                <div style="font-size: 24px; color: ' . $color . '; margin-bottom: 10px;">
                    <i class="fas ' . $icon . '"></i>
                </div>
                <div style="font-size: 20px; font-weight: bold; margin-bottom: 5px;">' . htmlspecialchars($item['value']) . '</div>
                <div style="font-size: 14px; color: #666;">' . htmlspecialchars($item['label']) . '</div>
            </div>';
        }
        
        $html .= '</div>';
        
        return $html;
    }
    
    /**
     * Fusionner plusieurs PDF
     */
    public static function mergePDFs(array $pdfFiles): string
    {
        if (empty($pdfFiles)) {
            throw new \Exception('Aucun fichier PDF à fusionner');
        }
        
        $mpdf = new Mpdf(self::getMpdfConfig());
        
        foreach ($pdfFiles as $index => $pdfContent) {
            if ($index > 0) {
                $mpdf->AddPage();
            }
            
            $pageCount = $mpdf->SetSourceFile('data:application/pdf;base64,' . base64_encode($pdfContent));
            
            for ($i = 1; $i <= $pageCount; $i++) {
                if ($i > 1 || $index > 0) {
                    $mpdf->AddPage();
                }
                
                $templateId = $mpdf->importPage($i);
                $mpdf->useTemplate($templateId);
            }
        }
        
        return $mpdf->Output('', 'S');
    }
    
    /**
     * Protéger un PDF avec un mot de passe
     */
    public static function protectPDF(string $pdfContent, string $password): string
    {
        $mpdf = new Mpdf(self::getMpdfConfig());
        
        // Définir la protection
        $mpdf->SetProtection([
            'print',
            'print-highres',
            'copy',
            'modify',
            'annot-forms',
            'fill-forms',
            'extract',
            'assemble'
        ], $password);
        
        // Importer le PDF existant
        $mpdf->SetSourceFile('data:application/pdf;base64,' . base64_encode($pdfContent));
        $pageCount = $mpdf->SetSourceFile('data:application/pdf;base64,' . base64_encode($pdfContent));
        
        for ($i = 1; $i <= $pageCount; $i++) {
            if ($i > 1) {
                $mpdf->AddPage();
            }
            
            $templateId = $mpdf->importPage($i);
            $mpdf->useTemplate($templateId);
        }
        
        return $mpdf->Output('', 'S');
    }
    
    /**
     * Ajouter un filigrane à un PDF
     */
    public static function addWatermark(string $pdfContent, string $watermarkText): string
    {
        $mpdf = new Mpdf(self::getMpdfConfig());
        
        // Importer le PDF existant
        $mpdf->SetSourceFile('data:application/pdf;base64,' . base64_encode($pdfContent));
        $pageCount = $mpdf->SetSourceFile('data:application/pdf;base64,' . base64_encode($pdfContent));
        
        for ($i = 1; $i <= $pageCount; $i++) {
            if ($i > 1) {
                $mpdf->AddPage();
            }
            
            $templateId = $mpdf->importPage($i);
            $mpdf->useTemplate($templateId);
            
            // Ajouter le filigrane
            $mpdf->SetWatermarkText($watermarkText);
            $mpdf->showWatermarkText = true;
            $mpdf->watermarkTextAlpha = 0.1;
            $mpdf->watermark_font = 'DejaVuSans-Bold';
            $mpdf->watermarkTextRotate = 45;
        }
        
        return $mpdf->Output('', 'S');
    }
    
    /**
     * Compresser un PDF
     */
    public static function compressPDF(string $pdfContent, int $quality = 75): string
    {
        // Note: mPDF ne supporte pas directement la compression.
        // Cette fonction nécessiterait une bibliothèque supplémentaire comme Ghostscript.
        // Pour l'instant, on retourne le PDF original.
        
        return $pdfContent;
    }
    
    /**
     * Extraire les métadonnées d'un PDF
     */
    public static function extractPDFMetadata(string $pdfContent): array
    {
        // Utiliser une bibliothèque comme Smalot/PdfParser pour extraire les métadonnées
        // Pour l'instant, on retourne des métadonnées basiques
        
        return [
            'pages' => 1, // À déterminer avec une bibliothèque appropriée
            'size' => strlen($pdfContent),
            'generated' => date('Y-m-d H:i:s')
        ];
    }
}
