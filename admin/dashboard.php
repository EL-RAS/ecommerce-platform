<?php
ob_start();
session_start();

if (isset($_SESSION["adminUser"])) {
  $pageTitle = "Dashboard";

  include "init.php";
  // ==================Dashboard Page================== 
?>

  <div class="container dashboard mt-4">
    <h1 class="text-center mb-4">Admin Dashboard</h1>

    <!-- Stats Cards -->
    <div class="row text-center">
      <div class="col-md-3">
        <div class="card text-white bg-primary mb-3 shadow-sm rounded d-flex flex-row align-items-center">
          <div class="p-3">
            <i class="fa fa-users fa-2x"></i>
          </div>
          <div class="card-body text-start">
            <h5 class="card-title mb-1">Total Members</h5>
            <p class="card-text fs-4 m-0">
              <a class="text-white text-decoration-none" href="members.php"><?= countItems("UserID", "users", "GroupID = 0") ?></a>
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card text-white bg-success mb-3 shadow-sm rounded d-flex flex-row align-items-center">
          <div class="p-3">
            <i class="fa fa-user-clock fa-2x"></i>
          </div>
          <div class="card-body text-start">
            <h5 class="card-title mb-1">Pending Members</h5>
            <p class="card-text fs-4 m-0">
              <a class="text-white text-decoration-none" href="members.php?do=Mange&page=pending"><?= countItems("UserID", "users", "RegStatus = 0") ?></a>
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card text-white bg-warning mb-3 shadow-sm rounded d-flex flex-row align-items-center">
          <div class="p-3">
            <i class="fa fa-box-open fa-2x"></i>
          </div>
          <div class="card-body text-start">
            <h5 class="card-title mb-1">Total Items</h5>
            <p class="card-text fs-4 m-0">
              <a class="text-white text-decoration-none" href="items.php"><?= countItems("item_ID", "items") ?></a>
            </p>
          </div>
        </div>
      </div>
      
      <div class="col-md-3">
        <div class="card text-white bg-danger mb-3 shadow-sm rounded d-flex flex-row align-items-center">
          <div class="p-3">
            <i class="fa fa-comments fa-2x"></i>
          </div>
          <div class="card-body text-start">
            <h5 class="card-title mb-1">Total Comments</h5>
            <p class="card-text fs-4 m-0">
              <a class="text-white text-decoration-none" href="comments.php"><?= countItems("comment_id", "comments") ?></a>
            </p>
          </div>
        </div>
      </div>
    </div>
    <!-- Stats Cards -->

    <!-- Latest Data -->
    <div class="row mt-4 latest">
      <!-- Latest Users -->
      <div class="col-md-6">
        <div class="card shadow-sm rounded">
          <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span><i class="fa fa-users me-2"></i> Latest Registered Users</span>
            <button class="btn btn-sm btn-light toggle-list" data-target="#latest-users-list">
              <i class="fa fa-minus"></i>
            </button>
          </div>
          <ul class="list-group list-group-flush">
            <?php
            $latestUsers = latestItems("UserID, Username, RegStatus", "users", "UserID", "GroupID = 0");

            foreach ($latestUsers as $user) { ?>
              <li class='list-group-item d-flex justify-content-between align-items-center'>
                <span><?= $user["Username"] ?></span>

                <div class="btn-group gap-1">
                  <?php if ($user["RegStatus"] == 0) { ?>
                    <a href="members.php?do=activate&userid=<?= $user["UserID"] ?>"
                      class="btn btn-sm btn-outline-primary">
                      <i class="fa-solid fa-check"></i> Activate
                    </a>
                  <?php } ?>
                  <a href="members.php?do=edit&userid=<?= $user["UserID"] ?>" class="btn btn-sm btn-outline-success">
                    <i class="fa fa-edit"></i> Edit
                  </a>
                </div>
              </li>
            <?php } ?>
          </ul>
        </div>
      </div>
      <!-- Latest Users -->

      <!-- Latest Items -->
      <div class="col-md-6">
        <div class="card shadow-sm rounded">
          <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span><i class="fa fa-tag me-2"></i> Latest Items</span>
            <button class="btn btn-sm btn-light toggle-list" data-target="#latest-items-list">
              <i class="fa fa-minus"></i>
            </button>
          </div>
          <ul class="list-group list-group-flush">
            <?php
            $latestItems = latestItems("Name, item_ID, Approve", "items", "item_ID");
            foreach ($latestItems as $item) { ?>
              <li class='list-group-item d-flex justify-content-between align-items-center'>
                <span><?= $item["Name"] ?></span>

                <div class="btn-group gap-1">
                  <?php if ($item["Approve"] == 0) { ?>
                    <a href="items.php?do=Approve&itemId=<?= $item["item_ID"] ?>"
                      class="btn btn-sm btn-outline-primary">
                      <i class="fa-solid fa-check"></i> Approve
                    </a>
                  <?php } ?>
                  <a href="items.php?do=edit&itemId=<?= $item["item_ID"] ?>" class="btn btn-sm btn-outline-success">
                    <i class="fa fa-edit"></i> Edit
                  </a>
                </div>
              </li>
            <?php } ?>
          </ul>
        </div>
      </div>
      <!-- Latest Items -->

      <!-- Latest Comments -->
      <div class="col-md-6">
        <div class="card shadow-sm rounded">
          <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span><i class="fa fa-tag me-2"></i> Latest Comments</span>
            <button class="btn btn-sm btn-light toggle-list" data-target="#latest-items-list">
              <i class="fa fa-minus"></i>
            </button>
          </div>
          <ul class="list-group list-group-flush">
            <?php
            $latestComments = latestItems(
              "comments.*, users.Username, items.Name AS item_name",
              "comments 
                                            INNER JOIN users ON comments.user_id = users.UserID
                                            INNER JOIN items ON comments.item_id = items.item_ID",
              "comment_id"
            );

            foreach ($latestComments as $comment) {?>
              <li class="list-group-item comment-bubble">
                <div class="comment-author text-start fw-bold"><?= $comment["Username"] ?></div>
                <div class="comment-body">
                  <p class="mb-2"><?= substr($comment["comment"], 0, 100) ?>...</p>
                  <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">On: <?= $comment["item_name"] ?></small>
                    <div class="btn-group gap-1">
                      <?php if ($comment['status'] == 0) { ?>
                        <a href="comments.php?do=approve&comid=<?= $comment['comment_id'] ?>"
                          class="btn btn-sm btn-outline-primary" title="Approve">
                          <i class="fa-solid fa-check"></i> Approve
                        </a>
                      <?php } ?>
                      <a href="comments.php?do=edit&comid=<?= $comment['comment_id'] ?>"
                        class="btn btn-sm btn-outline-success" title="Edit">
                        <i class="fa fa-edit"></i> Edit
                      </a>
                      <a href="comments.php?do=delete&comid=<?= $comment['comment_id'] ?>"
                        class="btn btn-sm btn-outline-danger confirm" title="Delete">
                        <i class="fa fa-trash"></i> Delete
                      </a>
                    </div>
                  </div>
                </div>
              </li>

            <?php } ?>
          </ul>
        </div>
      </div>
      <!-- Latest Comments -->
    </div>
    <!-- Latest Data -->
  </div>

<?php
  // ==================Dashboard Page==================
  include $templets . "footer.php";
} else {
  header("Location: index.php");
  exit();
}
ob_end_flush();
