<?php
include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            header("Location: courses.php");
            exit();
        } else {
            $message = "<div class='message error'>Invalid password.</div>";
        }
    } else {
        $message = "<div class='message error'>User not found.</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - MPA Providers</title>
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
    <h2>User Login</h2>
    <?php echo $message; ?>
    <form name="loginForm" method="POST" onsubmit="return validateLoginForm();">
        <label>Email</label>
        <input type="text" name="email">

        <label>Password</label>
        <input type="password" name="password">

        <button type="submit">Login</button>
    </form>
</div>

<footer>
    <p>&copy; 2026 MPA Providers. All rights reserved.</p>
</footer>

</body>
</html>