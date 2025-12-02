<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <nav class="navbar">
    <div class="container">
      <a href="index.php" class="logo">Learn<span>Ease</span></a>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="courses.php">Courses</a></li>
      </ul>
      <?php
      session_start();
      if(isset($_SESSION['is_login'])){
        echo'
       <div class="nav-actions">
      <a href="student-dashboard.php" class="btn btn-outline">'. 
          (isset($_SESSION['stu_name']) ? $_SESSION['stu_name'] : 'Logged In') .
      '</a>
      <a href="logout.php" class="btn btn-outline">Log Out</a>
    </div>
      
      </div>
        ';
      } else {
        echo'  <div class="nav-actions">
        <a href="login.php" class="btn btn-outline">Login</a>
        <a href="register.php" class="btn btn-primary">Sign Up</a>
      </div>
        ';
      }
      ?>
      <!-- <div class="nav-actions">
        <a href="login.php" class="btn btn-outline">Login</a>
        <a href="register.php" class="btn btn-primary">Sign Up</a>
      </div> -->
    </div>
  </nav>
</body>
</html>