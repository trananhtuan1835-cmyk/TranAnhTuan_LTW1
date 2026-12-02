<?php
require_once __DIR__ . '/functions/common.php';

$products_C1 = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15", "quantity" => 10, "price" => 16500000],
    ["id" => "LT002", "proname" => "HP Pavilion 14", "quantity" => 8, "price" => 17200000],
    ["id" => "LT003", "proname" => "Asus Vivobook 14", "quantity" => 12, "price" => 13490000],
    ["id" => "LT004", "proname" => "Lenovo IdeaPad 3", "quantity" => 15, "price" => 11890000],
    ["id" => "LT005", "proname" => "Acer Aspire 5", "quantity" => 9, "price" => 12590000],
    ["id" => "LT006", "proname" => "MSI Modern 14", "quantity" => 6, "price" => 14290000],
    ["id" => "LT007", "proname" => "MacBook Air M1", "quantity" => 5, "price" => 18990000],
    ["id" => "LT008", "proname" => "LG Gram 14", "quantity" => 4, "price" => 24500000],
    ["id" => "LT009", "proname" => "Dell Vostro 3510", "quantity" => 7, "price" => 14750000],
    ["id" => "LT010", "proname" => "HP 245 G9", "quantity" => 11, "price" => 10250000],
];

$products_C2 = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331", "quantity" => 30, "price" => 320000],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87", "quantity" => 20, "price" => 690000],
    ["id" => "PK003", "proname" => "Tai nghe Sony WH-CH520", "quantity" => 14, "price" => 1190000],
    ["id" => "PK004", "proname" => "Webcam Logitech C270", "quantity" => 18, "price" => 590000],
    ["id" => "PK005", "proname" => "USB Kingston 64GB", "quantity" => 50, "price" => 150000],
    ["id" => "PK006", "proname" => "Ổ cứng SSD Samsung 500GB", "quantity" => 16, "price" => 1350000],
    ["id" => "PK007", "proname" => "Balo laptop Targus", "quantity" => 22, "price" => 450000],
    ["id" => "PK008", "proname" => "Đế tản nhiệt Cooler Master", "quantity" => 13, "price" => 380000],
    ["id" => "PK009", "proname" => "Hub USB-C Ugreen", "quantity" => 25, "price" => 420000],
    ["id" => "PK010", "proname" => "Miếng lót chuột Razer", "quantity" => 40, "price" => 250000],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <?php require __DIR__ . '/includes/header.php'; ?>
</head>

<body>
    <main class="container my-5">
        <section class="mb-5">
            <?php showProductTable($products_C1, "Danh sách Loại C1"); ?>
        </section>

        <section class="mb-5">
            <?php showProductTable($products_C2, "Danh sách Loại C2", "VNĐ", 2); ?>
        </section>

        <section class="mb-5">
            <h2>Lorem ipsum dolor sit amet.</h2>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nostrum officia consequatur inventore eius.</p>
        </section>
    </main>
    <div class="container mt-5">
    <h1>Lorem ipsum dolor sit amet.</h1>
    <P>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nostrum officia consequatur inventore eius, eveniet sequi doloremque delectus praesentium at illo! Mollitia, animi exercitationem eveniet necessitatibus quibusdam nostrum sunt quas dolores odit perspiciatis quam molestias, hic consequuntur fuga eligendi deleniti possimus! Modi porro, impedit inventore perspiciatis sint minus maiores ab suscipit, atque, natus ut sunt exercitationem vitae nostrum voluptatem veniam nam odit tempore maxime quasi doloribus! Perspiciatis alias dignissimos, veniam voluptas obcaecati eligendi natus tempora est incidunt quam suscipit culpa ad assumenda voluptates eaque excepturi minima illo qui maxime, dolorum at, unde molestiae fuga? Magni, maxime necessitatibus eveniet dolores culpa error.</P>
    </div>
</body>
<footer>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</footer>
</html>