<?php
include "db.php";

// Get search and filter inputs
$search = $_GET['search'] ?? '';
$filterDate = $_GET['date'] ?? '';

$query = "SELECT * FROM counseling_records WHERE 1";

// Apply search filter
if (!empty($search)) {
    $query .= " AND (student_id LIKE '%$search%' OR notes LIKE '%$search%' OR recommendation LIKE '%$search%')";
}

// Apply date filter
if (!empty($filterDate)) {
    $query .= " AND session_date = '$filterDate'";
}

$query .= " ORDER BY session_date DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>List Counseling Records</title>
<style>
    /* Sidebar and main layout copied from counselor_dashboard.php */
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        background: var(--bg);
        color: var(--text);
        transition: 0.3s;
    }

    :root {
        --bg: #f5f5f5;
        --text: #111;
        --sidebar: #2c3e50;
        --card: #fff;
        --input: #fff;
        --btn-primary: #3498db;
        --btn-edit: #27ae60;
        --btn-delete: #c0392b;
    }

    body.dark {
        --bg: #1e1e1e;
        --text: #eee;
        --sidebar: #111;
        --card: #2c2c2cff;
        --input: #444;
    }

    .sidebar{
            width:250px; background:#2980b9; height:100vh; color:white;
            position:fixed; padding-top:20px;
        }
        .sidebar a{display:block; padding:12px 25px; color:white; text-decoration:none;}
        .sidebar a:hover{background:#3498db;}
        .sidebar button{
            width:90%; margin:10px; padding:10px; border:none; border-radius:5px;
            background:#27ae60; cursor:pointer; color:white;
        }

        .content{
            margin-left:250px; padding:30px; width:100%;
        }

        h1{margin-bottom:20px;}

        /* Search Bar & Filters */
        .filter-box{
            background:white; padding:20px; border-radius:10px;
            display:flex; gap:15px; flex-wrap:wrap;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            margin-bottom:20px;
        }
        .filter-box input, .filter-box select{
            padding:10px; border-radius:8px; border:1px solid #ccc; min-width:200px;
        }
        .filter-box button{
            padding:10px 20px; border:none; border-radius:8px;
            background:#2980b9; color:white; cursor:pointer;
        }
        .filter-box button:hover{background:#3498db;}

        table{width:100%; border-collapse:collapse; margin-top:10px; background:white;}
        th, td{padding:10px; border-bottom:1px solid #ddd;}
        th{background:#2980b9; color:white;}

        .btn-edit{background:#27ae60; padding:5px 10px; color:white; text-decoration:none; border-radius:5px;}
        .btn-delete{background:#c0392b; padding:5px 10px; color:white; text-decoration:none; border-radius:5px;}

        h1 {margin-bottom:20px;}
    .main {
        margin-left: 250px;
        padding: 20px;
    }



    .filter-box {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
        background: var(--card);
        padding: 10px;
        border-radius: 8px;
    }

    .filter-box input, .filter-box button {
        padding: 8px;
        border-radius: 6px;
        border: 1px solid #aaa;
        background: var(--input);
        color: var(--text);
    }

    .filter-box button {
        border: none;
        background: var(--btn-primary);
        color: white;
        cursor: pointer;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: var(--card);
        border-radius: 8px;
        overflow: hidden;
    }

    th, td {
        padding: 12px;
        border-bottom: 1px solid #777;
        text-align: left;
    }

    th {
        background: #2980b9;
        color: white;
    }

    .btn-edit, .btn-delete {
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        color: white;
        font-size: 14px;
        margin-right: 5px;
    }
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

    .btn-edit { background: var(--btn-edit); }
    .btn-delete { background: var(--btn-delete); }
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

<div class="main">
    
    <h1>Counseling Records</h1>

    <!-- Search & Filter -->
    <form method="GET">
        <div class="filter-box">
            <input type="text" name="search" placeholder="Search student_id, notes, recommendation" value="<?= htmlspecialchars($search) ?>">
            <input type="date" name="date" value="<?= htmlspecialchars($filterDate) ?>">
            <button type="submit">Filter</button>
        </div>
    </form>

    <!-- Counseling Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Student ID</th>
            <th>Counselor ID</th>
            <th>Session Date</th>
            <th>Notes</th>
            <th>Recommendation</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['student_id'] ?></td>
            <td><?= $row['counselor_id'] ?></td>
            <td><?= $row['session_date'] ?></td>
            <td><?= $row['notes'] ?></td>
            <td><?= $row['recommendation'] ?></td>
            <td>
                <a class="btn-edit" href="edit_counseling.php?id=<?= $row['id'] ?>">Edit</a>
                <a class="btn-delete" href="delete_counseling.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<script>
    document.getElementById('logoutLink').addEventListener('click', function(e){
    if(!confirm("Are you sure you want to logout?")) e.preventDefault();
});
// DARK MODE TOGGLE
const darkToggle = document.getElementById("darkModeToggle");

// Load saved theme from localStorage
if(localStorage.getItem("theme") === "dark"){
    document.body.classList.add("dark");
}

// Toggle dark mode on button click
darkToggle.addEventListener("click", () => {
    document.body.classList.toggle("dark");
    localStorage.setItem("theme",
        document.body.classList.contains("dark") ? "dark" : "light"
    );
});
</script>


</body>
</html>
