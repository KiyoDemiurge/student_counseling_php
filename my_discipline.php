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
    <title>My Discipline Records</title>
    <style>
        /* Light Theme */
        body { font-family: Arial; background: #f4f4f4; margin:0; display:flex; color:#333; }
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #2980b9;
            padding-top: 20px;
            position: fixed;
            color: white;
        }
        .sidebar h2 { text-align: center; margin-bottom: 30px; }
        .sidebar a { display: block; color: white; padding: 12px 20px; text-decoration: none; margin: 4px 0; }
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

        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; }
        th { background: #2980b9; color: white; }

        /* Dark Theme */
        body.dark { background: #1c1c1c; color: #f0f0f0; }
        body.dark .sidebar { background: #2c2c2c; }
        body.dark .sidebar a { color: #f0f0f0; }
        body.dark .sidebar a:hover { background: #444; }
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
    <h1>My Discipline Records</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Offense</th>
            <th>Status</th>
            <th>Date Reported</th>
        </tr>
        <?php
        $records = $conn->query("SELECT * FROM discipline_reports WHERE student_id={$user['id']} ORDER BY id DESC");
        while($r = $records->fetch_assoc()){
            echo "<tr>
                    <td>{$r['id']}</td>
                    <td>{$r['offense']}</td>
                    <td>{$r['status']}</td>
                    <td>{$r['date_reported']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

<script>
    // Confirm logout
    const logoutLink = document.getElementById('logoutLink');
    logoutLink.addEventListener('click', function(e){
        e.preventDefault();
        if(confirm("Are you sure you want to logout?")) {
            window.location.href = this.href;
        }
    });

    // Dark mode toggle
    const darkToggle = document.getElementById('darkModeToggle');
    if(localStorage.getItem('theme') === 'dark'){ document.body.classList.add('dark'); }
    darkToggle.addEventListener('click', () => {
        document.body.classList.toggle('dark');
        if(document.body.classList.contains('dark')){
            localStorage.setItem('theme','dark');
        } else { localStorage.setItem('theme','light'); }
    });
</script>

</body>
</html>
