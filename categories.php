<?php
/*
  ========================
  == Categories Page
  == View All Items In Category Page
  ========================
*/

session_start();
include "init.php";

$catId = isset($_GET['catid']) && is_numeric($_GET['catid']) ? intval($_GET['catid']) : 0;
$items = getFrom("*", "items", "Cat_ID = ? AND Approve = ?", [$catId, 1], "item_ID", "DESC");
$categoryName = isset($_GET['pagename']) ? $_GET['pagename'] : "Items";
if ($catId == 0) {
  RedirectPage("Category Not Found");
}
?>

<div class="container py-5 category-items">
  <h2 class="mb-4 text-center"><?= str_replace("-", " ", $categoryName) ?></h2>

  <div class="item row g-4">
    <?php if (!empty($items)) { ?>
      <?php foreach ($items as $item) { ?>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100 shadow-sm border-0 product-card">
            <div class="position-relative">
              <img 
              src="<?= !empty($item["Image"]) ? 'uploads/items_images/' . $item["Image"] : 'uploads/items_images/broken-image.png'; ?>" 
              class="card-img-top item-img" alt="Product Image">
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