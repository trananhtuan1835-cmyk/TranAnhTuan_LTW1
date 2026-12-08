<?php
require_once __DIR__ . "/functions/common.php";
require_once __DIR__ . "/classes/Student.php";
$allStudents = require __DIR__ . "/data/students.php";

$fullname = getInput($_GET, "fullname");
$gender = getInput($_GET, "gender");
$mclass = getInput($_GET, "mclass");

$errors = [];
if (mb_strlen($fullname) > 50) {
    $errors[] = "Họ tên tìm kiếm tối đa 50 ký tự.";
}
if (!preg_match('/^[\p{L}\p{M} ]*$/u', $fullname)) {
    $errors[] = "Họ tên chỉ được chứa chữ cái và khoảng trắng.";
}
if ($gender !== "" && !isset(GENDERS[$gender])) {
    $errors[] = "Giới tính không hợp lệ.";
}
if ($mclass !== "" && !in_array($mclass, CLASSES, true)) {
    $errors[] = "Lớp không hợp lệ.";
}

$students = [];
if (!$errors) {
    $students = array_filter($allStudents, function ($student) use ($fullname, $gender, $mclass) {
        return ($fullname === "" || mb_stripos($student->fullName, $fullname) !== false)
            && ($gender === "" || $student->gender === GENDERS[$gender])
            && ($mclass === "" || $student->className === $mclass);
    });
}

$pageTitle = "Tìm kiếm sinh viên";
require __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <h3 class="mb-3">Tìm kiếm sinh viên</h3>
    <form action="student-search.php" method="get" class="row g-3 mb-4">
        <div class="col-md-5">
            <input type="text" class="form-control" name="fullname" placeholder="Họ tên" value="<?= htmlspecialchars($fullname) ?>">
        </div>
        <div class="col-md-2">
            <select class="form-select" name="gender">
                <option value="">Mọi giới tính</option>
                <?php foreach (GENDERS as $value => $label): ?>
                    <option value="<?= $value ?>" <?= $gender == $value ? "selected" : "" ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-select" name="mclass">
                <option value="">Mọi lớp</option>
                <?php foreach (CLASSES as $class): ?>
                    <option value="<?= $class ?>" <?= $mclass === $class ? "selected" : "" ?>><?= $class ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary">Tìm</button>
            <a href="student-search.php" class="btn btn-secondary">Xóa lọc</a>
        </div>
    </form>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php elseif (count($students) === 0): ?>
        <div class="alert alert-warning">Không tìm thấy sinh viên phù hợp.</div>
    <?php else: ?>
        <p>Tìm được <strong><?= count($students) ?></strong> sinh viên.</p>
        <?php require __DIR__ . "/includes/student-table.php"; ?>
    <?php endif; ?>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
