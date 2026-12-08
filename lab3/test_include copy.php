<?php
$commands = ["include", "require", "include_once", "require_once"];
$cases = ["exists" => "File tồn tại", "missing" => "File không tồn tại", "twice" => "Nhúng 2 lần"];
$command = $_GET["cmd"] ?? "include";
$case = $_GET["case"] ?? "exists";

foreach ($commands as $c) {
    foreach ($cases as $key => $label) {
        echo "<a href='?cmd=$c&case=$key'>$c - $label</a><br>";
    }
}

$file = __DIR__ . ($case === "missing" ? "/includes/missing.php" : "/includes/sample.php");
$times = $case === "twice" ? 2 : 1;

echo "<hr><p>Bắt đầu</p>";

for ($i = 0; $i < $times; $i++) {
    switch ($command) {
        case "require":
            require $file;
            break;
        case "include_once":
            include_once $file;
            break;
        case "require_once":
            require_once $file;
            break;
        default:
            include $file;
    }
}

echo "<p>Kết thúc</p>";
