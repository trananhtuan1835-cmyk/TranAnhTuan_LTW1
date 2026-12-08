<?php
$menu = [
    ['ten' => 'Trang chủ', 'link' => '#home'],
    ['ten' => 'Sản phẩm', 'link' => '#products'],
    ['ten' => 'Thương hiệu', 'link' => '#brands'],
    ['ten' => 'Báo giá', 'link' => '#quote'],
    ['ten' => 'Liên hệ', 'link' => '#contact'],
];

$products = [
    ['ten' => 'Laptop Dell Inspiron 15', 'gia' => 15990000],
    ['ten' => 'Laptop Asus Vivobook 14', 'gia' => 13490000],
    ['ten' => 'Laptop HP Pavilion 15', 'gia' => 16750000],
    ['ten' => 'Laptop Lenovo IdeaPad 3', 'gia' => 11890000],
    ['ten' => 'Laptop Acer Aspire 5', 'gia' => 12590000],
    ['ten' => 'Laptop MSI Modern 14', 'gia' => 14290000],
    ['ten' => 'MacBook Air M1 13 inch', 'gia' => 18990000],
    ['ten' => 'Laptop LG Gram 14', 'gia' => 24500000],
];

$brands = [
    ['ten' => 'Dell', 'logo' => 'images/dell.png'],
    ['ten' => 'Asus', 'logo' => 'images/asus.png'],
    ['ten' => 'HP', 'logo' => 'images/hp.png'],
    ['ten' => 'Lenovo', 'logo' => 'images/lenovo.png'],
    ['ten' => 'Acer', 'logo' => 'images/acer.png'],
    ['ten' => 'Apple', 'logo' => 'images/apple.png'],
];

$categories = ['Laptop văn phòng', 'Laptop gaming', 'Laptop đồ họa', 'Phụ kiện', 'Màn hình'];

$deliveryMethods = [
    'email' => 'Qua Email',
    'sms' => 'Qua SMS',
    'phone' => 'Gọi điện thoại',
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TechStore - Giới thiệu sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/CSS/lab2/Test2.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#home">
            <img src="images/logo.png" alt="Logo" class="logo-img" onerror="this.style.display='none'">
            <span class="fw-bold">TechStore</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav ms-auto">
                <?php foreach ($menu as $item): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $item['link'] ?>"><?= $item['ten'] ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>

<section class="banner" id="home">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-6">
                <h1 class="display-5 fw-bold">TechStore - Công nghệ trong tầm tay</h1>
                <p class="lead mt-3">Chuyên cung cấp laptop và phụ kiện chính hãng, giá tốt, bảo hành uy tín, giao hàng nhanh toàn quốc.</p>
                <a href="#products" class="btn btn-light btn-lg mt-2">Khám phá ngay</a>
            </div>
            <div class="col-md-6 text-center">
                <img src="images/banner.jpg" alt="Banner" class="img-fluid rounded-4" onerror="this.src='https://via.placeholder.com/600x320?text=TechStore'">
            </div>
        </div>
    </div>
</section>

<section class="py-5" id="products">
    <div class="container">
        <h2 class="section-title">Sản phẩm nổi bật</h2>
        <p class="text-muted">Tổng số sản phẩm: <strong><?= count($products) ?></strong></p>
        <div class="row g-4">
            <?php foreach ($products as $sp): ?>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card product-card h-100">
                        <img src="images/default-product.jpg" class="card-img-top" alt="<?= $sp['ten'] ?>" onerror="this.src='https://via.placeholder.com/300x200?text=San+pham'">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= $sp['ten'] ?></h5>
                            <p class="price mb-3"><?= number_format($sp['gia'], 0, ',', '.') ?> đ</p>
                            <div class="mt-auto d-grid gap-2">
                                <a href="#" class="btn btn-outline-primary">Xem chi tiết</a>
                                <a href="#" class="btn btn-primary">Mua ngay</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5 bg-white" id="brands">
    <div class="container">
        <h2 class="section-title">Thương hiệu nổi bật</h2>
        <div class="row g-3">
            <?php foreach ($brands as $b): ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="brand-box">
                        <img src="<?= $b['logo'] ?>" alt="<?= $b['ten'] ?>" onerror="this.style.display='none'">
                        <h6 class="mb-0 fw-bold"><?= $b['ten'] ?></h6>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5" id="quote">
    <div class="container">
        <h2 class="section-title">Đăng ký nhận báo giá</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form class="quote-form" method="post" action="#">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="hoten" class="form-label">Họ và tên</label>
                            <input type="text" class="form-control" id="hoten" name="hoten" placeholder="Nguyễn Văn A">
                        </div>
                        <div class="col-md-6">
                            <label for="sdt" class="form-label">Số điện thoại</label>
                            <input type="tel" class="form-control" id="sdt" name="sdt" placeholder="0901234567">
                        </div>
                        <div class="col-12">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="email@example.com">
                        </div>
                        <div class="col-12">
                            <label for="danhmuc" class="form-label">Danh mục sản phẩm quan tâm</label>
                            <select class="form-select" id="danhmuc" name="danhmuc">
                                <option value="">-- Chọn danh mục --</option>
                                <?php foreach ($categories as $dm): ?>
                                    <option value="<?= $dm ?>"><?= $dm ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label d-block">Hình thức nhận báo giá</label>
                            <?php foreach ($deliveryMethods as $key => $label): ?>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="hinhthuc" id="ht_<?= $key ?>" value="<?= $key ?>">
                                    <label class="form-check-label" for="ht_<?= $key ?>"><?= $label ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="col-12">
                            <label for="noidung" class="form-label">Nội dung yêu cầu</label>
                            <textarea class="form-control" id="noidung" name="noidung" rows="4" placeholder="Nhập yêu cầu của bạn..."></textarea>
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Gửi yêu cầu</button>
                            <button type="reset" class="btn btn-outline-secondary px-4">Làm mới</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<footer class="pt-5 pb-3" id="contact">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h5 class="text-white fw-bold">TechStore</h5>
                <p>Cửa hàng laptop và phụ kiện công nghệ chính hãng, cam kết giá tốt và dịch vụ hậu mãi chu đáo.</p>
            </div>
            <div class="col-md-4">
                <h5 class="text-white fw-bold">Liên hệ</h5>
                <p class="mb-1">Địa chỉ: 123 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh</p>
                <p class="mb-1">Điện thoại: 0901 234 567</p>
                <p class="mb-1">Email: <a href="mailto:contact@techstore.vn">contact@techstore.vn</a></p>
            </div>
            <div class="col-md-3">
                <h5 class="text-white fw-bold">Giờ làm việc</h5>
                <p class="mb-1">Thứ 2 - Thứ 7: 8:00 - 21:00</p>
                <p class="mb-1">Chủ nhật: 9:00 - 18:00</p>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center mb-0 small">&copy; 2026 TechStore. All rights reserved.</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>