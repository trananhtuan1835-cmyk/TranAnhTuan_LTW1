<?php
require_once __DIR__ . "/functions/common.php";

$data = [];
foreach (["fullname", "age", "email", "gender", "mclass"] as $key) {
    $data[$key] = getInput($_POST, $key);
}

$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($data["fullname"] === "") {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($data["fullname"]) < 5) {
        $errors[] = "Họ và tên phải có ít nhất 5 ký tự.";
    }

    $ageRange = ["options" => ["min_range" => 18, "max_range" => 60]];
    if (filter_var($data["age"], FILTER_VALIDATE_INT, $ageRange) === false) {
        $errors[] = "Tuổi phải là số nguyên từ 18 đến 60.";
    }

    if ($data["email"] === "") {
        $errors[] = "Email không được để trống.";
    } elseif (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }

    if (!isset(GENDERS[$data["gender"]])) {
        $errors[] = "Vui lòng chọn giới tính hợp lệ.";
    }

    if (!in_array($data["mclass"], CLASSES, true)) {
        $errors[] = "Vui lòng chọn lớp hợp lệ.";
    }
}

$method = "post";
$action = "form-post.php";
$pageTitle = "Form POST";
require __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <?php require __DIR__ . "/includes/student-form.php"; ?>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <?php require __DIR__ . "/includes/student-result.php"; ?>
        <?php endif; ?>
    <?php endif; ?>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
