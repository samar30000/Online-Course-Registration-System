<?php
include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "<div class='message error'>Email already exists.</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $full_name, $email, $password);

        if ($stmt->execute()) {
            $message = "<div class='message success'>Registration successful. You can now login.</div>";
        } else {
            $message = "<div class='message error'>Something went wrong.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - MPA Providers</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

<header>
    <h1>MPA Providers</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
        <a href="courses.php">Courses</a>
        <a href="history.php">Enrollment History</a>
    </nav>
</header>

<div class="container">
    <h2>User Registration</h2>
    <?php echo $message; ?>
    <form name="registerForm" method="POST" onsubmit="return validateRegisterForm();">
        <label>Full Name</label>
        <input type="text" name="full_name">

        <label>Email</label>
        <input type="text" name="email">

        <label>Password</label>
        <input type="password" name="password">

        <button type="submit">Register</button>
    </form>
</div>

<footer>
    <p>&copy; 2026 MPA Providers. All rights reserved.</p>
</footer>

</body>
</html>