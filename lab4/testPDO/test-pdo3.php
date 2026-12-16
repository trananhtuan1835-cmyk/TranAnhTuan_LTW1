<?php
require_once __DIR__ . "/../models/Student.php";

$keyword = trim($_GET["keyword"] ?? "");
$students = [];
$error = "";
$conn = null;
$stmt = null;

try {
    $dsn = "mysql:host=localhost;port=3306;dbname=lab4;charset=utf8mb4";
    $conn = new PDO($dsn, "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT * FROM students WHERE fullname LIKE :name ORDER BY id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([":name" => "%$keyword%"]);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $student = new Student(
            $row["studentcode"],
            $row["fullname"],
            $row["phone"],
            $row["gender"]
        );
        $student->id = (int)$row["id"];
        $students[] = $student;
    }
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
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
    <title>Danh sách sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h4 class="mb-3">DANH SÁCH SINH VIÊN</h4>

    <form method="get" class="d-flex gap-2 mb-3">
        <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên" value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php else: ?>
        <p>Tìm thấy <?= count($students) ?> sinh viên</p>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $i => $s): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($s->studentCode) ?></td>
                        <td><?= htmlspecialchars($s->fullName) ?></td>
                        <td><?= htmlspecialchars((string)$s->phone) ?></td>
                        <td><?= htmlspecialchars($s->gender) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>