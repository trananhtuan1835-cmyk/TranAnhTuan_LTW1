<?php
require_once __DIR__ . "/dao/StudentDAO.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: student_index.php");
    exit;
}

$studentDAO = new StudentDAO();
$message = "";

$id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

if ($id <= 0) {
    $message = "ID sinh viên không hợp lệ!";
} elseif ($studentDAO->getById($id) === null) {
    $message = "Không tìm thấy sinh viên cần xóa!";
} elseif ($studentDAO->delete($id)) {
    header("Location: student_index.php");
    exit;
} else {
    $message = "Xóa sinh viên thất bại!";
}

require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <div class="alert alert-danger">
        <?= htmlspecialchars($message) ?>
    </div>
    <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
</main>
<?php
require_once __DIR__ . "/includes/footer.php";
?>