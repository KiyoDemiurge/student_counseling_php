<?php
session_start();
include "db.php";

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$id = intval($_GET['id']);

// Fetch existing discipline record
$q = $conn->query("SELECT * FROM discipline_reports WHERE id=$id");
if ($q->num_rows == 0) {
    die("Record not found.");
}
$record = $q->fetch_assoc();

// Fetch students list
$students = $conn->query("SELECT id, fullname FROM users WHERE role='student'");

// Handle Update Form
$err = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id   = $_POST["student_id"];
    $offense      = $_POST["offense"];
    $description  = $_POST["description"];
    $date_reported = $_POST["date_reported"];
    $status       = $_POST["status"];

    if (!$student_id || !$offense || !$description || !$date_reported || !$status) {
        $err = "All fields are required.";
    } else {
        $stmt = $conn->prepare("UPDATE discipline_reports SET student_id=?, offense=?, description=?, date_reported=?, status=? WHERE id=?");
        $stmt->bind_param("issssi", $student_id, $offense, $description, $date_reported, $status, $id);

        if ($stmt->execute()) {
            $success = "Discipline report updated!";
            header("refresh:1; url=list_discipline.php");
        } else {
            $err = "Update failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Discipline Report</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: var(--bg);
        color: var(--text);
        margin: 0;
        padding: 0;
        transition: 0.3s;
        --bg: #f4f4f4;
        --text: #222;
        --card: #fff;
        --input: #fff;
    }
    body.dark {
        --bg: #1e1e1e;
        --text: #eee;
        --card: #2c2c2c;
        --input: #3a3a3a;
    }
    .container {
        max-width: 700px;
        margin: 40px auto;
        background: var(--card);
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
    }
    label {
        font-weight: bold;
        margin-top: 12px;
        display: block;
    }
    input, select, textarea {
        width: 100%;
        padding: 12px;
        margin-top: 5px;
        border-radius: 8px;
        border: 1px solid #bbb;
        background: var(--input);
        color: var(--text);
    }
    textarea {
        height: 120px;
        resize: none;
    }
    button {
        width: 100%;
        padding: 15px;
        margin-top: 20px;
        border: none;
        border-radius: 8px;
        background: #0077ff;
        color: white;
        font-size: 17px;
        cursor: pointer;
        transition: 0.2s;
    }
    button:hover {
        background: #005ad6;
    }

    .msg {
        text-align: center;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 6px;
    }
    .error { background: #ffb3b3; color: #700; }
    .success { background: #b3ffb3; color: #060; }

    .topbar {
        display: flex;
        justify-content: space-between;
        padding: 15px;
    }
    .toggle-btn {
        padding: 8px 14px;
        border-radius: 6px;
        background: #444;
        color: white;
        cursor: pointer;
        font-size: 14px;
    }
</style>
</head>

<body>

<div class="topbar">
    <div></div>
    <button class="toggle-btn" onclick="toggleDark()">🌙 Dark Mode</button>
</div>

<div class="container">
    <h2>Edit Discipline Report</h2>

    <?php if ($err): ?>
        <div class="msg error"><?= $err ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="msg success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Student</label>
        <select name="student_id" required>
            <option value="">Select student</option>
            <?php while ($s = $students->fetch_assoc()): ?>
                <option value="<?= $s['id'] ?>" <?= $record['student_id'] == $s['id'] ? "selected" : "" ?>>
                    <?= $s['fullname'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Offense</label>
        <input type="text" name="offense" required value="<?= $record['offense'] ?>">

        <label>Description</label>
        <textarea name="description" required><?= $record['description'] ?></textarea>

        <label>Date Reported</label>
        <input type="date" name="date_reported" required value="<?= $record['date_reported'] ?>">

        <label>Status</label>
        <select name="status" required>
            <option value="Pending" <?= $record['status']=="Pending"?"selected":"" ?>>Pending</option>
            <option value="Resolved" <?= $record['status']=="Resolved"?"selected":"" ?>>Resolved</option>
        </select>

        <button type="submit">Update Discipline Report</button>
    </form>
</div>

<script>
function toggleDark() {
    document.body.classList.toggle("dark");
    localStorage.setItem("darkmode", document.body.classList.contains("dark"));
}

if (localStorage.getItem("darkmode") === "true") {
    document.body.classList.add("dark");
}
</script>

</body>
</html>
