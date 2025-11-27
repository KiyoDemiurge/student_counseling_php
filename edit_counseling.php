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

// Get record ID
if (!isset($_GET['id'])) {
    header("Location: list_counseling.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch existing record
$stmt = $conn->prepare("SELECT * FROM counseling_records WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    header("Location: list_counseling.php");
    exit();
}
$record = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $session_date = $_POST['session_date'] ?? '';
    $notes = trim($_POST['notes'] ?? '');

    if (!$student_id || !$session_date || !$notes) {
        $err = "All fields are required.";
    } else {
        $stmt = $conn->prepare("UPDATE counseling_records SET student_id = ?, session_date = ?, notes = ? WHERE id = ?");
        $stmt->bind_param("issi", $student_id, $session_date, $notes, $id);
        if ($stmt->execute()) {
            header("Location: list_counseling.php");
            exit();
        } else {
            $err = "Failed to update counseling record.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Counseling Session</title>
    <style>
        /* Light Theme */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; background:#f4f4f4; color:#333; display:flex; }
        .sidebar { width:220px; height:100vh; background:#2980b9; padding-top:20px; position:fixed; color:white; }
        .sidebar h2 { text-align:center; margin-bottom:30px; }
        .sidebar a { display:block; color:white; padding:12px 20px; text-decoration:none; margin:4px 0; border-radius:5px; }
        .sidebar a:hover { background:#3498db; }
        .sidebar button { width:90%; margin:10px; padding:10px; border:none; border-radius:5px; background:#27ae60; color:white; cursor:pointer; }

        .content { margin-left:220px; padding:20px; width:100%; }
        form { background:white; padding:30px; border-radius:15px; max-width:500px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
        label { display:block; margin-bottom:5px; font-weight:600; color:#333; }
        input, select, textarea {
            width:100%;
            padding:12px 15px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:10px;
            font-size:16px;
            transition: all 0.3s ease;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
        }
        input:focus, select:focus, textarea:focus { border-color:#2980b9; box-shadow:0 0 8px rgba(41,128,185,0.3); outline:none; }

        input[type="submit"] {
            background:#2980b9; color:white; font-weight:600; border:none; cursor:pointer; padding:12px 20px; border-radius:10px;
            transition: all 0.3s ease;
        }
        input[type="submit"]:hover { background:#3498db; transform:translateY(-2px); box-shadow:0 4px 10px rgba(0,0,0,0.2); }

        /* Dark Theme */
        body.dark { background:#1c1c1c; color:#f0f0f0; }
        body.dark .sidebar { background:#2c2c2c; }
        body.dark .sidebar a { color:#f0f0f0; }
        body.dark .sidebar a:hover { background:#444; }
        body.dark form { background:#2c2c2c; box-shadow:none; }
        body.dark label { color:#f0f0f0; }
        body.dark input, body.dark select, body.dark textarea { background:#3c3c3c; color:#f0f0f0; border:1px solid #555; box-shadow:none; }
        body.dark input:focus, body.dark select:focus, body.dark textarea:focus { box-shadow:0 0 8px rgba(255,255,255,0.2); border-color:#27ae60; }
        body.dark input[type="submit"] { background:#27ae60; color:white; }
        body.dark input[type="submit"]:hover { background:#2ecc71; }
        body.dark .sidebar button { background:#27ae60; }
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
    <a href="logout.php" id="logoutLink">Logout</a>
    <button id="darkModeToggle">Toggle Dark Mode</button>
</div>

<div class="content">
    <h1>Edit Counseling Session</h1>
    <?php if($err) echo "<p style='color:red;'>$err</p>"; ?>

    <form method="post">
        <label>Student</label>
        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php
            $students = $conn->query("SELECT id, name FROM users WHERE role='student' ORDER BY name ASC");
            while($s = $students->fetch_assoc()){
                $selected = ($record['student_id'] == $s['id']) ? 'selected' : '';
                echo "<option value='{$s['id']}' $selected>{$s['name']}</option>";
            }
            ?>
        </select>

        <label>Session Date</label>
        <input type="date" name="session_date" value="<?php echo $record['session_date']; ?>" required>

        <label>Notes</label>
        <textarea name="notes" required><?php echo htmlspecialchars($record['notes']); ?></textarea>

        <input type="submit" value="Update Session">
    </form>
</div>

<script>
    // Logout confirmation
    const logoutLink = document.getElementById('logoutLink');
    logoutLink.addEventListener('click', function(e){
        e.preventDefault();
        if(confirm("Are you sure you want to logout?")){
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
