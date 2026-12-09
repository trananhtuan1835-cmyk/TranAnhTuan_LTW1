<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$studentDAO = new StudentDAO();
$errors = [];
$studentCode = "";
$fullName = "";
$phone = "";
$gender = "Nam";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName = trim($_POST["fullName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "";

    if ($studentCode === "") {
        $errors[] = "Mã sinh viên không được để trống.";
    } elseif (strlen($studentCode) > 20) {
        $errors[] = "Mã sinh viên tối đa 20 ký tự.";
    } elseif ($studentDAO->existsCode($studentCode)) {
        $errors[] = "Mã sinh viên đã tồn tại.";
    }

    if ($fullName === "") {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullName) > 100) {
        $errors[] = "Họ và tên tối đa 100 ký tự.";
    }

    if ($phone !== "" && !preg_match('/^[0-9]{9,15}$/', $phone)) {
        $errors[] = "Số điện thoại phải gồm 9 đến 15 chữ số.";
    }

    if ($gender !== "Nam" && $gender !== "Nữ") {
        $errors[] = "Giới tính không hợp lệ.";
    }

    if (empty($errors)) {
        $student = new Student(
            $studentCode,
            $fullName,
            $phone === "" ? null : $phone,
            $gender
        );

        if ($studentDAO->insert($student)) {
            header("Location: student_index.php");
            exit;
        } else {
            $errors[] = "Thêm sinh viên thất bại!";
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>
<div class="container mt-4">
    <h2>Thêm sinh viên</h2>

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
                value="<?= htmlspecialchars($studentCode) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="fullName" class="form-control"
                value="<?= htmlspecialchars($fullName) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control"
                value="<?= htmlspecialchars($phone) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Giới tính</label>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender"
                    value="Nam" id="genderNam" <?= $gender === "Nam" ? "checked" : "" ?>>
                <label class="form-check-label" for="genderNam">Nam</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender"
                    value="Nữ" id="genderNu" <?= $gender === "Nữ" ? "checked" : "" ?>>
                <label class="form-check-label" for="genderNu">Nữ</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
<?php
require_once __DIR__ . "/includes/footer.php";
?>