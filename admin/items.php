<?php
/* 
    Items => [ Mange | Add | Insert | Edit | Update | Delete | Approve ]
  */

session_start();

$pageTitle = "Items";

if (isset($_SESSION["adminUser"])) {
  include "init.php";

  $do = isset($_GET["do"]) ? $do = $_GET["do"] : $do = "Mange";

  // If the page is exist
  switch (ucfirst(strtolower($do))) {
    // ==================Mange Page==================
    case "Mange":
      // Select Sort Items Style
      $sort = (isset($_GET["sort"]) && in_array($_GET["sort"], ["ASC", "DESC"])) ? $_GET["sort"] : "DESC";

      $items = getFrom(
        "items.*, users.Username AS MemberName, categories.Name AS CategoryName",
        "items 
                          INNER JOIN users ON items.Member_ID = users.UserID 
                          INNER JOIN categories ON items.Cat_ID = categories.ID",
        "1=1",
        [],
        "item_ID",
        $sort
      );

      $statuses = ['', 'New', 'Like New', 'Used', 'Very Old'];

?>
      <div class="container mt-4">
        <h1 class="text-center mb-4">Manage Items</h1>

        <?php if ($items) { ?>
          <!-- Sorting Buttons -->
          <div class="d-flex justify-content-end">
            <div class="btn-group">
              <a href="items.php?do=Mange&sort=DESC" class="btn btn-outline-primary <?= $sort == 'DESC' ? 'active' : '' ?>">
                <i class="fas fa-sort-numeric-down"></i> Newest First
              </a>
              <a href="items.php?do=Mange&sort=ASC" class="btn btn-outline-primary <?= $sort == 'ASC' ? 'active' : '' ?>">
                <i class="fas fa-sort-numeric-up"></i> Oldest First
              </a>
            </div>
          </div>
          <!-- Sorting Buttons -->

          <!-- Items Table -->
          <div class="table-responsive">
            <table class="main-table table table-hover table-striped table-bordered align-middle shadow-sm rounded">
              <thead>
                <tr>
                  <th>#ID</th>
                  <th>Image</th>
                  <th>Name</th>
                  <th>Price</th>
                  <th>Country</th>
                  <th>Status</th>
                  <th>Member</th>
                  <th>Category</th>
                  <th>Adding Date</th>
                  <th>Control</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($items as $item): ?>
                  <tr>
                    <td><?= $item['item_ID'] ?></td>
                    <td class="text-center">
                      <?php
                      $itemImage = !empty($item['Image'])
                        ? '../uploads/items_images/' . $item['Image']
                        : '../uploads/items_images/broken-image.png';
                      ?>
                      <div class="rounded-circle bg-white d-flex align-items-center justify-content-center mx-auto"
                        style="width: 50px; height: 50px; overflow: hidden;">
                        <img src="<?= $itemImage ?>"
                          alt="Product Image"
                          style="width: 100%; height: 100%; object-fit: cover;">
                      </div>
                    </td>
                    <td><?= $item['Name'] ?></td>
                    <td>$<?= number_format($item['Price'], 2) ?></td>
                    <td><?= $item['Country_Made'] ? $item["Country_Made"] : "Unknown" ?></td>
                    <td><?= $statuses[$item['Status']]; ?></td>
                    <td><?= $item['MemberName'] ?></td>
                    <td><?= $item['CategoryName'] ?></td>
                    <td><?= $item['Add_Date'] ?></td>
                    <td>
                      <a href="items.php?do=Edit&itemId=<?= $item['item_ID'] ?>" class="btn btn-sm btn-success me-1">
                        <i class="fas fa-edit"></i> Edit
                      </a>
                      <a href="items.php?do=Delete&itemId=<?= $item['item_ID'] ?>" class="btn btn-sm btn-danger confirm me-1">
                        <i class="fas fa-trash"></i> Delete
                      </a>
                      <?php if ($item["Approve"] == 0) { ?>
                        <a href="items.php?do=Approve&itemId=<?= $item['item_ID'] ?>" class="btn btn-sm btn-primary me-1">
                          <i class="fa-regular fa-circle-check"></i> Approve
                        </a>
                      <?php } ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <!-- Items Table -->
        <?php } else { ?>
          <div class="container">
            <div class="alert alert-warning d-flex align-items-center justify-content-center gap-2 mt-5 shadow-sm rounded-3" role="alert" style="font-size: 1.1rem;">
              <i class="fa fa-info-circle me-2"></i>
              <div>No Items to show.</div>
            </div>
          </div>
        <?php } ?>

        <a href="items.php?do=Add" class="btn btn-primary">
          <i class="fas fa-plus"></i> Add New Item
        </a>
      </div>
      <br>
    <?php
      break;
    // ==================Mange Page==================

    // ==================Add Page==================
    case "Add": ?>
      <div class="edit-page container mt-4">
        <h1 class="mb-4">Add Item</h1>

        <form action="?do=Insert" method="POST" enctype="multipart/form-data">
          <!-- Name Field -->
          <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Item Name" required>
          </div>
          <!-- Name Field -->

          <!-- Description Field -->
          <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" placeholder="Item Description" rows="3"></textarea>
          </div>
          <!-- Description Field -->

          <!-- Price Field -->
          <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" class="form-control" id="price" name="price" placeholder="Item Price" min="0" step="0.01" required>
          </div>
          <!-- Price Field -->

          <!-- Country Made Field -->
          <div class="mb-3">
            <label for="country" class="form-label">Country Made</label>
            <input type="text" class="form-control" id="country" name="country" placeholder="Country of Origin">
          </div>
          <!-- Country Made Field -->

          <!-- Status Field -->
          <div class="mb-4">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status" required>
              <option value="" disabled selected>Choose Status</option>
              <option value="1">New</option>
              <option value="2">Like New</option>
              <option value="3">Used</option>
              <option value="4">Very Old</option>
            </select>
          </div>
          <!-- Status Field -->

          <!-- Member Field -->
          <div class="mb-4">
            <label for="member" class="form-label">Member</label>
            <select class="form-select" id="member" name="member" required>
              <option value="" disabled selected>Choose Member</option>
              <?php
              $users = getFrom("UserID, Username", "users", "1=1", [], "UserID");
              foreach ($users as $user) {
                echo "<option value='" . $user["UserID"] . "'>" . $user["Username"] . "</option>";
              }
              ?>
            </select>
          </div>
          <!-- Member Field -->

          <!-- Category Field -->
          <div class="mb-4">
            <label for="category" class="form-label">Category</label>
            <select class="form-select" id="category" name="category" required>
              <option value="" disabled selected>Choose Category</option>
              <?php
              $categories = getFrom("ID, `Name`", "categories", "parent = ?", [0], "ID");
              foreach ($categories as $category) {
                echo "<option value='" . $category["ID"] . "'>" . $category["Name"] . "</option>";
                $childCategories = getFrom("ID, `Name`", "categories", "parent = ?", [$category["ID"]], "ID");
                foreach ($childCategories as $childCategory) {
                  echo "<option value='" . $childCategory["ID"] . "'> ==>" . $childCategory["Name"] . "</option>";
                }
              }
              ?>
            </select>
          </div>
          <!-- Category Field -->

          <!-- Tags Field -->
          <div class="mb-3">
            <label for="tags" class="form-label">Tags</label>
            <input type="text" class="form-control" name="tags" id="tags" />
          </div>
          <!-- Tags Field -->

          <!-- Item Image Field -->
          <div class="mb-3">
            <label for="item_image" class="form-label">Item Image</label>
            <input type="file" class="form-control" id="item_image" name="item_image" required />
          </div>
          <!-- Item Image Field -->


          <button type="submit" class="btn btn-primary">Add Item</button>
        </form>
        <br>
      </div>
      <?php
      break;
    // ==================Add Page==================

    // ==================Insert Page==================
    case "Insert":
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<br><h1 class='text-center'>Insert Item</h1>";
        echo "<div class='container mt-4'>";

        // Get Variables From The Form\
        // Item Image (file) Varibles
        $itemImageName = $_FILES["item_image"]["name"];
        $itemImageSize = $_FILES["item_image"]["size"];
        $itemImageTmp = $_FILES["item_image"]["tmp_name"];
        $itemImageType = $_FILES["item_image"]["type"];
        // Allowed Images Types
        $itemImageExtensions = ["jpeg", "jpg", "png", "gif"];
        $itemImageParts = explode(".", $itemImageName);
        $getitemImageExtension = strtolower(end($itemImageParts));

        // Normal User Data (string, int, mail)
        $itemName = $_POST["name"];
        $itemDescription = $_POST["description"];
        $itemPrice = $_POST["price"];
        $itemCountry = $_POST["country"];
        $itemStatus = $_POST["status"];
        $categoryId = $_POST["category"];
        $memberId = $_POST["member"];
        $itemTags = $_POST["tags"];

        // Check Fields Error
        $formErrors = [];

        if (empty($itemName)) {
          $formErrors[] = "Item Name can't be <strong>Empty</strong>";
        }
        if (empty($itemPrice) || $itemPrice == 0) {
          $formErrors[] = "Item Price can't be <strong>Empty or 0</strong>";
        }
        if ($itemStatus == "") {
          $formErrors[] = "Choose Item <strong>Status</strong>";
        }
        if (!empty($itemImageName) && !in_array($getitemImageExtension, $itemImageExtensions)) {
          $formErrors[] = "This image extension is not <strong>Allowed</strong>";
        }
        if ($itemImageSize > 5242880) {
          $formErrors[] = "Item Image Can't be Larger Than <strong>5MB</strong>";
        }
        if (empty($itemImageName)) {
          $formErrors[] = "Item Image Can't be <strong>Empty</strong>";
        }


        if (!empty($formErrors)) {
          $allErrors = implode("<br>", $formErrors);
          RedirectPage($allErrors, "back", "danger", 4);
        }

        // If catigorie name not empty => Insert
        if (empty($formErrors)) {
          $itemImage = rand(0, 10203040) . "_" . $itemImageName;
          move_uploaded_file($itemImageTmp, "../uploads/items_images/" . $itemImage);

          $stmt = $connect->prepare("INSERT INTO items 
            (`Name`, `Description`, Price, Add_Date, Country_Made, `Image`, `Status`, Approve, Cat_ID, Member_ID, tags) 
            VALUES (?, ?, ?, now(), ?, ?, ?, 1, ?, ?, ?)");
          $stmt->execute([
            $itemName,
            $itemDescription,
            $itemPrice,
            $itemCountry,
            $itemImage,
            $itemStatus,
            $categoryId,
            $memberId,
            $itemTags
          ]);

          RedirectPage("<strong>Success!</strong> " . $stmt->rowCount() . " record Inserted.", "items.php", "success");
        } else {
          RedirectPage("Category name can't be <strong>empty</strong>");
        }
      } else {
        RedirectPage("You can't access this page directly");
      }

      echo "</div>";
      break;
    // ==================Insert Page==================

    // ==================Edit Page==================
    case "Edit":
      $itemId = isset($_GET["itemId"]) && is_numeric($_GET["itemId"]) ? intval($_GET["itemId"]) : 0;
      $stmt = $connect->prepare("SELECT * FROM items WHERE item_ID = ? LIMIT 1");
      $stmt->execute(array($itemId));
      $row = $stmt->fetch();
      $count = $stmt->rowCount();

      if ($count > 0) { ?>
        <div class="edit-page container mt-4">
          <h1 class="mb-4">Edit Item</h1>

          <form action="?do=Update" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="itemId" value="<?= $itemId; ?>">

            <!-- Name Field -->
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input
                type="text"
                class="form-control"
                id="name"
                name="name"
                value="<?= $row['Name'] ?>"
                placeholder="Item Name"
                required>
            </div>
            <!-- Name Field -->

            <!-- Description Field -->
            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <textarea
                class="form-control"
                id="description"
                name="description"
                placeholder="Item Description"
                rows="3"><?= $row['Description'] ?></textarea>
            </div>
            <!-- Description Field -->

            <!-- Price Field -->
            <div class="mb-3">
              <label for="price" class="form-label">Price</label>
              <input
                type="number"
                class="form-control"
                id="price"
                name="price"
                value="<?= $row['Price'] ?>"
                placeholder="Item Price"
                min="0"
                step="0.01"
                required>
            </div>
            <!-- Price Field -->

            <!-- Country Made Field -->
            <div class="mb-3">
              <label for="country" class="form-label">Country Made</label>
              <input
                type="text"
                class="form-control"
                id="country"
                name="country"
                value="<?= $row['Country_Made'] ?>"
                placeholder="Country of Origin">
            </div>
            <!-- Country Made Field -->

            <!-- Status Field -->
            <div class="mb-4">
              <label for="status" class="form-label">Status</label>
              <select class="form-select" id="status" name="status" required>
                <option value="" disabled>Choose Status</option>
                <option value="1" <?= $row['Status'] == 1 ? 'selected' : '' ?>>New</option>
                <option value="2" <?= $row['Status'] == 2 ? 'selected' : '' ?>>Like New</option>
                <option value="3" <?= $row['Status'] == 3 ? 'selected' : '' ?>>Used</option>
                <option value="4" <?= $row['Status'] == 4 ? 'selected' : '' ?>>Very Old</option>
              </select>
            </div>
            <!-- Status Field -->

            <!-- Member Field -->
            <div class="mb-4">
              <label for="member" class="form-label">Member</label>
              <select class="form-select" id="member" name="member" required>
                <option value="" disabled>Choose Member</option>
                <?php
                $users = getFrom("UserID, Username", "users", "1=1", [], "UserID");
                foreach ($users as $user) {
                  $selected = ($user["UserID"] == $row["Member_ID"]) ? "selected" : "";
                  echo "<option value='" . $user["UserID"] . "' $selected>" . $user["Username"] . "</option>";
                }
                ?>
              </select>
            </div>
            <!-- Member Field -->

            <!-- Category Field -->
            <div class="mb-4">
              <label for="category" class="form-label">Category</label>
              <select class="form-select" id="category" name="category" required>
                <option value="" disabled selected>Choose Category</option>
                <?php
                $categories = getFrom("ID, `Name`", "categories", "parent = ?", [0], "ID");
                foreach ($categories as $category) {
                  $selected = ($category["ID"] == $row["Cat_ID"]) ? "selected" : "";
                  echo "<option value='" . $category["ID"] . "' $selected>" . $category["Name"] . "</option>";
                  $childCategories = getFrom("ID, `Name`", "categories", "parent = ?", [$category["ID"]], "ID");
                  foreach ($childCategories as $childCategory) {
                    echo "<option value='" . $childCategory["ID"] . "'> ==>" . $childCategory["Name"] . "</option>";
                  }
                }
                ?>
              </select>
            </div>
            <!-- Category Field -->

            <!-- Tags Field -->
            <div class="mb-3">
              <label for="tags" class="form-label">Tags</label>
              <input type="text" class="form-control" name="tags" id="tags" value="<?= $row["tags"] ?>" />
            </div>
            <!-- Tags Field -->

            <!-- Item Image Field -->
            <div class="mb-3">
              <label for="item_image" class="form-label d-block">Item Image</label>

              <div class="d-flex align-items-center gap-2">
                <?php if (!empty($row['Image'])): ?>
                  <img src="../uploads/items_images/<?= $row['Image'] ?>"
                    alt="item Image"
                    class="img-thumbnail"
                    style="width: 100px; height: 100px; border-radius: 50%;">
                <?php endif; ?>

                <input type="hidden" name="old_item_image" value="<?= $row['Image']; ?>">
                <input type="file" class="form-control" id="item_image" name="item_image" />
              </div>
            </div>
            <!-- Item Image Field -->

            <button type="submit" class="btn btn-primary">Update Item</button>
          </form>
          <br>
        </div>

        <?php
        // Item Comments
        $comments = getFrom(
          "comments.*, items.Name AS item_name, users.Username AS member",
          "comments
                                INNER JOIN 
                                    items ON items.Item_ID = comments.item_id
                                INNER JOIN 
                                    users ON users.UserID = comments.user_id",
          "comments.item_id = ?",
          [$itemId],
          "comment_id",
          "DESC"
        );

        if ($comments) {
        ?>

          <h1 class="text-center">Comments</h1>
          <br>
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
<?php
        }
      } else {
        RedirectPage("There IS No Such ID");
      }
      break;
    // ==================Edit Page==================

    // ==================Update Page==================
    case "Update":
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<br><h1 class='text-center'>Update Item</h1>";
        echo "<div class='container mt-4'>";

        // Get Variables From The Form
        // Item Image (file) Varibles
        $itemImageName = $_FILES["item_image"]["name"];
        $itemImageSize = $_FILES["item_image"]["size"];
        $itemImageTmp = $_FILES["item_image"]["tmp_name"];
        $itemImageType = $_FILES["item_image"]["type"];
        // Allowed Images Types
        $itemImageExtensions = ["jpeg", "jpg", "png", "gif"];
        $itemImageParts = explode(".", $itemImageName);
        $getitemImageExtension = strtolower(end($itemImageParts));

        // Normal User Data (string, int, mail)
        $itemId = $_POST["itemId"];
        $itemName = $_POST["name"];
        $itemDescription = $_POST["description"];
        $itemPrice = $_POST["price"];
        $itemCountry = $_POST["country"];
        $itemStatus = $_POST["status"];
        $categoryId = $_POST["category"];
        $memberId = $_POST["member"];
        $itemTags = $_POST["tags"];
        $oldItemImage = $_POST["old_item_image"];

        // Check Fields Error
        $formErrors = [];

        if (empty($itemName)) {
          $formErrors[] = "Item Name can't be <strong>Empty</strong>";
        }
        if (empty($itemPrice) || $itemPrice == 0) {
          $formErrors[] = "Item Price can't be <strong>Empty or 0</strong>";
        }
        if ($itemStatus == "") {
          $formErrors[] = "Choose Item <strong>Status</strong>";
        }
        if (!empty($itemImageName) && !in_array($getitemImageExtension, $itemImageExtensions)) {
          $formErrors[] = "This image extension is not <strong>Allowed</strong>";
        }
        if ($itemImageSize > 5242880) {
          $formErrors[] = "Item Image Can't be Larger Than <strong>5MB</strong>";
        }

        if (!empty($formErrors)) {
          $allErrors = implode("<br>", $formErrors);
          RedirectPage($allErrors, "items.php", "danger", 4);
        }

        // If catigorie name not empty => Update
        if (empty($formErrors)) {
          if (empty($itemImageName)) {
            $itemImage = $oldItemImage;
          } else {
            // delete old image if exist
            if (!empty($oldItemImage) && file_exists("../uploads/items_images/" . $oldItemImage)) {
              unlink("../uploads/items_images/" . $oldItemImage);
            }
            // uploade new image
            $itemImage = rand(0, 10203040) . "_" . $itemImageName;
            move_uploaded_file($itemImageTmp, "../uploads/items_images/" . $itemImage);
          }

          $stmt = $connect->prepare("UPDATE items SET
            `Name` = ?, 
            `Description` = ?, 
            Price = ?, 
            Country_Made = ?, 
            `Image` = ?, 
            `Status` = ?, 
            Cat_ID = ?, 
            Member_ID = ?, 
            tags = ? WHERE item_ID = ?");
          $stmt->execute([
            $itemName,
            $itemDescription,
            $itemPrice,
            $itemCountry,
            $itemImage,
            $itemStatus,
            $categoryId,
            $memberId,
            $itemTags,
            $itemId
          ]);

          RedirectPage("<strong>Success!</strong> " . $stmt->rowCount() . " record Updated.", "items.php", "success");
        } else {
          RedirectPage("Category name can't be <strong>empty</strong>");
        }
      } else {
        RedirectPage("You can't access this page directly");
      }

      echo "</div>";
      break;
    // ==================Update Page==================

    // ==================Delete Page==================
    case "Delete":
      echo "<br><h1 class='text-center'>Delete Item</h1>";
      echo "<div class='container mt-4'>";

      $itemId = isset($_GET["itemId"]) && is_numeric($_GET["itemId"]) ? intval($_GET["itemId"]) : 0;
      $checkItem = CheckItem("item_ID", "items", $itemId);

      if ($checkItem > 0) {
        $stmt = $connect->prepare("DELETE FROM items WHERE item_ID = ? ");
        $stmt->execute(array($itemId));

        RedirectPage("<strong>Success!</strong> " . $stmt->rowCount() . " record Deleted.", "items.php", "success");
      } else {
        RedirectPage("There IS No Such ID");
      }

      echo "</div>";
      break;
    // ==================Delete Page==================

    // ==================Approve Page==================
    case "Approve":
      echo "<br><h1 class='text-center'>Delete Item</h1>";
      echo "<div class='container mt-4'>";

      $itemId = isset($_GET["itemId"]) && is_numeric($_GET["itemId"]) ? intval($_GET["itemId"]) : 0;
      $checkItem = CheckItem("item_ID", "items", $itemId);

      if ($checkItem > 0) {
        $stmt = $connect->prepare("UPDATE items SET Approve = ? WHERE item_ID = ? ");
        $stmt->execute(array(1, $itemId));

        RedirectPage("<strong>Success!</strong> " . $stmt->rowCount() . " Record Updated.", "back", "success");
      } else {
        RedirectPage("There IS No Such ID");
      }

      echo "</div>";
      break;
    // ==================Approve Page==================

    default:
      echo "Error: 404";
  }

  include $templets . "footer.php";
} else {
  header("Location: index.php");
  exit();
}
