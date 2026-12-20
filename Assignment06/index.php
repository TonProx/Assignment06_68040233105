
<?php
header('Content-Type: text/html; charset=UTF-8');

// อัตราค่าลงทะเบียนต่อวัน
$courses = [
    'Web Development' => 500,
    'Data Analytics' => 700,
    'Artificial Intelligence' => 900,
    'Cybersecurity' => 800
];

// กำหนดค่าเริ่มต้น
$data = [
    'student_id' => '',
    'fullname' => '',
    'email' => '',
    'course' => '',
    'days' => ''
];

$errors = [];
$success = false;
$total = 0;

// ตรวจสอบว่ามีการส่งข้อมูลด้วย POST หรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // รับข้อมูลและตรวจสอบชนิดข้อมูล
    foreach ($data as $key => $value) {
        if (isset($_POST[$key]) && is_string($_POST[$key])) {
            $data[$key] = trim($_POST[$key]);
        }
    }

    // 1. ตรวจสอบรหัสผู้สมัคร
    if ($data['student_id'] === '') {
        $errors['student_id'] = 'กรุณากรอกรหัสผู้สมัคร';
    } elseif (!preg_match('/^TR[0-9]{3}$/', $data['student_id'])) {
        $errors['student_id'] = 'รหัสผู้สมัครต้องขึ้นต้นด้วย TR ตามด้วยตัวเลข 3 หลัก';
    }

    // 2. ตรวจสอบชื่อ-นามสกุล
    if ($data['fullname'] === '') {
        $errors['fullname'] = 'กรุณากรอกชื่อ-นามสกุล';
    } elseif (preg_match_all('/./us', $data['fullname']) > 100) {
        $errors['fullname'] = 'ชื่อต้องไม่เกิน 100 จุดรหัส Unicode';
    }

    // 3. ตรวจสอบอีเมล
    if ($data['email'] === '') {
        $errors['email'] = 'กรุณากรอกอีเมล';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'รูปแบบอีเมลไม่ถูกต้อง';
    }

    // 4. ตรวจสอบหลักสูตรด้วย Allowlist
    if (!array_key_exists($data['course'], $courses)) {
        $errors['course'] = 'กรุณาเลือกหลักสูตรที่กำหนด';
    }

    // 5. ตรวจสอบจำนวนวัน
    if ($data['days'] === '') {
        $errors['days'] = 'กรุณากรอกจำนวนวัน';
    } elseif (
        !preg_match('/^[0-9]+$/', $data['days']) ||
        (int)$data['days'] < 1 ||
        (int)$data['days'] > 3
    ) {
        $errors['days'] = 'จำนวนวันต้องเป็นจำนวนเต็ม 1-3 วัน';
    }

    // คำนวณเมื่อข้อมูลถูกต้องทุกช่อง
    if (empty($errors)) {
        $days = (int)$data['days'];
        $total = $courses[$data['course']] * $days;
        $success = true;
    }
}

// ฟังก์ชันแสดงข้อมูลอย่างปลอดภัย
function e($value) {
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบลงทะเบียนเข้าร่วมกิจกรรมอบรม</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<main class="container">

    <h1>ลงทะเบียนเข้าร่วมกิจกรรมอบรม</h1>

    <div class="content">

        <!-- แบบฟอร์มลงทะเบียน -->
        <section class="card">

            <h2>แบบฟอร์มลงทะเบียน</h2>

            <form action="index.php" method="POST" novalidate>

                <div class="form-group">
                    <label>รหัสผู้สมัคร</label>
                    <input type="text" name="student_id"
                        value="<?= e($data['student_id']) ?>"
                        placeholder="เช่น TR001">
                    <?php if (isset($errors['student_id'])): ?>
                        <small class="error"><?= e($errors['student_id']) ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>ชื่อ-นามสกุล</label>
                    <input type="text" name="fullname"
                        value="<?= e($data['fullname']) ?>"
                        placeholder="กรอกชื่อ-นามสกุล">
                    <?php if (isset($errors['fullname'])): ?>
                        <small class="error"><?= e($errors['fullname']) ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>อีเมล</label>
                    <input type="text" name="email"
                        value="<?= e($data['email']) ?>"
                        placeholder="example@email.com">
                    <?php if (isset($errors['email'])): ?>
                        <small class="error"><?= e($errors['email']) ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>หลักสูตรอบรม</label>
                    <select name="course">
                        <option value="">-- เลือกหลักสูตร --</option>

                        <?php foreach ($courses as $name => $price): ?>
                            <option value="<?= e($name) ?>"
                                <?= $data['course'] === $name ? 'selected' : '' ?>>
                                <?= e($name) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                    <?php if (isset($errors['course'])): ?>
                        <small class="error"><?= e($errors['course']) ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>จำนวนวันที่อบรม</label>
                    <input type="number" name="days"
                        min="1" max="3"
                        value="<?= e($data['days']) ?>"
                        placeholder="1-3 วัน">
                    <?php if (isset($errors['days'])): ?>
                        <small class="error"><?= e($errors['days']) ?></small>
                    <?php endif; ?>
                </div>

                <button type="submit">ลงทะเบียน</button>

            </form>

        </section>

        <!-- ผลการลงทะเบียน -->
        <section class="card">

            <h2>ข้อมูลลงทะเบียน</h2>

            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($errors)): ?>

                <div class="alert alert-error">
                    กรุณาแก้ไขข้อมูลที่ไม่ถูกต้อง
                </div>

                <p>พบข้อผิดพลาด <?= count($errors) ?> รายการ</p>

            <?php elseif ($success): ?>

                <div class="alert alert-success">
                    ลงทะเบียนสำเร็จ!
                </div>

                <div class="result">
                    <p>รหัสผู้สมัคร: <?= e($data['student_id']) ?></p>
                    <p>ชื่อ-นามสกุล: <?= e($data['fullname']) ?></p>
                    <p>อีเมล: <?= e($data['email']) ?></p>
                    <p>หลักสูตร: <?= e($data['course']) ?></p>
                    <p>จำนวนวัน: <?= e($data['days']) ?></p>

                    <hr>

                    <h3>ค่าลงทะเบียนทั้งหมด</h3>
                    <h2 class="price">
                        <?= number_format($total, 2) ?> บาท
                    </h2>
                </div>

            <?php else: ?>

                <p>กรุณากรอกข้อมูลเพื่อลงทะเบียน</p>

            <?php endif; ?>

        </section>

    </div>

</main>

</body>
</html>
