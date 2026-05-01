<?php
include('../includes/db.php'); 
session_start();

// Redirect students to the events page if they are already logged in
if (isset($_SESSION['role']) && $_SESSION['role'] === 'student') {
    header("Location: events.php");
    exit;
}

$error = "";

// Process the login form when submitted
if (isset($_POST['login'])) {
    $student_id = trim($_POST['student_id']);
    $password = $_POST['password'];

    // Securely fetch user record based on Student ID
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE student_id = ? LIMIT 1");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        // Compare the submitted password against the hashed password in the database
        if (password_verify($password, $user['password'])) {
            // Success: Secure the session and store user details
            session_regenerate_id(true);
            $_SESSION['role'] = 'student';
            $_SESSION['user_id'] = $user['id'];
            header("Location: events.php");
            exit;
        } else {
            $error = "Invalid Student ID or password!";
        } 
    } else {
        $error = "Invalid Student ID or password!";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login | URS Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; padding: 0; font-family: 'Montserrat', sans-serif; height: 100vh; overflow: hidden; background: #f0f2f5; }
        .split-screen { display: flex; height: 100%; width: 100%; }
        
        /* LEFT PANEL: Branding and Hero Image */
        .left-panel { flex: 1; position: relative; display: flex; align-items: flex-end; padding: 60px; color: white; background: #112D4E; }
        .left-panel::before { 
            content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%; 
            background: linear-gradient(rgba(17, 45, 78, 0.7), rgba(17, 45, 78, 0.7)), url('2nd.jpg'); 
            background-size: cover; background-position: center; z-index: 1; 
        }
        .hero-content { position: relative; z-index: 2; max-width: 500px; }
        .hero-title { font-size: 3rem; font-weight: 800; margin: 0; line-height: 1.1; }

        /* RIGHT PANEL: Login Form */
        .right-panel { width: 450px; background: white; display: flex; flex-direction: column; justify-content: center; padding: 60px; box-shadow: -10px 0 30px rgba(0,0,0,0.05); }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-size: 0.85rem; font-weight: 700; color: #475569; margin-bottom: 8px; letter-spacing: 1px; }

        /* Password Input with Visibility Toggle Overlay */
        .password-wrapper { position: relative; width: 100%; }
        .toggle-password { 
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%); 
            cursor: pointer; color: #94a3b8; display: flex; align-items: center; 
            justify-content: center; width: 24px; height: 24px; transition: 0.2s;
        }
        .toggle-password:hover { color: #112D4E; }
        .toggle-password svg { width: 20px; height: 20px; stroke-width: 2; }

        input { width: 100%; padding: 14px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; box-sizing: border-box; background: #f8fafc; transition: 0.3s; font-family: 'Montserrat'; }
        input:focus { outline: none; border-color: #112D4E; background: white; }
        input[name="password"] { padding-right: 48px; }

        .btn-login { width: 100%; padding: 14px; background: #112D4E; color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.3s; font-size: 0.95rem; margin-top: 5px; }
        .btn-login:hover { background: #1a4475; transform: translateY(-1px); }
        
        .error { background: #fee2e2; color: #ef4444; padding: 12px; border-radius: 8px; font-size: 0.85rem; margin-bottom: 20px; text-align: center; font-weight: 600; border: 1px solid #fecaca; }
        .forgot-link { display: block; text-align: right; font-size: 0.85rem; margin-top: -15px; margin-bottom: 25px; color: #64748b; text-decoration: none; font-weight: 600; }
        .forgot-link:hover { color: #112D4E; text-decoration: underline; }
    </style>
</head>
<body>

<div class="split-screen">
    <div class="left-panel">
        <div class="hero-content">
            <h1 class="hero-title">Nurturing<br>Tomorrow's<br>Noblest</h1>
        </div>
    </div>
    <div class="right-panel">
        <div class="login-box">
            <div class="login-header" style="margin-bottom: 30px;">
                <h2 style="font-weight: 800; color: #1e293b; margin: 0; font-size: 1.8rem;">Welcome back</h2>
                <p style="color: #64748b; font-size: 0.9rem; margin-top: 5px;">Sign in with your Student ID</p>
            </div>

            <?php if(!empty($error)) echo "<div class='error'>$error</div>"; ?>

            <form method="POST">
                <div class="input-group">
                    <label>STUDENT ID NUMBER</label>
                    <input type="text" name="student_id" placeholder="e.g. 21-0001" required autofocus>
                </div>
                
                <div class="input-group">
                    <label>PASSWORD</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="passwordInput" placeholder="••••••••" required>
                        <div class="toggle-password" id="toggleBtn">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.644C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <a href="forgot_password.php" class="forgot-link">Forgot Password?</a>
                
                <button type="submit" name="login" class="btn-login">Sign In</button>
            </form>

            <div style="text-align: center; margin-top: 30px; font-size: 0.85rem;">
                <p style="color: #64748b;">Don't have an account? <a href="register.php" style="color: #112D4E; font-weight: 700; text-decoration: none;">Get Your Account</a></p>
            </div>
        </div>
    </div>
</div>

<script>
    const passwordInput = document.getElementById('passwordInput');
    const toggleBtn = document.getElementById('toggleBtn');
    const eyeIcon = document.getElementById('eyeIcon');

    // SVG Icons for Open and Closed eye states
    const eyeOpen = `<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.644C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />`;
    
    const eyeClosed = `<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />`;

    // Event listener to swap input type and icon
    toggleBtn.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        eyeIcon.innerHTML = (type === 'password') ? eyeOpen : eyeClosed;
    });
</script>

</body>
</html>