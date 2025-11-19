<?php 
include 'inc.php';
$id=$_POST['id'];
$stmt=$conn->prepare ("DELETE FROM notes WHERE id=?");
$stmt->bind_param('i' , $id);
$stmt->execute();
header('location:index.php');
?>