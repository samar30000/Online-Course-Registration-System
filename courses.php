<?php
include 'db.php';
$result = $conn->query("SELECT * FROM courses");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Courses - MPA Providers</title>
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
    <h2>Course Listing</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Course Name</th>
            <th>Instructor</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Action</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['course_name']; ?></td>
            <td><?php echo $row['instructor']; ?></td>
            <td><?php echo $row['duration']; ?></td>
            <td><?php echo $row['fee']; ?> SAR</td>
            <td>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="enroll.php?course_id=<?php echo $row['id']; ?>">Enroll</a>
                <?php else: ?>
                    <a href="login.php">Login to Enroll</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<footer>
    <p>&copy; 2026 MPA Providers. All rights reserved.</p>
</footer>

</body>
</html>