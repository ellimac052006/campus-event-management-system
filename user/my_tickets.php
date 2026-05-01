<?php
include('../includes/db.php');
session_start();

// 1. Secure Session Check
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'student' || !isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 2. Optimized SQL Query 
// We use a Prepared Statement to prevent SQL Injection and filter strictly by user_id
$query = "SELECT r.id as reg_id, e.title, e.event_date, e.location, r.seat_number 
          FROM registrations r 
          JOIN events e ON r.event_id = e.id 
          WHERE r.student_id = ? 
          ORDER BY e.event_date DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die("Query Failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tickets | URS Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Existing CSS styles remain the same */
        body { font-family: 'Montserrat', sans-serif; background-color: #f0f2f5; margin: 0; padding: 0; color: #1e293b; }
        header { background: #112D4E; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; color: white; position: sticky; top: 0; z-index: 100; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .page-title { font-weight: 800; color: #112D4E; margin-bottom: 30px; }
        .ticket-stub { background: white; border-radius: 15px; display: flex; margin-bottom: 25px; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,0.06); border-left: 8px solid #5bee82; transition: 0.3s; }
        .ticket-stub:hover { transform: scale(1.01); }
        .ticket-main { padding: 25px; flex-grow: 1; border-right: 2px dashed #e2e8f0; position: relative; }
        .ticket-side { width: 200px; display: flex; align-items: center; justify-content: center; padding: 20px; background: #fdfdfd; }
        .ticket-title { font-size: 1.3rem; font-weight: 800; color: #112D4E; margin: 0 0 10px 0; }
        .seat-badge { display: inline-block; background: #112D4E; color: #5bee82; padding: 5px 12px; border-radius: 6px; font-size: 0.7rem; font-weight: 800; margin-top: 15px; letter-spacing: 1px; }
        .btn-view { background: #5bee82; color: #05264e; padding: 14px; border-radius: 10px; text-decoration: none; font-weight: 800; font-size: 0.8rem; text-transform: uppercase; transition: 0.3s; text-align: center; width: 100%; box-shadow: 0 4px 12px rgba(91, 238, 130, 0.2); }
        .empty-state { text-align: center; padding: 60px 20px; background: white; border-radius: 20px; border: 2px dashed #cbd5e1; }
    </style>
</head>
<body> 

<header>
    <div style="display: flex; align-items: center; gap: 12px;">
        <img src="ursm.png" alt="Logo" style="width: 35px;">
        <h2 style="font-size: 0.9rem; margin:0; letter-spacing: 1px;">URS TICKET VIEW</h2>
    </div>
    <nav>
        <a href="events.php" style="color: white; text-decoration: none; font-weight: 700; font-size: 0.75rem; margin-right: 20px;">BROWSE EVENTS</a>
        <a href="../logout.php" style="color: #ff4d4d; text-decoration: none; font-weight: 700; font-size: 0.75rem;">LOGOUT</a>
    </nav>
</header>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 class="page-title" style="margin: 0;">🎟️ My Tickets</h1>
        <span style="font-size: 0.8rem; font-weight: 700; color: #64748b;"><?= $result->num_rows ?> Registered Events</span>
    </div>

    <?php if($result->num_rows > 0): ?>
        <?php while($ticket = $result->fetch_assoc()): ?>
            <div class="ticket-stub">
                <div class="ticket-main">
                    <h3 class="ticket-title"><?= htmlspecialchars($ticket['title']) ?></h3>
                    <div class="ticket-info">
                        <span>📅 <strong>DATE:</strong> <?= date('F d, Y', strtotime($ticket['event_date'])) ?></span><br>
                        <span>📍 <strong>VENUE:</strong> <?= htmlspecialchars($ticket['location']) ?></span>
                    </div>
                    <div class="seat-badge"><?= strtoupper($ticket['seat_number']) ?></div>
                </div>
                <div class="ticket-side">
                    <!-- Added a check in the next page to ensure the ID matches the user -->
                    <a href="view_ticket.php?id=<?= $ticket['reg_id'] ?>" class="btn-view">View E-Ticket</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="empty-state">
            <p>Your ticket booth is empty!</p>
            <a href="events.php" style="color: #112D4E; text-decoration: underline; font-weight: 800;">Go explore some events</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>