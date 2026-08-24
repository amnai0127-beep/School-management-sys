<?php require 'config.php'; if(!isset($_SESSION['admin'])){header('Location:index.php');exit;}
$students=$conn->query("SELECT COUNT(*) c FROM students")->fetch_assoc()['c'];
$teachers=$conn->query("SELECT COUNT(*) c FROM teachers")->fetch_assoc()['c'];
$paid=$conn->query("SELECT COALESCE(SUM(amount),0) c FROM fees WHERE status='Paid'")->fetch_assoc()['c'];
?>
<!doctype html><html><head><title>Dashboard</title><link rel="stylesheet" href="style.css"></head><body>
<nav><b>School Management</b><a href="dashboard.php">Dashboard</a><a href="students.php">Students</a><a href="teachers.php">Teachers</a><a href="fees.php">Fees</a><a href="marks.php">Marks</a><a href="attendance.php">Attendance</a><a href="logout.php">Logout</a></nav>
<main><h1>Dashboard</h1><div class="grid">
<div class="stat"><h3>Total Students</h3><strong><?=$students?></strong></div>
<div class="stat"><h3>Total Teachers</h3><strong><?=$teachers?></strong></div>
<div class="stat"><h3>Fees Collected</h3><strong>Rs. <?=number_format($paid,2)?></strong></div>
</div><div class="card"><h2>Welcome Admin</h2><p>Use the menu to manage students, teachers, fees, marks and attendance.</p></div></main></body></html>