<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - LearnEase</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <!-- Navigation Bar -->
    <?php 
  include('./header.php');
  ?>

  <!-- Register Section -->
  <section>
    <div class="container">
      <div style="max-width: 550px; margin: 0 auto;">
        <div class="card">
          <div class="text-center mb-2">
            <h1 style="color: #4A90E2;">Create Your Account</h1>
            <p>Join LearnEase and start your learning journey today</p>
          </div>

          <form action="process-register.php" id="registerForm" method="POST">
            <div class="form-group">
              <label for="full-name">Full Name</label> <small id="statusMsg1"></small>
              <input type="text" id="fullname" name="full_name" class="form-control" placeholder="John Doe" required>
            </div>

            <div class="form-group">
              <label for="email">Email Address</label> <small id="statusMsg2"></small>
              <input type="email" id="email" name="email" class="form-control" placeholder="your@email.com" required>
            </div>

            <div class="form-group">
              <label for="password">Password</label> <small id="statusMsg3"></small>
              <input type="password" id="password" name="password" class="form-control" placeholder="Create a strong password" required>
            </div>

            <div class="form-group">
              <label for="confirm-password">Confirm Password</label> <small id="statusMsg4"></small>
              <input type="password" id="confirmpassword" name="confirm_password" class="form-control" placeholder="Re-enter your password" required>
            </div>

            <!-- <div class="form-group">
              <label for="user-type">I want to register as:</label>
              <select id="user-type" name="user_type" class="form-control" required>
                <option value="">Select an option</option>
                <option value="student">Student - Learn new skills</option>
                <option value="instructor">Instructor - Teach and share knowledge</option>
              </select>
            </div> -->

            <!-- <div class="form-group">
              <label style="display: flex; align-items: center; margin: 0;">
                <input type="checkbox" name="terms" required style="margin-right: 0.5rem;">
                I agree to the <a href="#" style="color: #4A90E2; text-decoration: none;">Terms of Service</a> and <a href="#" style="color: #4A90E2; text-decoration: none;">Privacy Policy</a>
              </label>
            </div> -->
              <span id="successMsg"></span>
            <button type="button" class="btn btn-primary" style="width: 100%; padding: 0.8rem;" onclick="addStu()" id="signup">Create Account</button>
          </form>

          <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #E0E0E0; text-align: center;">
            <p style="color: #7F8C8D;">Already have an account? <a href="login.php" style="color: #4A90E2; text-decoration: none; font-weight: 500;">Login here</a></p>
          </div>
        </div>
      </div>
    </div>
    
  </section>

  <!-- Footer -->
  <?php 
  include('./footer.php');
  ?>
 <!-- Load jQuery FIRST -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Load your AJAX file ONCE -->
<script src="js/ajaxrequest.js"></script>

</body>
</html>
