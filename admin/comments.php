<?php

/*
  ========================
  == Mange Comments Page
  == Edit | Delete | Approve
  ========================
*/

session_start();

$pageTitle = "Comments";

if (isset($_SESSION["adminUser"])) {
  include "init.php";

  $do = isset($_GET["do"]) ? $_GET["do"] : "Mange";

  switch (ucfirst(strtolower($do))) {
    // ==================Mange Page==================
    case "Mange":
      $comments = getFrom("comments.*, items.Name AS item_name, users.Username AS member", 
                          "comments 
                            INNER JOIN items ON items.Item_ID = comments.item_id
                            INNER JOIN users ON users.UserID = comments.user_id", 
                          "1=1", [], "comment_id", "DESC");

      if ($comments) {
?>

        <br>
        <h1 class="text-center">Manage Comments</h1>
        <div class="container">
          <div class="row g-3">
            <?php foreach ($comments as $comment) { ?>
              <div class="col-md-6">
                <div class="card shadow-sm mb-3">
                  <div class="card-body">
                    <h5 class="card-title"><i class="fa fa-quote-left me-2 text-muted"></i><?= ($comment['member']) ?> on <strong><?= ($comment['item_name']) ?></strong></h5>
                    <p class="card-text">"<?= nl2br(($comment['comment'])) ?>"</p>
                    <small class="text-muted">Posted on <?= $comment['comment_date'] ?></small>
                    <div class="mt-3 d-flex gap-2">
                      <a href="comments.php?do=edit&comid=<?= $comment['comment_id'] ?>" class="btn btn-sm btn-success">
                        <i class="fa fa-edit"></i> Edit
                      </a>
                      <a href="comments.php?do=delete&comid=<?= $comment['comment_id'] ?>" class="btn btn-sm btn-danger confirm">
                        <i class="fa fa-trash"></i> Delete
                      </a>
                      <?php if ($comment['status'] == 0) { ?>
                        <a href="comments.php?do=approve&comid=<?= $comment['comment_id'] ?>" class="btn btn-sm btn-primary">
                          <i class="fa fa-check"></i> Approve
                        </a>
                      <?php } ?>
                    </div>
                  </div>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>

      <?php } else { ?>
        <div class="container">
          <div class="alert alert-warning d-flex align-items-center justify-content-center gap-2 mt-5 shadow-sm rounded-3" role="alert" style="font-size: 1.1rem;">
            <i class="fa fa-info-circle me-2"></i>
            <div>No comments to show.</div>
          </div>
        </div>
      <?php }
      break;
    // ==================Mange Page==================

    // ==================Edit Page==================
    case "Edit":
      $comId = isset($_GET["comid"]) && is_numeric($_GET["comid"]) ? intval($_GET["comid"]) : 0;
      $stmt = $connect->prepare("SELECT comment FROM comments WHERE comment_id = ?");
      $stmt->execute([$comId]);
      $comment = $stmt->fetch();

      if ($stmt->rowCount() > 0) {
      ?>
        <div class="edit-page">
          <h1>Edit Comment</h1>
          <form action="?do=Update" method="POST">
            <input type="hidden" name="comid" value="<?= $comId ?>">
            <div class="mb-3">
              <label for="comment" class="form-label">Comment</label>
              <textarea name="comment" id="comment" class="form-control" rows="5" required><?= $comment['comment'] ?>
              </textarea>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
          </form>
          <br>
        </div>
<?php
      } else {
        RedirectPage("No such ID", "comments.php", "danger");
      }
      break;
    // ==================Edit Page==================

    // ==================Update Page==================
    case "Update":
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $comId = $_POST['comid'];
        $comment = $_POST['comment'];

        $stmt = $connect->prepare("UPDATE comments SET comment = ? WHERE comment_id = ?");
        $stmt->execute([$comment, $comId]);

        RedirectPage("<strong>Success!</strong> Comment updated.", "comments.php", "success");
      } else {
        RedirectPage("You can't access this page directly");
      }
      break;
    // ==================Update Page==================

    // ==================Delete Page==================
    case "Delete":
      $comId = isset($_GET["comid"]) && is_numeric($_GET["comid"]) ? intval($_GET["comid"]) : 0;
      $check = CheckItem("comment_id", "comments", $comId);

      if ($check > 0) {
        $stmt = $connect->prepare("DELETE FROM comments WHERE comment_id = ?");
        $stmt->execute([$comId]);

        RedirectPage("<strong>Success!</strong> Comment deleted.", "comments.php", "success");
      } else {
        RedirectPage("No such ID", "comments.php", "danger");
      }
      break;
    // ==================Delete Page==================

    // ==================Approve Page==================
    case "Approve":
      $comId = isset($_GET["comid"]) && is_numeric($_GET["comid"]) ? intval($_GET["comid"]) : 0;
      $check = CheckItem("comment_id", "comments", $comId);

      if ($check > 0) {
        $stmt = $connect->prepare("UPDATE comments SET `status` = 1 WHERE comment_id = ?");
        $stmt->execute([$comId]);

        RedirectPage("<strong>Success!</strong> Comment approved.", "comments.php", "success");
      } else {
        RedirectPage("No such ID", "comments.php", "danger");
      }
      break;
    // ==================Approve Page==================

    default:
      echo "Error 404: Page not found";
  }

  include $templets . "footer.php";
} else {
  header("Location: index.php");
  exit();
}
