<?php
// login.php
session_start();
require_once __DIR__ . '/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if ($email === '' || $password === '') {
        $errors[] = 'กรุณากรอกอีเมลและรหัสผ่าน';
    } else {
        // ตรวจสอบว่ามีตัวแปร $pdo หรือไม่ (มาจาก db.php)
        if (isset($pdo)) {
            $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND provider = "local" LIMIT 1');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $errors[] = 'อีเมลหรือรหัสผ่านไม่ถูกต้อง';
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                if ($remember) {
                    setcookie('remember_email', $email, time() + 86400 * 30, '/');
                } else {
                    setcookie('remember_email', '', time() - 3600, '/');
                }

                header('Location: protected.php');
                exit;
            }
        } else {
            $errors[] = 'ไม่สามารถเชื่อมต่อฐานข้อมูลได้';
        }
    }
}

$rememberEmail = $_COOKIE['remember_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Log in</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-size: 0.9em;
        }
        .forgot-link {
            color: #666;
            text-decoration: none;
        }
        .forgot-link:hover {
            text-decoration: underline;
        }
        .register-section {
            margin-top: 20px;
            text-align: center;
            font-size: 0.95em;
        }
        .register-section a {
            font-weight: bold;
            color: #333;
            text-decoration: none;
        }
        .register-section a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-left">
                <h1>Log in</h1>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <ul>
                            <?php foreach ($errors as $e): ?>
                                <li><?= htmlspecialchars($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <label>Email</label>
                    <input type="email" name="email"
                        value="<?= htmlspecialchars($rememberEmail) ?>" required>

                    <label>Password</label>
                    <input type="password" name="password" required>

                    <div class="form-actions">
                        <label class="remember-me" style="margin: 0; cursor: pointer;">
                            <input type="checkbox" name="remember"
                                <?= $rememberEmail ? 'checked' : '' ?>>
                            Remember me
                        </label>
                        
                        <a href="forgot_password.php" class="forgot-link">Forgot Password?</a>
                    </div>

                    <button type="submit" class="btn btn-dark">Log in</button>
                    
                    <div class="register-section">
                        Don't have an account? 
                        <a href="register.php">Sign up</a>
                    </div>
                </form>
            </div>

            <div class="auth-divider">
                <span class="line"></span>
                <span class="or">OR</span>
                <span class="line"></span>
            </div>

            <div class="auth-right">
                <a class="btn btn-linkedin" href="social/linkedin_login.php">
                    Log in with LinkedIn
                </a>

                <a class="btn btn-facebook" href="social/facebook_login.php">
                    Log in with Facebook
                </a>

                <a class="btn btn-google" href="social/google_login.php">
                    Log in with Google
                </a>

                <a class="btn btn-github" href="social/github_login.php">
                    Log in with Github
                </a>
            </div>
        </div>
    </div>
</body>
</html>