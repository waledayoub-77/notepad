<?php
include 'inc.php';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
$username =$_POST['username'];
$password = password_hash($_POST["password"], PASSWORD_DEFAULT);


$stmt=$conn->prepare("INSERT INTO users ( username , password ) VALUES (? , ?) ");
$stmt->bind_param("ss" , $username , $password);
$stmt->execute();
header("location: login.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign Up</title>
  <link rel="stylesheet" href="signup.css">
</head>
<body>
  <div class="signup-container">
    <h2>Create Your Account</h2>
    <form action="signup.php" method="POST">
      <div class="form-group">
        <label for="name">Username</label>
        <input type="text" id="name" name="username" required />
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required />
      </div>

      <button type="submit" class="btn-submit">Sign Up</button>
    </form>

    <div class="bottom-text">
      Already have an account? <a href="login.php">Sign In</a>
    </div>
  </div>
</body>
</html>
