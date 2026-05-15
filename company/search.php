<?php
session_start();
require_once("../db.php");

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$start_from = ($page - 1) * $limit;

$search = mysqli_real_escape_string($conn, $_GET['Search']);

/* COUNT */
$countSql = "
    SELECT COUNT(*) AS total
    FROM users
    WHERE skills LIKE '%$search%'
       OR designation LIKE '%$search%'
       OR loc LIKE '%$search%'
       OR exp LIKE '%$search%'
";
$countResult = $conn->query($countSql);
$total_records = $countResult->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

/* DATA */
$sql = "
    SELECT *
    FROM users
    WHERE skills LIKE '%$search%'
       OR designation LIKE '%$search%'
       OR loc LIKE '%$search%'
       OR exp LIKE '%$search%'
    ORDER BY id_user DESC
    LIMIT $start_from, $limit
";

/* SEND TOTAL PAGES */
header("X-Total-Pages: $total_pages");


$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>
        <div class="companies">
            <div class="company-list">
                <div class="row">
                    <div class="col-md-10 col-sm-10">
                        <div class="profile-card">
                            <div class="profile-header">
                                <h3><?php echo ucwords($row['firstname']); ?></h3>
                            </div>

                            <div class="profile-meta">
                                <span> <?php echo $row['exp']; ?></span>
                                <span> Chennai</span>
                            </div>

                            <div class="profile-designation">
                                <b>Current:</b> <?php echo ucfirst($row['designation']); ?>
                            </div>

                            <div class="profile-qualification">
                                🎓 <?php echo $row['quali']; ?>
                            </div>

                            <div class="skills">
                                <?php
                                $skills = explode(",", $row['skills']);
                                foreach ($skills as $skill) {
                                    echo "<span class='skill'>" . trim($skill) . "</span>";
                                }
                                ?>
                            </div>


                        </div>
                        <div style="display:flex; justify-content:end;">
                            <?php if (!empty($row['resume'])) { ?>

                                <button type="button"
                                    class="btn btn-success action-btn mb-2 mb-sm-0 mr-sm-2"
                                    data-toggle="modal"
                                    data-target="#creditModal"
                                    data-id="<?php echo $row['id_user']; ?>">
                                    Download Resume
                                </button>

                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
} else {
    echo "<p style='text-align:center;'>No profiles found</p>";
}

$conn->close();
