<?php 
session_start(); 

if (!isset($_SESSION['username'])) {
    header('location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Welcome</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background: url("CEBU IMG.jpg") no-repeat center center/cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #2dec07ff;
      text-align: center;
      overflow: hidden;
    }

    .message {
      font-size: 22px;
      opacity: 1;
      transition: opacity 1s ease-out;
    }

    .fade-out {
      opacity: 0;
    }
  </style>
</head>
<body>

  <div class="message" id="message">
    <?php if (isset($_SESSION['success'])) : ?>
      <p><?php echo $_SESSION['success']; ?></p>
      <?php unset($_SESSION['success']); ?>
    <?php endif ?>
    <p>Welcome, <strong><?php echo $_SESSION['username']; ?></strong>!</p>
  </div>

  <script>
    // Fade out after 1 second
    setTimeout(() => {
      document.getElementById("message").classList.add("fade-out");
    }, 1000);

    // Redirect after 2 seconds
    setTimeout(() => {
      window.location.href = "index.php";
    }, 2000);
  </script>

</body>
</html>
