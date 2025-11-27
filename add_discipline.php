<?php
session_start();
include "db.php";

// Only allow counselors/admins
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] != 'counselor' && $_SESSION['user']['role'] != 'admin')) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$err = "";

// Handle Add Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $student_id = $_POST['student_id'] ?? '';
    $offense = trim($_POST['offense'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $date_reported = $_POST['date_reported'] ?? '';

    if (!$student_id || !$offense || !$description || !$date_reported) {
        $err = "All fields are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO discipline_reports (student_id, reported_by, offense, description, date_reported) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $student_id, $user['id'], $offense, $description, $date_reported);
        if ($stmt->execute()) {
            header("Location: add_discipline.php");
            exit();
        } else {
            $err = "Failed to add report: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Discipline Report</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; transition:0.3s; }
        body { display:flex; min-height:100vh; background:#f4f4f4; color:#333; transition:0.3s; }

        .sidebar { width:250px; background:#2980b9; height:100vh; color:white; position:fixed; padding-top:20px; transition:0.3s; }
        .sidebar h2 { text-align:center; margin-bottom:30px; }
        .sidebar a { display:block; color:white; padding:12px 25px; text-decoration:none; margin:5px 0; border-radius:5px; transition:0.3s; }
        .sidebar a:hover { background:#3498db; }
        .sidebar button { width:90%; margin:10px; padding:10px; border:none; border-radius:5px; background:#27ae60; cursor:pointer; color:white; }

        .content { margin-left:250px; flex:1; padding:30px; background:#f4f4f4; transition:0.3s; }

        .card { background:white; padding:40px; border-radius:15px; max-width:600px; margin:auto; box-shadow:0 10px 25px rgba(0,0,0,0.1); transition:0.3s; }
        .card h1 { text-align:center; margin-bottom:30px; color:#2980b9; }
        .form-group { position:relative; margin-bottom:25px; }
        .form-group input, .form-group select, .form-group textarea {
            width:100%; padding:15px 45px 15px 15px; border:1px solid #ccc; border-radius:10px; font-size:16px;
            background:#f9f9f9; color:#333; transition:0.3s;
        }
        .form-group select { color:#333; }
        .form-group textarea { resize:vertical; min-height:100px; }
        .form-group label { position:absolute; top:50%; left:15px; color:#aaa; font-size:16px; pointer-events:none; transform:translateY(-50%); transition:0.3s; background:white; padding:0 5px; }
        .form-group input:focus + label,
        .form-group input:not(:placeholder-shown) + label,
        .form-group select:focus + label,
        .form-group select:not([value=""]) + label,
        .form-group textarea:focus + label,
        .form-group textarea:not(:placeholder-shown) + label {
            top:-10px; left:10px; font-size:13px; color:#2980b9;
        }
        .form-group .icon { position:absolute; right:15px; top:50%; transform:translateY(-50%); color:#aaa; }

        input[type="submit"] { width:100%; padding:15px; border:none; border-radius:10px; background:#2980b9; color:white; font-size:18px; cursor:pointer; transition:0.3s; }
        input[type="submit"]:hover { background:#3498db; transform:translateY(-2px); box-shadow:0 6px 15px rgba(0,0,0,0.2); }

        .error { color:red; text-align:center; margin-bottom:15px; }

        table { width:100%; border-collapse: collapse; background:white; margin-top:30px; transition:0.3s; }
        th, td { padding:10px; border-bottom:1px solid #ddd; text-align:left; }
        th { background:#2980b9; color:white; }
        .btn { padding:5px 10px; border:none; border-radius:5px; cursor:pointer; text-decoration:none; color:white; font-weight:bold; transition:0.3s; }
        .btn-edit { background:#27ae60; }
        .btn-edit:hover { background:#2ecc71; }
        .btn-delete { background:#c0392b; }
        .btn-delete:hover { background:#e74c3c; }

        /* DARK MODE */
        body.dark { background:#1c1c1c; color:#f0f0f0; }
        body.dark .sidebar { background:#2c2c2c; }
        body.dark .sidebar a { color:#f0f0f0; }
        body.dark .sidebar a:hover { background:#444; }
        body.dark .sidebar button { background:#27ae60; }
        body.dark .content { background:#1c1c1c; }
        body.dark .card { background:#2c2c2c; box-shadow:none; }
        body.dark input, body.dark select, body.dark textarea { background:#3c3c3c; color:#f0f0f0; border:1px solid #555; }
        body.dark select option { background:#3c3c3c; color:#f0f0f0; }
        body.dark .form-group label { color:#ccc; }
        body.dark input:focus + label,
        body.dark select:focus + label,
        body.dark textarea:focus + label { color:#27ae60; }
        body.dark input[type="submit"] { background:#27ae60; }
        body.dark input[type="submit"]:hover { background:#2ecc71; }
        body.dark table { background:#2c2c2c; }
        body.dark th { background:#3b3b3b; color:#f0f0f0; }
        body.dark td { color:#f0f0f0; }
        body.dark .btn-edit { background:#27ae60; }
        body.dark .btn-edit:hover { background:#2ecc71; }
        body.dark .btn-delete { background:#c0392b; }
        body.dark .btn-delete:hover { background:#e74c3c; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Counselor Panel</h2>
    <a href="counselor_dashboard.php">Dashboard</a>
    <a href="students.php">Students</a>
    <a href="list_discipline.php">Discipline Records</a>
    <a href="list_counseling.php">Counseling Sessions</a>
    <a href="add_counseling.php">Add Counseling</a>
    <a href="add_discipline.php">Add Discipline Session</a>
    <a href="logout.php" id="logoutLink">Logout</a>
    <button id="darkModeToggle">Toggle Dark Mode</button>>
</div>

<div class="content">
    <div class="card">
        <h1>Add Discipline Report</h1>
        <?php if($err) echo "<div class='error'>$err</div>"; ?>

        <form method="post">
            <input type="hidden" name="add" value="1">

            <div class="form-group">
                <select name="student_id" required>
                    <option value="" disabled selected></option>
                    <?php
                    $students = $conn->query("SELECT id, name FROM users WHERE role='student' ORDER BY name ASC");
                    while($s = $students->fetch_assoc()){
                        echo "<option value='{$s['id']}'>{$s['name']}</option>";
                    }
                    ?>
                </select>
                <label>Student</label>
                <i class="fas fa-user icon"></i>
            </div>

            <div class="form-group">
                <input type="text" name="offense" required placeholder=" ">
                <label>Offense</label>
                <i class="fas fa-exclamation-triangle icon"></i>
            </div>

            <div class="form-group">
                <textarea name="description" required placeholder=" "></textarea>
                <label>Description</label>
                <i class="fas fa-file-alt icon"></i>
            </div>

            <div class="form-group">
                <input type="date" name="date_reported" required>
                <label>Date Reported</label>
                <i class="fas fa-calendar icon"></i>
            </div>

            <input type="submit" value="Add Report">
        </form>
    </div>

    <!-- Discipline Reports Table -->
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
        <?php
        $reports = $conn->query("SELECT d.*, s.name AS student_name, r.name AS reporter_name
                                 FROM discipline_reports d
                                 LEFT JOIN users s ON d.student_id = s.id
                                 LEFT JOIN users r ON d.reported_by = r.id
                                 ORDER BY d.id DESC");
        while($r = $reports->fetch_assoc()){
            echo "<tr>
                    <td>{$r['id']}</td>
                    <td>{$r['student_name']}</td>
                    <td>{$r['reporter_name']}</td>
                    <td>{$r['offense']}</td>
                    <td>{$r['description']}</td>
                    <td>{$r['date_reported']}</td>
                    <td>{$r['status']}</td>
                    <td>
                        <a href='edit_discipline.php?id={$r['id']}' class='btn btn-edit'>Edit</a>
                        <a href='delete_discipline.php?id={$r['id']}' class='btn btn-delete' onclick=\"return confirm('Are you sure you want to delete this record?')\">Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</div>

<script>
    // Logout confirmation
    document.getElementById('logoutLink').addEventListener('click', function(e){
        e.preventDefault();
        if(confirm("Are you sure you want to logout?")) window.location.href = this.href;
    });

    // Dark mode toggle
    const darkToggle = document.getElementById('darkModeToggle');
    if(localStorage.getItem('theme')==='dark') document.body.classList.add('dark');

    darkToggle.addEventListener('click', ()=>{
        document.body.classList.toggle('dark');
        localStorage.setItem('theme', document.body.classList.contains('dark')?'dark':'light');
    });
</script>

</body>
</html>
