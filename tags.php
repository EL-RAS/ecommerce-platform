<?php
/*
  ========================
  == tages Page
  == View All Items In tag Page
  ========================
*/

session_start();
include "init.php";

$tagName = isset($_GET['tagname']) ? filter_var($_GET['tagname'], FILTER_SANITIZE_STRING) : null;
$items = getFrom("*", "items", "tags LIKE ? AND Approve = ?", ["%" . $tagName . "%", 1], "item_ID", "DESC");
if ($tagName == null) {
  RedirectPage("tag Not Found");
}
?>

<div class="container py-5 category-items">
  <h2 class="mb-4 text-center"><?= ucfirst($tagName) ?></h2>

  <div class="row g-4">
    <?php if (!empty($items)) { ?>
      <?php foreach ($items as $item) { ?>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100 shadow-sm border-0 product-card">
            <div class="position-relative">
              <img src="data/uploads/broken-image.png" class="card-img-top item-img" alt="Product Image">
              <span class="badge bg-primary position-absolute top-0 start-0 m-2"><?= $item['Country_Made'] ?: "Unknown" ?></span>
              <span class="badge bg-dark position-absolute top-0 end-0 m-2"><?= $item['Add_Date'] ?></span>
            </div>
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= $item['Name'] ?></h5>
              <p class="card-text text-muted small">
                <?= strlen($item['Description']) >= 80 ? substr($item['Description'], 0, 80) . "..." : $item['Description'] ?>
              </p>
              <p class="fw-bold text-primary fs-5 mt-auto mb-1">$<?= number_format($item['Price'], 2) ?></p>
              <a href="items.php?itemId=<?= $item['item_ID'] ?>" class="btn btn-sm btn-outline-primary w-100">
                <i class="fa-solid fa-tag"></i> View Product
              </a>
            </div>
          </div>
        </div>
      <?php } ?>
    <?php } else { ?>
      <div class="alert alert-warning d-flex align-items-center justify-content-center gap-2 mt-5 shadow-sm rounded-3" role="alert" style="font-size: 1.1rem;">
        <i class="fa fa-info-circle me-2"></i>
        <div>No items found in this category.</div>
      </div>
    <?php } ?>
  </div>
</div>

<?php include $templets . "footer.php"; ?>