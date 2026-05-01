<?php
include('../includes/db.php');
session_start();

// Security check: ensure only admins can view registration records
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: admin_login.php");
    exit;
}

// Fetch all registrations with student and event details using a triple JOIN
$registrations = $conn->query("
    SELECT r.id AS reg_id, u.name AS student_name, u.student_id, u.email, 
            e.title AS event_title, e.event_date, e.id AS event_id, r.seat_number
    FROM registrations r
    JOIN users u ON r.student_id = u.id
    JOIN events e ON r.event_id = e.id
    ORDER BY e.event_date DESC, r.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registrations | URSM Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #f8fafc;
            --main-bg: #112D4E; 
            --content-bg: #ffffff;
            --primary-blue: #1e3a8a;
            --text-main: #1e293b;
            --text-light: #64748b;
            --border: #e2e8f0;
            --success-bg: #dcfce7;
            --success-text: #166534;
        }

        body { font-family: 'Montserrat', sans-serif; background: #f1f5f9; color: var(--text-main); margin: 0; display: flex; height: 100vh; overflow: hidden; }

        /* Sidebar Styling */
        .sidebar { width: 250px; background: var(--sidebar-bg); border-right: 1px solid var(--border); display: flex; flex-direction: column; padding: 20px 0; }
        .logo-section { padding: 0 25px 30px; border-bottom: 1px solid var(--border); margin-bottom: 20px; }
        .logo-text { font-weight: 800; color: var(--primary-blue); font-size: 1.3rem; letter-spacing: -1px; }
        
        .nav-item { padding: 14px 25px; text-decoration: none; color: var(--text-light); font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; transition: 0.2s; border-left: 4px solid transparent; }
        .nav-item:hover, .nav-item.active { background: #f1f5f9; color: var(--primary-blue); border-left-color: var(--primary-blue); }
        .nav-item.logout { margin-top: auto; color: #ef4444; border-left: none; }
        .nav-item.logout:hover { background: #fee2e2; } 

        .admin-profile { padding: 20px; background: #f1f5f9; border-top: 1px solid var(--border); display: flex; align-items: center; gap: 12px; }
        .avatar { width: 40px; height: 40px; border-radius: 12px; background: var(--main-bg); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; }

        /* Main Viewport */
        .main-container { flex: 1; display: flex; flex-direction: column; overflow: hidden; }

        /* Blue Header Section */
        .page-header { background: var(--main-bg); padding: 50px 40px 90px; color: white; display: flex; justify-content: space-between; align-items: flex-start; }
        .header-content h1 { margin: 0; font-size: 1.8rem; font-weight: 800; }
        .header-content p { margin: 5px 0 0; opacity: 0.7; font-size: 0.9rem; }
        .stats-pill { background: rgba(255,255,255,0.15); padding: 10px 20px; border-radius: 30px; font-weight: 700; font-size: 0.8rem; backdrop-filter: blur(5px); }

        /* Data Card and Table Styling */
        .content-card { 
            background: var(--content-bg); 
            margin: -45px 40px 40px; 
            border-radius: 16px; 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); 
            flex: 1; 
            overflow: hidden; 
            display: flex; 
            flex-direction: column;
            border: 1px solid var(--border); 
        }

        .table-tools { padding: 25px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
        
        .scrollable-table { flex: 1; overflow-y: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; text-align: left; padding: 18px 25px; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; color: var(--text-light); border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 10; }
        td { padding: 18px 25px; border-bottom: 1px solid var(--border); font-size: 0.9rem; }
        tr:hover { background: #f8fafc; } 

        .student-name { font-weight: 700; color: var(--primary-blue); } 
        .seat-badge { background: var(--success-bg); color: var(--success-text); padding: 5px 12px; border-radius: 20px; font-weight: 700; font-size: 0.75rem; }
        .btn-view { text-decoration: none; color: var(--primary-blue); font-weight: 700; font-size: 0.8rem; border: 1px solid var(--border); padding: 8px 16px; border-radius: 8px; transition: 0.2s; }
        .btn-view:hover { background: var(--main-bg); color: white; border-color: var(--main-bg); } 
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo-section">
            <span class="logo-text">URSM ADMIN</span>
        </div>
        <a href="dashboard.php" class="nav-item">Dashboard</a>
        <a href="registrations.php" class="nav-item active">Registrations</a>
        <a href="../logout.php" class="nav-item logout" onclick="return confirm('Log out?')">Logout</a>
        
        <div class="admin-profile">
            <div class="avatar">AD</div>
            <div>
                <div style="font-weight: 700; font-size: 0.85rem;">System Admin</div>
                <div style="font-size: 0.7rem; color: var(--text-light);">Event Management</div>
            </div>
        </div>
    </div>

    <div class="main-container">
        <div class="page-header">
            <div class="header-content">
                <h1>Registration Masterlist</h1>
                <p>Viewing all students currently enrolled in school events.</p>
            </div>
            <div class="stats-pill">
                TOTAL RECORDS: <?= $registrations->num_rows ?>
            </div>
        </div>

        <div class="content-card">
            <div class="table-tools">
                <div style="font-weight: 800; color: var(--primary-blue); font-size: 1.1rem;">All Enrollees</div>
                <div style="font-size: 0.8rem; color: var(--text-light);">Sort: Most Recent First</div>
            </div>

            <div class="scrollable-table">
                <table>
                    <thead>
                        <tr>
                            <th>Student Details</th>
                            <th>Event Information</th>
                            <th>Seat/Section</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($reg = $registrations->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div class="student-name"><?= htmlspecialchars($reg['student_name']) ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-light);"><?= htmlspecialchars($reg['student_id']) ?></div>
                            </td>
                            <td>
                                <div style="font-weight: 600;"><?= htmlspecialchars($reg['event_title']) ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-light);"><?= date('M d, Y', strtotime($reg['event_date'])) ?></div>
                            </td>
                            <td>
                                <span class="seat-badge"><?= strtoupper($reg['seat_number']) ?></span>
                            </td>
                            <td style="text-align: right;">
                                <a href="print_registrations.php?event_id=<?= $reg['event_id'] ?>" class="btn-view">VIEW FULL LIST</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>