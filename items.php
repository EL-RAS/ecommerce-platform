<?php
session_start();

$pageTitle = "Show Item";

include "init.php";

$itemId = isset($_GET["itemId"]) && is_numeric($_GET["itemId"]) ? intval($_GET["itemId"]) : 0;
$stmt = $connect->prepare("SELECT 
                            items.*, 
                            categories.Name AS category_name, 
                            users.Username AS member_name
                          FROM 
                            items 
                          INNER JOIN
                            categories
                          ON 
                            categories.ID = items.Cat_ID
                          INNER JOIN
                            users
                          ON 
                            users.UserID = items.Member_ID 
                          WHERE 
                            item_ID = ?
                          AND 
                            Approve = 1");
$stmt->execute(array($itemId));
$row = $stmt->fetch();
$count = $stmt->rowCount();

if ($count > 0) {
  $statuses = ['', 'New', 'Like New', 'Used', 'Very Old'];
  $itemStatus = $statuses[$row['Status']] ?? 'Unknown';
  $itemImage = !empty($row["Image"])
    ? 'uploads/items_images/' . $row["Image"]
    : 'uploads/items_images/broken-image.png';
?>

  <div class="container py-5">
    <div class="product-section p-4">
      <div class="row g-4">
        <!-- Product Images -->
        <div class="col-lg-6">
          <div class="position-relative">
            <img src="<?= $itemImage ?>"
              class="product-image w-100"
              alt="<?= $row['Name'] ?>">
            <span class="badge bg-success badge-status position-absolute top-0 end-0 m-3">
              <?= $itemStatus ?>
            </span>
          </div>
        </div>

        <!-- Product Details -->
        <div class="col-lg-6">
          <h1 class="product-title"><?= $row['Name'] ?></h1>

            <div class="product-price text-primary">$<?= number_format($row['Price'], 2) ?></div>

          <div class="product-meta mb-4">
            <div class="meta-item">
              <div class="meta-label">Category</div>
              <div class="meta-value"><?= $row['category_name'] ?></div>
            </div>
            <div class="meta-item">
              <div class="meta-label">Seller</div>
              <div class="meta-value"><?= $row['member_name'] ?></div>
            </div>
            <div class="meta-item">
              <div class="meta-label">Country</div>
              <div class="meta-value"><?= $row['Country_Made'] ?: 'Not specified' ?></div>
            </div>
            <div class="meta-item">
              <div class="meta-label">Added Date</div>
              <div class="meta-value"><?= date('F j, Y', strtotime($row['Add_Date'])) ?></div>
            </div>
            <div class="meta-item">
              <div class="meta-label">Tags</div>
              <?php
              $allTags = explode(",", $row["tags"]);
              foreach ($allTags as $tag) {
                if (!empty($tag)) { ?>
                  <a href="tags.php?tagname=<?= strtolower($tag) ?>"
                    class="btn btn-outline-primary btn-sm text-decoration-none mt-2">
                    <?= ucfirst($tag) ?>
                  </a>
              <?php }
              } ?>
            </div>
          </div>
      </div>

      <!-- Product Description -->
      <div class="row mt-5">
        <div class="col-12">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <h3 class="card-title mb-4">Description</h3>
              <div class="product-description">
                <?= nl2br($row['Description']) ?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Comments Section -->
      <div class="comment-section">
        <h3 class="mb-4">Comments</h3>

        <?php if (isset($_SESSION["Username"])) { ?>
          <!-- Comment Form -->
          <div class="comment-form">
            <form action="<?= $_SERVER["PHP_SELF"] . '?itemId=' . $itemId ?>" method="post">
              <div class="mb-3">
                <label for="comment" class="form-label">Your Comment</label>
                <textarea name="comment" id="comment" class="form-control"
                  placeholder="Share your thoughts about this product..." required></textarea>
              </div>
              <input type="submit" value="Post Comment" class="btn btn-primary">
            </form>
          </div>

          <?php
          if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["comment"])) {
            // Insert Comments in to database
            $comment = filter_var($_POST["comment"], FILTER_SANITIZE_STRING);
            $userId = $_SESSION["UserId"];
            $ItemId = $row["item_ID"];

            if (!empty($comment)) {
              $commentStmt = $connect->prepare("INSERT INTO comments 
              (comment, `status`, comment_date, item_id, user_id) VALUES (?, 0, now(), ?, ?)");
              $commentStmt->execute([$comment, $itemId, $userId]);

              RedirectPage("Your comment has been posted!", "back", "success");
            }
          }
          ?>


          <!-- Existing Comments -->
          <?php
          $itemComments = getFrom(
            "comments.*, users.Username AS user_name",
            "comments INNER JOIN users ON users.UserID = comments.user_id",
            "item_id = ? AND `status` = ?",
            [$itemId, 1],
            "comment_id",
            "DESC"
          );
          ?>
          <div class="mt-5">
            <h4 class="mb-4">Customer Reviews</h4>

            <!-- Show Comments From Database -->
            <?php foreach ($itemComments as $itemComment) { ?>
              <div class="card mb-3">
                <div class="card-body">
                  <div class="d-flex justify-content-between mb-2">
                    <h5 class="card-title"><?= $itemComment["user_name"] ?></h5>
                    <small class="text-muted"><?= $itemComment['comment_date'] ?></small>
                  </div>

                  <p class="card-text"><?= $itemComment["comment"] ?></p>
                </div>
              </div>
            <?php } ?>
          </div>
        <?php } else { ?>
          <!-- Login Prompt -->
          <div class="login-prompt">
            <p>Please <a href="login.php">login</a> or <a href="login.php">register</a> to post a comment</p>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

<?php } else {
  RedirectPage("There IS No Such ID Or Item Not Approved", "back", "danger", 5);
}

include $templets . "footer.php";
?>