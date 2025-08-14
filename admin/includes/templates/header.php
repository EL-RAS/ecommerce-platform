<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= getTitle(isset($pageTitle) ? $pageTitle : "eCommerce"); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $css; ?>bootstrap.min.css">
    <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $css; ?>all.min.css">
    <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $css; ?>jquery-ui.css">
    <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $css; ?>jquery.selectBoxIt.css">
    <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $css; ?>jquery.tagit.css">
    <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $css; ?>tagit.ui-zendesk.css">
    <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $css; ?>admin.style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php"><?= lang("brand_name") ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER["PHP_SELF"]) === 'dashboard.php' ? 'active' : '' ?>"
                            href="index.php"><?php echo lang("home"); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER["PHP_SELF"]) === 'categories.php' ? 'active' : '' ?>"
                            href="categories.php"><?php echo lang("categories"); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER["PHP_SELF"]) === 'items.php' ? 'active' : '' ?>"
                            href="items.php"><?php echo lang("items"); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER["PHP_SELF"]) === 'members.php' ? 'active' : '' ?>"
                            href="members.php"><?php echo lang("members"); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER["PHP_SELF"]) === 'comments.php' ? 'active' : '' ?>"
                            href="comments.php"><?php echo lang("comments"); ?></a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <?php echo lang("username"); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="../index.php">
                                    <?php echo lang("view_shop"); ?>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="members.php?do=edit&userid=<?= $_SESSION["AdminUserID"] ?>">
                                    <?php echo lang("edit_profile"); ?>
                                </a>
                            </li>
                            <li><a class="dropdown-item" href="#"><?php echo lang("settings"); ?></a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><?php echo lang("logout"); ?></a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>