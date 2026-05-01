<?php
include('../includes/db.php');
session_start();

// Protection: Ensure only logged-in students can access the booking page
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$event_id = $_GET['id'];
$student_id = $_SESSION['user_id'];
$msg = "";

// Fetch the specific event details
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

// Handle the Ticket Booking Request
if(isset($_POST['book_now'])){
    $seat_val = $_POST['seat_choice'];
    
    // Check if the student is already registered for this specific event
    $check = $conn->prepare("SELECT id FROM registrations WHERE student_id = ? AND event_id = ?");
    $check->bind_param("ii", $student_id, $event_id);
    $check->execute();
    
    if($check->get_result()->num_rows > 0){
        $msg = "⚠️ Already registered!";
    } else {
        // Insert the new registration record
        $ins = $conn->prepare("INSERT INTO registrations (student_id, event_id, seat_number) VALUES (?, ?, ?)");
        $ins->bind_param("iis", $student_id, $event_id, $seat_val);
        if($ins->execute()){
            $msg = "✅ Reserved for $seat_val";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($event['title']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Montserrat', sans-serif; background: #ffffff; color: #333; }
        
        /* Fixed Header and Footer Bars */
        .top-bar, .bottom-bar { 
            height: 60px; 
            background: #112D4E; 
            width: 100%; 
            position: fixed; 
            z-index: 1000; 
            left: 0;
        }
        .top-bar { top: 0; }
        .bottom-bar { bottom: 0; }

        /* Main Content Layout */
        .container { 
            display: flex; 
            max-width: 1200px; 
            margin: 120px auto 120px auto; 
            gap: 60px; 
            padding: 0 20px; 
            align-items: flex-start;
        }
        
        .poster-container { flex: 0 0 400px; background: #fff; }
        .poster-container img { width: 100%; height: auto; box-shadow: 0 15px 35px rgba(0,0,0,0.1); border-radius: 0; }

        .details-container { flex: 1; }
        .back-link { text-decoration: none; color: #94a3b8; font-size: 0.8rem; font-weight: 700; display: block; margin-bottom: 25px; transition: 0.3s; }
        .back-link:hover { color: #112D4E; }
        
        h1 { font-size: 2.8rem; margin: 0; color: #112D4E; text-transform: uppercase; font-weight: 800; line-height: 1.1; }
        .meta { color: #303133; font-weight: 600; margin: 15px 0 35px; font-size: 0.9rem; border-bottom: 1px solid #222324; padding-bottom: 20px; }
        
        h3 { color: #112D4E; margin-bottom: 10px; font-weight: 700; text-transform: uppercase; font-size: 1rem; }
        .description { line-height: 1.8; color: #475569; margin-bottom: 50px; font-size: 0.95rem; }

        /* Sidebar UI for Seating Selection */
        .booking-section {
            margin-top: 40px; 
            padding: 5px 0 5px 20px; 
            border-left: 6px solid #112D4E; 
            background: #fcfcfc;
        }

        .ticket-label { 
            font-size: 0.65rem; 
            font-weight: 800; 
            color: #112D4E; 
            text-transform: uppercase; 
            letter-spacing: 1.5px; 
            margin-bottom: 10px;
            display: block;
        }

        /* Custom Ticket Dropdown Menu */
        .ticket-dropdown { position: relative; width: 200px; }
        .drop-btn { 
            width: 100%; background: #00c49a; color: white; border: none; 
            padding: 10px 15px; font-weight: 800; cursor: pointer; text-align: left;
            display: flex; justify-content: space-between; align-items: center;
            font-size: 0.75rem; letter-spacing: 0.5px;
        }
        .drop-btn:hover { background: #00a17e; }

        .drop-content { 
            display: none; position: absolute; top: 100%; left: 0; width: 100%; 
            background: #fff; box-shadow: 0 10px 20px rgba(0,0,0,0.1); z-index: 10;
        }
        .seat-option { 
            width: 100%; padding: 12px 15px; border: none; background: none; 
            text-align: left; cursor: pointer; font-family: 'Montserrat';
            border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between;
            font-weight: 600; font-size: 0.75rem;
        }
        .seat-option:hover { background: #f8fafc; color: #00c49a; }
        .show { display: block; }

        .msg-pop { color: #00c49a; font-weight: 800; background: #e6f9f5; padding: 10px 15px; display: inline-block; margin-bottom: 20px; font-size: 0.8rem; }
    </style>
</head>
<body>

<div class="top-bar"></div>

<div class="container">
    <div class="poster-container"> 
        <img src="../assets/img/events/<?= !empty($event['image']) ? $event['image'] : 'default.jpg' ?>" alt="Event Poster">
    </div>

    <div class="details-container">
        <a href="events.php" class="back-link">← BACK TO EVENTS</a>
        
        <?php if($msg): ?>
            <div class="msg-pop"><?= $msg ?></div>
        <?php endif; ?>

        <h1><?= htmlspecialchars($event['title']) ?></h1>
        <div class="meta">
            📍 <?= htmlspecialchars($event['location']) ?> &nbsp;&nbsp;|&nbsp;&nbsp; 📅 <?= date('F d, Y', strtotime($event['event_date'])) ?>
        </div>

        <h3>About this event</h3>
        <div class="description"><?= nl2br(htmlspecialchars($event['description'])) ?></div>

        <div class="booking-section">
            <span class="ticket-label">Select Ticket Type</span>
            
            <div class="ticket-dropdown">
                <button class="drop-btn" onclick="toggleDropdown()">
                    BUY TICKETS <span id="arrow">▼</span>
                </button>
                <div id="ticketMenu" class="drop-content">
                    <?php 
                    // Dynamic Seating Logic: Changes options based on the venue location
                    $venue = $event['location'];
                    if (stripos($venue, 'Gymnasium') !== false || stripos($venue, 'Quadrangle') !== false): 
                    ?>
                        <form method="POST">
                            <input type="hidden" name="seat_choice" value="General Admission">
                            <button type="submit" name="book_now" class="seat-option">
                                <span>Gen-Ad</span> <strong>₱<?= number_format($event['price_lower']) ?></strong>
                            </button>
                        </form>
                    <?php else: ?>
                        <form method="POST">
                            <input type="hidden" name="seat_choice" value="Lower Box">
                            <button type="submit" name="book_now" class="seat-option">
                                <span>Lower Box</span> <strong>₱<?= number_format($event['price_lower']) ?></strong>
                            </button>
                        </form>
                        <form method="POST">
                            <input type="hidden" name="seat_choice" value="Upper Box">
                            <button type="submit" name="book_now" class="seat-option">
                                <span>Upper Box</span> <strong>₱<?= number_format($event['price_upper']) ?></strong>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bottom-bar"></div>

<script>
    // Handles the toggling of the custom seat selection menu
    function toggleDropdown() {
        var menu = document.getElementById("ticketMenu");
        var arrow = document.getElementById("arrow");
        menu.classList.toggle("show");
        arrow.innerHTML = menu.classList.contains("show") ? "▲" : "▼";
    }

    // Close the dropdown if the user clicks outside of it
    window.onclick = function(event) {
        if (!event.target.matches('.drop-btn')) {
            var dropdowns = document.getElementsByClassName("drop-content");
            for (var i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.classList.contains('show')) {
                    openDropdown.classList.remove('show');
                    document.getElementById("arrow").innerHTML = "▼";
                }
            }
        }
    }
</script>

</body>
</html>