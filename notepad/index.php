<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notepad</title>
    <link rel="stylesheet" href="style.css">
    <script src="notepad.js" defer></script>
</head>

<body>
    <div class="container">
        <h1>My Notepad</h1>
        <form action="" method="get" id="search-form">
        <div class="search-section">
            <input type="text" id="search-input" placeholder="Search" name="search" value="<?php if(isset($_GET['search'])){echo $_GET['search'];} ?>">
            <button id="search-btn" type="submit">Search</button>
        </div>
        </form>
        <form class="note-input-section" action="notepad.php" method="post">
            <input type="text" id="new-note-title" placeholder="Type your new note here..." name="title">
            <textarea id="new-note-content" placeholder="Type your note details here..." name="content"></textarea>
            <button id="add-note-btn" type="submit">Create Note</button>
        </form>
        
        <ul id="notes-list">
            <?php
            include 'inc.php';
            if(isset($_GET['search'])){
                $searched = "%{$_GET['search']}%";
                $stmt = $conn->prepare("SELECT * FROM notes WHERE db_title LIKE ? ORDER BY id DESC");
                $stmt->bind_param('s', $searched);
                $stmt->execute();
                $result = $stmt->get_result();
            }
            else{ 
            $sql = "SELECT * FROM notes ORDER BY id DESC";
            $result = $conn->query($sql);}

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $title = htmlspecialchars($row['db_title']);
                    $content = htmlspecialchars($row['db_content']);
                    $id= htmlspecialchars($row['id']);
                    echo "
                        <li class='note-item'>
                            <h3>$title</h3>
                            
                            <div id='modal-$id' class='modal'>
                                <div class='modal-content'>
                                    <span class='close' onclick='closeModal($id)'>&times;</span>
                                    <p>$content</p>
                                </div>
                            </div>
                            <div class='buttons'>
                            <button class='show-btn' onclick='expandNote($id)'>Show Content</button>
                            <form action='update.php' method='POST' >
                                <input type='hidden' name='id' value='$id'>
                                <button class='edit-btn' name='edit' type='submit' >Edit</button>
                                </form>
                                <form action='delete.php' method='POST' onsubmit='return confirmDelete()' >
                                <input type='hidden' name='id' value='$id'>
                                <button class='delete-btn' name='delete' type='submit'>Delete</button>
                                </form>
                            </div>
                        </li>
                        ";
                }
            } else {
                echo '<li>No notes found.</li>';
            }
            ?>
        </ul>

    </div>

</body>

</html>
<!-- 
            <li class="note-item">
                <h3 id="note-title"></h3>
                <button class="show-btn" >Show Content</button>

                <div id="modal-${i}" class="modal">
                <div class="modal-content">
                    <span class="close" >&times;</span>
                    <p></p>
                </div>
            </div>

            <div class="buttons">
                <button class="edit-btn">Edit</button>
                <button class="delete-btn">Delete</button>
            </div>
        