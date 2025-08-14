<?php
session_start();

$pageTitle = "Create New Ad";

include "init.php";

if (isset($_SESSION["Username"])) {

  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $formErrors = [];

    // Get Variables From The Form
    // Item Image (file) Varibles
    $itemImageName = $_FILES["image"]["name"];
    $itemImageSize = $_FILES["image"]["size"];
    $itemImageTmp = $_FILES["image"]["tmp_name"];
    $itemImageType = $_FILES["image"]["type"];
    // Allowed Images Types
    $itemImageExtensions = ["jpeg", "jpg", "png", "gif"];
    $itemImageParts = explode(".", $itemImageName);
    $getitemImageExtension = strtolower(end($itemImageParts));

    // Normal User Data (string, int, mail)
    $itemName = filter_var($_POST["name"], FILTER_SANITIZE_STRING);
    $itemDescription = filter_var($_POST["description"], FILTER_SANITIZE_STRING);
    $itemPrice = filter_var($_POST["price"], FILTER_SANITIZE_NUMBER_INT);
    $itemContry = filter_var($_POST["country"], FILTER_SANITIZE_STRING);
    $itemStatus = filter_var($_POST["status"], FILTER_SANITIZE_NUMBER_INT);
    $itemCategory = filter_var($_POST["category"], FILTER_SANITIZE_NUMBER_INT);
    $itemTags = filter_var($_POST["tags"], FILTER_SANITIZE_STRING);

    if (strlen($itemName) < 3) {
      $formErrors[] = "The Item Name Can't Be Less Than <strong>3 Characters</strong>";
    }
    if (empty($itemName)) {
      $formErrors[] = "The Item Name Can't Be <strong>Empty</strong>";
    }

    if (strlen($itemDescription) < 10) {
      $formErrors[] = "The Description Can't Be Less Than <strong>10 Characters</strong>";
    }
    if (empty($itemDescription)) {
      $formErrors[] = "The Description Can't Be <strong>Empty</strong>";
    }

    if (empty($itemPrice) || $itemPrice == 0) {
      $formErrors[] = "The price Can't Be <strong>Empty Or Zero</strong>";
    }

    if (empty($itemStatus)) {
      $formErrors[] = "Select a <strong>Status</strong>";
    }

    if (empty($itemCategory)) {
      $formErrors[] = "Select a <strong>Category</strong>";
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

    // If formErrors is empty => Insert
    if (empty($formErrors)) {
      $itemImage = rand(0, 10203040) . "_" . $itemImageName;
      move_uploaded_file($itemImageTmp, "uploads/items_images/" . $itemImage);

      $stmt = $connect->prepare("INSERT INTO items 
            (`Name`, `Description`, Price, Add_Date, Country_Made, `Image`, `Status`, Cat_ID, Member_ID, tags) 
            VALUES (?, ?, ?, now(), ?, ?, ?, ?, ?, ?)");
      $stmt->execute([
        $itemName,
        $itemDescription,
        $itemPrice,
        $itemContry,
        $itemImage,
        $itemStatus,
        $itemCategory,
        $_SESSION["UserId"],
        $itemTags
      ]);

      RedirectPage(
        "<strong>Success!</strong> " . $stmt->rowCount() . " record Inserted.",
        "profile.php",
        "success"
      );
    }
  }
?>

  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <h1 class="display-5 fw-bold mb-4 text-center">Create New Ad</h1>

        <div class="create-ad-container">
          <div class="row g-4">
            <!-- Form Column -->
            <div class="col-lg-8">
              <h3 class="section-title">Ad Details</h3>

              <form action="<?= $_SERVER["PHP_SELF"] ?>" method="POST" enctype="multipart/form-data">
                <!-- Name Field -->
                <div class="mb-4">
                  <label for="name" class="form-label">Item Name</label>
                  <input
                    type="text"
                    pattern=".{3,}"
                    title="at leest 3 characters"
                    class="form-control preview"
                    id="name"
                    name="name"
                    placeholder="Enter item name"
                    data-class="live-name"
                    required>
                </div>
                <!-- Name Field -->

                <!-- Description Field -->
                <div class="mb-4">
                  <label for="description" class="form-label">Description</label>
                  <textarea
                    class="form-control preview"
                    id="description"
                    name="description"
                    placeholder="Describe your item in detail"
                    rows="5"
                    data-class="live-description"
                    required></textarea>
                </div>
                <!-- Description Field -->

                <!-- Image Upload Field -->
                <div class="mb-4">
                  <label for="image" class="form-label">Item Image</label>
                  <input
                    type="file"
                    class="form-control"
                    id="image"
                    name="image"
                    data-class="live-image"
                    required>
                </div>
                <!-- Image Upload Field -->


                <div class="row g-3">
                  <!-- Price Field -->
                  <div class="col-md-6 mb-4">
                    <label for="price" class="form-label">Price ($)</label>
                    <div class="input-group">
                      <span class="input-group-text">$</span>
                      <input
                        type="number"
                        class="form-control preview"
                        id="price"
                        name="price"
                        placeholder="0.00"
                        min="0"
                        step="0.01"
                        data-class="live-price"
                        required>
                    </div>
                  </div>
                  <!-- Price Field -->

                  <!-- Country Made Field -->
                  <div class="col-md-6 mb-4">
                    <label for="country" class="form-label">Country of Origin</label>
                    <input
                      type="text"
                      class="form-control preview"
                      id="country"
                      name="country"
                      placeholder="Where was it made?"
                      data-class="live-country">
                  </div>
                  <!-- Country Made Field -->
                </div>

                <!-- Status Field -->
                <div class="mb-4">
                  <label for="status" class="form-label">Status</label>
                  <select
                    class="form-select preview"
                    id="status"
                    name="status"
                    data-class="live-status"
                    required>
                    <option value="" disabled selected>Select item Status</option>
                    <option value="1">New</option>
                    <option value="2">Like New</option>
                    <option value="3">Used</option>
                    <option value="4">Very Old</option>
                  </select>
                </div>
                <!-- Status Field -->

                <!-- Category Field -->
                <div class="mb-4">
                  <label for="category" class="form-label">Category</label>
                  <select
                    class="form-select preview"
                    id="category"
                    name="category"
                    data-class="live-category"
                    required>
                    <option value="" disabled selected>Select a category</option>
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
                <div class="mb-4">
                  <label for="tags" class="form-label">Tags</label>
                  <input type="text" class="form-control preview" name="tags" id="tags" data-class="live-tags" />
                </div>
                <!-- Tags Field -->

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                  <button type="submit" class="btn btn-submit btn-primary px-4 py-2">
                    <i class="fas fa-plus-circle me-2"></i> Create Ad
                  </button>
                </div>
              </form>
            </div>

            <!-- Preview Column -->
            <div class="col-lg-4">
              <h3 class="section-title">Live Preview</h3>

              <div class="product-card">
                <img src="data/uploads/broken-image.png" class="card-img-top preview-img live-image">
                <div class="card-body">
                  <h5 class="card-title live-name">Your Item Name</h5>
                  <p class="card-text text-muted live-description">
                    Your item description will appear here.
                  </p>
                  <div class="d-flex justify-content-between align-items-center mt-4">
                    <h5 class="text-primary mb-0 live-price">$0.00</h5>
                    <span class="badge bg-secondary live-status">Status</span>
                  </div>
                </div>
                <div class="card-footer bg-transparent">
                  <small class="text-muted live-country">Country of origin</small>
                </div>
              </div>

            </div>
            <!-- Print All Form Errors -->
            <?php if (isset($formErrors)) {
              foreach ($formErrors as $error) { ?>
                <div class='alert alert-danger alert-dismissible fade show shadow-sm rounded-3' role='alert' style='font-size: 1rem;'>
                  <?= $error ?>
                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>
            <?php }
            } ?>
            <!-- Print All Form Errors -->
          </div>
        </div>
      </div>
    </div>

  </div>

<?php
} else {
  header("Location: login.php");
  exit();
}
include $templets . "footer.php";
?>