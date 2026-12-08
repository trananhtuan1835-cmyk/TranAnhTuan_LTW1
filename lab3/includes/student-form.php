<section class="mb-4 shadow p-3 mx-auto" style="max-width: 500px;">
    <h2>Thông tin sinh viên</h2>
    <form action="<?= $action ?>" method="<?= $method ?>">
        <div class="mb-3">
            <label for="fullname">Họ và tên</label>
            <input type="text" class="form-control" id="fullname" name="fullname" value="<?= htmlspecialchars($data["fullname"]) ?>" required>
        </div>
        <div class="mb-3">
            <label for="age">Tuổi</label>
            <input type="number" class="form-control" id="age" name="age" value="<?= htmlspecialchars($data["age"]) ?>" required>
        </div>
        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($data["email"]) ?>" required>
        </div>
        <div class="mb-3">
            <span>Giới tính:</span>
            <?php foreach (GENDERS as $value => $label): ?>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender<?= $value ?>" name="gender" value="<?= $value ?>" <?= ($data["gender"] ?: "1") == $value ? "checked" : "" ?>>
                    <label class="form-check-label" for="gender<?= $value ?>"><?= $label ?></label>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="mb-3">
            <label for="mclass">Lớp</label>
            <select class="form-select" id="mclass" name="mclass" required>
                <option value="">-- Chọn lớp --</option>
                <?php foreach (CLASSES as $class): ?>
                    <option value="<?= $class ?>" <?= $data["mclass"] === $class ? "selected" : "" ?>><?= $class ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="d-flex justify-content-center gap-3">
            <button type="submit" class="btn btn-primary">Gửi</button>
            <button type="reset" class="btn btn-secondary">Làm lại</button>
        </div>
    </form>
</section>
