<?php
session_start();
require_once("db.php");
require_once("constant.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once(__DIR__ . '/PHPMailer/src/Exception.php');
require_once(__DIR__ . '/PHPMailer/src/PHPMailer.php');
require_once(__DIR__ . '/PHPMailer/src/SMTP.php');

header('Content-Type: application/json');

function sendPaymentMail($to, $subject, $body, $embeddedImages = []) {
    if (empty($to) || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        error_log("Payment mail skipped: invalid email address ({$to})");
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'udhyog.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'services@udhyog.com';
        $mail->Password   = 'Udhyog@2026';
        $mail->SMTPSecure = 'ssl';
        $mail->Port       = 465;
        $mail->CharSet    = 'UTF-8';
        //      $mail->SMTPOptions = [
        //     'ssl' => [
        //         'verify_peer'       => false,
        //         'verify_peer_name'  => false,
        //         'allow_self_signed' => true,
        //     ],
        // ];

        $mail->setFrom('services@udhyog.com', 'Udhyog');
        $mail->addAddress($to);
        $mail->isHTML(true);

        foreach ($embeddedImages as $cid => $path) {
            if (is_file($path)) {
                $mimeType = function_exists('mime_content_type') ? mime_content_type($path) : '';
                if (!$mimeType || strpos($mimeType, 'image/') !== 0) {
                    $mimeType = 'image/png';
                }

                $imageData = file_get_contents($path);
                if ($imageData !== false) {
                    $mail->addStringEmbeddedImage($imageData, $cid, '', 'base64', $mimeType, 'inline');
                } else {
                    error_log("Payment mail embedded image unreadable: {$path}");
                }
            } else {
                error_log("Payment mail embedded image missing: {$path}");
            }
        }

        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $body));

        $mail->send();
        error_log("Payment mail sent successfully to {$to}");
        return true;
    } catch (Exception $e) {
        error_log("Payment mail failed for {$to}: " . $mail->ErrorInfo);
        return false;
    }
}

function paymentMailEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function paymentNumberToWords($number) {
    $number = (int)$number;
    if ($number === 0) {
        return 'Zero';
    }

    $ones = [
        '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
        'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
        'Seventeen', 'Eighteen', 'Nineteen'
    ];
    $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

    $twoDigits = function($n) use ($ones, $tens) {
        if ($n < 20) {
            return $ones[$n];
        }

        return trim($tens[(int)($n / 10)] . ' ' . $ones[$n % 10]);
    };

    $threeDigits = function($n) use ($ones, $twoDigits) {
        $words = '';
        if ($n >= 100) {
            $words .= $ones[(int)($n / 100)] . ' Hundred';
            $n %= 100;
            if ($n > 0) {
                $words .= ' ';
            }
        }
        if ($n > 0) {
            $words .= $twoDigits($n);
        }

        return trim($words);
    };

    $parts = [];
    $crore = (int)($number / 10000000);
    if ($crore > 0) {
        $parts[] = $threeDigits($crore) . ' Crore';
        $number %= 10000000;
    }

    $lakh = (int)($number / 100000);
    if ($lakh > 0) {
        $parts[] = $threeDigits($lakh) . ' Lakh';
        $number %= 100000;
    }

    $thousand = (int)($number / 1000);
    if ($thousand > 0) {
        $parts[] = $threeDigits($thousand) . ' Thousand';
        $number %= 1000;
    }

    if ($number > 0) {
        $parts[] = $threeDigits($number);
    }

    return implode(' ', $parts);
}

if (!isset($_SESSION['id_company'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$razorpay_order_id   = $_POST['razorpay_order_id']   ?? '';
$razorpay_payment_id = $_POST['razorpay_payment_id'] ?? '';
$razorpay_signature  = $_POST['razorpay_signature']  ?? '';
$plan                = $_POST['plan']                ?? '';

$key_secret = 'o0gpJoB7LzLSmiFjdVR6eQ4s';

$generated_signature = hash_hmac(
    'sha256',
    $razorpay_order_id . '|' . $razorpay_payment_id,
    $key_secret
);

if ($generated_signature !== $razorpay_signature) {
    echo json_encode(['success' => false, 'message' => 'Signature verification failed']);
    exit;
}

$company_id = $_SESSION['id_company'];

// Credits map - Enterprise is 0, handled by is_unlimited
$credits_map = [
    'Basic'             => 200,
    'Smart Hiring'      => 500,
    'Premium Hiring'    => 1000,
    'Enterprise Hiring' => 0,
];
$credits  = $credits_map[$plan] ?? 0;
$unlimited = ($plan === 'Enterprise Hiring') ? 1 : 0;
$duration_map = [
    'Basic'             => 1,
    'Smart Hiring'      => 3,
    'Premium Hiring'    => 6,
    'Enterprise Hiring' => 12,
];
$duration_months = $duration_map[$plan] ?? 0;
$plan_expiry = $duration_months > 0 ? date('Y-m-d', strtotime('+' . $duration_months . ' months')) : null;
$today = date('Y-m-d');

$stmt = $conn->prepare("
    UPDATE company 
    SET is_paid = 1,
        plan = ?,
        resume_credits = ?,
        plan_credits = ?,
        is_unlimited = ?,
        payment_id = ?,
        order_id = ?,
        plan_expiry = ?,
        last_reset_date = ?,
        daily_downloads = 0,
        last_download_date = ?,
        paid_at = NOW()
    WHERE id_company = ?
");
$stmt->bind_param("siiisssssi", $plan, $credits, $credits, $unlimited, $razorpay_payment_id, $razorpay_order_id, $plan_expiry, $today, $today, $company_id);

if ($stmt->execute()) {

    // ── Fetch company details for emails ──────────────────────────────────────
    $s = $conn->prepare("SELECT companyname, email FROM company WHERE id_company = ?");
    $s->bind_param("i", $company_id);
    $s->execute();
    $row           = $s->get_result()->fetch_assoc();
    $company_name  = $row['companyname'] ?? 'Unknown';
    $company_email = $row['email']       ?? '';
    $s->close();

    $date            = date('d-m-Y H:i:s');
    $display_credits = ($unlimited == 1) ? 'Unlimited' : $credits;
    $safe_company_name = paymentMailEscape($company_name);
    $safe_plan = paymentMailEscape($plan);
    $safe_display_credits = paymentMailEscape($display_credits);
    $safe_payment_id = paymentMailEscape($razorpay_payment_id);
    $safe_order_id = paymentMailEscape($razorpay_order_id);
    $safe_date = paymentMailEscape($date);

    // ── Admin notification email ──────────────────────────────────────────────
    $admin_body = "
    <html><body style='font-family:Arial,sans-serif;'>
        <h2 style='color:#29C5F6;'>CVDex Plan Activated</h2>
        <table cellpadding='8' border='1' style='border-collapse:collapse;'>
            <tr><td><strong>Company</strong></td><td>{$safe_company_name}</td></tr>
            <tr><td><strong>Plan</strong></td><td>{$safe_plan}</td></tr>
            <tr><td><strong>Credits</strong></td><td>{$safe_display_credits}</td></tr>
            <tr><td><strong>Payment ID</strong></td><td>{$safe_payment_id}</td></tr>
            <tr><td><strong>Order ID</strong></td><td>{$safe_order_id}</td></tr>
            <tr><td><strong>Date</strong></td><td>{$safe_date}</td></tr>
        </table>
    </body></html>";

    sendPaymentMail("hrddispl@gmail.com", "CVDex - New Plan Purchased by {$company_name}", $admin_body);

    // ── Buyer confirmation email ──────────────────────────────────────────────
// ── Buyer confirmation email (Tax Invoice) ───────────────────────────────
    if (!empty($company_email)) {

        // Fetch buyer GST details
        $gs = $conn->prepare("SELECT gst, companyname, address, city, state FROM company WHERE id_company = ?");
        $gs->bind_param("i", $company_id);
        $gs->execute();
        $grow = $gs->get_result()->fetch_assoc();
        $gs->close();

        $buyer_gst     = paymentMailEscape($grow['gst'] ?? '');
        $buyer_address = paymentMailEscape($grow['address'] ?? '');
        $buyer_city    = paymentMailEscape($grow['city'] ?? '');
        $buyer_state   = paymentMailEscape($grow['state'] ?? '');

        $hasValidGst = !empty($buyer_gst) && strtolower($buyer_gst) !== 'gstunregistered';

        // Pricing
        $price_map = [
            'Basic'             => 2999,
            'Smart Hiring'      => 5999,
            'Premium Hiring'    => 10999,
            'Enterprise Hiring' => 19999,
        ];
        $subtotal   = $price_map[$plan] ?? 0;
        $cgst       = round($subtotal * 0.09, 2);
        $sgst       = round($subtotal * 0.09, 2);
        $total_gst  = $cgst + $sgst;
        $gross      = $subtotal + $total_gst;

        $fmt = function($n) { return '&#8377; ' . number_format($n, 2); };

        // Invoice number
        $invoice_no  = 'DISL/' . date('y') . '-' . (date('y')+1) . '/XX';
        $invoice_date = date('d-M-Y');
$invoice_due_date = $plan_expiry ? date('d-M-Y', strtotime($plan_expiry)) : $invoice_date;
        $dawn_logo_url = 'https://udhyog.com/img/image2.png';
        $udhyog_logo_url = 'https://udhyog.com/img/udhyog.png';
        $display_buyer_gst = $hasValidGst ? $buyer_gst : 'Unregistered';
        $amount_words = paymentMailEscape('INR ' . paymentNumberToWords((int)round($gross)) . ' Rupees Only');

        $buyer_body = "
        <html>
        <head><meta charset='UTF-8'></head>
        <body style='margin:0;padding:20px;background:#f4f4f4;font-family:Arial,sans-serif;'>
        <div style='max-width:750px;margin:0 auto;background:#fff;border:1px solid #ccc;'>

          <!-- Header -->
          <table width='100%' cellpadding='15' style='border-bottom:2px solid #003366;'>
            <tr>
              <td width='35%'>
                <img src='{$dawn_logo_url}' alt='Dawn Info Systems Pvt Ltd' style='max-width:150px;height:auto;display:inline-block;'>
              </td>
              <td width='30%' align='center'>
                <div style='font-size:18px;font-weight:900;color:#003366;border:2px solid #003366;padding:6px 14px;display:inline-block;'>TAX INVOICE</div>
                <div style='font-size:10px;color:#555;margin-top:4px;'>ORIGINAL FOR RECIPIENT</div>
              </td>
              <td width='35%' align='right'>
                <img src='{$udhyog_logo_url}' alt='Udhyog' style='max-width:150px;height:auto;display:inline-block;'>
               
              </td>
            </tr>
          </table>

          <!-- Supplier & Customer -->
          <table width='100%' cellpadding='12' style='border-bottom:1px solid #ccc;'>
            <tr>
              <td width='50%' style='vertical-align:top;border-right:1px solid #ccc;'>
                <div style='font-size:11px;font-weight:700;color:#003366;margin-bottom:6px;'>Invoice Billing / Supplier Information</div>
                <div style='font-size:12px;font-weight:900;'>Dawn Info System Private Limited</div>
                <div style='font-size:11px;color:#444;line-height:1.7;'>
                  289/IV, Selvavinayagar Koil Street<br>
                  Thiruverkadu, Chennai - 600077<br>
                  State Code &nbsp;: 33 - Tamil Nadu<br>
                  GSTIN/UIN &nbsp;: 33AAHCD0145P1ZM<br>
                  CIN &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: U74999TN2018PTC126573<br>
                  E-Mail &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: contactus@dawninfosystem.com
                </div>
              </td>
              <td width='50%' style='vertical-align:top;'>
                <div style='font-size:11px;font-weight:700;color:#003366;margin-bottom:6px;'>Customer Details (Bill To)</div>
                <div style='font-size:12px;font-weight:900;'>{$safe_company_name}</div>
                <div style='font-size:11px;color:#444;line-height:1.7;'>
                  {$buyer_address}<br>
                  {$buyer_city} - {$buyer_state}<br>
                  Tamil Nadu, India<br>
                  GSTIN/UIN &nbsp;: " . ($hasValidGst ? $buyer_gst : 'Unregistered') . "<br>
                  State Code &nbsp;: 33<br>
                  Place of Supply : Tamil Nadu (33)<br>
                  Supply Type &nbsp;: B2B<br>
                  Invoice Type &nbsp;: Service
                </div>
              </td>
              <td width='0' style='display:none'></td>
            </tr>
          </table>

          <!-- Invoice Meta -->
          <table width='100%' cellpadding='10' style='border-bottom:1px solid #ccc;background:#f9f9f9;'>
            <tr>
              <td style='font-size:11px;'><strong>Invoice No.</strong><br>{$invoice_no}</td>
              <td style='font-size:11px;'><strong>Invoice Date</strong><br>{$invoice_date}</td>
              <td style='font-size:11px;'><strong>Place of Supply</strong><br>Tamil Nadu (33)</td>
              <td style='font-size:11px;'><strong>Due Date</strong><br>{$plan_expiry_date}</td>
            </tr>
          </table>

          <!-- Line Items -->
          <table width='100%' cellpadding='10' style='border-bottom:1px solid #ccc;'>
            <thead>
              <tr style='background:#003366;color:#fff;font-size:11px;'>
                <th align='left'>S.No.</th>
                <th align='left'>Description of Services</th>
                <th align='center'>SAC Code</th>
                <th align='right'>Amount (₹)</th>
              </tr>
            </thead>
            <tbody>
              <tr style='font-size:11px;'>
                <td>1</td>
                <td>Job Portal Services / Candidate Database Access / Recruitment Services<br>
                  <span style='color:#555;'>Plan: {$safe_plan} | Credits: {$safe_display_credits}</span>
                </td>
                <td align='center'>998519</td>
                <td align='right'>{$fmt($subtotal)}</td>
              </tr>
            </tbody>
          </table>

          <!-- Totals -->
          <table width='100%' cellpadding='8'>
            <tr>
              <td width='55%'></td>
              <td width='45%'>
                <table width='100%' cellpadding='6' style='font-size:11px;'>
                  <tr><td>Total Taxable Value</td><td align='right'>{$fmt($subtotal)}</td></tr>
                  <tr><td>CGST @ 9%</td><td align='right'>{$fmt($cgst)}</td></tr>
                  <tr><td>SGST @ 9%</td><td align='right'>{$fmt($sgst)}</td></tr>
                  <tr style='font-weight:700;background:#f0f0f0;'>
                    <td>Total GST (18%)</td><td align='right'>{$fmt($total_gst)}</td>
                  </tr>
                  <tr style='font-weight:900;font-size:13px;background:#003366;color:#fff;'>
                    <td>Gross Amount / Total Invoice Value</td><td align='right'>{$fmt($gross)}</td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>

          <!-- Bank Details -->
          <table width='100%' cellpadding='10' style='border-top:1px solid #ccc;font-size:11px;'>
            <tr>
              <td width='50%' style='border-right:1px solid #ccc;'>
                <strong>Bank Details</strong><br><br>
                A/c Holder's Name &nbsp;: Dawn Info System Private Limited<br>
                Bank Name &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: IDFC BANK<br>
                A/c No. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: 10035056629<br>
                Branch &amp; IFSC Code &nbsp;: Anna Nagar &amp; IDFB0080106
              </td>
              <td width='50%' align='center'>
                <strong>For Dawn Info System Private Limited</strong><br><br><br>
                <div style='border-top:1px solid #333;width:150px;margin:0 auto;padding-top:4px;'>Authorised Signatory</div>
              </td>
            </tr>
          </table>

          <!-- Terms -->
          <div style='padding:10px 15px;font-size:10px;color:#444;border-top:1px solid #ccc;'>
            <strong>Terms &amp; Conditions</strong><br>
            • Payment is due within 3 days from the date of invoice.<br>
            • GST is payable as per the applicable rates.<br>
            • All disputes are subject to Chennai Jurisdiction only.<br>
            • This is a computer generated invoice and does not require any signature.
          </div>

          <!-- Footer -->
          <div style='background:#003366;color:#fff;text-align:center;padding:8px;font-size:11px;font-style:italic;'>
            — Thank you for your business! —
          </div>

        </div>
        </body></html>";

        $buyer_body = "
        <html>
        <head><meta charset='UTF-8'></head>
        <body style='margin:0;padding:20px;background:#fff;font-family:Arial,sans-serif;color:#111;'>
        <div style='max-width:790px;margin:0 auto;background:#fff;border:1px solid #c9c9c9;'>
          <div style='height:54px;background:#000;'></div>

          <table width='100%' cellpadding='10' cellspacing='0' style='border-bottom:3px solid #1f3763;'>
            <tr>
              <td width='35%' valign='middle'><img src='{$dawn_logo_url}' alt='Dawn Info System Pvt Ltd' style='max-width:150px;height:auto;display:block;'></td>
              <td width='30%' align='center' valign='middle'>
                <div style='font-size:18px;font-weight:900;color:#111;line-height:1.2;'>TAX INVOICE</div>
                <div style='font-size:10px;font-weight:700;color:#111;margin-top:2px;'>ORIGINAL FOR RECIPIENT</div>
              </td>
              <td width='35%' align='right' valign='middle'><img src='{$udhyog_logo_url}' alt='Udhyog' style='max-width:170px;height:auto;display:inline-block;'></td>
            </tr>
          </table>

          <table width='100%' cellpadding='0' cellspacing='0' style='border-bottom:1px solid #b7b7b7;'>
            <tr>
              <td width='44%' valign='top' style='padding:12px;border-right:1px solid #b7b7b7;font-size:11px;line-height:1.55;'>
                <div style='font-size:12px;font-weight:900;color:#1f3763;margin-bottom:8px;'>Invoice Billing / Supplier Information</div>
                <div style='font-weight:900;margin-bottom:4px;'>Dawn Info System Private Limited</div>
                <div>289/IV, Selvavinayagar Koil Street</div>
                <div>Thiruverkadu, Chennai - 600077</div>
                <div>Tamil Nadu, India</div>
                <table width='100%' cellpadding='0' cellspacing='0' style='font-size:11px;line-height:1.55;margin-top:10px;'>
                  <tr><td width='36%'>GSTIN/UIN</td><td width='4%'>:</td><td>33AAHCD0145P1ZM</td></tr>
                  <tr><td>State Code</td><td>:</td><td>33 - Tamil Nadu</td></tr>
                  <tr><td>CIN</td><td>:</td><td>U74999TN2018PTC126573</td></tr>
                  <tr><td>E-Mail</td><td>:</td><td>contactus@dawninfosystem.com</td></tr>
                </table>
              </td>
              <td width='34%' valign='top' style='padding:12px;border-right:1px solid #b7b7b7;font-size:11px;line-height:1.55;'>
                <div style='font-size:12px;font-weight:900;color:#1f3763;margin-bottom:8px;'>Customer Details (Bill To)</div>
                <div style='font-weight:900;margin-bottom:4px;'>{$safe_company_name}</div>
                <div>{$buyer_address}</div>
                <div>{$buyer_city} - {$buyer_state}</div>
                <div>Tamil Nadu, India</div>
                <table width='100%' cellpadding='0' cellspacing='0' style='font-size:11px;line-height:1.55;margin-top:10px;'>
                  <tr><td width='42%'>GSTIN/UIN</td><td width='5%'>:</td><td>{$display_buyer_gst}</td></tr>
                  <tr><td>State Code</td><td>:</td><td>33</td></tr>
                  <tr><td>Place of Supply</td><td>:</td><td>Tamil Nadu (33)</td></tr>
                  <tr><td>Supply Type</td><td>:</td><td>B2B</td></tr>
                  <tr><td>Invoice Type</td><td>:</td><td>Service</td></tr>
                </table>
              </td>
              <td width='22%' valign='top' style='font-size:11px;line-height:1.45;'>
                <div style='padding:10px;border-bottom:1px solid #b7b7b7;'><div style='font-weight:900;color:#1f3763;'>Invoice No.</div><div>{$invoice_no}</div></div>
                <div style='padding:10px;border-bottom:1px solid #b7b7b7;'><div style='font-weight:900;color:#1f3763;'>Invoice Date</div><div>{$invoice_date}</div></div>
                <div style='padding:10px;border-bottom:1px solid #b7b7b7;'><div style='font-weight:900;color:#1f3763;'>Place of Supply</div><div>Tamil Nadu (33)</div></div>
                <div style='padding:10px;'><div style='font-weight:900;color:#1f3763;'>Due Date</div><div>{$invoice_date}</div></div>
              </td>
            </tr>
          </table>

          <table width='100%' cellpadding='0' cellspacing='0' style='border-collapse:collapse;font-size:11px;'>
            <thead>
              <tr style='background:#112b5f;color:#fff;'>
                <th width='7%' align='center' style='padding:8px;border:1px solid #b7b7b7;'>S.No.</th>
                <th width='52%' align='left' style='padding:8px;border:1px solid #b7b7b7;'>Description of Services</th>
                <th width='20%' align='center' style='padding:8px;border:1px solid #b7b7b7;'>SAC Code</th>
                <th width='21%' align='right' style='padding:8px;border:1px solid #b7b7b7;'>Amount (&#8377;)</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td align='center' valign='top' style='height:95px;padding:10px;border:1px solid #b7b7b7;'>1</td>
                <td valign='top' style='padding:10px;border:1px solid #b7b7b7;font-weight:700;line-height:1.5;'>Job Portal Services / Candidate Database Access /<br>Recruitment Services<br><span style='font-weight:400;color:#444;'>Plan: {$safe_plan} | Credits: {$safe_display_credits}</span></td>
                <td align='center' valign='top' style='padding:10px;border:1px solid #b7b7b7;'>998519</td>
                <td align='right' valign='top' style='padding:10px;border:1px solid #b7b7b7;font-weight:700;'>{$fmt($subtotal)}</td>
              </tr>
            </tbody>
          </table>

          <table width='100%' cellpadding='0' cellspacing='0' style='border-collapse:collapse;font-size:11px;'>
            <tr><td width='41%' style='border:1px solid #b7b7b7;'>&nbsp;</td><td width='38%' align='right' style='padding:8px;border:1px solid #b7b7b7;'>Total Taxable Value</td><td width='21%' align='right' style='padding:8px;border:1px solid #b7b7b7;font-weight:700;'>{$fmt($subtotal)}</td></tr>
            <tr><td style='border:1px solid #b7b7b7;'>&nbsp;</td><td align='right' style='padding:8px;border:1px solid #b7b7b7;'>CGST @ 9%</td><td align='right' style='padding:8px;border:1px solid #b7b7b7;font-weight:700;'>{$fmt($cgst)}</td></tr>
            <tr><td style='border:1px solid #b7b7b7;'>&nbsp;</td><td align='right' style='padding:8px;border:1px solid #b7b7b7;'>SGST @ 9%</td><td align='right' style='padding:8px;border:1px solid #b7b7b7;font-weight:700;'>{$fmt($sgst)}</td></tr>
            <tr><td style='border:1px solid #b7b7b7;'>&nbsp;</td><td align='right' style='padding:8px;border:1px solid #b7b7b7;color:#112b5f;font-weight:900;'>Total GST (18%)</td><td align='right' style='padding:8px;border:1px solid #b7b7b7;color:#112b5f;font-weight:900;'>{$fmt($total_gst)}</td></tr>
            <tr><td style='border:1px solid #b7b7b7;'>&nbsp;</td><td align='right' style='padding:9px;border:1px solid #b7b7b7;color:#112b5f;font-weight:900;'>Gross Amount / Total Invoice Value</td><td align='right' style='padding:9px;border:1px solid #b7b7b7;color:#112b5f;font-weight:900;font-size:12px;'>{$fmt($gross)}</td></tr>
          </table>

          <table width='100%' cellpadding='0' cellspacing='0' style='border-collapse:collapse;font-size:11px;'>
            <tr><td style='padding:10px;border:1px solid #b7b7b7;'><strong>Total Invoice Value (in words)</strong> &nbsp; : &nbsp; <strong><em>{$amount_words}</em></strong><br>Whether Tax is payable on reverse charge &nbsp; : &nbsp; No<br>This is a Service Invoice.</td></tr>
          </table>

          <table width='100%' cellpadding='0' cellspacing='0' style='border-collapse:collapse;font-size:11px;'>
            <tr>
              <td width='60%' valign='top' style='padding:12px;border:1px solid #b7b7b7;line-height:1.65;'>
                <div style='font-weight:900;color:#112b5f;margin-bottom:8px;'>Bank Details</div>
                <table width='100%' cellpadding='0' cellspacing='0' style='font-size:11px;line-height:1.65;'>
                  <tr><td width='32%'>A/c Holder's Name</td><td width='4%'>:</td><td>Dawn Info System Private Limited</td></tr>
                  <tr><td>Bank Name</td><td>:</td><td>IDFC BANK</td></tr>
                  <tr><td>A/c No.</td><td>:</td><td>10035056629</td></tr>
                  <tr><td>Branch &amp; IFSC Code</td><td>:</td><td>Anna Nagar &amp; IDFB0080106</td></tr>
                </table>
              </td>
              <td width='40%' align='center' valign='top' style='padding:12px;border:1px solid #b7b7b7;'><strong>For Dawn Info System Private Limited</strong><br><br><br><br><div style='border-top:1px solid #333;width:180px;margin:0 auto;padding-top:5px;font-size:10px;'>Authorised Signatory</div></td>
            </tr>
          </table>

          <div style='padding:10px 14px;font-size:10px;line-height:1.45;color:#111;'>
            <strong style='color:#112b5f;'>Terms &amp; Conditions</strong><br>
            &bull; Payment is due within 3 days from the date of invoice.<br>
            &bull; GST is payable as per the applicable rates.<br>
            &bull; All disputes are subject to Chennai Jurisdiction only.<br>
            &bull; This is a computer generated invoice and does not require any signature.
          </div>

          <div style='padding:0 18px 12px 18px;'>
            <table width='100%' cellpadding='0' cellspacing='0'><tr><td style='border-top:2px solid #112b5f;width:38%;'></td><td align='center' style='font-size:12px;font-weight:900;font-style:italic;color:#112b5f;padding:0 8px;white-space:nowrap;'>Thank you for your business!</td><td style='border-top:2px solid #112b5f;width:38%;'></td></tr></table>
          </div>
        </div>
        </body></html>";

        sendPaymentMail($company_email, "Tax Invoice - CVDex {$safe_plan} Plan | Udhyog", $buyer_body);
    }

    echo json_encode(['success' => true, 'message' => 'Payment verified and plan activated']);

} else {
    echo json_encode(['success' => false, 'message' => 'DB update failed: ' . $conn->error]);
}

$stmt->close();
$conn->close();
?>
