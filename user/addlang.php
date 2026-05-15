

<?php
session_start();
if (empty($_SESSION['id_user'])) {
    header("Location: ../index.php");
    exit();
}
require_once("../db.php");

$languages = $_POST['language'];
$proficiencies = $_POST['proficiency'];
$readings = $_POST['reading'] ?? [];
$writings = $_POST['writing'] ?? [];
$speaks = $_POST['speak'] ?? [];

foreach ($languages as $i => $lang) {
    $read  = isset($readings[$i]) ? 'on' : 0;
    $write = isset($writings[$i]) ? 'on' : 0;
    $speak = isset($speaks[$i]) ? 'on' : 0;
    $prof  = $proficiencies[$i];

    // INSERT into lang table
    $sql = "INSERT INTO lang (id_user, language, reading, writing, speak, proficiency)
            VALUES ('$_SESSION[id_user]', '$lang', '$read', '$write', '$speak', '$prof')";
    $conn->query($sql);
}

header("Location: viewprofile.php");
exit();
?>