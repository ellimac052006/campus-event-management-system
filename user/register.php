<?php
include('../includes/db.php');
session_start();

// Redirect students to the events page if they already have an active session
if(isset($_SESSION['role']) && $_SESSION['role'] == 'student'){
    header("Location: events.php");
    exit;
}

// Process the registration form submission
if(isset($_POST['register'])){
    $student_id = trim($_POST['student_id']); 
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Duplicate Check: Verify if the Student ID or Email is already in use
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=? OR student_id=?");
    $stmt->bind_param("ss", $email, $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $error = "Student ID or Email already registered!";
    } else {
        // Securely hash the password before storing it in the database
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Prepare the insert statement for the new student account
        $stmt = $conn->prepare("INSERT INTO users (student_id, name, email, password, role) VALUES (?,?,?,?,?)");
        $role = "student";
        $stmt->bind_param("sssss", $student_id, $name, $email, $hashed_password, $role);
        
        if($stmt->execute()){
            // Set a success message for the login page
            $_SESSION['msg'] = "Registration successful! Please login.";
            header("Location: login.php");
            exit;
        } else {
            $error = "Registration failed. Please check your database connection.";
        }
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | URS Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; padding: 0; font-family: 'Montserrat', sans-serif; height: 100vh; overflow: hidden; background: #f0f2f5; }
        .split-screen { display: flex; height: 100%; width: 100%; }

        /* LEFT PANEL: Branding & Visuals */
        .left-panel { flex: 1; position: relative; display: flex; align-items: flex-end; padding: 60px; color: white; background: #112D4E; }
        .left-panel::before {
            content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(rgba(13, 44, 82, 0.46), rgba(29, 56, 87, 0.42)), url('left.jpg');
            background-size: cover; background-position: center; z-index: 1;
        }
        .hero-content { position: relative; z-index: 2; max-width: 500px; }
        .hero-title { font-size: 3rem; font-weight: 800; margin: 0; line-height: 1.1; }

        /* RIGHT PANEL: Registration Form Container */
        .right-panel {
            width: 450px; background: white; display: flex; flex-direction: column;
            justify-content: center; padding: 40px 60px; box-shadow: -10px 0 30px rgba(0,0,0,0.05); position: relative;
        }

        .form-header { margin-bottom: 25px; }
        .form-header h2 { font-size: 1.8rem; font-weight: 800; color: #1e293b; margin: 0; }

        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; font-size: 0.85rem; font-weight: 700; color: #475569; margin-bottom: 5px; letter-spacing: 0.5px; }
        
        /* Password wrapper with visibility toggle */
        .password-wrapper { position: relative; width: 100%; }
        .toggle-password { 
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%); 
            cursor: pointer; color: #94a3b8; display: flex; align-items: center; 
            justify-content: center; width: 24px; height: 24px; transition: 0.2s;
        }
        .toggle-password:hover { color: #112D4E; }
        .toggle-password svg { width: 18px; height: 18px; stroke-width: 2; }

        input {
            width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;
            font-size: 0.9rem; box-sizing: border-box; background: #f8fafc; transition: 0.3s; font-family: 'Montserrat';
        }
        input:focus { outline: none; border-color: #112D4E; background: white; }
        input[name="password"] { padding-right: 48px; }

        .btn-register {
            width: 100%; padding: 14px; background: #112D4E; color: white; border: none;
            border-radius: 10px; font-weight: 700; font-size: 0.95rem; cursor: pointer;
            transition: 0.3s; margin-top: 10px;
        }
        .btn-register:hover { background: #0a1e36; transform: translateY(-1px); }

        .links { text-align: center; margin-top: 20px; font-size: 0.85rem; }
        .links p { color: #64748b; }
        .links a { color: #112D4E; text-decoration: none; font-weight: 700; }
        .links a:hover { text-decoration: underline; }

        .error { background: #fee2e2; color: #ef4444; padding: 10px; border-radius: 8px; font-size: 0.8rem; margin-bottom: 15px; border: 1px solid #fecaca; text-align: center; font-weight: 600; }

        /* Responsive: Stack panels on tablet/mobile */
        @media (max-width: 900px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 40px; }
        }
    </style>
</head>
<body>

<div class="split-screen">
    <div class="left-panel">
        <div class="hero-content">
            <h1 class="hero-title">Join Our<br>Campus<br>Community</h1>
            <p style="margin-top:20px; opacity: 0.8;">Nurturing Tomorrow's Noblest</p>
        </div>
    </div>

    <div class="right-panel">
        <div class="form-box">
            <div class="form-header">
                <h2>Create Account</h2>
                <p style="font-size: 0.9rem; color: #64748b; margin-top: 5px;">Sign up for the URSM Event Portal</p>
            </div>

            <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

            <form method="POST">
                <div class="input-group">
                    <label>STUDENT ID NUMBER</label>
                    <input type="text" name="student_id" placeholder="e.g. 21-0001" required>
                </div>

                <div class="input-group">
                    <label>FULL NAME</label>
                    <input type="text" name="name" placeholder="Enter your full name" required>
                </div>

                <div class="input-group">
                    <label>EMAIL ADDRESS</label>
                    <input type="email" name="email" placeholder="student@urs.edu.ph" required>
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

                <button type="submit" name="register" class="btn-register">Get Started</button>
            </form>

            <div class="links">
                <p>Already have an account? <a href="login.php">Sign In Here</a></p>
                <a href="../index.php" style="opacity: 0.6; display: block; margin-top: 15px; text-decoration: none; font-weight: 600; color: #475569;">← Back to home</a>
            </div>
        </div>
    </div>
</div>

<script>
    const passwordInput = document.getElementById('passwordInput');
    const toggleBtn = document.getElementById('toggleBtn');
    const eyeIcon = document.getElementById('eyeIcon');

    // SVGs for password visibility toggle
    const eyeOpen = `<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.644C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />`;
    
    const eyeClosed = `<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />`;

    // Toggle logic for showing/hiding password
    toggleBtn.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        eyeIcon.innerHTML = (type === 'password') ? eyeOpen : eyeClosed;
    });
</script>

</body>
</html>