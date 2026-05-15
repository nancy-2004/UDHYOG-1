<?php
require_once("db.php");

$today = date('Y-m-d');

$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: info@udhyog.com\r\n";

// ✅ Only notify when plan has expired TODAY
$expired = $conn->prepare("SELECT id_company, companyname, email, plan, plan_expiry FROM company WHERE is_paid = 1 AND plan_expiry = ?");
$expired->bind_param("s", $today);
$expired->execute();
$expired_result = $expired->get_result();

while ($row = $expired_result->fetch_assoc()) {
    $company_name  = $row['companyname'];
    $company_email = $row['email'];
    $plan          = $row['plan'];
    $expiry        = $row['plan_expiry'];

    // ✅ Update is_paid to 0 when expired
    $update = $conn->prepare("UPDATE company SET is_paid = 0 WHERE id_company = ?");
    $update->bind_param("i", $row['id_company']);
    $update->execute();

    // ✅ Notify admin about expiry
    $admin_body = "<html><body style='font-family:Arial,sans-serif;'>
        <h2 style='color:#e74c3c;'>❌ Plan Expired</h2>
        <table cellpadding='8' border='1' style='border-collapse:collapse;'>
            <tr><td><strong>Company</strong></td><td>{$company_name}</td></tr>
            <tr><td><strong>Email</strong></td><td>{$company_email}</td></tr>
            <tr><td><strong>Plan</strong></td><td>{$plan}</td></tr>
            <tr><td><strong>Expired On</strong></td><td>{$expiry}</td></tr>
        </table>
    </body></html>";
    @mail("hrddispl@gmail.com", "CVDex - Plan Expired: {$company_name}", $admin_body, $headers);

    // ✅ Notify company
    if (!empty($company_email)) {
        $buyer_body = "<html><body style='font-family:Arial,sans-serif;'>
            <h2 style='color:#e74c3c;'>❌ Your Plan Has Expired, {$company_name}!</h2>
            <p>Your <strong>{$plan}</strong> plan expired on <strong>{$expiry}</strong>.</p>
            <p>Please renew your plan to continue accessing resumes.</p>
            <a href='https://www.udhyog.com/resumedatabase.php' 
               style='display:inline-block; background:#29C5F6; color:#fff; padding:12px 24px; border-radius:8px; text-decoration:none; font-weight:700; margin-top:10px;'>
               Renew Now
            </a>
            <p>Regards,<br><strong>Udhyog Team</strong></p>
        </body></html>";
        @mail($company_email, "Your CVDex Plan Has Expired!", $buyer_body, $headers);
    }
}

echo "Done";
?>