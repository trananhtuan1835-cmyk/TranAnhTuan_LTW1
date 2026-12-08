<?php
$pageTitle = $pageTitle ?? "Website PHP";
$currentPage = basename($_SERVER["PHP_SELF"]);
$menu = [
    "index.php" => "Trang chủ",
    "about.php" => "Giới thiệu",
    "index2.php" => "Sinh viên",
    "form-get.php" => "Form GET",
    "form-post.php" => "Form POST",
    "student-search.php" => "Tìm kiếm",
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                    <img src="assets/images/logo.svg" alt="Logo" width="32" height="32">
                    Website PHP
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainMenu">
                    <ul class="navbar-nav ms-auto">
                        <?php foreach ($menu as $link => $label): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentPage === $link ? "active" : "" ?>" href="<?= $link ?>"><?= $label ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
