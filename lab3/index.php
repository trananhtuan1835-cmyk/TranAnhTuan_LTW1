<?php
require_once __DIR__ . "/functions/common.php";

$laptops = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15", "quantity" => 10, "price" => 16500000],
    ["id" => "LT002", "proname" => "HP Pavilion 14", "quantity" => 8, "price" => 17200000],
    ["id" => "LT003", "proname" => "Asus Vivobook 15", "quantity" => 12, "price" => 13900000],
    ["id" => "LT004", "proname" => "Acer Aspire 5", "quantity" => 9, "price" => 12500000],
    ["id" => "LT005", "proname" => "Lenovo IdeaPad 3", "quantity" => 15, "price" => 11800000],
    ["id" => "LT006", "proname" => "MacBook Air M2", "quantity" => 5, "price" => 22900000],
    ["id" => "LT007", "proname" => "MSI Modern 14", "quantity" => 7, "price" => 12900000],
    ["id" => "LT008", "proname" => "Asus TUF Gaming F15", "quantity" => 6, "price" => 19500000],
    ["id" => "LT009", "proname" => "Acer Nitro 5", "quantity" => 4, "price" => 20500000],
    ["id" => "LT010", "proname" => "Lenovo ThinkPad E14", "quantity" => 11, "price" => 18200000],
];

$accessories = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331", "quantity" => 30, "price" => 320000],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87", "quantity" => 20, "price" => 690000],
    ["id" => "PK003", "proname" => "Tai nghe HyperX Stinger", "quantity" => 18, "price" => 890000],
    ["id" => "PK004", "proname" => "Webcam Logitech C270", "quantity" => 14, "price" => 520000],
    ["id" => "PK005", "proname" => "USB Kingston 64GB", "quantity" => 50, "price" => 120000],
    ["id" => "PK006", "proname" => "Ổ cứng SSD Samsung 500GB", "quantity" => 16, "price" => 1250000],
    ["id" => "PK007", "proname" => "Lót chuột SteelSeries", "quantity" => 40, "price" => 150000],
    ["id" => "PK008", "proname" => "Đế tản nhiệt Cooler Master", "quantity" => 13, "price" => 450000],
    ["id" => "PK009", "proname" => "Hub USB-C Ugreen", "quantity" => 22, "price" => 550000],
    ["id" => "PK010", "proname" => "Loa Creative Pebble", "quantity" => 17, "price" => 480000],
];

$pageTitle = "Trang chủ";
require __DIR__ . "/includes/header.php";
?>
<main class="container my-5">
    <section class="mb-4">
        <h2>Cửa hàng máy tính</h2>
        <p>Danh sách laptop và phụ kiện máy tính hiện có.</p>
    </section>
    <section>
        <?php showProductTable($laptops, "Danh sách Laptop"); ?>
    </section>
    <section>
        <?php showProductTable($accessories, "Danh sách Phụ kiện", "VNĐ", 2); ?>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
