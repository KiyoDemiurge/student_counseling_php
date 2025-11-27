<?php
session_start();
include "db.php";

// Only allow students
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'student') {
    header("Location: login.php");
    exit();
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        /* Light Theme */
        body { font-family: Arial; margin: 0; display:flex; background:#f4f4f4; color:#333; }
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #2980b9;
            padding-top: 20px;
            position: fixed;
            color: white;
        }
        .sidebar h2 { text-align: center; margin-bottom: 30px; }
        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            margin: 4px 0;
        }
        .sidebar a:hover { background: #3498db; }
        .sidebar button {
            width: 90%;
            margin: 10px 10px;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background: #27ae60;
            color: white;
            cursor: pointer;
        }

        .content { margin-left: 220px; padding: 20px; width: 100%; }

        .cards { display: flex; gap: 20px; margin-bottom: 20px; }
        .card {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; }
        th { background: #2980b9; color: white; }

        /* Dark Theme */
        body.dark { background: #1c1c1c; color: #f0f0f0; }
        body.dark .sidebar { background: #2c2c2c; }
        body.dark .sidebar a { color: #f0f0f0; }
        body.dark .sidebar a:hover { background: #444; }
        body.dark .card { background: #2c2c2c; box-shadow: none; }
        body.dark table { background: #2c2c2c; }
        body.dark th { background: #3b3b3b; color: #f0f0f0; }
        body.dark td { color: #f0f0f0; }
        body.dark .sidebar button { background: #27ae60; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Student Panel</h2>
    <a href="student_dashboard.php">Dashboard</a>
    <a href="my_discipline.php">My Discipline Records</a>
    <a href="my_counseling.php">My Counseling Sessions</a>
    <a href="logout.php" id="logoutLink">Logout</a>
    <button id="darkModeToggle">Toggle Dark Mode</button>
</div>

<div class="content">
    <h1>Welcome, <?= htmlspecialchars($user['name']) ?></h1>

    <div class="cards">
        <div class="card">
            <h2><?= $conn->query("SELECT * FROM discipline_reports WHERE student_id={$user['id']}")->num_rows; ?></h2>
            <p>My Discipline Records</p>
        </div>
        <div class="card">
            <h2><?= $conn->query("SELECT * FROM counseling_records WHERE student_id={$user['id']}")->num_rows; ?></h2>
            <p>My Counseling Sessions</p>
        </div>
    </div>

    <h3>Recent Discipline Records</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Offense</th>
            <th>Status</th>
            <th>Date Reported</th>
        </tr>
        <?php
        $discipline = $conn->query("SELECT * FROM discipline_reports WHERE student_id={$user['id']} ORDER BY id DESC LIMIT 5");
        while($d = $discipline->fetch_assoc()){
            echo "<tr>
                    <td>{$d['id']}</td>
                    <td>{$d['offense']}</td>
                    <td>{$d['status']}</td>
                    <td>{$d['date_reported']}</td>
                  </tr>";
        }
        ?>
    </table>

    <h3>Recent Counseling Sessions</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Counselor</th>
            <th>Date</th>
            <th>Notes</th>
        </tr>
        <?php
        $counseling = $conn->query("SELECT c.*, co.name AS counselor
                                    FROM counseling_records c
                                    JOIN users co ON c.counselor_id=co.id
                                    WHERE c.student_id={$user['id']}
                                    ORDER BY c.id DESC LIMIT 5");
        while($c = $counseling->fetch_assoc()){
            echo "<tr>
                    <td>{$c['id']}</td>
                    <td>{$c['counselor']}</td>
                    <td>{$c['session_date']}</td>
                    <td>{$c['notes']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

<script>
    // Confirm before logout
    const logoutLink = document.getElementById('logoutLink');
    logoutLink.addEventListener('click', function(e){
        e.preventDefault();
        if(confirm("Are you sure you want to logout?")) {
            window.location.href = this.href;
        }
    });

    // Dark mode toggle
    const darkToggle = document.getElementById('darkModeToggle');

    // Apply saved theme on page load
    if(localStorage.getItem('theme') === 'dark'){
        document.body.classList.add('dark');
    }

    darkToggle.addEventListener('click', () => {
        document.body.classList.toggle('dark');
        if(document.body.classList.contains('dark')){
            localStorage.setItem('theme','dark');
        } else {
            localStorage.setItem('theme','light');
        }
    });
</script>

</body>
</html>
