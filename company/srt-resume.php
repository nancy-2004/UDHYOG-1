<?php
//To Handle Session Variables on This Page
session_start();

//If user Not logged in then redirect them back to homepage. 
//This is required if user tries to manually enter view-job-post.php in URL.
if(empty($_SESSION['id_company'])) {
  header("Location: ../index.php");
  exit();
}

//Including Database Connection From db.php file to avoid rewriting in all files  
require_once("../db.php");

 $sql = "SELECT * FROM apply_job_post WHERE id_company='$_SESSION[id_company]' AND id_user='$_GET[id]'";
$result = $conn->query($sql);
if($result->num_rows == 0) 
{
  header("Location: index.php");
  exit();
}

if( $_GET['action'] == 'download' ) {
  header("Content-type: application/vnd.ms-word");
  header("Content-Disposition: attachment; Filename=SaveAsWordDoc.doc");
?>
  <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<? } ?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv=\"Content-Type\" content=\"text/html; charset=Windows-1252\">
<title>Saves as a Word Doc</title>
</head>
<body>
<?php
$sql = "SELECT * FROM users WHERE id_user='$_GET[id]'";
                $result = $conn->query($sql);

                
                if($result->num_rows > 0) {
                  while($row = $result->fetch_assoc()) 
                  {
?>
<h2><strong><?php echo $row['firstname']; ?></strong></h2>
                 <p><?php echo $row['designation']; ?> - <span><?php echo $row['email']; ?></span></p>
				  <?php
                  }
                }
                ?>
                

</body>
</html>