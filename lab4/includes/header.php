<?php
$currentPage = basename($_SERVER["SCRIPT_NAME"]);
$pageTitle = $pageTitle ?? "Quản lý sinh viên";

function navActive(string $currentPage, array $files): string
{
    return in_array($currentPage, $files) ? "active" : "";
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="student_index.php">Quản lý sinh viên</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar" aria-controls="mainNavbar"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= navActive($currentPage, ['index.php']) ?>"
                            href="Student_index.php">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= navActive($currentPage, ['student_index.php', 'student_detail.php', 'student_edit.php', 'student_delete.php']) ?>"
                            href="student_index.php">Danh sách sinh viên</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= navActive($currentPage, ['student_add.php']) ?>"
                            href="student_add.php">Thêm sinh viên</a>
                    </li>
                </ul>
                <a href="student_add.php" class="btn btn-outline-light btn-sm">
                    + Thêm mới
                </a>
            </div>
        </div>
    </nav>