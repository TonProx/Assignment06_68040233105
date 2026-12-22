# Assignment Week 06
## ระบบลงทะเบียนเข้าร่วมกิจกรรมอบรม

**รายวิชา:** IT25305 การเขียนโปรแกรมบนเว็บ

### 1. รายละเอียดโปรเจกต์
เว็บไซต์สำหรับลงทะเบียนเข้าร่วมกิจกรรมอบรม พัฒนาด้วย HTML, CSS และ PHP โดยไม่ใช้ฐานข้อมูล

### 2. ความสามารถของระบบ
- รับข้อมูลลงทะเบียนด้วย POST
- ตรวจสอบรหัสผู้สมัครด้วย Regular Expression
- ตรวจสอบชื่อ-นามสกุลไม่เกิน 100 จุดรหัส Unicode
- ตรวจสอบรูปแบบอีเมล
- ตรวจสอบหลักสูตรด้วย Allowlist
- ตรวจสอบจำนวนวันอบรม 1–3 วัน
- แสดงข้อผิดพลาดทุกฟิลด์พร้อมกัน
- รักษาข้อมูลเดิมด้วย Sticky Form
- ป้องกัน XSS ด้วย htmlspecialchars()
- คำนวณค่าลงทะเบียนจากข้อมูลฝั่ง Server

### 3. หลักสูตรและค่าลงทะเบียน

| หลักสูตร | บาท/วัน |
|---|---:|
| Web Development | 500 |
| Data Analytics | 700 |
| Artificial Intelligence | 900 |
| Cybersecurity | 800 |

### 4. เครื่องมือที่ใช้
- HTML
- CSS
- PHP
- Visual Studio Code
- XAMPP
- Git และ GitHub

### 5. วิธีติดตั้งและใช้งาน
1. ติดตั้ง XAMPP
2. นำโฟลเดอร์ Assignment06 ไปไว้ใน `C:\xampp\htdocs`
3. เปิด Apache ใน XAMPP
4. เปิดเว็บเบราว์เซอร์
5. เข้า URL `http://localhost/Assignment06/`
6. กรอกข้อมูลและกดปุ่มลงทะเบียน

### 6. ภาพหน้าจอทดสอบ
- screenshots/case1-success.png : ลงทะเบียนสำเร็จ
- screenshots/case2-errors.png : ทดสอบข้อมูลผิดหลายฟิลด์
- screenshots/case3-escaping.png : ทดสอบ Output Escaping

### 7. ฐานข้อมูล
โปรเจกต์นี้ยังไม่เชื่อมต่อฐานข้อมูล ตามข้อกำหนดของ Assignment Week 06