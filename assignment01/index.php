
<?php
header('Content-Type: text/html; charset=UTF-8');

// อัตราค่าลงทะเบียนต่อวัน
$courses = [
    'Web Development' => 500,
    'Data Analytics' => 700,
    'Artificial Intelligence' => 900,
    'Cybersecurity' => 800
];

// ข้อมูลเริ่มต้น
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
$testMode = false;

// รับข้อมูลจาก POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($data as $key => $value) {
        if (isset($_POST[$key]) && is_string($_POST[$key])) {
            $data[$key] = trim($_POST[$key]);
        }
    }

    // ตรวจสอบรหัสผู้สมัคร
    if ($data['student_id'] === '') {
        $errors['student_id'] = 'กรุณากรอกรหัสผู้สมัคร';
    } elseif (!preg_match('/^TR[0-9]{3}$/', $data['student_id'])) {
        $errors['student_id'] = 'รหัสต้องขึ้นต้นด้วย TR ตามด้วยตัวเลข 3 หลัก';
    }

    // ตรวจสอบชื่อ
    if ($data['fullname'] === '') {
        $errors['fullname'] = 'กรุณากรอกชื่อ-นามสกุล';
    } elseif (preg_match_all('/./us', $data['fullname']) > 100) {
        $errors['fullname'] = 'ชื่อต้องไม่เกิน 100 จุดรหัส Unicode';
    }

    // ตรวจสอบอีเมล
    if ($data['email'] === '') {
        $errors['email'] = 'กรุณากรอกอีเมล';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'รูปแบบอีเมลไม่ถูกต้อง';
    }

    // ตรวจสอบหลักสูตร
    if (!array_key_exists($data['course'], $courses)) {
        $errors['course'] = 'กรุณาเลือกหลักสูตรที่กำหนด';
    }

    // ตรวจสอบจำนวนวัน
    if ($data['days'] === '') {
        $errors['days'] = 'กรุณากรอกจำนวนวัน';
    } elseif (
        !preg_match('/^[0-9]+$/', $data['days']) ||
        (int)$data['days'] < 1 ||
        (int)$data['days'] > 3
    ) {
        $errors['days'] = 'จำนวนวันต้องเป็นจำนวนเต็ม 1-3 วัน';
    }

    // คำนวณเมื่อข้อมูลถูกต้อง
    if (empty($errors)) {
        $total = $courses[$data['course']] * (int)$data['days'];
        $success = true;
    }

    // ตรวจสอบโหมดทดสอบ
    if (
        isset($_POST['test_mode']) &&
        is_string($_POST['test_mode'])
    ) {
        $testMode = true;
    }
}

// ป้องกัน XSS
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

                <button type="submit" class="main-button">
                    ลงทะเบียน
                </button>

            </form>

            <!-- ปุ่มทดสอบ 3 รูปแบบ -->
            <div class="test-section">

                <h3>ทดลองทดสอบระบบ</h3>

                <p class="test-description">
                    เลือกตัวอย่างเพื่อทดสอบการทำงานของระบบ
                </p>

                <!-- ทดสอบข้อมูลถูกต้อง -->
                <form method="POST" action="index.php">
                    <input type="hidden" name="student_id" value="TR001">
                    <input type="hidden" name="fullname" value="สมชาย ใจดี">
                    <input type="hidden" name="email" value="somchai@example.com">
                    <input type="hidden" name="course" value="Web Development">
                    <input type="hidden" name="days" value="2">
                    <input type="hidden" name="test_mode" value="success">

                    <button type="submit" class="test-button test-success">
                        1. ทดสอบข้อมูลถูกต้อง
                    </button>
                </form>

                <!-- ทดสอบข้อมูลผิด -->
                <form method="POST" action="index.php">
                    <input type="hidden" name="student_id" value="AB001">
                    <input type="hidden" name="fullname" value="สมชาย ใจดี">
                    <input type="hidden" name="email" value="somchai@">
                    <input type="hidden" name="course" value="Web Development">
                    <input type="hidden" name="days" value="4">
                    <input type="hidden" name="test_mode" value="errors">

                    <button type="submit" class="test-button test-error">
                        2. ทดสอบข้อมูลผิด
                    </button>
                </form>

                <!-- ทดสอบ XSS -->
                <form method="POST" action="index.php">
                    <input type="hidden" name="student_id" value="TR003">
                    <input type="hidden" name="fullname" value="&lt;b&gt;Somchai&lt;/b&gt;">
                    <input type="hidden" name="email" value="test@example.com">
                    <input type="hidden" name="course" value="Cybersecurity">
                    <input type="hidden" name="days" value="1">
                    <input type="hidden" name="test_mode" value="xss">

                    <button type="submit" class="test-button test-xss">
                        3. ทดสอบ XSS / Output Escaping
                    </button>
                </form>

            </div>

        </section>


        <!-- ข้อมูลด้านขวา -->
        <section class="card">

            <!-- ผลการลงทะเบียน -->
            <h2>ข้อมูลลงทะเบียน</h2>

            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($errors)): ?>

                <div class="alert alert-error">
                    กรุณาแก้ไขข้อมูลที่ไม่ถูกต้อง
                </div>

                <p>พบข้อผิดพลาด <?= count($errors) ?> รายการ</p>

            <?php elseif ($success): ?>

                <div class="alert alert-success">
                    <?= $testMode ? 'ทดสอบสำเร็จ! ข้อมูลผ่านการตรวจสอบ' : 'ลงทะเบียนสำเร็จ!' ?>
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

                    <?php if ($testMode && $data['fullname'] === '<b>Somchai</b>'): ?>
                        <div class="xss-note">
                            <strong>ผลการทดสอบ XSS:</strong>
                            <p>ข้อความ HTML ถูกแสดงเป็นข้อความธรรมดา ไม่ได้ทำงานเป็นแท็ก HTML</p>
                        </div>
                    <?php endif; ?>

                </div>

            <?php else: ?>

                <p>กรุณากรอกข้อมูลเพื่อลงทะเบียน หรือเลือกปุ่มทดสอบ</p>

            <?php endif; ?>


            <!-- ข้อมูล AI -->
            <div class="ai-info">

                <h2>เครื่องมือที่ใช้ในการพัฒนาเว็บไซต์</h2>

                <div class="ai-header">
                    <span class="ai-icon">AI</span>

                    <div>
                        <h3>ChatGPT</h3>
                        <p>Generative AI Model: GPT-6</p>
                    </div>
                </div>

                <p>
                    ใช้ Generative AI เป็นเครื่องมือช่วยในการศึกษา
                    และพัฒนาโปรแกรมตามโจทย์ Assignment Week 06
                </p>

                <div class="ai-detail">

                    <p><strong>ชื่อเครื่องมือ:</strong> ChatGPT</p>
                    <p><strong>รุ่น AI:</strong> GPT-6</p>
                    <p><strong>วัตถุประสงค์:</strong> ช่วยศึกษาและทำความเข้าใจ HTML, CSS และ PHP</p>
                    <p><strong>การนำมาใช้:</strong> ช่วยเขียน ตรวจสอบ และแก้ไขข้อผิดพลาดของโค้ด</p>
                    <p><strong>ผู้พัฒนาเว็บไซต์:</strong> นักศึกษา</p>
                    <p><strong>หมายเหตุ:</strong> ผู้จัดทำเป็นผู้ตรวจสอบและทำความเข้าใจโค้ดด้วยตนเอง</p>

                </div>

            </div>

        </section>

    </div>

</main>

</body>
</html>
