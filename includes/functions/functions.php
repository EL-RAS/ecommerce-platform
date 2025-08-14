<?php

/* 
  ================================
  == The getFrom Function use to 
  == get any field/s From 
  == any table in Database
  ================================ 
*/
function getFrom($field, $table, $condition = "1=1", $placeholder = [], $orderBy = "", $ordering = "ASC") {
  global $connect;

  $stmt = $connect->prepare("SELECT $field FROM $table WHERE $condition ORDER BY $orderBy $ordering");
  $stmt->execute($placeholder);
  $records = $stmt->fetchAll();

  return $records;
}

/* 
  ================================
  == The checkRegStatus Function use to 
  == Check The user Register status 
  value to knew he's approved or not
  ================================ 
*/
function checkRegStatus($username)
{
  global $connect;

  $stmt = $connect->prepare("SELECT Username , RegStatus FROM users WHERE Username = ? ");
  $stmt->execute(array($username));
  $row = $stmt->fetch();

  return $row["RegStatus"];
}

/* 
  ================================
  == The Title Function use to 
  == Echo The Page Title Using 
  == $pageTitle varible
  ================================ 
  */
function getTitle($pageTitle)
{
  return $pageTitle;
}





/* 
  ================================================
  == Redirect To Home Function
  == Accept Four Parameters
  == $message => The error or success or any message
  == $url => The link of the back page
  == $alertType => Type of alert message
  == $seconds => Waiting Time Before Redirecting
  ================================================ 
*/

function RedirectPage($message, $url = null, $alertType = "danger", $seconds = 3)
{
  if ($url === null) {
    $url = "index.php";
  }
  if (isset($_SERVER["HTTP_REFERER"]) && $_SERVER["HTTP_REFERER"] !== "") {
    $url = $url == "back" ? $_SERVER["HTTP_REFERER"] : $url;
  } else {
    $url = "index.php";
  }
?>
  <style>
    body {
      background-color: #f8f9fa;
    }

    .alert-box {
      max-width: 500px;
      margin: 100px auto;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 10px 25px #0000001a;
      text-align: center;
      background: white;
    }
  </style>
  <div class="alert-box">
    <h4 class="text-<?= $alertType ?> mb-3">
      <?= strtolower($alertType) == "danger" ?  "Error" : ucfirst($alertType) ?>
    </h4>
    <p class="mb-4"><?= $message ?>.<br>You will be redirected after <?= $seconds ?> seconds.</p>
    <div class="spinner-border text-<?= $alertType ?>" role="status">
      <span class="visually-hidden">Loading...</span>
    </div>
  </div>

  <script>
    setTimeout(function() {
      window.location.href = "<?= $url ?>";
    }, <?= $seconds ?> * 1000);
  </script>
<?php
  exit();
}

/* 
  ================================================
  == Check Item Function
  == Accept Three parameters
  == $field => name of field want to selected it
  == $table => name of table
  == $value => the field value to use it in condition
  ================================================ 
*/

function CheckItem($field, $table, $value, $condition = "1=1")
{
  global $connect;

  $stmt2 = $connect->prepare("SELECT $field FROM $table WHERE $field = ? AND $condition");
  $stmt2->execute(array($value));
  $count = $stmt2->rowCount();

  return $count;
}

/* 
================================================
  == countItems Function
  == Accept Three parameters
  == $field => name of field want to selected it
  == $table => name of table
  == $condition => a condition for the statment
  ================================================ 
*/

function countItems($field, $table, $condition = "1=1")
{
  global $connect;

  $stmt3 = $connect->prepare("SELECT COUNT($field) FROM $table WHERE $condition");
  $stmt3->execute();

  return $stmt3->fetchColumn();
}

/* 
================================================
== latestItems Function
== Accept four parameters
== $fields => name of field or fields want to selected it
== $table => name of table
== $condition => a condition for the statment
== $limit => the number of rows want to show it
================================================ 
*/

function latestItems($fields, $table, $order, $condition = "1=1", $limit = 5)
{
  global $connect;

  $latestItemsStmt = $connect->prepare("SELECT $fields FROM $table WHERE $condition ORDER BY $order DESC LIMIT $limit");
  $latestItemsStmt->execute();
  $latestItems = $latestItemsStmt->fetchAll();
  return $latestItems;
}
