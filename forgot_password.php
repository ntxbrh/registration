<?php
// 1. เปิดแสดง Error ทุกอย่าง (เพื่อแก้ปัญหาจอขาว ถ้ามี Error จะได้เห็น)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// เรียก Autoload
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ตัวแปรสำหรับเก็บข้อความแจ้งเตือน
$message = "";

// 2. เช็คว่ามีการกดปุ่ม "ส่งลิงก์" มาหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    
    $email = $_POST['email'];

    try {
        // เชื่อมต่อ Database (แก้ชื่อ db เป็น auth_demo แล้ว)
        $pdo = new PDO("mysql:host=localhost;dbname=auth_demo;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // เช็คว่ามีอีเมลนี้ไหม
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // สร้าง Token
            $token = bin2hex(random_bytes(16));
            $expire = date("Y-m-d H:i:s", time() + 3600); // หมดอายุใน 1 ชม.

            // อัปเดตลง DB
            $updateStmt = $pdo->prepare("UPDATE users SET reset_token = ?, token_expire = ? WHERE email = ?");
            $updateStmt->execute([$token, $expire, $email]);

            // ส่งอีเมล
            $mail = new PHPMailer(true);

            // --- ตั้งค่า SMTP (อย่าลืมแก้รหัสผ่านตรงนี้!) ---
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'jimmekub3@gmail.com'; // <--- ใส่อีเมลคุณ
            $mail->Password   = 'ctjk vgft lfsj jpmr'; // <--- ใส่รหัส App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('noreply@yourwebsite.com', 'Admin System');
            $mail->addAddress($email);

            $resetLink = "http://localhost/registration/reset_password.php?email=$email&token=$token";

            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request';
            $mail->Body    = "คลิกที่นี่เพื่อรีเซ็ตรหัสผ่าน: <a href='$resetLink'>$resetLink</a>";

            $mail->send();
            $message = "<div style='color: green;'>ส่งลิงก์รีเซ็ตไปที่อีเมลเรียบร้อยแล้ว!</div>";
        } else {
            // เพื่อความปลอดภัย เราจะไม่บอกว่าอีเมลผิด แต่แกล้งบอกว่าส่งแล้ว หรือเงียบไว้
            $message = "<div style='color: orange;'>หากมีอีเมลนี้ในระบบ เราได้ส่งลิงก์ไปให้แล้ว</div>";
        }

    } catch (Exception $e) {
        $message = "<div style='color: red;'>เกิดข้อผิดพลาดในการส่งเมล: {$mail->ErrorInfo}</div>";
    } catch (PDOException $e) {
        $message = "<div style='color: red;'>เกิดข้อผิดพลาดฐานข้อมูล: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ลืมรหัสผ่าน</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; padding-top: 50px; }
        .container { width: 400px; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        input[type="email"] { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box;}
        button { width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h2>ลืมรหัสผ่าน?</h2>
    <p>กรอกอีเมลของคุณเพื่อรับลิงก์ตั้งรหัสผ่านใหม่</p>
    
    <?php echo $message; ?>

    <form method="post" action="">
        <label for="email">อีเมล:</label>
        <input type="email" id="email" name="email" required placeholder="example@gmail.com">
        <button type="submit">ส่งลิงก์กู้คืนรหัสผ่าน</button>
    </form>
    <p><a href="login.php">กลับหน้าล็อกอิน</a></p>
</div>

</body>
</html>