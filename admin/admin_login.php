<?php
include('../includes/db.php'); // Database connection
session_start(); // Start user session

// Redirect to dashboard if already logged in
if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){
    header("Location: dashboard.php");
    exit;
}

// Handle login form submission
if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Search for admin username
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result(); 

    if($result->num_rows == 1){
        $admin = $result->fetch_assoc();
        
        // Verify password
        if($password === $admin['password']){
            session_regenerate_id(true);
            $_SESSION['role'] = 'admin';
            $_SESSION['user_id'] = $admin['id'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid credentials!";
        }
    } else {
        $error = "Invalid credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Access | URSM Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #112D4E;
            --accent: #3b82f6;
            --bg: #f0f2f5;
        }

        body { 
            margin: 0; 
            padding: 0; 
            font-family: 'Montserrat', sans-serif; 
            height: 100vh; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            background: var(--primary);
            background-image: radial-gradient(rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
        }

        .login-card {
            background: white;
            padding: 50px 40px;
            border-radius: 20px;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2), 0 10px 10px -5px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .brand-logo {
            font-weight: 800;
            color: var(--primary);
            font-size: 1.5rem;
            letter-spacing: -1px;
            margin-bottom: 10px;
            display: block;
        }

        h2 { 
            font-weight: 700; 
            color: #1e293b; 
            margin-bottom: 30px; 
            font-size: 1.2rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .input-group { 
            text-align: left; 
            margin-bottom: 20px; 
        }

        .input-group label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .field-wrapper { position: relative; }

        input { 
            width: 100%; 
            padding: 14px; 
            border: 1px solid #e2e8f0; 
            border-radius: 12px; 
            font-size: 0.95rem; 
            box-sizing: border-box; 
            background: #f8fafc; 
            transition: 0.3s;
            font-family: 'Montserrat';
        }

        input:focus { 
            outline: none; 
            border-color: var(--accent); 
            background: white; 
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .toggle-password {
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            cursor: pointer; color: #94a3b8; display: flex; align-items: center;
        }

        button { 
            width: 100%; 
            padding: 15px; 
            background: var(--primary); 
            color: white; 
            border: none; 
            border-radius: 12px; 
            font-weight: 700; 
            font-size: 1rem;
            cursor: pointer; 
            transition: 0.3s;
            margin-top: 10px;
        }

        button:hover { 
            background: #1a4475; 
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .error-msg {
            background: #fee2e2;
            color: #ef4444;
            padding: 12px;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 25px;
            font-weight: 600;
            border: 1px solid #fecaca;
        }

        .footer-link {
            margin-top: 30px;
            display: block;
            font-size: 0.85rem;
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
        }
        .footer-link:hover { color: var(--primary); }
    </style>
</head>
<body>

    <div class="login-card">
        <span class="brand-logo">URSM PORTAL</span>
        <h2>Admin Access</h2>

        <?php if(isset($error)): ?>
            <div class="error-msg"><?= $error ?></div> <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>USERNAME</label>
                <div class="field-wrapper">
                    <input type="text" name="username" placeholder="Enter admin username" required autofocus>
                </div>
            </div>

            <div class="input-group">
                <label>PASSWORD</label>
                <div class="field-wrapper">
                    <input type="password" name="password" id="passwordInput" placeholder="••••••••" required>
                    <div class="toggle-password" id="toggleBtn"> <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M2.036 12.322a1.012 1.012 0 010-.644C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <button type="submit" name="login">Sign In to Dashboard</button>
        </form>

        <a href="../index.php" class="footer-link">← Return to Public Site</a>
    </div>

    <script>
        // Script to toggle password visibility
        const passwordInput = document.getElementById('passwordInput');
        const toggleBtn = document.getElementById('toggleBtn');
        const eyeIcon = document.getElementById('eyeIcon');

        const eyeOpen = `<path d="M2.036 12.322a1.012 1.012 0 010-.644C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />`;
        const eyeClosed = `<path d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />`;

        toggleBtn.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.innerHTML = (type === 'password') ? eyeOpen : eyeClosed;
        });
    </script>
</body>
</html>