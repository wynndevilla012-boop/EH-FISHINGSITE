<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];
  $error_message = "";

  if (empty($email) || empty($password)) {
    $error_message = "Please enter both email and password.";
  } elseif ($email == 'test@example.com' && $password == 'password123') {
    header("Location: home.php");
    exit();
  } else {
    $error_message = "Invalid email or password. Please try again.";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Facebook - Log In or Sign Up</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
  <div class="main">
    <?php if (!empty($error_message)) { ?>
      <p class="error-message"><?php echo $error_message; ?></p>
    <?php } ?>

    <img src="logo.png" alt="Messenger Logo" class="logo">
    <h1>Connect with your favorite people.</h1>

    <form method="POST" action="main.php">
      <input type="text" name="email" placeholder="Email or phone number" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Continue</button>

      <label class="keep-signed">
        <input type="checkbox" name="keep"> Keep me signed in
      </label>
    </form>
  </div>

  <footer>
    <a href="#">Not on Facebook?</a>
    <a href="#" class="bold">Forgot password</a>
    <a href="#">Privacy Policy</a>
    <a href="#">Terms</a>
    <a href="#">Cookies Policy</a>
    <span>&copy; Meta 2026</span>
  </footer>
</body>
</html>