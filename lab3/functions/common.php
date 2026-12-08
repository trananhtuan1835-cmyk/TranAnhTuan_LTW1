<?php
const GENDERS = ["1" => "Nam", "2" => "Nữ", "3" => "Khác"];
const CLASSES = ["CCQ25111C", "CCQ25111D", "CCQ25111G"];

function formatPrice($price, $currency = "đ", $decimals = 0)
{
    return number_format($price, $decimals, ",", ".") . " $currency";
}

function getTotalQuantity($products)
{
    $total = 0;
    foreach ($products as $product) {
        $total += $product["quantity"];
    }
    return $total;
}

function getTotalPrice($products)
{
    $total = 0;
    foreach ($products as $product) {
        $total += $product["quantity"] * $product["price"];
    }
    return $total;
}

function showProductTable($products, $tableTitle, $currency = "đ", $decimals = 0)
{
    echo "<h3 class='mt-4 mb-3'>$tableTitle</h3>";
    echo "<div class='table-responsive'><table class='table table-bordered table-hover table-striped align-middle'>";
    echo "<thead class='table-dark'><tr><th>STT</th><th>Mã SP</th><th>Tên sản phẩm</th><th>Số lượng</th><th class='text-end'>Giá nhập</th></tr></thead><tbody>";

    foreach ($products as $key => $product) {
        echo "<tr>";
        echo "<td>" . ($key + 1) . "</td>";
        echo "<td>{$product['id']}</td>";
        echo "<td>{$product['proname']}</td>";
        echo "<td class='text-center'>{$product['quantity']}</td>";
        echo "<td class='text-end'>" . formatPrice($product["price"], $currency, $decimals) . "</td>";
        echo "</tr>";
    }

    echo "</tbody><tfoot class='table-warning fw-bold'><tr>";
    echo "<td colspan='3' class='text-end'>Tổng cộng</td>";
    echo "<td class='text-center'>" . getTotalQuantity($products) . "</td>";
    echo "<td class='text-end'>" . formatPrice(getTotalPrice($products), $currency, $decimals) . "</td>";
    echo "</tr></tfoot></table></div>";
}

function getInput($source, $key)
{
    $value = $source[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}
