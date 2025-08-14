<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= getTitle(isset($pageTitle) ? $pageTitle : "eCommerce"); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $css; ?>bootstrap.min.css">
  <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $css; ?>all.min.css">
  <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $css; ?>jquery-ui.css">
  <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $css; ?>jquery.selectBoxIt.css">
  <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $css; ?>jquery.tagit.css">
  <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $css; ?>tagit.ui-zendesk.css">
  <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $css; ?>style.css">
</head>

<body>
  <!-- Login/Signup / Profile & Logout Section -->
  <div class="bg-light border-bottom shadow-sm py-2">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">

      <?php if (isset($_SESSION["Username"])) {
        $userStatus = checkRegStatus($_SESSION["Username"]);

        // Get User Image From Database
        $userImage = !empty($_SESSION['UserImage']) ? 'uploads/profile_images/' . $_SESSION['UserImage'] : "uploads/profile_images/user.png";
      ?>

        <!-- Profile With Profile Image -->
        <div class="d-flex align-items-center gap-3 flex-wrap">
          <a href="profile.php" class="d-flex align-items-center gap-2 text-decoration-none profile-link">
            <?php if ($userImage) { ?>
              <img src="<?= $userImage ?>" alt="User" class="user-img">
            <?php } else { ?>
              <i class="fa-solid fa-circle-user fa-lg text-primary"></i>
            <?php } ?>
            <span class="text-dark fw-semibold"><?= $_SESSION['Username'] ?></span>
          </a>

          <a href="create_ad.php" class="btn btn-outline-dark d-flex align-items-center gap-2 profile-btn">
            <i class="fa-solid fa-bullhorn text-primary"></i>
            <span>New Ad</span>
          </a>
        </div>

        <!-- Logout Button -->
        <div class="d-flex align-items-center gap-3 flex-wrap">
          <?php if ($userStatus == 0) { ?>
            <span class="text-danger small fw-semibold">Not Approved</span>
          <?php } ?>
          <a href="logout.php" class="btn btn-sm btn-outline-danger">
            <i class="fas fa-sign-out-alt me-1"></i>Logout
          </a>
        </div>

      <?php } else { ?>
        <!-- Gest User -->
        <div class="ms-auto">
          <a href="login.php" class="btn btn-outline-primary">
            <i class="fas fa-sign-in-alt me-1"></i>Login / Signup
          </a>
        </div>
      <?php } ?>

    </div>
  </div>


  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php"><?= lang("brand_name") ?></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
        aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav ms-auto">
          <?php
          $categoryId = isset($_GET["catid"]) ? intval($_GET["catid"]) : 0;
          $categories = getFrom("ID, `Name`", "categories", "parent = ?", [0], "ID");

          foreach ($categories as $category) {
            $childCategories = getFrom("ID, `Name`", "categories", "parent = ?", [$category["ID"]], "ID");

            // IDs of subcategories
            $childIds = array_column($childCategories, "ID");

            // Check if active
            $isActive = ($categoryId === intval($category["ID"]) || in_array($categoryId, $childIds));

            // Check if Have Chileds
            if (!empty($childCategories)) { ?>
              <li class="nav-item dropdown d-flex align-items-center <?= $isActive ? 'active' : '' ?>">

                <!-- Category Name -->
                <a class="nav-link <?= $isActive ? 'active' : '' ?>"
                  href="categories.php?catid=<?= $category["ID"] ?>&pagename=<?= str_replace(' ', '-', $category["Name"]) ?>">
                  <?= $category["Name"] ?>
                </a>

                <!-- Dropdown Toggle -->
                <a class="nav-link dropdown-toggle dropdown-toggle-split <?= $isActive ? 'active' : '' ?>"
                  href="#"
                  id="navbarDropdown<?= $category["ID"] ?>"
                  role="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false">
                </a>

                <ul class="dropdown-menu" aria-labelledby="navbarDropdown<?= $category["ID"] ?>">
                  <?php foreach ($childCategories as $child) { ?>
                    <li>
                      <a class="dropdown-item <?= ($categoryId === intval($child["ID"])) ? 'active' : '' ?>"
                        href="categories.php?catid=<?= $child["ID"] ?>&pagename=<?= str_replace(' ', '-', $child["Name"]) ?>">
                        <?= $child["Name"] ?>
                      </a>
                    </li>
                  <?php } ?>
                </ul>
              </li>
            <?php
            } else { ?>
              <li class="nav-item">
                <a class="nav-link <?= $isActive ? 'active' : '' ?>"
                  href="categories.php?catid=<?= $category["ID"] ?>&pagename=<?= str_replace(' ', '-', $category["Name"]) ?>">
                  <?= $category["Name"] ?>
                </a>
              </li>
          <?php
            }
          } ?>
        </ul>
      </div>


    </div>
  </nav>