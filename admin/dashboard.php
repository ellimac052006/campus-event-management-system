<?php
include(__DIR__ . "/../includes/db.php");
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit;
}

$msg = "";

if(isset($_GET['delete_id'])) {
    $del_id = $_GET['delete_id'];
    $get_img = $conn->prepare("SELECT image FROM events WHERE id = ?");
    $get_img->bind_param("i", $del_id);
    $get_img->execute();
    $img_res = $get_img->get_result()->fetch_assoc();
    
    if($img_res) {
        $file_path = "../assets/img/events/" . $img_res['image'];
        if(file_exists($file_path)) { unlink($file_path); } 
    }

    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->bind_param("i", $del_id);
    if($stmt->execute()){
        $msg = "🗑️ Event deleted successfully!";
    }
}


$totalEvents = $conn->query("SELECT COUNT(*) as total FROM events")->fetch_assoc()['total'];

// Fetch events with registration counts
$all_events = $conn->query("SELECT e.id, e.title, e.location, e.event_date, e.capacity, COUNT(r.id) as total_reg 
                            FROM events e 
                            LEFT JOIN registrations r ON e.id = r.event_id 
                            GROUP BY e.id 
                            ORDER BY e.event_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Management Console | URSM Admin</title>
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

        .sidebar { width: 250px; background: var(--sidebar-bg); border-right: 1px solid var(--border); display: flex; flex-direction: column; padding: 20px 0; }
        .logo-section { padding: 0 25px 30px; border-bottom: 1px solid var(--border); margin-bottom: 20px; }
        .logo-text { font-weight: 800; color: var(--primary-blue); font-size: 1.3rem; letter-spacing: -1px; }
        
        .nav-item { padding: 14px 25px; text-decoration: none; color: var(--text-light); font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; transition: 0.2s; border-left: 4px solid transparent; }
        .nav-item:hover, .nav-item.active { background: #f1f5f9; color: var(--primary-blue); border-left-color: var(--primary-blue); }
        .nav-item.logout { margin-top: auto; color: #ef4444; border-left: none; }

        .admin-profile { padding: 20px; background: #f1f5f9; border-top: 1px solid var(--border); display: flex; align-items: center; gap: 12px; }
        .avatar { width: 40px; height: 40px; border-radius: 12px; background: var(--main-bg); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; }

        .main-container { flex: 1; display: flex; flex-direction: column; overflow: hidden; }

        .page-header { background: var(--main-bg); padding: 50px 40px 90px; color: white; display: flex; justify-content: space-between; align-items: flex-start; }
        .header-content h1 { margin: 0; font-size: 1.8rem; font-weight: 800; }
        .header-content p { margin: 5px 0 0; opacity: 0.7; font-size: 0.9rem; }
        .stats-pill { background: rgba(255,255,255,0.15); padding: 10px 20px; border-radius: 30px; font-weight: 700; font-size: 0.8rem; backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.1); }

        .content-card { 
            background: var(--content-bg); 
            margin: -45px 40px 40px; 
            border-radius: 16px; 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); 
            flex: 1; 
            overflow: hidden; 
            display: flex; 
            flex-direction: column;
            border: 1px solid var(--border);
        }

        .table-tools { padding: 25px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; background: #ffffff; }
        .btn-add { background: var(--primary-blue); color: white; padding: 12px 24px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 0.85rem; transition: 0.3s; }
        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(30, 58, 138, 0.3); }
        
        .scrollable-table { flex: 1; overflow-y: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; text-align: left; padding: 18px 25px; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; color: var(--text-light); border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 10; }
        td { padding: 18px 25px; border-bottom: 1px solid var(--border); font-size: 0.9rem; }
        tr:hover { background: #f8fafc; }

        .reg-badge { background: var(--success-bg); color: var(--success-text); padding: 5px 12px; border-radius: 20px; font-weight: 700; font-size: 0.75rem; }
        .reg-full { background: #fee2e2; color: #b91c1c; }

        .action-btns { display: flex; gap: 10px; justify-content: flex-end; }
        .icon-btn { width: 34px; height: 34px; border-radius: 8px; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.2s; border: 1px solid var(--border); }
        .btn-edit { background: #e0f2fe; color: #0369a1; border: none; }
        .btn-print { background: #ffffff; color: #475569; }
        .btn-delete { background: #fee2e2; color: #b91c1c; border: none; }
        .icon-btn:hover { transform: scale(1.05); box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo-section">
            <span class="logo-text">URSM ADMIN</span>
        </div>
        <a href="dashboard.php" class="nav-item active">Dashboard</a>
        <a href="registrations.php" class="nav-item">Registrations</a>
        <a href="../logout.php" class="nav-item logout" onclick="return confirm('Log out from admin?')">Logout</a>
        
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
                <h1>Management Console</h1>
                <p>Monitor and manage all scheduled school events and seminars.</p>
            </div>
            <div class="stats-pill">
                TOTAL EVENTS: <?= $totalEvents ?>
            </div>
        </div>

        <div class="content-card">
            <div class="table-tools">
                <div style="font-weight: 800; color: var(--primary-blue); font-size: 1.1rem;">Scheduled Events</div>
                <a href="create_event.php" class="btn-add">+ New Event</a>
            </div>

            <div class="scrollable-table">
                <table>
                    <thead>
                        <tr>
                            <th>Event Name</th>
                            <th>Venue / Location</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $all_events->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['title']) ?></strong></td>
                            <td style="color: var(--text-light);"><?= htmlspecialchars($row['location']) ?></td>
                            <td>
                                <div style="font-weight: 600;"><?= date('M d, Y', strtotime($row['event_date'])) ?></div>
                                <div style="font-size: 0.75rem; color: var(--text-light);"><?= date('h:i A', strtotime($row['event_date'])) ?></div>
                            </td>
                            <td>
                                <?php $isFull = ($row['total_reg'] >= $row['capacity']); ?>
                                <span class="reg-badge <?= $isFull ? 'reg-full' : '' ?>">
                                    <?= $row['total_reg'] ?> / <?= $row['capacity'] ?> Registered
                                </span>
                            </td>
                            <td class="action-btns">
                                <a href="edit_event.php?id=<?= $row['id'] ?>" class="icon-btn btn-edit" title="Edit">✎</a>
                                <a href="print_registrations.php?event_id=<?= $row['id'] ?>" class="icon-btn btn-print" title="Print Masterlist">🖨️</a>
                                <a href="dashboard.php?delete_id=<?= $row['id'] ?>" class="icon-btn btn-delete" title="Delete" onclick="return confirm('Delete this event?')">🗑️</a>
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