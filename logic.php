<?php
include 'db_config.php';

// Handle Attendance Punch (IN/OUT)
if(isset($_POST['punch'])) {
    $action = $_POST['punch'];
    $stmt = $conn->prepare("INSERT INTO attendance_logs (user_name, action) VALUES ('Admin', ?)");
    $stmt->bind_param("s", $action);
    $stmt->execute();
    header("Location: index.php"); 
    exit();
}

// Handle Excel Export Logic
if(isset($_POST["export_excel"])) {
    $filename = "LWD_Report_" . date('Ymd') . ".xls";
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    echo "User \t Action \t Timestamp \n";
    $query = $conn->query("SELECT user_name, action, log_time FROM attendance_logs ORDER BY id DESC");
    while($row = $query->fetch_assoc()) {
        echo implode("\t", $row) . "\n";
    }
    exit;
}

// Real-time Dashboard Stats
$app_total = $conn->query("SELECT id FROM applicants")->num_rows;
$attn_today = $conn->query("SELECT id FROM attendance_logs WHERE DATE(log_time) = CURDATE()")->num_rows;
$latest_entry = $conn->query("SELECT full_name FROM applicants ORDER BY id DESC LIMIT 1")->fetch_assoc();
$display_name = $latest_entry ? $latest_entry['full_name'] : "No Data";
?>
