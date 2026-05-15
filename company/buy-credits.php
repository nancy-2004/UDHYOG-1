<?php
session_start();
require_once("../db.php");

if (empty($_SESSION['id_company'])) {
    header("Location: ../index.php");
    exit();
}

$company_id = $_SESSION['id_company'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $credits = intval($_POST['credits']);

    if ($credits > 0) {

        // Add purchased credits
        $stmt = $conn->prepare("UPDATE company 
                                SET resume_credits = resume_credits + ? 
                                WHERE id_company = ?");
        $stmt->bind_param("ii", $credits, $company_id);
        $stmt->execute();

        $success = "Credits successfully added!";
    }
}

// Get current credits
$stmt = $conn->prepare("SELECT resume_credits FROM company WHERE id_company = ?");
$stmt->bind_param("i", $company_id);
$stmt->execute();
$result = $stmt->get_result();
$company = $result->fetch_assoc();

$currentCredits = $company['resume_credits'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buy Credits</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>

<div class="container mt-5">

    <h3>Buy Resume Credits</h3>
    <hr>

    <div class="alert alert-info">
        Current Available Credits: <strong><?php echo $currentCredits; ?></strong>
    </div>

    <?php if (!empty($success)) { ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="card mb-3 p-3">
            <h5>10 Credits - ₹500</h5>
            <button type="submit" name="credits" value="10" class="btn btn-primary">
                Buy 10 Credits
            </button>
        </div>

        <div class="card mb-3 p-3">
            <h5>25 Credits - ₹1000</h5>
            <button type="submit" name="credits" value="25" class="btn btn-primary">
                Buy 25 Credits
            </button>
        </div>

       

    </form>

    <a href="resumesearch.php" class="btn btn-secondary mt-3">Back to Dashboard</a>

</div>

</body>
</html>
