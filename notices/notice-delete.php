<?php
session_start();
include "../config.php";
if($_SESSION['role']!='admin'){ header("Location:index.php"); exit; }

if(!isset($_GET['id'])){ header("Location:index.php"); exit; }
$id=$_GET['id'];

$stmt=$conn->prepare("DELETE FROM notices WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

header("Location:index.php");
exit;
?>