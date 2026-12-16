<?php
require_once __DIR__ . "/../models/Student.php";

$keyword = trim($_GET["keyword"] ?? "");
$editId = (int)($_GET["edit"] ?? 0);
$showForm = isset($_GET["add"]) || $editId > 0;
$messages = [
    "added" => "Thêm sinh viên thành công!",
    "updated" => "Cập nhật sinh viên thành công!",
    "deleted" => "Xóa sinh viên thành công!",
    "notfound" => "Không tìm thấy sinh viên!"
];
$message = $messages[$_GET["msg"] ?? ""] ?? "";
$error = "";
$students = [];
$form = ["id" => 0, "studentcode" => "", "fullname" => "", "phone" => "", "gender" => "Nam"];
$conn = null;
$stmt = null;

try {
    $dsn = "mysql:host=localhost;port=3306;dbname=lab4;charset=utf8mb4";
    $conn = new PDO($dsn, "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $action = $_POST["action"] ?? "";
        $id = (int)($_POST["id"] ?? 0);

        if ($action === "delete") {
            $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
            $stmt->execute([":id" => $id]);
            $msg = $stmt->rowCount() > 0 ? "deleted" : "notfound";
            header("Location: test-pdo4.php?msg=$msg");
            exit;
        }

        $form = [
            "id" => $id,
            "studentcode" => trim($_POST["studentcode"] ?? ""),
            "fullname" => trim($_POST["fullname"] ?? ""),
            "phone" => trim($_POST["phone"] ?? ""),
            "gender" => $_POST["gender"] ?? "Nam"
        ];
        $showForm = true;
        $editId = $id;

        if ($form["studentcode"] === "" || $form["fullname"] === "") {
            $error = "Vui lòng nhập mã sinh viên và họ tên.";
        } else {
            $student = new Student($form["studentcode"], $form["fullname"], $form["phone"], $form["gender"]);
            $params = [
                ":studentcode" => $student->studentCode,
                ":fullname" => $student->fullName,
                ":phone" => $student->phone,
                ":gender" => $student->gender
            ];

            if ($id > 0) {
                $sql = "UPDATE students SET studentcode = :studentcode, fullname = :fullname, phone = :phone, gender = :gender WHERE id = :id";
                $params[":id"] = $id;
                $msg = "updated";
            } else {
                $sql = "INSERT INTO students (studentcode, fullname, phone, gender) VALUES (:studentcode, :fullname, :phone, :gender)";
                $msg = "added";
            }

            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            header("Location: test-pdo4.php?msg=$msg");
            exit;
        }
    } elseif ($editId > 0) {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([":id" => $editId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $form = $row;
        } else {
            $showForm = false;
            $message = $messages["notfound"];
        }
    }

    $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :name ORDER BY id");
    $stmt->execute([":name" => "%$keyword%"]);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $student = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $student->id = (int)$row["id"];
        $students[] = $student;
    }
} catch (PDOException $e) {
    $error = $e->getCode() === "23000" ? "Mã sinh viên đã tồn tại." : "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">DANH SÁCH SINH VIÊN</h4>
        <a href="test-pdo4.php?add=1" class="btn btn-success">+ Thêm sinh viên</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($showForm): ?>
        <form method="post" action="test-pdo4.php" class="card card-body mb-3">
            <input type="hidden" name="id" value="<?= (int)$form["id"] ?>">
            <h5><?= $editId > 0 ? "Sửa sinh viên" : "Thêm sinh viên" ?></h5>
            <input type="text" name="studentcode" class="form-control mb-2" placeholder="Mã SV" required value="<?= htmlspecialchars($form["studentcode"]) ?>">
            <input type="text" name="fullname" class="form-control mb-2" placeholder="Họ tên" required value="<?= htmlspecialchars($form["fullname"]) ?>">
            <input type="text" name="phone" class="form-control mb-2" placeholder="Điện thoại" value="<?= htmlspecialchars((string)$form["phone"]) ?>">
            <select name="gender" class="form-select mb-2">
                <option value="Nam" <?= $form["gender"] === "Nam" ? "selected" : "" ?>>Nam</option>
                <option value="Nữ" <?= $form["gender"] === "Nữ" ? "selected" : "" ?>>Nữ</option>
            </select>
            <div>
                <button type="submit" class="btn btn-primary">Lưu</button>
                <a href="test-pdo4.php" class="btn btn-secondary">Hủy</a>
            </div>
        </form>
    <?php endif; ?>

    <form method="get" class="d-flex gap-2 mb-3">
        <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên" value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>

    <p>Tìm thấy <?= count($students) ?> sinh viên</p>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>STT</th>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Giới tính</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $i => $s): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($s->studentCode) ?></td>
                    <td><?= htmlspecialchars($s->fullName) ?></td>
                    <td><?= htmlspecialchars($s->gender) ?></td>
                    <td>
                        <a href="test-pdo4.php?edit=<?= $s->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <form method="post" action="test-pdo4.php" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $s->id ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>