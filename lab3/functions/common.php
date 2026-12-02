<?php

function formatPrice($price, $currency = "đ", $decimals = 0)
{
    return number_format($price, $decimals, ",", ".") . " " . $currency;
}

function getTotalQuantity($products)
{
    $total = 0;

    foreach ($products as $product) {
        $total += $product['quantity'];
    }

    return $total;
}

function getTotalPrice($products)
{
    $total = 0;

    foreach ($products as $product) {
        $total += $product['quantity'] * $product['price'];
    }

    return $total;
}

function showProductTable($products, $title, $currency = "đ", $decimals = 0)
{
    echo '<h5 class="mb-3">' . htmlspecialchars($title) . '</h5>';
    echo '<table class="table table-striped table-bordered">';
    echo '<thead class="table-dark">';
    echo '<tr><th>STT</th><th>Mã SP</th><th>Tên sản phẩm</th><th class="text-end">Số lượng</th><th class="text-end">Giá nhập</th></tr>';
    echo '</thead>';
    echo '<tbody>';

    $stt = 1;
    foreach ($products as $product) {
        echo '<tr>';
        echo '<td>' . $stt++ . '</td>';
        echo '<td>' . htmlspecialchars($product['id']) . '</td>';
        echo '<td>' . htmlspecialchars($product['proname']) . '</td>';
        echo '<td class="text-end">' . $product['quantity'] . '</td>';
        echo '<td class="text-end">' . formatPrice($product['price'], $currency, $decimals) . '</td>';
        echo '</tr>';
    }

    echo '</tbody>';
    echo '<tfoot>';
    echo '<tr class="table-warning fw-bold">';
    echo '<td colspan="3" class="text-end">Tổng cộng</td>';
    echo '<td class="text-end">' . getTotalQuantity($products) . '</td>';
    echo '<td class="text-end">' . formatPrice(getTotalPrice($products), $currency, $decimals) . '</td>';
    echo '</tr>';
    echo '</tfoot>';
    echo '</table>';
}