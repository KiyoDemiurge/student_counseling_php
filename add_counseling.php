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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $session_date = $_POST['session_date'] ?? '';
    $notes = trim($_POST['notes'] ?? '');

    if (!$student_id || !$session_date || !$notes) {
        $err = "All fields are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO counseling_records (student_id, counselor_id, session_date, notes) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $student_id, $user['id'], $session_date, $notes);
        if ($stmt->execute()) {
            header("Location: list_counseling.php");
            exit();
        } else {
            $err = "Failed to add counseling session.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Counseling Session</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: Arial; margin:0; background:#f4f4f4; color:#333; display:flex; transition:0.3s; }
        .sidebar {
            width:250px; background:#2980b9; height:100vh; color:white; position:fixed; padding-top:20px; transition:0.3s;
        }
        .sidebar a { display:block; padding:12px 25px; color:white; text-decoration:none; }
        .sidebar a:hover { background:#3498db; }
        .sidebar button { width:90%; margin:10px; padding:10px; border:none; border-radius:5px; background:#27ae60; cursor:pointer; color:white; }

        .content { margin-left:250px; padding:30px; width:100%; transition:0.3s; }

        .card { background:white; padding:50px; border-radius:15px; max-width:600px; margin:auto; box-shadow:0 10px 25px rgba(0,0,0,0.1); transition:0.3s; }
        .card h1 { text-align:center; margin-bottom:30px; color:#2980b9; }
        .form-group { position:relative; margin-bottom:25px; }
        .form-group input, .form-group select, .form-group textarea {
            width: 92%; padding:15px 45px 15px 15px; border:1px solid #ccc; border-radius:10px; font-size:16px; transition:0.3s;
            background:#f9f9f9;
        }
        .form-group textarea { resize:vertical; min-height:100px; }
        .form-group label {
            position:absolute; top:50%; left:15px; color:#aaa; font-size:16px; pointer-events:none;
            transform:translateY(-50%); transition:0.3s; background:white; padding:0 5px;
        }
        .form-group input:focus + label,
        .form-group input:not(:placeholder-shown) + label,
        .form-group select:focus + label,
        .form-group select:not([value=""]) + label,
        .form-group textarea:focus + label,
        .form-group textarea:not(:placeholder-shown) + label { top:-10px; left:10px; font-size:13px; color:#2980b9; }
        .form-group .icon { position:absolute; right:15px; top:50%; transform:translateY(-50%); color:#aaa; }

        input[type="submit"] { width:100%; padding:15px; border:none; border-radius:10px; background:#2980b9; color:white; font-size:18px; cursor:pointer; transition:0.3s; }
        input[type="submit"]:hover { background:#3498db; transform:translateY(-2px); box-shadow:0 6px 15px rgba(0,0,0,0.2); }

        .error { color:red; text-align:center; margin-bottom:15px; }

        /* DARK MODE */
        body.dark { background:#1c1c1c; color:#f0f0f0; }
        body.dark .sidebar { background:#2c2c2c; }
        body.dark .sidebar a { color:#f0f0f0; }
        body.dark .sidebar a:hover { background:#444; }
        body.dark .sidebar button { background:#27ae60; }
        body.dark .content { background:#1c1c1c; }
        body.dark .card { background:#2c2c2c; box-shadow:none; }
        body.dark input, body.dark select, body.dark textarea { background:#3c3c3c; border:1px solid #555; color:#f0f0f0; }
        body.dark .form-group label { color:#ccc; }
        body.dark input:focus + label,
        body.dark select:focus + label,
        body.dark textarea:focus + label { color:#27ae60; }
        body.dark input[type="submit"] { background:#27ae60; }
        body.dark input[type="submit"]:hover { background:#2ecc71; }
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
    <div class="card">
        <h1>Add Counseling Session</h1>
        <?php if($err) echo "<div class='error'>$err</div>"; ?>

        <form method="post">
            <div class="form-group">
                <select name="student_id" required>
                    <option value="" disabled selected></option>
                    <?php
                    $students = $conn->query("SELECT id, name FROM users WHERE role='student' ORDER BY name ASC");
                    while($s = $students->fetch_assoc()){
                        $selected = (isset($_POST['student_id']) && $_POST['student_id']==$s['id']) ? 'selected' : '';
                        echo "<option value='{$s['id']}' $selected>{$s['name']}</option>";
                    }
                    ?>
                </select>
                <label>Student</label>
                <i class="fas fa-user icon"></i>
            </div>

            <div class="form-group">
                <input type="date" name="session_date" value="<?php echo $_POST['session_date'] ?? ''; ?>" required>
                <label>Session Date</label>
                <i class="fas fa-calendar icon"></i>
            </div>

            <div class="form-group">
                <textarea name="notes" required placeholder=" "><?php echo $_POST['notes'] ?? ''; ?></textarea>
                <label>Notes</label>
                <i class="fas fa-file-alt icon"></i>
            </div>

            <input type="submit" value="Add Session">
        </form>
    </div>
</div>

<script>
// DARK MODE TOGGLE
const darkToggle = document.getElementById("darkModeToggle");

// Load saved theme
if(localStorage.getItem("theme") === "dark") {
    document.body.classList.add("dark");
}

// Toggle dark mode on click
darkToggle.addEventListener("click", () => {
    document.body.classList.toggle("dark");
    localStorage.setItem("theme", document.body.classList.contains("dark") ? "dark" : "light");
});

// LOGOUT CONFIRMATION
document.getElementById('logoutLink').addEventListener('click', function(e){
    if(!confirm("Are you sure you want to logout?")) e.preventDefault();
});
</script>

</body>
</html>
