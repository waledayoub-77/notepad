<?php 
include 'inc.php';
$id = $_POST['id'];

$stmt=$conn->prepare ("SELECT * FROM notes WHERE id = ? ");
$stmt->bind_param("i" , $id);
$stmt->execute();
$result=$stmt->get_result();

if($result->num_rows>0){
    $row=$result->fetch_assoc();
    $title=$row['db_title'];
    $content=$row['db_content'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Notes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Update Notes</h1>
    <form class="note-input-section" action="update_save.php" method="post">
        <input type="hidden" name="id" value="<?php echo $id ?>">
        <input  id="new-note-title" type="text" name="title" value="<?php echo $title ?>">
        <textarea id="update-note-content" type="text" name="content"><?php echo $content ?></textarea>
        <button id="add-note-btn" type="submit">save</button>
    </form>
    </div>
</body>
</html>