<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>MPA Providers - Home</title>
    <link rel="stylesheet" href="style.css">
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
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="logout.php">Logout</a>
        <?php endif; ?>
    </nav>
</header>

<div class="container">
    <h2>Welcome to MPA Providers</h2>
    <p>MPA Providers is an online course registration platform that helps students register, log in, browse available courses, enroll in courses, and review their enrollment history.</p>

    <h3>Our Features</h3>
    <ul>
        <li>Student registration and login system</li>
        <li>Course listing with instructor, duration, and fee</li>
        <li>Easy online enrollment</li>
        <li>Enrollment history management</li>
    </ul>
</div>

<footer>
    <p>&copy; 2026 MPA Providers. All rights reserved.</p>
</footer>

</body>
</html>