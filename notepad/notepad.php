<?php
include 'inc.php';

$title = $_POST['title'];
$content = $_POST['content'];

$stmt=$conn->prepare("INSERT INTO notes (db_title, db_content) VALUES (? , ?)");
$stmt->bind_param("ss", $title,$content);
$stmt->execute();
header("location: index.php");

?>











