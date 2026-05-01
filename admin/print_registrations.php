<?php
include(__DIR__ . "/../includes/db.php");
session_start();

// Security check: restrict access to admin only
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit;
}

// Get event ID from URL, default to 0 if not set
$event_id = isset($_GET['event_id']) ? $_GET['event_id'] : 0;

// Fetch event information for the header
$event_stmt = $conn->prepare("SELECT title, location, event_date FROM events WHERE id = ?");
$event_stmt->bind_param("i", $event_id);
$event_stmt->execute();
$event_info = $event_stmt->get_result()->fetch_assoc(); 

// Fetch all registered students for this specific event
$sql = "SELECT u.student_id, u.name, u.email, r.seat_number 
        FROM registrations r 
        JOIN users u ON r.student_id = u.id 
        WHERE r.event_id = ? 
        ORDER BY u.name ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$students = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Masterlist - <?= htmlspecialchars($event_info['title'] ?? 'Event') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #112D4E;
            --border-color: #333;
        }

        /* General layout for screen viewing */
        body { 
            background: #cbd5e1; 
            margin: 0; 
            padding: 0; 
            font-family: 'Montserrat', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Navigation bar styling */
        .no-print-area { 
            position: sticky;
            top: 0;
            width: 100%;
            background: white; 
            padding: 15px 0; 
            display: flex; 
            gap: 15px; 
            justify-content: center; 
            border-bottom: 1px solid #94a3b8;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        /* Paper simulation styling */
        .paper-sheet {
            background: white;
            width: 8.5in; 
            min-height: 11in;
            padding: 0.5in 0.7in;
            margin: 40px 0;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            box-sizing: border-box;
            position: relative;
        }

        /* Document header and table styling */
        .letterhead { display: flex; align-items: center; justify-content: center; text-align: center; border-bottom: 2px solid #000; padding-bottom: 15px; margin-bottom: 25px; }
        .logo { width: 75px; margin-right: 15px; }
        .univ-name { font-size: 1.25rem; font-weight: 700; color: var(--primary); text-transform: uppercase; margin: 0; }
        .campus-name { font-size: 1rem; font-weight: 500; margin: 2px 0; }
        .office-name { font-size: 0.8rem; font-style: italic; margin: 0; color: #475569; }

        .doc-title { text-align: center; margin-bottom: 25px; }
        .doc-title h2 { text-transform: uppercase; border-bottom: 1px solid #000; display: inline-block; padding: 0 20px; font-size: 1.2rem; }

        .event-meta { 
            display: grid; 
            grid-template-columns: 1.5fr 1fr; 
            gap: 15px; 
            margin-bottom: 20px; 
            font-size: 0.85rem;
        }
        .meta-box { border: 1px solid #ccc; padding: 10px; border-radius: 4px; }
        .meta-box b { display: block; font-size: 0.7rem; text-transform: uppercase; color: var(--primary); margin-bottom: 4px; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background: #f8fafc; border: 1px solid var(--border-color); padding: 10px; font-size: 0.75rem; text-transform: uppercase; }
        td { border: 1px solid var(--border-color); padding: 8px 10px; font-size: 0.85rem; vertical-align: middle; }
        .col-num { width: 30px; text-align: center; }
        .col-sign { width: 120px; }

        .signature-grid { display: flex; justify-content: space-between; margin-top: 60px; }
        .sig-block { width: 45%; }
        .sig-line { border-top: 1px solid #000; padding-top: 5px; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; }
        .sig-label { font-size: 0.75rem; color: #64748b; }

        .btn { padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: 700; text-decoration: none; font-size: 0.8rem; border: none; transition: 0.2s; display: flex; align-items: center; gap: 8px; }
        .btn-print { background: var(--primary); color: white; }
        .btn-excel { background: #166534; color: white; }
        .btn-back { background: #64748b; color: white; } 
        .btn:hover { opacity: 0.9; transform: translateY(-1px); }

        /* Print-specific CSS to hide buttons and adjust margins */
        @media print {
            body { background: white; }
            .no-print-area { display: none !important; }
            .paper-sheet { 
                width: 100%; 
                margin: 0; 
                padding: 0; 
                box-shadow: none; 
            }
            @page { size: auto; margin: 0.5in; }
        }
    </style>
</head>
<body>

    <div class="no-print-area">
        <button class="btn btn-print" onclick="window.print()"><span>🖨️</span> Print Masterlist</button>
        <a href="export_excel.php?event_id=<?= $event_id ?>" class="btn btn-excel"><span>📗</span> Export to Excel</a>
        <a href="dashboard.php" class="btn btn-back"><span>⬅</span> Back to Dashboard</a>
    </div>

    <div class="paper-sheet">
        
        <div class="letterhead">
            <img src="ursm.png" alt="URSM" class="logo">
            <div>
                <div class="univ-name">University of Rizal System</div>
                <div class="campus-name">Morong Campus</div>
                <div class="office-name">Office of Student Affairs and Services</div>
            </div>
        </div>

        <div class="doc-title">
            <h2>Official Attendance Masterlist</h2>
        </div>

        <div class="event-meta">
            <div class="meta-box">
                <b>Event Title</b>
                <?= htmlspecialchars($event_info['title'] ?? 'N/A') ?>
            </div>
            <div class="meta-box">
                <b>Date & Time</b>
                <?= isset($event_info['event_date']) ? date('F d, Y | h:i A', strtotime($event_info['event_date'])) : 'N/A' ?>
            </div>
            <div class="meta-box">
                <b>Venue</b>
                <?= htmlspecialchars($event_info['location'] ?? 'N/A') ?>
            </div>
            <div class="meta-box">
                <b>Document Control No.</b>
                URSM-OSA-<?= date('Y') ?>-E<?= str_pad($event_id, 3, '0', STR_PAD_LEFT) ?>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="col-num">#</th>
                    <th style="width: 110px;">Student ID</th>
                    <th>Full Name</th>
                    <th style="width: 100px;">Seat/Area</th>
                    <th class="col-sign">Signature</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $count = 1;
                while($row = $students->fetch_assoc()): 
                ?>
                <tr>
                    <td class="col-num"><?= $count++ ?></td>
                    <td><?= htmlspecialchars($row['student_id']) ?></td>
                    <td><strong><?= htmlspecialchars(strtoupper($row['name'])) ?></strong></td>
                    <td style="text-align: center;"><?= htmlspecialchars($row['seat_number']) ?></td>
                    <td class="col-sign"></td> 
                </tr>
                <?php endwhile; ?>
                
                <?php if($students->num_rows == 0): ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding: 30px; color: #64748b;">
                        No student registrations found for this event.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="font-size: 0.75rem;">
            Total Count: <b><?= ($count - 1) ?> participants</b>
        </div>

        <div class="signature-grid">
            <div class="sig-block">
                <div class="sig-line">Prepared By:</div>
                <div class="sig-label">Event Coordinator / Admin</div>
            </div>
            <div class="sig-block">
                <div class="sig-line">Noted By:</div>
                <div class="sig-label">OSA Director / Department Head</div>
            </div>
        </div>

        <div style="position: absolute; bottom: 0.4in; left: 0.7in; right: 0.7in; border-top: 1px solid #ddd; padding-top: 5px; font-size: 0.65rem; color: #94a3b8; text-align: center;">
            URSM-FM-OSA-001 | Revision 02 (2026) | This is an official university document.
        </div>
    </div>

</body>
</html>