<?php
include('../includes/db.php');
session_start();

// Security check: ensure only logged-in students can access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'student'){
    header("Location: login.php");
    exit;
}

// Get the search term from the URL if it exists
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Logic for search vs. displaying all events
if(!empty($search)) {
    // Search query looking at both title and location
    $stmt = $conn->prepare("SELECT id, title, location, event_date, image, price_lower, price_upper FROM events WHERE title LIKE ? OR location LIKE ?");
    $search_term = "%$search%";
    $stmt->bind_param("ss", $search_term, $search_term);
    $stmt->execute();
    $events = $stmt->get_result();
} else {
    // Default view showing the most recent events first
    $events = $conn->query("SELECT id, title, location, event_date, image, price_lower, price_upper FROM events ORDER BY event_date DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Campus Events | URS Morong</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Montserrat', sans-serif; background-color: #f8fafc; }
        
        /* Fixed Header with Navigation */
        header { 
            background: #112D4E; 
            padding: 10px 50px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            color: white; 
            position: sticky; top: 0; z-index: 1000;
        }
        
        .brand { display: flex; align-items: center; gap: 15px; }
        .brand img { height: 45px; width: auto; }
        .brand h2 { margin: 0; font-size: 1.1rem; font-weight: 800; }

        /* Search Bar styling inside the header */
        .search-container { flex-grow: 1; max-width: 400px; margin: 0 30px; }
        .search-form { display: flex; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); }
        .search-form input { 
            background: transparent; border: none; padding: 10px; 
            color: white; width: 100%; outline: none; font-family: 'Montserrat';
        }
        .search-form input::placeholder { color: rgba(255,255,255,0.5); }
        .search-form button { 
            background: #00c49a; border: none; color: white; 
            padding: 0 15px; cursor: pointer; font-weight: bold; 
        }

        .nav-links a { color: white; text-decoration: none; font-weight: 700; font-size: 0.8rem; margin-left: 20px; }
        .nav-links a:hover { color: #00c49a; }

        /* Event Grid Layout */
        .grid-container { 
            display: grid; grid-template-columns: repeat(4, 1fr); 
            gap: 20px; padding: 40px; max-width: 1400px; margin: auto; 
        }

        /* Individual Event Card Styling */
        .event-card { 
            background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
            transition: 0.3s; display: flex; flex-direction: column; 
        }
        .event-card:hover { transform: translateY(-5px); }

        .poster-area { height: 280px; }
        .poster-area img { width: 100%; height: 100%; object-fit: cover; }
        
        .info-area { padding: 15px; flex-grow: 1; }
        .event-title { font-size: 0.95rem; font-weight: 800; color: #1e293b; margin-bottom: 5px; }
        .event-loc { font-size: 0.75rem; color: #64748b; margin-bottom: 15px; }

        .btn-view { 
            display: block; width: 100%; padding: 12px; background: #00c49a; 
            color: white; text-decoration: none; text-align: center; 
            font-weight: 700; font-size: 0.8rem; box-sizing: border-box;
        }

        /* Empty state styling */
        .no-results { text-align: center; grid-column: span 4; padding: 100px; color: #64748b; }
    </style>
</head>
<body>

<header>
    <div class="brand">
        <img src="ursm.png" alt="Logo">
        <h2>URS MORONG</h2>
    </div>

    <div class="search-container">
        <form class="search-form" action="events.php" method="GET">
            <input type="text" name="search" placeholder="Search events or locations..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">SEARCH</button>
        </form>
    </div>

    <div class="nav-links">
        <a href="events.php">HOME</a>
        <a href="my_tickets.php">MY TICKETS</a>
        <a href="../logout.php" style="color: #ff4d4d;">LOGOUT</a>
    </div>
</header>

<div class="grid-container">
    <?php if($events->num_rows > 0): ?>
        <?php while($event = $events->fetch_assoc()): ?>
        <div class="event-card">
            <div class="poster-area">
                <img src="../assets/img/events/<?= $event['image'] ?>" alt="Poster">
            </div>
            <div class="info-area">
                <h3 class="event-title"><?= htmlspecialchars($event['title']) ?></h3>
                <p class="event-loc">📍 <?= htmlspecialchars($event['location']) ?><br>📅 <?= date('M d, Y', strtotime($event['event_date'])) ?></p>
            </div>
            <a href="view_event.php?id=<?= $event['id'] ?>" class="btn-view">BUY TICKETS</a>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="no-results">
            <h3>No events found for "<?= htmlspecialchars($search) ?>"</h3>
            <a href="events.php" style="color: #00c49a;">View all events</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>