<?php
$creditsCompany = null;

if (isset($conn, $_SESSION['id_company'])) {
    $creditsCompanyId = (int) $_SESSION['id_company'];
    $creditsStmt = $conn->prepare("SELECT resume_credits, plan_credits, is_paid, is_unlimited, plan, plan_expiry, paid_at FROM company WHERE id_company = ?");
    if ($creditsStmt) {
        $creditsStmt->bind_param("i", $creditsCompanyId);
        $creditsStmt->execute();
        $creditsCompany = $creditsStmt->get_result()->fetch_assoc();
        $creditsStmt->close();
    }
}

$hasResumeDatabaseService = !empty($creditsCompany) && ((int) $creditsCompany['is_paid'] === 1 || (int) $creditsCompany['is_unlimited'] === 1);

if ($hasResumeDatabaseService) {
    $isUnlimited = ((int) $creditsCompany['is_unlimited'] === 1);
    $availableCredits = max(0, (int) $creditsCompany['resume_credits']);
    $totalCredits = max(0, (int) ($creditsCompany['plan_credits'] ?? 0));
    $planName = !empty($creditsCompany['plan']) ? $creditsCompany['plan'] : 'Resume Database';
    if (!$isUnlimited && $totalCredits <= 0) {
        $planCredits = [
            'Basic' => 200,
            'Smart Hiring' => 500,
            'Premium Hiring' => 1000,
        ];
        $totalCredits = $planCredits[$planName] ?? $availableCredits;
    }
    $usedCredits = max(0, $totalCredits - $availableCredits);
    $creditsValue = $isUnlimited ? 'Unlimited' : $availableCredits;
    $totalCreditsLabel = $isUnlimited ? 'Unlimited' : number_format($totalCredits);
    $usedCreditsLabel = number_format($usedCredits);
    $expiresOn = !empty($creditsCompany['plan_expiry']) ? date('M d, Y', strtotime($creditsCompany['plan_expiry'])) : '';
    if (empty($expiresOn) && !empty($creditsCompany['paid_at'])) {
        $planMonths = [
            'Basic' => 1,
            'Smart Hiring' => 3,
            'Premium Hiring' => 6,
            'Enterprise Hiring' => 12,
        ];
        $months = $planMonths[$planName] ?? 0;
        if ($months > 0) {
            $expiryDate = new DateTime($creditsCompany['paid_at']);
            $expiryDate->modify('+' . $months . ' months');
            $expiresOn = $expiryDate->format('M d, Y');
        }
    }
?>
<li class="credits-nav-item">
    <button type="button" class="credits-trigger" aria-expanded="false" aria-controls="creditsPopover">
        <span class="credits-stack-icon"><i class="fa fa-database" aria-hidden="true"></i></span>
        <span>Available Credits</span>
    </button>
    <div class="credits-popover" id="creditsPopover" role="dialog" aria-label="Available Credits">
        <div class="credits-popover-header">
            <h4>Available Credits</h4>
            <button type="button" class="credits-close" aria-label="Close">&times;</button>
        </div>
        <div class="credits-row">
            <span class="credits-row-icon"><i class="fa fa-database" aria-hidden="true"></i></span>
            <div>
                <!-- <strong><?php echo htmlspecialchars((string) $creditsValue); ?></strong>
                <p>Database Credits</p> -->
               <?php if ($isUnlimited) { ?>
    <small>Unlimited access<?php echo $expiresOn ? ' expires on ' . htmlspecialchars($expiresOn) : ' expiry date not set'; ?></small>
<?php } else { ?>
    <div class="credits-usage">
        <span><?php echo htmlspecialchars($usedCreditsLabel); ?> <?php echo $usedCredits === 1 ? 'credit used' : 'credits used'; ?></span>
    </div>
    <small>
 <small>
    Remaining <?php echo htmlspecialchars($availableCredits); ?> 
    <?php echo $availableCredits === 1 ? 'credit' : 'credits'; ?>
    <?php echo $expiresOn ? ' will expire on <br>' . htmlspecialchars($expiresOn) : ' expiry date not set'; ?>
</small>
<?php } ?>
            </div>
        </div>
        <a class="credits-buy-btn" href="../resumedatabase.php">
            <i class="fa fa-shopping-cart" aria-hidden="true"></i> Buy credits
        </a>
    </div>
</li>
<?php } ?>
