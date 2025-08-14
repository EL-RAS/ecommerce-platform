<?php

/*
  ========================
  == Mange Members Page
  == Add | Edit | Delete
  ========================
  */

session_start();

$pageTitle = "Members";

if (isset($_SESSION["adminUser"])) {
  include "init.php";

  $do = isset($_GET["do"]) ? $_GET["do"] : "Mange";

  // Enter into Selected page if it exist
  switch (ucfirst(strtolower($do))) {
    // ==================Mange Page==================
    case "Mange":
      $condition = "AND 1=1";
      if (isset($_GET["page"]) && strtolower($_GET["page"]) == "pending") {
        $condition = "AND RegStatus = 0";
      }
      $records = getFrom(
        "UserID, Username, Email, FullName, RegStatus, RegisteredDate, profile_image",
        "users",
        "GroupID = 0 $condition",
        [],
        "UserID",
        "DESC"
      );

?>
      <br>
      <h1 class='text-center'>Mange Members</h1>
      <div class="container">
        <?php if ($records) { ?>
          <div class="table-responsive">
            <table class="main-table table table-hover table-striped table-bordered align-middle shadow-sm rounded">
              <thead>
                <tr>
                  <th>#ID</th>
                  <th>Profile</th>
                  <th>Username</th>
                  <th>Email</th>
                  <th>Full Name</th>
                  <th>Registered Date</th>
                  <th>Control</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($records as $record) {
                  $profileImage = !empty($record["profile_image"])
                    ? "../uploads/profile_images/" . $record["profile_image"]
                    : "../uploads/profile_images/user.png";
                ?>
                  <tr>
                    <td><?= $record["UserID"] ?></td>
                    <td>
                      <img src="<?= htmlspecialchars($profileImage) ?>"
                        alt="Profile Image"
                        class="rounded-circle shadow-sm"
                        style="width: 50px; height: 50px; object-fit: cover;">
                    </td>
                    <td><?= $record["Username"] ?></td>
                    <td><?= $record["Email"] ?></td>
                    <td><?= $record["FullName"] ?></td>
                    <td><?= $record["RegisteredDate"] ?></td>
                    <td>
                      <a href="members.php?do=edit&userid=<?= $record["UserID"] ?>" class="btn btn-success">
                        <i class="fa fa-edit"></i> Edit
                      </a>
                      <a href="members.php?do=delete&userid=<?= $record["UserID"] ?>" class="btn btn-danger confirm">
                        <i class="fa fa-close"></i> Delete
                      </a>
                      <?php
                      if ($record["RegStatus"] == 0) { ?>
                        <a href="members.php?do=activate&userid=<?= $record["UserID"] ?>" class="btn btn-primary">
                          <i class="fa-solid fa-check"></i> Activate
                        </a>
                      <?php } ?>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        <?php } else { ?>
          <div class="container">
            <div class="alert alert-warning d-flex align-items-center justify-content-center gap-2 mt-5 shadow-sm rounded-3" role="alert" style="font-size: 1.1rem;">
              <i class="fa fa-info-circle me-2"></i>
              <div>No Members to show.</div>
            </div>
          </div>
        <?php } ?>

        <a href='members.php?do=Add' class="btn btn-primary add-member-btn">
          <i class="fa fa-plus"></i> Add new member
        </a>
        <br>

      </div>


    <?php
      break;
    // ==================Mange Page==================

    // ==================Add Page==================
    case "Add": ?>
      <div class="edit-page">
        <h1>Add Members</h1>

        <form action="?do=Insert" method="POST" enctype="multipart/form-data">
          <!-- Username Field -->
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" autocomplete="off"
              placeholder="Username" required />
          </div>
          <!-- Username Field -->

          <!-- Password Field -->
          <div class="mb-3 position-relative">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
              <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
              <span class="input-group-text">
                <i class="fa-solid fa-eye toggle-password" style="cursor: pointer;"></i>
              </span>
            </div>
          </div>
          <!-- Password Field -->

          <!-- Email Field -->
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Email" required />
          </div>
          <!-- Email Field -->

          <!-- FullName Field -->
          <div class="mb-3">
            <label for="fullname" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Full Name" required />
          </div>
          <!-- FullName Field -->

          <!-- Profile Image Field -->
          <div class="mb-3">
            <label for="profile_image" class="form-label">Profile Image</label>
            <input type="file" class="form-control" id="profile_image" name="profile_image" />
          </div>
          <!-- Profile Image Field -->

          <button type="submit" class="btn btn-primary">Add</button>
        </form>
        <br>
      </div>
      <?php
      break;
    // ==================Add Page==================

    // ==================Insert Page==================
    case "Insert":
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<br><h1 class='text-center'>Insert Members</h1>";
        echo "<div class='container mt-4'>";

        // Get Variables From The Form
        // Profile Image (file) Varibles
        $profileImageName = $_FILES["profile_image"]["name"];
        $profileImageSize = $_FILES["profile_image"]["size"];
        $profileImageTmp = $_FILES["profile_image"]["tmp_name"];
        $profileImageType = $_FILES["profile_image"]["type"];
        // Allowed Images Types
        $profileImageExtensions = ["jpeg", "jpg", "png", "gif"];
        $profileImageParts = explode(".", $profileImageName);
        $getProfileImageExtension = strtolower(end($profileImageParts));

        // Normal User Data (string, int, mail)
        $userName = $_POST["username"];
        $password = $_POST["password"];
        $email = $_POST["email"];
        $fullName = $_POST["fullname"];

        $hashedPass = sha1($password);

        // Check Fields Error
        $formErrors = [];

        if (strlen($userName) < 3) {
          $formErrors[] = empty($userName) ? "Username can't be <strong>empty</strong>" :
            "Username can't be less than <strong>3 characters</strong>";
        }
        if (strlen($userName) > 20) {
          $formErrors[] = "Username can't be more than <strong>20 characters</strong>";
        }
        if (empty($password)) {
          $formErrors[] = "Password can't be <strong>empty</strong>";
        }
        if (empty($email)) {
          $formErrors[] = "Email can't be <strong>empty</strong>";
        }
        if (empty($fullName)) {
          $formErrors[] = "Full Name can't be <strong>empty</strong>";
        }
        if (!empty($profileImageName) && !in_array($getProfileImageExtension, $profileImageExtensions)) {
          $formErrors[] = "This image extension is not <strong>Allowed</strong>";
        }
        if ($profileImageSize > 5242880) {
          $formErrors[] = "Profile Image Can't be Larger Than <strong>5MB</strong>";
        }

        // Print All Errors
        if (!empty($formErrors)) {
          $allErrors = implode("<br>", $formErrors);
          RedirectPage($allErrors, "back", "danger", 8);
        }

        // If no errors => Insert
        if (empty($formErrors)) {
          if (empty($profileImageName)) {
            $profileImage = "";
          } else {
            $profileImage = rand(0, 10203040) . "_" . $profileImageName;
            move_uploaded_file($profileImageTmp, "../uploads/profile_images/" . $profileImage);
          }

          $checkUsername = CheckItem("Username", "users", $userName);

          if ($checkUsername) {
            RedirectPage("This user name is alrady exist", "members.php");
          } else {
            $stmt = $connect->prepare("INSERT INTO users 
            (Username, Password, Email, FullName, RegStatus ,RegisteredDate, profile_image) 
            VALUES (?, ?, ?, ?, 1, now(), ?)");
            $stmt->execute([$userName, $hashedPass, $email, $fullName, $profileImage]);

            RedirectPage("<strong>Success!</strong> " . $stmt->rowCount() . " record Inserted.", "members.php", "success");
          }
        }
      } else {
        RedirectPage("You can't access this page directly");
      }

      echo "</div>";
      break;
    // ==================Insert Page==================

    // ==================Edit Page==================
    case "Edit":
      $userId = isset($_GET["userid"]) && is_numeric($_GET["userid"]) ? intval($_GET["userid"]) : 0;
      $stmt = $connect->prepare("SELECT * FROM users WHERE UserID = ? LIMIT 1");
      $stmt->execute(array($userId));
      $row = $stmt->fetch();
      $count = $stmt->rowCount();

      if ($count > 0) { ?>
        <div class="edit-page">
          <h1>Edit Members</h1>

          <form action="?do=Update" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="userId" value="<?= $userId; ?>">

            <!-- Username Field -->
            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <input type="text" class="form-control" id="username" name="username" autocomplete="off"
                value="<?= $row['Username']; ?>" required />
            </div>
            <!-- Username Field -->

            <!-- Password Field -->
            <div class="mb-3">
              <input type="hidden" name="oldpass" value="<?= $row['Password']; ?>">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" autocomplete="new-password"
                placeholder="Leave this fieldif you don't want change password" />
            </div>
            <!-- Password Field -->

            <!-- Email Field -->
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email" value="<?= $row['Email']; ?>" required />
            </div>
            <!-- Email Field -->

            <!-- FullName Field -->
            <div class="mb-3">
              <label for="fullname" class="form-label">Full Name</label>
              <input type="text" class="form-control" id="fullname" name="fullname" value="<?= $row['FullName']; ?>" required />
            </div>
            <!-- FullName Field -->

            <!-- Profile Image Field -->
            <div class="mb-3">
              <label for="profile_image" class="form-label d-block">Profile Image</label>

              <div class="d-flex align-items-center gap-2">
                <?php if (!empty($row['profile_image'])): ?>
                  <img src="../uploads/profile_images/<?= $row['profile_image'] ?>"
                    alt="Profile Image"
                    class="img-thumbnail"
                    style="width: 100px; height: 100px; border-radius: 50%;">
                <?php endif; ?>

                <input type="hidden" name="old_profile_image" value="<?= $row['profile_image']; ?>">
                <input type="file" class="form-control" id="profile_image" name="profile_image" />
              </div>
            </div>
            <!-- Profile Image Field -->

            <button type="submit" class="btn btn-primary">Save Changes</button>
          </form>
          <br>
        </div>
<?php
      } else {
        RedirectPage("There IS No Such ID");
      }
      break;
    // ==================Edit Page==================

    // ==================Update Page==================
    case "Update":

      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<br><h1 class='text-center'>Update Members</h1>";
        echo "<div class='container mt-4'>";
        // Get Variables From The Form
        // Profile Image (file) Varibles
        $profileImageName = $_FILES["profile_image"]["name"];
        $profileImageSize = $_FILES["profile_image"]["size"];
        $profileImageTmp = $_FILES["profile_image"]["tmp_name"];
        $profileImageType = $_FILES["profile_image"]["type"];
        // Allowed Images Types
        $profileImageExtensions = ["jpeg", "jpg", "png", "gif"];
        $profileImageParts = explode(".", $profileImageName);
        $getProfileImageExtension = strtolower(end($profileImageParts));

        // Normal User Data (string, int, mail)
        $id = $_POST["userId"];
        $userName = $_POST["username"];
        $email = $_POST["email"];
        $fullName = $_POST["fullname"];
        $oldProfileImage = $_POST["old_profile_image"];

        // Password Trick
        $password = empty($_POST["password"]) ? $_POST["oldpass"] : sha1($_POST["password"]);

        // Check Fields Error
        $formErrors = [];

        if (strlen($userName) < 3) {
          $formErrors[] = empty($userName) ? "Username can't be <strong>empty</strong>" :
            "Username can't be less than <strong>3 characters</strong>";
        }
        if (strlen($userName) > 20) {
          $formErrors[] = "Username can't be more than <strong>20 characters</strong>";
        }
        if (empty($email)) {
          $formErrors[] = "Email can't be <strong>empty</strong>";
        }
        if (empty($fullName)) {
          $formErrors[] = "Full Name can't be <strong>empty</strong>";
        }
        if (!empty($profileImageName) && !in_array($getProfileImageExtension, $profileImageExtensions)) {
          $formErrors[] = "This extension is not <strong>Allowed</strong>";
        }
        if ($profileImageSize > 5242880) {
          $formErrors[] = "Profile Image Can't be Larger Than <strong>5MB</strong>";
        }

        // Print All Errors
        // foreach ($formErrors as $error) {
        //   echo "
        //     <div class='alert alert-danger alert-dismissible fade custom-alert show' role='alert'>
        //         <strong>Error!</strong> $error
        //         <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        //     </div>";
        // }
        if (!empty($formErrors)) {
          $allErrors = implode("<br>", $formErrors);
          RedirectPage($allErrors, "members.php", "danger", 8);
        }

        // // If no errors => update
        if (empty($formErrors)) {
          if (empty($profileImageName)) {
            $profileImage = $oldProfileImage;
          } else {
            // delete old image if exist
            if (!empty($oldProfileImage) && file_exists("../uploads/profile_images/" . $oldProfileImage)) {
              unlink("../uploads/profile_images/" . $oldProfileImage);
            }
            // uploade new image
            $profileImage = rand(0, 10203040) . "_" . $profileImageName;
            move_uploaded_file($profileImageTmp, "../uploads/profile_images/" . $profileImage);
          }

          $checkUsername = CheckItem("Username", "users", $userName, "UserID <> $id");

          if ($checkUsername) {
            RedirectPage("This user name is alrady exist", "members.php");
          } else {
            $stmt = $connect->prepare("UPDATE users 
            SET Username = ?, Email = ?, FullName = ?, `Password` = ?, profile_image = ? 
            WHERE UserID = ?");
            $stmt->execute([$userName, $email, $fullName, $password, $profileImage, $id]);

            RedirectPage("<strong>Success!</strong> " . $stmt->rowCount() . " record updated.", "members.php", "success");
          }
        }
      } else {
        RedirectPage("You can't access this page directly");
      }

      echo "</div>";
      break;
    // ==================Update Page==================

    // ==================Delete Page==================
    case "Delete":
      echo "<br><h1 class='text-center'>Delete Members</h1>";
      echo "<div class='container mt-4'>";

      $userId = isset($_GET["userid"]) && is_numeric($_GET["userid"]) ? intval($_GET["userid"]) : 0;
      $checkUser = CheckItem("UserID", "users", $userId);

      if ($checkUser > 0) {
        $stmt = $connect->prepare("DELETE FROM users WHERE UserID = ? ");
        $stmt->execute(array($userId));

        RedirectPage("<strong>Success!</strong> " . $stmt->rowCount() . " record Deleted.", "members.php", "success");
      } else {
        RedirectPage("There IS No Such ID");
      }
      echo "</div>";
      break;
    // ==================Delete Page==================

    // ==================Activate Page==================
    case "Activate":
      echo "<br><h1 class='text-center'>Activate Members</h1>";
      echo "<div class='container mt-4'>";

      $userId = isset($_GET["userid"]) && is_numeric($_GET["userid"]) ? intval($_GET["userid"]) : 0;
      $checkUser = CheckItem("UserID", "users", $userId);

      if ($checkUser > 0) {
        $stmt = $connect->prepare("UPDATE users SET RegStatus = 1 WHERE UserID = ? ");
        $stmt->execute(array($userId));

        RedirectPage("<strong>Success!</strong> " . $stmt->rowCount() . " record Updated.", "back", "success");
      } else {
        RedirectPage("There IS No Such ID");
      }
      echo "</div>";
      break;
    // ==================Activate Page==================

    default:
      echo "Error: 404";
  }

  include $templets . "footer.php";
} else {
  header("Location: index.php");
  exit();
}
