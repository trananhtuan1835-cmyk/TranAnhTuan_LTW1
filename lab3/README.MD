# Lab 3

## Các lệnh nhúng file
| Lệnh | File tồn tại | File không tồn tại | Nhúng 2 lần |
|---|---|---|---|
| include | Chạy bình thường | Warning, chạy tiếp | Hiện 2 lần |
| require | Chạy bình thường | Fatal error, dừng | Hiện 2 lần |
| include_once | Chạy bình thường | Warning, chạy tiếp | Hiện 1 lần |
| require_once | Chạy bình thường | Fatal error, dừng | Hiện 1 lần |

## Function
- Mục đích: gom một công việc để tái sử dụng, giảm lặp code, dễ bảo trì.
- Loại đã dùng: có tham số, có giá trị trả về, không trả về giá trị, có tham số mặc định.
- Parameter là biến khai báo trong hàm; Argument là giá trị truyền vào khi gọi.
- Hàm có tham số mặc định: formatPrice(), showProductTable().
- return trả giá trị về nơi gọi và kết thúc hàm; echo xuất dữ liệu ra trình duyệt.
- Tách hàm ra file riêng: dùng chung nhiều trang, sửa một nơi, code gọn.

## Class và Object
- Function dùng cho một tác vụ độc lập; Class dùng khi dữ liệu và hành vi gắn với cùng một đối tượng.
- $this trỏ đến đối tượng hiện tại.
- Toán tử -> truy cập thuộc tính hoặc gọi phương thức của đối tượng.
- Tái sử dụng phương thức giúp tránh lặp code, kết quả nhất quán, dễ sửa.

## GET và POST
- GET: dữ liệu nằm trên URL (Query String); dùng để tìm kiếm, lọc, chia sẻ liên kết.
- POST: dữ liệu nằm trong Request Body; dùng khi gửi thông tin nhạy cảm hoặc thêm, sửa dữ liệu.
- POST không tự mã hóa dữ liệu, cần HTTPS để bảo mật.
