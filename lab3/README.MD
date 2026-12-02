# Lab3 - Function trong PHP

## Mục đích và lợi ích của Function
Function gom một đoạn mã làm một việc cụ thể để gọi lại nhiều lần, giúp tái sử dụng code, giảm lặp và dễ bảo trì.

## Các loại Function đã sử dụng
- Có trả về giá trị: formatPrice(), getTotalQuantity(), getTotalPrice().
- Không trả về giá trị (xuất HTML): showProductTable().
- Có tham số mặc định: formatPrice(), showProductTable().

## Parameter và Argument
- Parameter: biến khai báo trong hàm, ví dụ $price, $currency.
- Argument: giá trị truyền vào khi gọi hàm, ví dụ formatPrice(250000, "VNĐ").

## Hàm dùng tham số mặc định
formatPrice($price, $currency = "đ", $decimals = 0) và showProductTable($products, $title, $currency = "đ", $decimals = 0).

## Phân biệt return và echo
- return: trả giá trị về nơi gọi để dùng tiếp và kết thúc hàm.
- echo: xuất nội dung trực tiếp ra trình duyệt, không trả giá trị.

## Lợi ích của hàm dùng chung trong file riêng
Dễ quản lý, nhiều trang dùng chung bằng require_once, sửa một nơi áp dụng toàn bộ website.