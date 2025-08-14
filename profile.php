<?php
session_start();

$pageTitle = "Profile";

include "init.php";

if (isset($_SESSION["Username"])) {
  $getUserStmt = $connect->prepare("SELECT * FROM users WHERE Username = ?");
  $getUserStmt->execute(array($sessionUser));
  $userInfo = $getUserStmt->fetch();

  $userAds = getFrom("*", "items", "Member_ID = ?", [$userInfo["UserID"]], "item_ID", "DESC");
  $userComments = getFrom("*", "comments", "user_id = ?", [$userInfo["UserID"]], "comment_id", "DESC");

  $statuses = ['', 'New', 'Like New', 'Used', 'Very Old'];

?>

  <div class="profile-header">
    <div class="container text-center">
      <div class="row align-items-center">
        <div class="col-md-2 text-center text-md-start">
          <div class="avatar-placeholder rounded-circle bg-white d-flex align-items-center justify-content-center mx-auto mx-md-0"
            style="width: 100px; height: 100px; overflow: hidden;">
            <?php
            $userImage = !empty($_SESSION['UserImage'])
              ? 'uploads/profile_images/' . $_SESSION['UserImage']
              : 'uploads/profile_images/user.png';
            ?>
            <img src="<?= $userImage ?>"
              alt="Profile Image"
              style="width: 100%; height: 100%; object-fit: cover;">
          </div>
        </div>

        <div class="col-md-8">
          <h1 class="display-5 fw-bold mb-3"><?= $sessionUser ?>'s Profile</h1>
        </div>
        <div class="col-md-2 text-center text-md-end">
          <div class="d-flex justify-content-center gap-4">
            <div class="stat-box">
              <span class="badge bg-dark fs-6"><?= count($userAds) ?> Ads</span>
            </div>
            <div class="stat-box">
              <span class="badge bg-dark fs-6"><?= count($userComments) ?> Comments</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container mb-5">
    <!-- User Info Section -->
    <div class="row mb-4">
      <div class="col-md-4">
        <div class="profile-card mb-4 h-100">
          <div class="card-header-custom bg-primary text-white">
            <i class="fas fa-info-circle me-2"></i>Personal Info
          </div>
          <div class="card-body">
            <ul class="list-group list-group-flush">
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-user me-2 text-muted"></i>Username</span>
                <span class="fw-bold"><?= $userInfo["Username"] ?></span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-envelope me-2 text-muted"></i>Email</span>
                <span class="fw-bold"><?= $userInfo["Email"] ?></span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-bolt me-2 text-muted"></i>Status</span>
                <span class="badge <?= $userInfo["RegStatus"] ? 'bg-success' : 'bg-warning' ?> status-badge">
                  <?= $userInfo["RegStatus"] ? "Active" : "Pending" ?>
                </span>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fas fa-calendar-alt me-2 text-muted"></i>Member Since</span>
                <span class="fw-bold"><?= date('M d, Y', strtotime($userInfo["RegisteredDate"])) ?></span>
              </li>
            </ul>
          </div>
        </div>
      </div>

      <!-- User Ads Section -->
      <div class="col-md-8">
        <div class="profile-card">
          <div class="card-header-custom bg-warning text-dark">
            <i class="fas fa-tags me-2"></i>My Ads
          </div>
          <div class="card-body">
            <?php if (!empty($userAds)) { ?>
              <div id="adsCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                  <?php
                  $chunks = array_chunk($userAds, 3); // 3 ads per slide
                  foreach ($chunks as $index => $chunk) {
                  ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                      <div class="row g-4">
                        <?php foreach ($chunk as $ad) { ?>
                          <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0">
                              <div class="position-relative">
                                <img
                                  src="<?= !empty($ad["Image"]) ? 'uploads/items_images/' . $ad["Image"] : 'uploads/items_images/broken-image.png'; ?>"
                                  class="card-img-top item-img">
                                <span class="position-absolute top-0 end-0 m-2 badge bg-dark">
                                  <?= $statuses[$ad['Status']] ?? 'Unknown' ?>
                                </span>

                                <?= $ad["Approve"] == 0 ?
                                  "<span class='position-absolute top-0 start-0 m-2 badge bg-danger'>
                                    Not Approved
                                  </span>" :
                                  "<span class='position-absolute top-0 start-0 m-2 badge bg-success'>
                                    Approved
                                  </span>" ?>

                              </div>
                              <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= ($ad['Name']) ?></h5>
                                <p class="card-text text-muted">
                                  <?= strlen($ad['Description']) >= 95 ? substr(($ad['Description']), 0, 95) . "..." : ($ad['Description']) ?>
                                </p>
                                <div class="mt-auto">
                                  <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-primary fs-5">$<?= number_format($ad['Price'], 2) ?></span>
                                    <a href="items.php?itemId=<?= $ad['item_ID'] ?>" class="btn btn-sm btn-outline-primary">
                                      <i class="fa-solid fa-tag"></i> Show Ad
                                    </a>
                                  </div>
                                  <small class="text-muted d-block mt-1">
                                    <i class="fas fa-globe me-1"></i>
                                    <?= $ad['Country_Made'] ? $ad['Country_Made'] : "Unknown" ?>
                                  </small>
                                  <small class="text-muted d-block mt-1"><?= $ad['Add_Date'] ?></small>
                                </div>
                              </div>
                            </div>
                          </div>
                        <?php } ?>
                      </div>
                    </div>
                  <?php } ?>
                </div>
                <!-- Carousel controls -->
                <button class="carousel-control-prev carousel-dark" type="button" data-bs-target="#adsCarousel" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next carousel-dark" type="button" data-bs-target="#adsCarousel" data-bs-slide="next">
                  <span class="carousel-control-next-icon"></span>
                </button>
              </div>
            <?php } else { ?>
              <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h5 class="mt-3">No Ads Yet</h5>
                <p class="text-muted">You haven't posted any ads yet. Start selling now!</p>
                <a href="create_ad.php" class="btn btn-warning mt-2">
                  <i class="fas fa-plus me-2"></i>Create New Ad
                </a>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>

    <!-- User Comments Section -->
    <div class="row">
      <div class="col-12 mb-5">
        <div class="profile-card">
          <div class="card-header-custom bg-info text-white">
            <i class="fas fa-comments me-2"></i>My Comments
          </div>
          <div class="card-body">
            <?php if (!empty($userComments)) { ?>
              <div class="row g-4">
                <?php foreach ($userComments as $comment) { ?>
                  <div class="col-md-6">
                    <div class="comment-card p-4 rounded">
                      <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge <?= $comment['status'] ? 'bg-success' : 'bg-warning' ?>">
                          <?= $comment['status'] ? "Approved" : "Pending" ?>
                        </span>
                        <small class="text-muted"><?= $comment['comment_date'] ?></small>
                      </div>
                      <p class="mb-3">"<?= ($comment['comment']) ?>"</p>
                      <div class="d-flex justify-content-end gap-2">
                        <a href="comments.php?do=edit&comid=<?= $comment['comment_id'] ?>" class="btn btn-sm btn-outline-primary">
                          <i class="fas fa-edit"></i>
                        </a>
                        <a href="comments.php?do=delete&comid=<?= $comment['comment_id'] ?>" class="btn btn-sm btn-outline-danger confirm">
                          <i class="fas fa-trash"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                <?php } ?>
              </div>
            <?php } else { ?>
              <div class="empty-state">
                <i class="fas fa-comment-slash"></i>
                <h5 class="mt-3">No Comments Yet</h5>
                <p class="text-muted">You haven't posted any comments yet.</p>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>

  </div>

<?php } else {
  header("Location: login.php");
  exit();
}
include $templets . "footer.php"; ?>