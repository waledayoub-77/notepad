<?php
session_start();
include 'inc.php';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = $_POST['username'];
  $password = $_POST['password']; 
  $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? ");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();
      if ($result->num_rows === 1){
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])){
          $_SESSION['username'] = $user['username'];  
            header("Location: index.php");
            exit;
       } else {
        echo $error = "Wrong password!";
    }
} else {
   echo $error = "Username not found!";
}
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <link rel="stylesheet" href="login.css">
  
</head>
<body>
  <div class="login-container">
    <h2>Sign In</h2>
    <form action="login.php" method="POST">

      <div class="form-group">
        <label for="email">Username</label>
        <input type="text" id="email" name="username" required />
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required />
      </div>
      <button type="submit" class="btn-submit">Log In</button>
    </form>

    <div class="bottom-text">
      Don't have an account? <a href="signup.php">Sign Up</a>
    </div>
  </div>


</body>
</html>
