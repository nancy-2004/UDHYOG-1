<?php
session_start();
require_once("../db.php");

$limit = 4;

// Get page number safely
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
if ($page < 1) $page = 1;

// Calculate offset
$start_from = ($page - 1) * $limit;

/* 🔹 TOTAL COUNT (for pagination) */
$countSql = "SELECT COUNT(id_user) AS total FROM users";
$countResult = $conn->query($countSql);
$countRow = $countResult->fetch_assoc();
$total_records = (int)$countRow['total'];
$total_pages = ($total_records > 0) ? ceil($total_records / $limit) : 1;

/* 🔹 DATA QUERY (THIS WAS THE BUG) */
$sql = "
    SELECT *
    FROM users
    ORDER BY id_user DESC
    LIMIT $start_from, $limit
";

/* 🔹 SEND TOTAL PAGES TO JS */
header("X-Total-Pages: $total_pages");

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>
        <a target="_blank" href="view-candidate.php?id=<?php echo $row['id_user']; ?>" class="companies" >	
            <div class="company-list card hover-lift">
                <div class="row">							
                    <div class="col-md-12 col-sm-12">
                        <div class="company-content">
                            <b style="text-transform: capitalize; display: block; margin: 10px 0;"><?php echo ucwords($row['firstname']); ?></b>
                            <p style="color:black"><?php echo ucfirst($row['designation']); ?></p>
                            <p style="color:black">Qualification: <?php echo $row['quali']; ?></p>
                            <p style="color:black">Skills: <?php echo $row['skills']; ?></p>
                            <p style="color:black">Location: <?php echo ucwords($row['loc']); ?></p>
                            <p style="color:black">Exp: <?php echo $row['exp']; ?></p>
                        </div>
                    </div>
                </div>
            </div>					
</a>
<?php
    }
} else {
    echo "<p style='text-align:center;'>No profiles found</p>";
}

$conn->close();
?>