<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$base_url = "/campus_event_system/";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Event Management System</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/style.css">
</head>
<body>
<header style="background: #112D4E; color: white; padding: 15px 0;">
    <div class="container" style="display:flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <h2 style="margin:0;">URS Events</h2>
        
        <nav>
            <?php if(isset($_SESSION['role'])): ?>
                <span style="margin-right: 15px; font-size: 0.9rem; opacity: 0.8;">
                    Hi, <?= ucfirst($_SESSION['role']) ?>   
                </span>

                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="<?php echo $base_url; ?>admin/dashboard.php" style="color: white; margin-left: 15px; text-decoration: none;">Dashboard</a>
                    <a href="<?php echo $base_url; ?>admin/registrations.php" style="color: white; margin-left: 15px; text-decoration: none;">Registrations</a>
                <?php else: ?>
                    <a href="<?php echo $base_url; ?>user/events.php" style="color: white; margin-left: 15px; text-decoration: none;">Events</a>
                    <a href="<?php echo $base_url; ?>user/my_tickets.php" style="color: white; margin-left: 15px; text-decoration: none;">My Tickets</a>
                <?php endif; ?>

                <a href="<?php echo $base_url; ?>logout.php" style="color: #ff6b6b; margin-left: 15px; text-decoration: none; font-weight: bold;">Logout</a>
            
            <?php else: ?>
                <a href="<?php echo $base_url; ?>user/login.php" style="color: white; margin-left: 15px; text-decoration: none;">Login</a>
                <a href="<?php echo $base_url; ?>user/register.php" style="color: white; margin-left: 15px; text-decoration: none;">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<div class="container" style="max-width: 1200px; margin: 20px auto; padding: 0 20px;">