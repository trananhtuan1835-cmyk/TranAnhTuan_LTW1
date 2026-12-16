# Lab 4 - Kết nối và truy vấn cơ sở dữ liệu trong PHP

## 1. Phân biệt MySQL và phpMyAdmin
- MySQL là hệ quản trị cơ sở dữ liệu, chịu trách nhiệm lưu trữ và xử lý dữ liệu.
- phpMyAdmin là ứng dụng web giúp quản lý MySQL bằng giao diện (tạo database, bảng, chạy SQL, export/import).

## 2. Phân biệt Database, Table, Record và Field
- Database: tập hợp các bảng và dữ liệu liên quan.
- Table: bảng lưu dữ liệu theo hàng và cột (ví dụ students).
- Record: một dòng dữ liệu trong bảng (một sinh viên).
- Field: một cột trong bảng (ví dụ fullname).

## 3. PRIMARY KEY, AUTO_INCREMENT và UNIQUE
- PRIMARY KEY: khóa chính, xác định duy nhất mỗi bản ghi, không NULL.
- AUTO_INCREMENT: MySQL tự động tăng giá trị cột số nguyên mỗi khi thêm bản ghi.
- UNIQUE: các giá trị trong cột không được trùng nhau (ví dụ studentcode).

## 4. MySQLi Procedural và Object-Oriented
- Procedural: dùng hàm, ví dụ mysqli_connect($host, $user, $pass, $db), mysqli_query($conn, $sql).
- Object-Oriented: dùng đối tượng và phương thức, ví dụ $conn = new mysqli(...), $conn->query($sql).
- Hai cách có chức năng tương đương, OOP có cấu trúc rõ ràng, dễ tái sử dụng hơn.

## 5. fetch_assoc() và fetch_all()
- fetch_assoc(): mỗi lần gọi lấy một dòng kết quả dưới dạng mảng kết hợp, thường dùng trong vòng lặp while.
- fetch_all(): lấy toàn bộ các dòng kết quả cùng lúc thành một mảng (ví dụ fetch_all(MYSQLI_ASSOC)).

## 6. Mục đích của Export và Import
- Export: sao lưu cơ sở dữ liệu ra file (.sql) để lưu trữ, chia sẻ hoặc phòng mất dữ liệu.
- Import: phục hồi hoặc chuyển dữ liệu từ file .sql vào một cơ sở dữ liệu khác.

## 7. Cập nhật mã nguồn lên GitHub
git status
git add .
git commit -m "Hoan thanh Lab 4"
git push origin main