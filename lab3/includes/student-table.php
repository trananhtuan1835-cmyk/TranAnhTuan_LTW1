<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Giới tính</th>
                <th>Năm sinh</th>
                <th>Tuổi</th>
                <th>Lớp</th>
                <th>HTML</th>
                <th>CSS</th>
                <th>PHP</th>
                <th>Tổng</th>
                <th>TB</th>
                <th>Xếp loại</th>
                <th>Học bổng</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($students as $student) {
                $student->showInfo();
            }
            ?>
        </tbody>
    </table>
</div>
