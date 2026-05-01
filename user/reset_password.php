<?php
include('../includes/db.php');
session_start();

// Security Check: Only allow access if the user has verified their identity on the previous page
if(!isset($_SESSION['reset_user_id'])){
    header("Location: forgot_password.php");
    exit;
}

$msg = "";

// Process password update form
if(isset($_POST['update_password'])){
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    // Validate that both password fields match
    if($pass !== $confirm_pass) {
        $msg = "❌ Passwords do not match.";
    } else {
        // Securely hash the new password
        $new_pass = password_hash($pass, PASSWORD_DEFAULT);
        $user_id = $_SESSION['reset_user_id'];
        
        // Update the user's password in the database using the session-stored ID
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?"); 
        $stmt->bind_param("si", $new_pass, $user_id);
        
        if($stmt->execute()){
            // Clear the reset session once finished so the process can't be repeated accidentally
            unset($_SESSION['reset_user_id']); 
            $msg = "✅ Success! <a href='login.php' style='color: #112D4E; font-weight: 700;'>Login here</a>";
        } else {
            $msg = "❌ Update failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password | URS Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; background: #0d2a56; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .reset-box { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        
        input { width: 100%; padding: 14px; margin-bottom: 15px; border: 1px solid #e2e8f0; border-radius: 10px; box-sizing: border-box; font-family: 'Montserrat', sans-serif; }
        
        /* Using the green "success" color for the final action button */
        .btn-reset { width: 100%; padding: 14px; background: #5bee82; color: #112D4E; border: none; border-radius: 10px; font-weight: 800; cursor: pointer; transition: 0.3s; }
        .btn-reset:hover { background: #4cd973; }
        
        .message { padding: 15px; border-radius: 10px; font-size: 0.9rem; margin-bottom: 20px; background: #f1f5f9; color: #1e293b; }
    </style> 
</head>
<body>
    <div class="reset-box"> 
        <h2 style="color: #112D4E; margin-bottom: 10px;">New Password</h2>
        <p style="color: #64748b; font-size: 0.85rem; margin-bottom: 25px;">Enter your new secure password below.</p>

        <?php if($msg != ""): ?> 
            <div class="message"><?php echo $msg; ?></div> 
        <?php endif; ?>

        <?php if(empty($msg) || strpos($msg, '❌') !== false): ?>
            <form method="POST">
                <input type="password" name="password" placeholder="New Password" required minlength="6">
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                <button type="submit" name="update_password" class="btn-reset">Update Password</button>
            </form>
        <?php endif; ?> 
    </div>
</body>
</html>