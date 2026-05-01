<?php
include(__DIR__ . "/../includes/db.php");
session_start();

// Redirect if not an admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit;
}

$msg = "";

// Check for valid event ID
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$event_id = $_GET['id'];

// Fetch current event data from database
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

// Redirect if event doesn't exist
if(!$event) {
    header("Location: dashboard.php");
    exit;
}

// Handle form submission
if(isset($_POST['update_event'])) {
    $title = $_POST['title'];
    $location = $_POST['location'];
    $date = $_POST['event_date'];
    $capacity = $_POST['capacity'];
    $price_lower = $_POST['price_lower'];
    $price_upper = $_POST['price_upper'];
    $description = $_POST['description'];

    // Check if a new image was uploaded
    if(!empty($_FILES['event_image']['name'])) {
        $image_name = $_FILES['event_image']['name'];
        move_uploaded_file($_FILES['event_image']['tmp_name'], "../assets/img/events/" . $image_name);
        
        // Update query including new image
        $sql = "UPDATE events SET title=?, location=?, event_date=?, capacity=?, image=?, price_lower=?, price_upper=?, description=? WHERE id=?";
        $update_stmt = $conn->prepare($sql);
        $update_stmt->bind_param("sssisddsi", $title, $location, $date, $capacity, $image_name, $price_lower, $price_upper, $description, $event_id);
    } else {
        // Update query keeping the old image
        $sql = "UPDATE events SET title=?, location=?, event_date=?, capacity=?, price_lower=?, price_upper=?, description=? WHERE id=?";
        $update_stmt = $conn->prepare($sql);
        $update_stmt->bind_param("sssiddsi", $title, $location, $date, $capacity, $price_lower, $price_upper, $description, $event_id);
    }

    // Execute update and redirect
    if($update_stmt->execute()) {
        header("Location: dashboard.php?msg=UpdatedSuccessfully");
        exit;
    } else {
        $msg = "❌ Update failed: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Event | URSM Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #112D4E;
            --accent: #3b82f6;
            --bg: #f8fafc;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --border: #e2e8f0;
        }

        body { font-family: 'Montserrat', sans-serif; background: var(--bg); color: var(--text-dark); margin: 0; padding: 0; display: flex; flex-direction: column; align-items: center; min-height: 100vh; }
        
        
        .top-nav { width: 100%; background: white; padding: 15px 40px; box-sizing: border-box; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
        .back-link { text-decoration: none; color: var(--text-light); font-weight: 700; font-size: 0.85rem; transition: 0.2s; }
        .back-link:hover { color: var(--primary); }

        
        .container { width: 100%; max-width: 800px; margin: 40px 20px; }

        
        .edit-card { background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid var(--border); overflow: hidden; }
        
        .card-header { background: var(--primary); padding: 40px; color: white; }
        .card-header h2 { margin: 0; font-size: 1.6rem; font-weight: 800; }
        .card-header p { margin: 10px 0 0; opacity: 0.7; font-size: 0.9rem; }

        .card-body { padding: 40px; }

        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
        .full-width { grid-column: span 2; }

        label { display: block; font-size: 0.75rem; font-weight: 800; color: var(--text-light); margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }
        
        input, textarea { 
            width: 100%; padding: 14px; border-radius: 12px; border: 1px solid var(--border); 
            font-family: 'Montserrat'; font-size: 0.95rem; box-sizing: border-box; background: #fdfdfd; transition: 0.3s;
        }

        input:focus, textarea:focus { outline: none; border-color: var(--accent); background: white; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }
        textarea { height: 120px; resize: none; }

        .btn-save { 
            width: 100%; padding: 18px; background: var(--primary); color: white; border: none; 
            border-radius: 12px; font-weight: 800; font-size: 1rem; cursor: pointer; transition: 0.3s; margin-top: 20px;
        }
        .btn-save:hover { background: #1a4475; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(17, 45, 78, 0.2); }

        .image-preview { display: flex; align-items: center; gap: 20px; background: #f1f5f9; padding: 15px; border-radius: 12px; margin-top: 10px; }
        .image-preview img { width: 80px; height: 50px; border-radius: 6px; object-fit: cover; }
    </style>
</head>
<body>

    <div class="top-nav">
        <a href="dashboard.php" class="back-link">← BACK TO DASHBOARD</a>
        <div style="font-weight: 800; color: var(--primary); font-size: 1.1rem;">URSM Admin Portal</div>
    </div>

    <div class="container">
        <div class="edit-card">
            <div class="card-header">
                <h2>Edit Event</h2>
                <p>Currently modifying: <strong><?= htmlspecialchars($event['title']) ?></strong></p>
            </div>

            <div class="card-body">
                <?php if($msg) echo "<p style='color:#ef4444; font-weight:700;'>$msg</p>"; ?>

                <form method="POST" enctype="multipart/form-data" class="form-grid">
                    <div class="input-group full-width">
                        <label>Event Title</label>
                        <input type="text" name="title" value="<?= htmlspecialchars($event['title']) ?>" required>
                    </div>

                    <div class="input-group">
                        <label>Venue</label>
                        <input type="text" name="location" value="<?= htmlspecialchars($event['location']) ?>" required>
                    </div>

                    <div class="input-group">
                        <label>Date & Time</label>
                        <input type="datetime-local" name="event_date" value="<?= date('Y-m-d\TH:i', strtotime($event['event_date'])) ?>" required>
                    </div>

                    <div class="input-group">
                        <label>Lower Box Price (₱)</label>
                        <input type="number" step="0.01" name="price_lower" value="<?= $event['price_lower'] ?>" required>
                    </div>

                    <div class="input-group">
                        <label>Upper Box Price (₱)</label>
                        <input type="number" step="0.01" name="price_upper" value="<?= $event['price_upper'] ?>" required>
                    </div>

                    <div class="input-group full-width">
                        <label>Max Capacity</label>
                        <input type="number" name="capacity" value="<?= $event['capacity'] ?>" required>
                    </div>

                    <div class="input-group full-width">
                        <label>Description</label>
                        <textarea name="description" required><?= htmlspecialchars($event['description']) ?></textarea>
                    </div>

                    <div class="input-group full-width">
                        <label>Update Poster</label>
                        <div class="image-preview">
                            <img src="../assets/img/events/<?= $event['image'] ?>" alt="Current Poster">
                            <div style="font-size: 0.8rem; color: var(--text-light);">Current Image: <?= $event['image'] ?></div>
                        </div>
                        <input type="file" name="event_image" accept="image/*" style="margin-top: 15px;">
                    </div>

                    <div class="full-width">
                        <button type="submit" name="update_event" class="btn-save">UPDATE EVENT DETAILS</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>