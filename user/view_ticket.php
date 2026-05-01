<?php
include('../includes/db.php');
session_start();

/**
 * 1. SESSION & ACCESS SECURITY
 * Checks if the user is logged in and is a student.
 */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

/**
 * 2. PARAMETER VALIDATION
 * Ensure an ID is actually passed in the URL to avoid errors.
 */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: my_tickets.php");
    exit;
}

$reg_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

/**
 * 3. PREPARED STATEMENT (The fix for your "previous account" issue)
 * Using ? placeholders instead of variables in the string prevents SQL Injection.
 * Filtering by student_id = ? ensures a user can only load their own data.
 */
$sql = "SELECT r.id, r.seat_number, e.title, e.event_date, e.location, u.name, u.student_id as school_id
        FROM registrations r
        JOIN events e ON r.event_id = e.id
        JOIN users u ON r.student_id = u.id
        WHERE r.id = ? AND r.student_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $reg_id, $user_id);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc();

/**
 * 4. ERROR HANDLING
 * If the ID doesn't exist OR doesn't belong to the logged-in student, block access.
 */
if (!$data) {
    echo "<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>
            <h2>Ticket Not Found</h2>
            <p>This ticket does not exist or you do not have permission to view it.</p>
            <a href='my_tickets.php'>Return to My Tickets</a>
          </div>";
    exit;
}

// Generate a clean, padded ticket ID (e.g., URSM-00001)
$formattedTicketID = "URSM-" . str_pad($data['id'], 5, '0', STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket | <?= htmlspecialchars($data['title']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; background: #f0f2f5; margin: 0; padding: 0; }
        
        /* Print Configuration */
        @media print {
            body { background: white; }
            .print-btn, .btn-save, .back-link { display: none !important; }
            .ticket-card { box-shadow: none !important; border: 1px solid #ddd !important; margin: 0 auto; }
            .ticket-wrapper { padding: 0; }
        }

        .ticket-wrapper { display: flex; flex-direction: column; align-items: center; padding: 40px 20px; }
        
        .ticket-card { 
            width: 340px; 
            background: white; 
            border-radius: 25px; 
            overflow: hidden; 
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            position: relative;
        }

        .ticket-header { 
            background: #112D4E; 
            color: white; 
            padding: 30px 20px; 
            text-align: center; 
        }
        
        .ticket-body { 
            padding: 30px 25px; 
            text-align: center; 
            position: relative; 
            border-bottom: 2px dashed #cbd5e1; 
        }

        /* The "Ticket Cut" design effect */
        .ticket-body::before, .ticket-body::after {
            content: '';
            position: absolute;
            bottom: -12px;
            width: 24px;
            height: 24px;
            background: #f0f2f5; 
            border-radius: 50%;
        }
        .ticket-body::before { left: -12px; }
        .ticket-body::after { right: -12px; }

        .ticket-footer { 
            background: #fafafa; 
            padding: 20px; 
            text-align: center; 
        }

        .info-label { color: #64748b; font-size: 0.65rem; margin: 0; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; }
        .info-value { margin: 5px 0 15px 0; color: #112D4E; font-size: 1.1rem; font-weight: 700; }

        .seat-badge {
            background: #5bee82; 
            padding: 15px; 
            border-radius: 15px; 
            display: inline-block; 
            width: 80%;
            margin-top: 10px;
        }

        .btn-save {
            margin-top: 25px;
            background: #112D4E;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-save:hover { background: #1e40af; transform: translateY(-2px); }
        .back-link { margin-top: 15px; color: #64748b; font-size: 0.8rem; text-decoration: none; }
    </style>
</head>
<body>

<div class="ticket-wrapper">
    <div class="ticket-card">
        <div class="ticket-header">
            <img src="ursm.png" style="width: 45px; margin-bottom: 10px;" alt="Logo">
            <p style="margin:0; font-size: 0.6rem; letter-spacing: 2px; opacity: 0.8;">OFFICIAL EVENT PASS</p>
            <h2 style="margin: 10px 0; font-size: 1.3rem;"><?= htmlspecialchars($data['title']) ?></h2>
            <p style="margin:0; font-size: 0.8rem; font-weight: 400;">📅 <?= date('M d, Y', strtotime($data['event_date'])) ?></p>
        </div>
        
        <div class="ticket-body">
            <p class="info-label">Attendee Name</p>
            <p class="info-value"><?= strtoupper(htmlspecialchars($data['name'])) ?></p>

            <p class="info-label">Student ID</p>
            <p class="info-value"><?= htmlspecialchars($data['school_id']) ?></p>
            
            <div class="seat-badge">
                <p class="info-label" style="color: #05264e;">Assigned Seat</p>
                <strong style="font-size: 1.5rem; color: #05264e;"><?= htmlspecialchars($data['seat_number']) ?></strong>
            </div>
        </div>

        <div class="ticket-footer">
            <p class="info-label">Ticket Number</p>
            <p style="font-size: 1.2rem; font-weight: 800; color: #112D4E; margin: 5px 0;"><?= $formattedTicketID ?></p>
            
            <p style="font-size: 0.6rem; color: #94a3b8; margin-top: 10px; font-family: monospace; border-top: 1px solid #eee; padding-top: 10px;">
                AUTH_HASH: <?= substr(md5($data['id']), 0, 12) ?>
            </p>
        </div>
    </div>

    <button onclick="window.print()" class="btn-save">📥 DOWNLOAD / PRINT PDF</button>
    <a href="my_tickets.php" class="back-link">← Back to My Tickets</a>
</div>

</body>
</html>