<?php

/*
  ========================
  == Mange categories Page
  == Add | Edit | Delete
  ========================
  */

session_start();

$pageTitle = "categories";

if (isset($_SESSION["adminUser"])) {
  include "init.php";

  $do = isset($_GET["do"]) ? $do = $_GET["do"] : $do = "Mange";

  // If the page is exist
  switch (ucfirst(strtolower($do))) {
    // ==================Mange Page==================
    case "Mange":
      $sort = (isset($_GET["sort"]) && in_array($_GET["sort"], ["ASC", "DESC"])) ? $_GET["sort"] : "ASC";

      $records = getFrom("*", "categories", "parent = ?", [0], "ordering", $sort);

?>
      <br>
      <h1 class='text-center'>Main Categories</h1>
      <br>
      <div class="container categories">
        <?php if ($records) { ?>
          <!-- sorting buttons  -->
          <div class="row mb-4">
            <div class="col-md-12">
              <div class="d-flex justify-content-end">
                <div class="btn-group" role="group">
                  <a href="categories.php?do=Mange&sort=ASC" class="btn btn-outline-primary <?= $sort == 'ASC' ? 'active' : '' ?>">
                    <i class="fas fa-sort-amount-up"></i> Ascending
                  </a>
                  <a href="categories.php?do=Mange&sort=DESC" class="btn btn-outline-primary <?= $sort == 'DESC' ? 'active' : '' ?>">
                    <i class="fas fa-sort-amount-down"></i> Descending
                  </a>
                </div>
              </div>
            </div>
          </div>
          <!-- sorting buttons  -->

          <!-- categories panel  -->
          <div class="row">
            <?php foreach ($records as $record) { ?>
              <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                  <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0"><?= $record["Name"] ?></h5>
                  </div>
                  <div class="card-body">
                    <p class="card-text"><strong>Description:</strong>
                      <?= $record["Description"] ? $record["Description"] : "No Description" ?>
                    </p>
                    <ul class="list-group list-group-flush mb-3">
                      <li class="list-group-item">
                        <strong>Visibility:</strong>
                        <span class="visibility">
                          <?= $record["Visibility"] == 0 ? "<i class='fa-solid fa-eye'></i> Yes" :
                            "<i class='fa-solid fa-eye-slash'></i> Hidden" ?>
                        </span>
                      </li>
                      <li class="list-group-item">
                        <strong>Allow Commenting:</strong>
                        <span class="commenting">
                          <?= $record["Allow_Comment"] == 0 ? "<i class='fa-solid fa-comment'></i> Yes" :
                            "<i class='fa-solid fa-comment-slash'></i>Comment Disabled" ?>
                        </span>
                      </li>
                      <li class="list-group-item">
                        <strong>Allow Ads:</strong>
                        <span class="ads">
                          <?= $record["Allow_ads"] == 0 ? "<i class='fa-solid fa-video'></i> Yes" :
                            "<i class='fa-solid fa-video-slash'></i> Ads Disabled" ?>
                        </span>
                      </li>

                      <?php
                      $subCategories = getFrom("*", "categories", "parent = ?", [$record["ID"]], "ordering", "ASC");
                      if (!empty($subCategories)) { ?>
                        <div class="mt-2">
                          <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#sub-<?= $record['ID'] ?>">
                            <i class="fa fa-chevron-down"></i> Show Sub Categories
                          </button>

                          <div class="collapse mt-2" id="sub-<?= $record['ID'] ?>">
                            <ul class="list-group list-group-flush">
                              <?php foreach ($subCategories as $sub) { ?>
                                <li class="list-group-item p-2 d-flex justify-content-between align-items-center">
                                  <a href="categories.php?do=edit&categoryid=<?= $sub['ID'] ?>" class="text-decoration-none">
                                    <?= $sub['Name'] ?>
                                  </a>
                                  <a href="categories.php?do=delete&categoryid=<?= $sub["ID"] ?>"
                                    class="btn btn-sm btn-outline-danger confirm"
                                    style="padding: 2px 6px; font-size: 0.8rem;">
                                    <i class="fa fa-close"></i>
                                  </a>
                                </li>
                              <?php } ?>
                            </ul>
                          </div>
                        </div>
                      <?php } else { ?>
                        <li class="list-group-item text-muted">No Sub Categories</li>
                      <?php } ?>

                    </ul>
                  </div>
                  <div class="card-footer bg-transparent">
                    <div class="d-flex justify-content-between">
                      <a href="categories.php?do=edit&categoryid=<?= $record["ID"] ?>" class="btn btn-sm btn-success">
                        <i class="fa fa-edit"></i> Edit
                      </a>
                      <a href="categories.php?do=delete&categoryid=<?= $record["ID"] ?>" class="btn btn-sm btn-danger confirm">
                        <i class="fa fa-close"></i> Delete
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            <?php }
          } else { ?>
            <div class="container">
              <div class="alert alert-warning d-flex align-items-center justify-content-center gap-2 mt-5 shadow-sm rounded-3" role="alert" style="font-size: 1.1rem;">
                <i class="fa fa-info-circle me-2"></i>
                <div>No Categories to show.</div>
              </div>
            </div>
          <?php } ?>
          </div>
          <!-- categories panel  -->

          <div class="text-center mt-4">
            <a href='categories.php?do=Add' class="btn btn-primary">
              <i class="fa fa-plus"></i> Add new Category
            </a>
          </div>
          <br>
      </div>


    <?php
      break;
    // ==================Mange Page==================

    // ==================Add Page==================
    case "Add":
      $rows = getFrom("ID, Name", "categories", "parent = ?", [0], "ID");
    ?>
      <div class="edit-page">
        <h1>Add Category</h1>

        <form action="?do=Insert" method="POST">
          <!-- Name Field -->
          <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" autocomplete="off"
              placeholder="Category Name" required />
          </div>
          <!-- Name Field -->

          <!-- Description Field -->
          <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" class="form-control" id="description" name="description"
              placeholder="Category Description" />
          </div>
          <!-- Description Field -->

          <!-- parent Field -->
          <div class="mb-3">
            <label for="parent" class="form-label">Parent Category</label>
            <select class="form-select" id="parent" name="parent">
              <option value="0" selected>No Parent</option>
              <?php
              foreach ($rows as $parentRow) { ?>
                <option value="<?= $parentRow['ID'] ?>"><?= $parentRow['Name'] ?></option>
              <?php } ?>
            </select>
          </div>
          <!-- parent Field -->

          <!-- Ordering Field -->
          <div class="mb-3">
            <label for="ordering" class="form-label">Ordering</label>
            <input type="text" class="form-control" id="ordering" name="ordering"
              placeholder="Number To Arrange The Categories" />
          </div>
          <!-- Ordering Field -->

          <!-- Visibility Field -->
          <div class="mb-3">
            <label class="form-label d-block mb-2">Visibility</label>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="visibility" id="visibility-yes" value="0" checked>
              <label class="form-check-label" for="visibility-yes">Yes</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="visibility" id="visibility-no" value="1">
              <label class="form-check-label" for="visibility-no">No</label>
            </div>
          </div>
          <!-- Visibility Field -->

          <!-- Allow Commenting -->
          <div class="mb-3">
            <label class="form-label d-block mb-2">Allow Commenting</label>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="commenting" id="commenting-yes" value="0" checked>
              <label class="form-check-label" for="commenting-yes">Yes</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="commenting" id="commenting-no" value="1">
              <label class="form-check-label" for="commenting-no">No</label>
            </div>
          </div>
          <!-- Allow Commenting -->

          <!-- Allow Ads -->
          <div class="mb-4">
            <label class="form-label d-block mb-2">Allow Ads</label>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="ads" id="ads-yes" value="0" checked>
              <label class="form-check-label" for="ads-yes">Yes</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="ads" id="ads-no" value="1">
              <label class="form-check-label" for="ads-no">No</label>
            </div>
          </div>
          <!-- Allow Ads -->

          <button type="submit" class="btn btn-primary" style="position: relative; top: -25px">Add</button>
        </form>
        <br>
      </div>

      <?php
      break;
    // ==================Add Page==================

    // ==================Insert Page==================
    case "Insert":
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<br><h1 class='text-center'>Insert Categories</h1>";
        echo "<div class='container mt-4'>";

        // Get Variables From The Form
        $categoryName = $_POST["name"];
        $categoryDescription = $_POST["description"];
        $categoryParent = $_POST["parent"];
        $categoryOrdering = $_POST["ordering"];
        $categoryVisibility = $_POST["visibility"];
        $categoryCommenting = $_POST["commenting"];
        $categoryAds = $_POST["ads"];

        // If catigorie name not empty => Insert
        if (!empty($categoryName)) {
          $checkCategoryName = CheckItem("Name", "categories", $categoryName);

          if ($checkCategoryName) {
            RedirectPage("This category is alrady exist", "categories.php");
          } else {
            $stmt = $connect->prepare("INSERT INTO categories 
            (`Name`, `Description`, parent, Ordering, Visibility, Allow_Comment, Allow_ads) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$categoryName, $categoryDescription, $categoryParent, $categoryOrdering, $categoryVisibility, $categoryCommenting, $categoryAds]);

            RedirectPage("<strong>Success!</strong> " . $stmt->rowCount() . " record Inserted.", "categories.php", "success");
          }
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
      $categoryId = isset($_GET["categoryid"]) && is_numeric($_GET["categoryid"]) ? intval($_GET["categoryid"]) : 0;
      $stmt = $connect->prepare("SELECT * FROM categories WHERE ID = ? LIMIT 1");
      $stmt->execute(array($categoryId));
      $row = $stmt->fetch();
      $count = $stmt->rowCount();

      if ($count > 0) { ?>
        <div class="edit-page">
          <h1>Edit Category</h1>

          <form action="?do=Update" method="POST">
            <input type="hidden" name="categoryid" value="<?= $categoryId; ?>">

            <!-- Name Field -->
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" class="form-control" id="name" name="name" autocomplete="off"
                placeholder="Category Name" value="<?= $row["Name"] ?>" required />
            </div>
            <!-- Name Field -->

            <!-- Description Field -->
            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <input type="text" class="form-control" id="description" name="description"
                placeholder="Category Description" value="<?= $row["Description"] ?>" />
            </div>
            <!-- Description Field -->

            <!-- parent Field -->
            <?php
            $rows = getFrom("ID, Name, parent", "categories", "parent = ?", [0], "ID");
            $childs = getFrom("ID, Name, parent", "categories", "parent <> ?", [0], "ID");
            $hasChilds = false;
            foreach ($childs as $child) {
              if ($child["parent"] == $row["ID"]) {
                $hasChilds = true;
                break;
              }
            }
            ?>
            <div class="mb-3">
              <label for="parent" class="form-label">Parent Category</label>
              <select class="form-select" id="parent" name="parent">
                <?php
                if ($hasChilds) { ?>
                  <option value=0 selected disabled>
                    You Cant Edit This Category Parent Befor Edit Or Delete Childs
                  </option>
                  <?php } else {
                  echo "<option value='0'>No Parent</option>";
                  foreach ($rows as $parentRow) { ?>
                    <option value="<?= $parentRow['ID'] ?>" <?= $parentRow['ID'] == $row['parent'] ? 'selected' : '' ?>>
                      <?= $parentRow['Name'] ?>
                    </option>
                <?php }
                }

                ?>
              </select>
            </div>
            <!-- parent Field -->

            <!-- Ordering Field -->
            <div class="mb-3">
              <label for="ordering" class="form-label">Ordering</label>
              <input type="text" class="form-control" id="ordering" name="ordering"
                placeholder="Number To Arrange The Categories" value="<?= $row["Ordering"] ?>" />
            </div>
            <!-- Ordering Field -->

            <!-- Visibility Field -->
            <div class="mb-3">
              <label class="form-label d-block mb-2">Visibility</label>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="visibility" id="visibility-yes" value="0"
                  <?= $row["Visibility"] == 0 ? "checked" : "" ?> />
                <label class="form-check-label" for="visibility-yes">Yes</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="visibility" id="visibility-no" value="1"
                  <?= $row["Visibility"] == 1 ? "checked" : "" ?> />
                <label class="form-check-label" for="visibility-no">No</label>
              </div>
            </div>
            <!-- Visibility Field -->

            <!-- Allow Commenting -->
            <div class="mb-3">
              <label class="form-label d-block mb-2">Allow Commenting</label>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="commenting" id="commenting-yes" value="0"
                  <?= $row["Allow_Comment"] == 0 ? "checked" : "" ?> />
                <label class="form-check-label" for="commenting-yes">Yes</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="commenting" id="commenting-no" value="1"
                  <?= $row["Allow_Comment"] == 1 ? "checked" : "" ?> />
                <label class="form-check-label" for="commenting-no">No</label>
              </div>
            </div>
            <!-- Allow Commenting -->

            <!-- Allow Ads -->
            <div class="mb-4">
              <label class="form-label d-block mb-2">Allow Ads</label>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="ads" id="ads-yes" value="0"
                  <?= $row["Allow_ads"] == 0 ? "checked" : "" ?> />
                <label class="form-check-label" for="ads-yes">Yes</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="ads" id="ads-no" value="1"
                  <?= $row["Allow_ads"] == 1 ? "checked" : "" ?> />
                <label class="form-check-label" for="ads-no">No</label>
              </div>
            </div>
            <!-- Allow Ads -->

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
        echo "<br><h1 class='text-center'>Update Category</h1>";
        echo "<div class='container mt-4'>";

        // Get Variables From The Form
        $categoryId = $_POST["categoryid"];
        $categoryName = $_POST["name"];
        $categoryDescription = $_POST["description"];
        $categoryParent = $_POST["parent"];
        $categoryOrdering = $_POST["ordering"];
        $categoryVisibility = $_POST["visibility"];
        $categoryCommenting = $_POST["commenting"];
        $categoryAds = $_POST["ads"];

        // If catigorie name not empty => update
        if (!empty($categoryName)) {
          $checkCategoryName = CheckItem("Name", "categories", $categoryName, "ID <> $categoryId");

          if ($checkCategoryName) {
            RedirectPage("This name is alrady exist", "categories.php");
          } else {
            $stmt = $connect->prepare("UPDATE categories 
            SET `Name` = ?, `Description` = ?, parent = ?, Ordering = ?, Visibility = ?, Allow_Comment = ?, Allow_ads = ? 
            WHERE ID = ?");
            $stmt->execute([
              $categoryName,
              $categoryDescription,
              $categoryParent,
              $categoryOrdering,
              $categoryVisibility,
              $categoryCommenting,
              $categoryAds,
              $categoryId
            ]);

            RedirectPage("<strong>Success!</strong> " . $stmt->rowCount() . " record updated.", "categories.php", "success");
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
      echo "<br><h1 class='text-center'>Delete Category</h1>";
      echo "<div class='container mt-4'>";

      $categoryId = isset($_GET["categoryid"]) && is_numeric($_GET["categoryid"]) ? intval($_GET["categoryid"]) : 0;
      $checkCategory = CheckItem("ID", "categories", $categoryId);

      if ($checkCategory > 0) {
        $stmt = $connect->prepare("DELETE FROM categories WHERE ID = ? ");
        $stmt->execute(array($categoryId));

        RedirectPage("<strong>Success!</strong> " . $stmt->rowCount() . " record Deleted.", "categories.php", "success");
      } else {
        RedirectPage("There IS No Such ID");
      }
      echo "</div>";
      break;
    // ==================Delete Page==================

    default:
      echo "Error: 404";
  }

  include $templets . "footer.php";
} else {
  header("Location: index.php");
  exit();
}
