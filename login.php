<?php
session_start();

$noNavbar = "";
$pageTitle = "Login / Signup";

if (isset($_SESSION["Username"])) {
  header("Location: index.php"); // Redirect To Dashboard Page
}

include "init.php";

// Check If the user comming from HTTP POST

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST["signup"])) {
    $formErrors = [];

    $username = filter_var($_POST["user"], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    $password = $_POST["password"];
    $confirmPassword = sha1($_POST["confirm_password"]);

    // Username validation
    if (empty($username)) {
      $formErrors[] = "Username can't be empty.";
    } elseif (strlen($username) < 3) {
      $formErrors[] = "Username must be at least <strong>3 characters</strong>.";
    }

    // Password confirmation
    if (empty($password)) {
      $formErrors[] = "Passwords can't be <strong>empty</strong>.";
    } else {
      $password = sha1($password);
    }
    if ($password !== $confirmPassword) {
      $formErrors[] = "Passwords do not <strong>match</strong>.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $formErrors[] = "This Email Is Not <strong>Valid</strong>.";
    }

    // Check if user already exists
    if (CheckItem("Username", "users", $username) > 0) {
      $formErrors[] = "This username is already <strong>registered</strong>.";
    }

    // Show errors if exist
    if (!empty($formErrors)) {
      echo '<div class="container mt-3">';
      foreach ($formErrors as $error) {
        echo "
        <div class='alert alert-danger alert-dismissible fade show shadow-sm rounded-3' role='alert' style='font-size: 1rem;'>
          $error
          <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
      }
      echo '</div>';
    } else {
      // All good: register user
      $stmt = $connect->prepare("INSERT INTO users (Username, Password, Email ,RegisteredDate) VALUES (?, ?, ?, now())");
      $stmt->execute([$username, $password, $email]);
      $_SESSION["Username"] = $username; // Session Name
      RedirectPage("New User Added", "index.php", "success");
    }
  } else {
    $username = $_POST["user"];
    $password = $_POST["password"];
    $hashedPass = sha1($password);

    // Check If The User Exist In The Database

    $stmt = $connect->prepare("SELECT 
                                UserID, Username, `Password`, profile_image 
                              FROM 
                                users 
                              WHERE 
                                Username = ? 
                              AND 
                                Password = ? 
                              ");
    $stmt->execute(array($username, $hashedPass));
    $row = $stmt->fetch();
    $count = $stmt->rowCount();

    // If Count > 0 mean the user existing in the database

    if ($count > 0) {
      $_SESSION["Username"] = $username; // Session Name
      $_SESSION["UserId"] = $row["UserID"] ; // Session Name
      $_SESSION['UserImage'] = $row["profile_image"];
      header("Location: index.php"); // Redirect To Dashboard Page
      exit();
    }
  }
}
?>

<div class="login-form">
  <!-- User Login Form -->
  <div class="login-card">
    <h4 class="text-center">Login</h4>
    <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post" class="login">
      <div class="mb-3">
        <input type="text" name="user" class="form-control" placeholder="Username" autocomplete="off" required />
      </div>

      <div class="mb-3">
        <div class="input-group">
          <input type="password" name="password" class="form-control" placeholder="Password" autocomplete="new-password" required />
          <span class="input-group-text">
            <i class="fa-solid fa-eye toggle-password" style="cursor: pointer;"></i>
          </span>
        </div>
      </div>

      <div class="d-grid mb-3">
        <span data-class="show-signup" class="btn btn-outline-secondary">Don't have an account?</span>
      </div>

      <div class="d-grid">
        <input type="submit" value="Login" name="login" class="btn btn-login text-white">
      </div>
    </form>
  </div>
  <!-- User Login Form -->

  <!-- User Signup Form -->
  <div class="login-card signup-form">
    <h4 class="text-center">Signup</h4>
    <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post" class="login">
      <div class="mb-3">
        <input
          type="text"
          name="user"
          class="form-control"
          placeholder="Username"
          pattern=".{3,50}"
          title="Username Must Be Between 3-50 characters"
          autocomplete="off"
          required />
      </div>

      <div class="mb-3">
        <input
          type="email"
          name="email"
          class="form-control"
          placeholder="Email"
          autocomplete="off"
          required />
      </div>

      <div class="mb-3">
        <div class="input-group">
          <input
            type="password"
            name="password"
            class="form-control"
            placeholder="Password"
            minlength="8"
            autocomplete="new-password"
            required />
          <span class="input-group-text">
            <i class="fa-solid fa-eye toggle-password" style="cursor: pointer;"></i>
          </span>
        </div>
      </div>

      <div class="mb-3">
        <div class="input-group">
          <input
            type="password"
            name="confirm_password"
            class="form-control"
            placeholder="Confirm Password"
            minlength="8"
            autocomplete="new-password"
            required />
          <span class="input-group-text">
            <i class="fa-solid fa-eye toggle-password" style="cursor: pointer;"></i>
          </span>
        </div>
      </div>

      <div class="d-grid mb-3">
        <span data-class="show-login" class="btn btn-outline-secondary me-2">Already have an account?</span>
      </div>

      <div class="d-grid">
        <input type="submit" value="Signup" name="signup" class="btn btn-success text-white">
      </div>
    </form>
    <!-- User Signup Form -->
  </div>
</div>


<?php include $templets . "footer.php";
