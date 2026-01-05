<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = htmlspecialchars($_POST['username']);
} else {
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Success</title>
  <link rel="stylesheet" href="success.css">
</head>
<body>

  <div class="success-card">
    <div class="checkmark">✓</div>
    <h2>Login Successful</h2>
    <p>Welcome back, mr <strong><?php echo $username; ?></strong></p>
    <a href="index.html">Logout</a>
  </div>

</body>
</html>
