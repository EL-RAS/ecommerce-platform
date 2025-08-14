<?php
session_start();

$noNavbar = "";
$pageTitle = "Login";

if (isset($_SESSION["adminUser"])) {
  header("Location: dashboard.php"); // Redirect To Dashboard Page
}

include "init.php";

// Check If the user comming from HTTP POST

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST["user"];
  $password = $_POST["password"];
  $hashedPass = sha1($password);

  // Check If The User Exist In The Database

  $stmt = $connect->prepare("SELECT 
                              UserID, Username, Password 
                            FROM 
                              users 
                            WHERE 
                              Username = ? 
                            AND 
                              Password = ? 
                            AND 
                              GroupID = 1");
  $stmt->execute(array($username, $hashedPass));
  $row = $stmt->fetch();
  $count = $stmt->rowCount();

  // If Count > 0 mean the user existing in the database

  if ($count > 0) {
    $_SESSION["adminUser"] = $username; // Session Name
    $_SESSION["AdminUserID"] = $row["UserID"]; // Session ID
    header("Location: dashboard.php"); // Redirect To Dashboard Page
    exit();
  }
}
?>

<!-- Admin Login Form -->
<div class="login-form d-flex justify-content-center align-items-center vh-100">
  <div class="login-card">
    <h4 class="text-center"><?php echo lang("admin_login"); ?></h4>
    <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post" class="login">
      <div class="mb-3">
        <input type="text" name="user" class="form-control" placeholder="Username" autocomplete="off" />
      </div>
      <div class="mb-3">
        <div class="input-group">
          <input type="password" name="password" class="form-control" placeholder="Password" autocomplete="new-password" />
          <span class="input-group-text">
            <i class="fa-solid fa-eye toggle-password" style="cursor: pointer;"></i>
          </span>
        </div>
      </div>
      <div class="d-grid">
        <input type="submit" value="Login" class="btn btn-login text-white">
      </div>
    </form>
  </div>
</div>
<!-- Admin Login Form -->


<?php include $templets . "footer.php";
