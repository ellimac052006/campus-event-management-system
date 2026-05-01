<?php
// 1. Connect to the database and start the session
include(__DIR__ . "/../includes/db.php");
session_start();

// 2. Security: Ensure only logged-in admins can access this page
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit;
}

$msg = ""; // Variable to hold success or error messages

// 3. Check if the "Publish Event" button was clicked
if(isset($_POST['create_event'])) {
    $title = trim($_POST['title']);
    $location = trim($_POST['location']);
    $date = $_POST['event_date'];
    $capacity = $_POST['capacity'];
    $price_lower = $_POST['price_lower'];
    $price_upper = $_POST['price_upper'];
    $description = trim($_POST['description']);

    // 4. Handle Image Upload
    if(!empty($_FILES['event_image']['name'])) {
        // Create a unique name for the image using the current time
        $image_name = time() . '_' . $_FILES['event_image']['name']; 
        $target = "../assets/img/events/" . $image_name;

        // Move the uploaded file to the server folder
        if(move_uploaded_file($_FILES['event_image']['tmp_name'], $target)) {
            // Save event details into the database
            $stmt = $conn->prepare("INSERT INTO events (title, location, event_date, capacity, image, price_lower, price_upper, description) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->bind_param("sssisdds", $title, $location, $date, $capacity, $image_name, $price_lower, $price_upper, $description);
            
            if($stmt->execute()){
                // Success: Go back to dashboard
                header("Location: dashboard.php?msg=CreatedSuccessfully");
                exit;
            } else {
                $msg = "❌ Database Error: " . $conn->error;
            }
        } else {
            $msg = "❌ Failed to upload image.";
        }
    } else {
        $msg = "❌ Please upload an event poster.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Event | URSM Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* COLOR AND STYLE DEFINITIONS */
        :root {
            --sidebar-bg: #f8fafc;
            --main-bg: #112D4E; 
            --content-bg: #ffffff;
            --primary-blue: #1e3a8a;
            --text-main: #1e293b;
            --text-light: #64748b;
            --border: #e2e8f0;
            --accent: #3b82f6;
        }

        body { font-family: 'Montserrat', sans-serif; background: #f1f5f9; color: var(--text-main); margin: 0; display: flex; height: 100vh; overflow: hidden; }

        /* SIDEBAR NAVIGATION STYLING */
        .sidebar { width: 250px; background: var(--sidebar-bg); border-right: 1px solid var(--border); display: flex; flex-direction: column; padding: 20px 0; }
        .logo-section { padding: 0 25px 30px; border-bottom: 1px solid var(--border); margin-bottom: 20px; }
        .logo-text { font-weight: 800; color: var(--primary-blue); font-size: 1.3rem; }
        .nav-item { padding: 14px 25px; text-decoration: none; color: var(--text-light); font-weight: 600; font-size: 0.9rem; transition: 0.2s; border-left: 4px solid transparent; }
        .nav-item:hover, .nav-item.active { background: #f1f5f9; color: var(--primary-blue); border-left-color: var(--primary-blue); }

        .main-container { flex: 1; display: flex; flex-direction: column; overflow-y: auto; }

        /* TOP BLUE HEADER SECTION */
        .page-header { background: var(--main-bg); padding: 50px 40px 90px; color: white; }
        .page-header h1 { margin: 0; font-size: 1.8rem; font-weight: 800; }
        .page-header p { margin: 5px 0 0; opacity: 0.7; font-size: 0.9rem; }

        /* FORM CARD CONTAINER */
        .content-card { 
            background: var(--content-bg); 
            margin: -45px 40px 40px; 
            border-radius: 16px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            border: 1px solid var(--border);
            max-width: 900px;
        }

        .card-header { padding: 20px 30px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
        .card-body { padding: 40px; }

        /* GRID LAYOUT FOR FORM INPUTS */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }
        .col-span-3 { grid-column: span 3; }
        .col-span-2 { grid-column: span 2; }

        .input-group { margin-bottom: 20px; }
        label { display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-light); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px; }
        
        input, textarea { 
            width: 100%; padding: 12px; border-radius: 10px; border: 1px solid var(--border); 
            font-family: 'Montserrat'; font-size: 0.9rem; box-sizing: border-box; background: #fcfcfc; transition: 0.3s;
        }
        
        input:focus, textarea:focus { outline: none; border-color: var(--accent); background: white; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }
        textarea { height: 110px; resize: none; }

        /* UPLOAD BOX STYLING */
        .file-upload { border: 2px dashed var(--border); padding: 20px; border-radius: 12px; text-align: center; background: #f8fafc; transition: 0.3s; cursor: pointer; }
        .file-upload:hover { border-color: var(--accent); background: #f0f7ff; }

        /* PUBLISH BUTTON STYLING */
        .btn-publish { 
            background: var(--main-bg); color: white; padding: 16px; border: none; 
            border-radius: 12px; font-weight: 800; cursor: pointer; width: 100%; 
            transition: 0.3s; font-size: 1rem; margin-top: 10px;
        }
        .btn-publish:hover { background: #1a4475; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(17, 45, 78, 0.2); }

        .error-alert { background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 10px; margin-bottom: 25px; font-weight: 700; font-size: 0.85rem; border: 1px solid #fecaca; text-align: center; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo-section"><span class="logo-text">URSM ADMIN</span></div>
        <a href="dashboard.php" class="nav-item">Dashboard</a>
        <a href="registrations.php" class="nav-item">Registrations</a>
        <a href="create_event.php" class="nav-item active">Add New Event</a>
    </div>

    <div class="main-container">
        <div class="page-header">
            <h1>Create Event</h1>
            <p>Enter the event details to announce it to the student body.</p>
        </div>

        <div class="content-card">
            <div class="card-header">
                <span style="font-weight: 800; color: var(--primary-blue);">Event Specification</span>
                <a href="dashboard.php" style="text-decoration:none; font-size:0.75rem; font-weight:700; color:var(--text-light);">CANCEL</a>
            </div>

            <div class="card-body">
                <?php if($msg) echo "<div class='error-alert'>$msg</div>"; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div class="input-group col-span-3">
                            <label>Event Title</label>
                            <input type="text" name="title" placeholder="e.g. Grand Alumnae Homecoming 2026" required autofocus>
                        </div>

                        <div class="input-group col-span-2">
                            <label>Venue / Location</label>
                            <input type="text" name="location" placeholder="e.g. University Social Hall" required>
                        </div>
                        <div class="input-group">
                            <label>Event Date & Time</label>
                            <input type="datetime-local" name="event_date" required>
                        </div>

                        <div class="input-group">
                            <label>Lower Box (₱)</label>
                            <input type="number" step="0.01" name="price_lower" placeholder="0.00" required>
                        </div>
                        <div class="input-group">
                            <label>Upper Box (₱)</label>
                            <input type="number" step="0.01" name="price_upper" placeholder="0.00" required>
                        </div>
                        <div class="input-group">
                            <label>Max Attendance</label>
                            <input type="number" name="capacity" placeholder="500" required>
                        </div>

                        <div class="input-group col-span-3">
                            <label>Event Description</label>
                            <textarea name="description" placeholder="Provide details about the event, speakers, or requirements..." required></textarea>
                        </div>

                        <div class="input-group col-span-3">
                            <label>Event Poster</label>
                            <div class="file-upload" onclick="document.getElementById('fileInput').click()">
                                <div style="font-size: 1.5rem; margin-bottom: 5px;">🖼️</div>
                                <div style="font-weight: 700; color: var(--text-main);">Click to upload poster</div>
                                <div style="font-size: 0.75rem; color: var(--text-light);">JPG, PNG or WEBP (Recommended: 1200x800px)</div>
                                <input type="file" id="fileInput" name="event_image" accept="image/*" required style="display:none;" onchange="updateFileName(this)">
                                <div id="fileNameDisplay" style="margin-top: 10px; font-weight: 700; color: var(--accent);"></div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" name="create_event" class="btn-publish">PUBLISH EVENT TO PORTAL</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // SCRIPT TO DISPLAY THE SELECTED FILE NAME
        function updateFileName(input) {
            const display = document.getElementById('fileNameDisplay');
            if (input.files && input.files[0]) {
                display.textContent = "Selected: " + input.files[0].name;
            }
        }
    </script>
</body>
</html>