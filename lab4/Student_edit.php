<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$studentDAO = new StudentDAO();

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
$student = $studentDAO->getById($id);
$errors = [];

if ($student !== null && $_SERVER["REQUEST_METHOD"] == "POST") {
    $student->studentCode = trim($_POST["studentCode"] ?? "");
    $student->fullName = trim($_POST["fullName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $student->phone = $phone === "" ? null : $phone;
    $student->gender = $_POST["gender"] ?? "";

    if ($student->studentCode === "") {
        $errors[] = "Mã sinh viên không được để trống.";
    } elseif (strlen($student->studentCode) > 20) {
        $errors[] = "Mã sinh viên tối đa 20 ký tự.";
    } elseif ($studentDAO->existsCode($student->studentCode, $student->id)) {
        $errors[] = "Mã sinh viên đã tồn tại.";
    }

    if ($student->fullName === "") {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($student->fullName) > 100) {
        $errors[] = "Họ và tên tối đa 100 ký tự.";
    }

    if ($phone !== "" && !preg_match('/^[0-9]{9,15}$/', $phone)) {
        $errors[] = "Số điện thoại phải gồm 9 đến 15 chữ số.";
    }

    if ($student->gender !== "Nam" && $student->gender !== "Nữ") {
        $errors[] = "Giới tính không hợp lệ.";
    }

    if (empty($errors)) {
        if ($studentDAO->update($student)) {
            header("Location: student_index.php");
            exit;
        } else {
            $errors[] = "Cập nhật sinh viên thất bại!";
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>
<div class="container mt-4">
    <?php if ($student == null) { ?>
        <div class="alert alert-warning">
            Không tìm thấy thông tin sinh viên!
        </div>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    <?php } else { ?>
        <h2>Cập nhật sinh viên</h2>

        <?php if (!empty($errors)) { ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error) { ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Mã sinh viên</label>
                <input type="text" name="studentCode" class="form-control"
                    value="<?= htmlspecialchars($student->studentCode) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="fullName" class="form-control"
                    value="<?= htmlspecialchars($student->fullName) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="phone" class="form-control"
                    value="<?= htmlspecialchars($student->phone ?? "") ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Giới tính</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender"
                        value="Nam" id="genderNam" <?= $student->gender === "Nam" ? "checked" : "" ?>>
                    <label class="form-check-label" for="genderNam">Nam</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender"
                        value="Nữ" id="genderNu" <?= $student->gender === "Nữ" ? "checked" : "" ?>>
                    <label class="form-check-label" for="genderNu">Nữ</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    <?php } ?>
</div>
<?php
require_once __DIR__ . "/includes/footer.php";
?>