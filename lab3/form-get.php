<?php
require_once __DIR__ . "/functions/common.php";

$data = [];
foreach (["fullname", "age", "email", "gender", "mclass"] as $key) {
    $data[$key] = getInput($_GET, $key);
}

$method = "get";
$action = "form-get.php";
$pageTitle = "Form GET";
require __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <?php
    require __DIR__ . "/includes/student-form.php";
    if (isset($_GET["fullname"])) {
        require __DIR__ . "/includes/student-result.php";
    }
    ?>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
