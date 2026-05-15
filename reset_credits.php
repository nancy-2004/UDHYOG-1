
<?php
function checkAndResetCredits($conn, $company_id) {

    $stmt = $conn->prepare("SELECT resume_credits, plan_credits, last_reset_date, is_paid, is_unlimited, plan_expiry FROM company WHERE id_company = ?");
    $stmt->bind_param("i", $company_id);
    $stmt->execute();
    $company = $stmt->get_result()->fetch_assoc();

    // Skip for free users
    if ($company['is_paid'] != 1) return;

    $today = date('Y-m-d');

    // Check if plan has expired
    if (!empty($company['plan_expiry']) && $today > $company['plan_expiry']) {
        // Expire the plan — reset to free user
        $update = $conn->prepare("UPDATE company SET is_paid = 0, is_unlimited = 0, resume_credits = 25, plan_credits = 25, last_reset_date = ? WHERE id_company = ?");
        $update->bind_param("si", $today, $company_id);
        $update->execute();
        return;
    }

    // Skip daily reset for unlimited users
    if ($company['is_unlimited'] == 1) return;

    // Reset credits daily
    if ($company['last_reset_date'] != $today) {
        $daily_limit = $company['plan_credits'];
        $update = $conn->prepare("UPDATE company SET resume_credits = ?, last_reset_date = ? WHERE id_company = ?");
        $update->bind_param("isi", $daily_limit, $today, $company_id);
        $update->execute();
    }
}
?>