<?php
include('../includes/db.php'); 
session_start();
$error = "";

// Handle identity verification form submission
if(isset($_POST['verify_user'])){
    $email = trim($_POST['email']);
    $student_id = trim($_POST['student_id']);

    // Check if the email and student ID match a record in the users table
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND student_id = ? LIMIT 1");
    $stmt->bind_param("ss", $email, $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        // Temporarily store the user ID in session to allow them to reset password on the next page
        $_SESSION['reset_user_id'] = $user['id'];
        header("Location: reset_password.php"); 
        exit;
    } else {
        $error = "❌ No match found for those details.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password | URS Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Center the verification box on the screen */
        body { font-family: 'Montserrat', sans-serif; background: #0a2d60; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        
        .reset-box { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        
        /* Input and Button styling */
        input { width: 100%; padding: 14px; margin-bottom: 20px; border: 1px solid #e2e8f0; border-radius: 10px; box-sizing: border-box; background: #f8fafc; }
        
        .btn-verify { width: 100%; padding: 14px; background: #112D4E; color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; }
        
        /* Error message alert style */
        .error { color: #ef4444; background: #fee2e2; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 0.8rem; }
    </style>
</head>
<body>
    <div class="reset-box">
        <h2 style="color: #112D4E;">Forgot Password?</h2>
        <p style="color: #64748b; font-size: 0.85rem; margin-bottom: 25px;">Verify your details to continue.</p>
        
        <?php if($error) echo "<div class='error'>$error</div>"; ?>
        
        <form method="POST">
            <input type="email" name="email" placeholder="Registered Email" required>
            <input type="text" name="student_id" placeholder="Student ID Number" required>
            <button type="submit" name="verify_user" class="btn-verify">Verify Identity</button>
        </form>
        
        <a href="login.php" style="display:block; margin-top: 20px; color: #64748b; font-size: 0.8rem; text-decoration: none; font-weight: 700;">← Back to Login</a>
    </div>
</body>
</html>