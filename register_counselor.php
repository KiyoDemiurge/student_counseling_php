<?php
include "db.php";

$err = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name       = trim($_POST["name"]);
    $email      = trim($_POST["email"]);
    $password   = $_POST["password"];
    $repassword = $_POST["repassword"];

    // Basic validation
    if (!$name || !$email || !$password || !$repassword) {
        $err = "All fields are required.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $err = "Name can only contain letters and spaces.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = "Invalid email format.";
    } elseif (strlen($password) < 6) {
        $err = "Password must be at least 6 characters long.";
    } elseif ($password !== $repassword) {
        $err = "Passwords do not match.";
    } else {
        // Check if email exists
        $check = $conn->query("SELECT * FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            $err = "Email already exists.";
        } else {
            // Hash password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Insert counselor
            $conn->query("INSERT INTO users(name, email, password, role)
                          VALUES('$name', '$email', '$hashed', 'counselor')");

            $success = "Counselor account successfully created!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Counselor Registration</title>
    <style>
        body { font-family: Arial; background: #e8e8e8; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .box { background: white; width: 400px; padding: 30px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.2); }
        input { width: 100%; padding: 12px; margin: 8px 0; border-radius: 6px; border: 1px solid #aaa; }
        button { width: 100%; padding: 12px; background: #8e44ad; color: white; border: none; border-radius: 6px; cursor: pointer; margin-top: 10px; }
        button:hover { background: #9b59b6; }
        h2 { text-align: center; margin-bottom: 15px; }
        .error { color: red; margin-bottom: 10px; }
        .success { color: green; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Counselor Registration</h2>

    <?php
        if ($err) echo "<p class='error'>$err</p>";
        if ($success) echo "<p class='success'>$success</p>";
    ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required value="<?= isset($name) ? htmlspecialchars($name) : '' ?>">
        <input type="email" name="email" placeholder="Email Address" required value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="repassword" placeholder="Re-enter Password" required>
        <button>Register as Counselor</button>
    </form>

    <p style="margin-top: 10px; text-align:center;">
        Already registered? <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>
