<?php
require_once __DIR__ . "/classes/Student.php";
$students = require __DIR__ . "/data/students.php";
$pageTitle = "Danh sách sinh viên";
require __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <h3 class="mb-3">Danh sách sinh viên</h3>
    <?php require __DIR__ . "/includes/student-table.php"; ?>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
