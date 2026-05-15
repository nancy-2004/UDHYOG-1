<?php
$filename = "srt-resume.php";

header("Content-Length: " . filesize($filename));
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename=udhyogresume.doc');

readfile($filename);
?>