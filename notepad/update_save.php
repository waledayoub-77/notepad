<?php 
include 'inc.php';
$id=$_POST['id'];
$new_title=$_POST['title'];
$new_content=$_POST['content'];
$stmt=$conn->prepare ("UPDATE notes SET db_title=? , db_content=? WHERE id=? ");
$stmt->bind_param("ssi" , $new_title , $new_content , $id);
$stmt->execute();
header("location: index.php");

?>