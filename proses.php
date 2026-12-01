<?php
session_start();

$_SESSION['name'] = $_POST['name'];
$_SESSION['matric_number'] = $_POST['matric_number'];
$_SESSION['program'] = $_POST['program'];
$_SESSION['age'] = $_POST['age'];

header("Location: papar.php");
exit();
?>