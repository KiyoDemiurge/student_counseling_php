<?php
session_start();
include "db.php";

if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] != 'counselor' && $_SESSION['user']['role'] != 'admin')) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// -------------------- SEARCH + FILTERS ---------------------
$search = $_GET['search'] ?? "";
$status = $_GET['status'] ?? "";
$offense = $_GET['offense'] ?? "";
$date = $_GET['date'] ?? "";

// Build query
$query = "SELECT d.*, s.name AS student_name, r.name AS reporter_name
          FROM discipline_reports d
          LEFT JOIN users s ON d.student_id = s.id
          LEFT JOIN users r ON d.reported_by = r.id
          WHERE 1";

// Search filter
if ($search) {
    $query .= " AND (s.name LIKE '%$search%' 
               OR d.offense LIKE '%$search%' 
               OR d.description LIKE '%$search%')";
}

// Status filter
if ($status) {
    $query .= " AND d.status='$status'";
}

// Offense keyword
if ($offense) {
    $query .= " AND d.offense LIKE '%$offense%'";
}

// Date filter
if ($date) {
    $query .= " AND d.date_reported='$date'";
}

$query .= " ORDER BY d.id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Discipline Reports</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI';}
        body {display:flex; min-height:100vh; transition:0.3s;}

        /* Sidebar */
        .sidebar {
            width:250px; background:#2980b9; height:100vh; color:white;
            position:fixed; padding-top:20px;
        }
        .sidebar a {
            display:block; padding:12px 25px; color:white; text-decoration:none;
        }
        .sidebar a:hover {background:#3498db;}
        .sidebar button {
            width:90%; margin:10px; padding:10px; border:none;
            border-radius:5px; background:#27ae60; cursor:pointer; color:white;
        }

        /* Content */
        .content {
            margin-left:250px; padding:30px; width:100%;
        }

        h1 {margin-bottom:20px;}

        /* Filter Box */
        .filter-box {
            background:white; padding:20px; border-radius:10px;
            display:flex; gap:15px; flex-wrap:wrap;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            margin-bottom:20px;
        }
        .filter-box input, .filter-box select {
            padding:10px; border-radius:8px; border:1px solid #ccc; min-width:200px;
        }
        .filter-box button {
            padding:10px 20px; border:none; border-radius:8px;
            background:#2980b9; color:white; cursor:pointer;
        }
        .filter-box button:hover {background:#3498db;}

        /* Table */
        table {
            width:100%; border-collapse:collapse; margin-top:10px; background:white;
        }
        th, td {
            padding:12px; border-bottom:1px solid #ddd;
        }
        th {background:#2980b9; color:white;}

        .btn-edit {
            background:#27ae60; padding:5px 10px; color:white;
            text-decoration:none; border-radius:5px;
        }
        .btn-delete {
            background:#c0392b; padding:5px 10px; color:white;
            text-decoration:none; border-radius:5px;
        }

        /* DARK MODE */
        body.dark {background:#1c1c1c; color:#f0f0f0;}
        body.dark .filter-box {background:#2c2c2c;}
        body.dark input, body.dark select {background:#3c3c3c; color:white; border:1px solid #555;}
        body.dark table {background:#2c2c2c;}
        body.dark th {background:#3b3b3b;}
        body.dark td {color:white;}
        body.dark .sidebar {background:#2c2c2c;}
        body.dark .sidebar a:hover {background:#444;}
        body.dark .btn-edit {background:#2ecc71;}
        body.dark .btn-delete {background:#e74c3c;}
    </style>
</head>

<body>

    <div class="sidebar">
        <h2 style="text-align:center;">Counselor Panel</h2>
        <a href="counselor_dashboard.php">Dashboard</a>
    <a href="students.php">Students</a>
    <a href="list_discipline.php">Discipline Records</a>
    <a href="list_counseling.php">Counseling Sessions</a>
    <a href="add_counseling.php">Add Counseling</a>
    <a href="add_discipline.php">Add Discipline Session</a>
    <a href="logout.php" id="logoutLink">Logout</a>
    <button id="darkModeToggle">Toggle Dark Mode</button>
    </div>

    <div class="content">
        <h1>Discipline Reports</h1>

        <!-- SEARCH + FILTER UI -->
        <form method="get" class="filter-box">

            <input type="text" name="search" placeholder="Search name / offense / description"
                   value="<?= $search ?>">

            <select name="status">
                <option value="">Status</option>
                <option value="Pending" <?= $status=="Pending"?"selected":"" ?>>Pending</option>
                <option value="Resolved" <?= $status=="Resolved"?"selected":"" ?>>Resolved</option>
            </select>

            <input type="text" name="offense" placeholder="Filter offense" value="<?= $offense ?>">

            <input type="date" name="date" value="<?= $date ?>">

            <button type="submit"><i class="fa fa-search"></i> Filter</button>

        </form>

        <!-- TABLE -->
        <table>
            <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Reported By</th>
                <th>Offense</th>
                <th>Description</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['student_name'] ?></td>
                <td><?= $row['reporter_name'] ?></td>
                <td><?= $row['offense'] ?></td>
                <td><?= $row['description'] ?></td>
                <td><?= $row['date_reported'] ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <a href="edit_discipline.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                    <a href="delete_discipline.php?id=<?= $row['id'] ?>"
                       class="btn-delete"
                       onclick="return confirm('Delete this discipline report?')">
                       Delete
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>

<script>
// Logout confirmation
document.getElementById('logoutLink').addEventListener('click', function(e){
    if(!confirm("Are you sure you want to logout?")) e.preventDefault();
});

// Dark mode toggle
const darkToggle = document.getElementById("darkModeToggle");

// Load saved theme from localStorage
if(localStorage.getItem("theme") === "dark"){
    document.body.classList.add("dark");
}

// Toggle dark mode
darkToggle.addEventListener("click", () => {
    document.body.classList.toggle("dark");
    localStorage.setItem("theme",
        document.body.classList.contains("dark") ? "dark" : "light"
    );
});
</script>


</body>
</html>
