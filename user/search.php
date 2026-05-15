<?php
session_start();
require_once("../db.php");

$limit = 5;

$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
$start_from = ($page - 1) * $limit;

if (!isset($_GET['filter']) || !isset($_GET['search'])) {
    exit();
}

/* =========================
   BUILD SEARCH QUERY
========================= */

if ($_GET['filter'] == 'search-text') {

    $search = $conn->real_escape_string($_GET['search']);

    $sql = "SELECT * FROM job_post 
            WHERE jobtitle LIKE '%$search%' 
            ORDER BY id_jobpost DESC
            LIMIT $start_from, $limit";
}

else if ($_GET['filter'] == 'experience') {

    $exp = (int)$_GET['search'];

    $sql = "SELECT * FROM job_post 
            WHERE exp_from <= $exp 
            AND exp_to >= $exp
            ORDER BY id_jobpost DESC
            LIMIT $start_from, $limit";
}

else {
    exit();
}

/* =========================
   EXECUTE QUERY
========================= */

$result = $conn->query($sql);

/* =========================
   DISPLAY RESULTS
========================= */

if ($result && $result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {
        

        // =============================
        // IF COMPANY JOB
        // =============================
        if (!empty($row['id_company'])) {

            $id_company = (int)$row['id_company'];
            $sql1 = "SELECT * FROM company WHERE id_company = $id_company";
            $result1 = $conn->query($sql1);

            if ($result1 && $result1->num_rows > 0) {

                $row1 = $result1->fetch_assoc();
                ?>

                <div class="col-md-12">
                    <div class="single-job-post">
                        <div class="address">
                            <h6>
                                <a href="../view-job-post.php?id=<?php echo $row['id_jobpost']; ?>">
                                    <?php echo strtoupper($row['jobtitle']); ?>
                                </a>
                            </h6>

                            <p>Experience : <?php echo $row['exp_from']; ?> - <?php echo $row['exp_to']; ?> </p>

                            <p>Salary : <?php echo $row['currency']; ?>
                                <?php echo number_format($row['min_salary']); ?> -
                                <?php echo number_format($row['max_salary']); ?>
                                <?php echo $row['exp_annum']; ?>
                            </p>

                            <p>Skills : <?php echo $row['skills']; ?></p>

                            <p>Location : <?php echo $row1['city']; ?></p>

                            <p>
                                <a href=view-job-post.php?id=<?php echo $row['id_jobpost']; ?>"
                                   class="button button-box button-black">
                                   APPLY NOW
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <?php
            }
        }

        // =============================
        // IF CONSULTANT JOB
        // =============================
        else if (!empty($row['id_consultant'])) {

            $id_consultant = (int)$row['id_consultant'];
            $sql1 = "SELECT * FROM consultant WHERE id_consultant = $id_consultant";
            $result1 = $conn->query($sql1);

            if ($result1 && $result1->num_rows > 0) {

                $row1 = $result1->fetch_assoc();
                ?>

                <div class="col-md-12">
                    <div class="single-job-post">
                        <div class="address">

                            <h6>
                                <a href="../view-job-post.php?id=<?php echo $row['id_jobpost']; ?>">
                                    <?php echo strtoupper($row['jobtitle']); ?>
                                </a>
                            </h6>

                            <p>Company Name : <?php echo $row1['consultantname']; ?></p>

                            <p>Experience : <?php echo $row['exp_from']; ?> - <?php echo $row['exp_to']; ?> years</p>

                            <p>Salary : <?php echo $row['currency']; ?>
                                <?php echo number_format($row['min_salary']); ?> -
                                <?php echo number_format($row['max_salary']); ?>
                                <?php echo $row['exp_annum']; ?>
                            </p>

                            <p>Location : <?php echo $row1['city']; ?></p>

                            <p>
                                <a href="../view-job-post.php?id=<?php echo $row['id_jobpost']; ?>"
                                   class="button button-box button-black">
                                   APPLY NOW
                                </a>
                            </p>

                        </div>
                    </div>
                </div>

                <?php
            }
        }
    }

} else {

    echo "<div class='text-center'><h4>No Jobs Found</h4></div>";

}

$conn->close();
?>
