<?php
include(__DIR__ . "/../includes/db.php");
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin' || !isset($_GET['event_id'])) {
    die("Unauthorized access.");
}

$event_id = $_GET['event_id'];


$event_stmt = $conn->prepare("SELECT title FROM events WHERE id = ?");
$event_stmt->bind_param("i", $event_id);
$event_stmt->execute();
$event_name = $event_stmt->get_result()->fetch_assoc()['title'];
$filename = "Masterlist_" . str_replace(' ', '_', $event_name) . "_" . date('Ymd') . ".xls";


header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");


$sql = "SELECT u.student_id, u.name, u.email, r.seat_number 
        FROM registrations r 
        JOIN users u ON r.student_id = u.id 
        WHERE r.event_id = ? 
        ORDER BY u.name ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$students = $stmt->get_result();


echo "<table border='1'>";
echo "<tr><th colspan='5' style='background-color: #112D4E; color: white; height: 30px;'>MASTERLIST: " . strtoupper($event_name) . "</th></tr>";
echo "<tr>
        <th style='background-color: #f2f2f2;'>#</th>
        <th style='background-color: #f2f2f2;'>Student ID</th>
        <th style='background-color: #f2f2f2;'>Full Name</th>   
        <th style='background-color: #f2f2f2;'>Email</th>
        <th style='background-color: #f2f2f2;'>Seat Number</th>
      </tr>";

$count = 1;
while($row = $students->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $count++ . "</td>";
    echo "<td>" . htmlspecialchars($row['student_id']) . "</td>";
    echo "<td>" . strtoupper(htmlspecialchars($row['name'])) . "</td>";
    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
    echo "<td>" . htmlspecialchars($row['seat_number']) . "</td>";
    echo "</tr>";
}
echo "</table>";
exit;
?>