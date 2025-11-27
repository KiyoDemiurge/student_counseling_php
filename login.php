<?php
session_start();
include "db.php";

$err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $pass  = $_POST["password"];

    if (!$email || !$pass) {
        $err = "All fields are required.";
    } else {
        $q = $conn->query("SELECT * FROM users WHERE email='$email'");
        if ($q->num_rows > 0) {
            $user = $q->fetch_assoc();
            if (password_verify($pass, $user["password"])) {
                $_SESSION["user"] = $user;

                if ($user["role"] == "admin") {
                    header("Location: admin_dashboard.php");
                } elseif ($user["role"] == "counselor") {
                    header("Location: counselor_dashboard.php");
                } else {
                    header("Location: student_dashboard.php");
                }
                exit();
            } else {
                $err = "Incorrect password.";
            }
        } else {
            $err = "Email not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background: white;
            padding: 30px;
            width: 350px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
            text-align: center;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #aaa;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #34495e;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
        h2 {
            margin-bottom: 15px;
        }
        .register-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            gap: 10px;
        }
        .register-buttons a {
            flex: 1;
            text-decoration: none;
            background: #27ae60;
            color: white;
            padding: 10px;
            border-radius: 6px;
            display: inline-block;
            text-align: center;
        }
        .register-buttons a:hover {
            background: #2ecc71;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>System Login</h2>

        <?php if ($err) echo "<p class='error'>$err</p>"; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button>Login</button>
        </form>

        <div class="register-buttons">
            <a href="register_student.php">Register Student</a>
            <a href="register_counselor.php">Register Counselor</a>
        </div>
    </div>

</body>
</html>
