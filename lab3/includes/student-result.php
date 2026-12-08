<div class="card mt-4 mx-auto" style="max-width: 500px;">
    <div class="card-header bg-primary text-white">Thông tin đã nhập</div>
    <div class="card-body">
        <table class="table table-bordered mb-0">
            <tr><th>Họ và tên</th><td><?= htmlspecialchars($data["fullname"]) ?></td></tr>
            <tr><th>Tuổi</th><td><?= htmlspecialchars($data["age"]) ?></td></tr>
            <tr><th>Email</th><td><?= htmlspecialchars($data["email"]) ?></td></tr>
            <tr><th>Giới tính</th><td><?= GENDERS[$data["gender"]] ?? "Không xác định" ?></td></tr>
            <tr><th>Lớp</th><td><?= htmlspecialchars($data["mclass"]) ?></td></tr>
        </table>
    </div>
</div>
