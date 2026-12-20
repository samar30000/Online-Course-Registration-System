<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['course_id'])) {
    header("Location: courses.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$course_id = intval($_GET['course_id']);
$message = "";

$check = $conn->prepare("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?");
$check->bind_param("ii", $user_id, $course_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    $message = "<div class='message error'>You are already enrolled in this course.</div>";
} else {
    $stmt = $conn->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $course_id);

    if ($stmt->execute()) {
        $message = "<div class='message success'>Course enrolled successfully.</div>";
    } else {
        $message = "<div class='message error'>Enrollment failed.</div>";
    }
}

$course = $conn->query("SELECT * FROM courses WHERE id = $course_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Enroll Course - MPA Providers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>MPA Providers</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="courses.php">Courses</a>
        <a href="history.php">Enrollment History</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Course Enrollment</h2>
    <?php echo $message; ?>

    <p><strong>Student:</strong> <?php echo $_SESSION['full_name']; ?></p>
    <p><strong>Course:</strong> <?php echo $course['course_name']; ?></p>
    <p><strong>Instructor:</strong> <?php echo $course['instructor']; ?></p>
    <p><strong>Duration:</strong> <?php echo $course['duration']; ?></p>
    <p><strong>Fee:</strong> <?php echo $course['fee']; ?> SAR</p>

    <a href="history.php"><button>View Enrollment History</button></a>
</div>

<footer>
    <p>&copy; 2026 MPA Providers. All rights reserved.</p>
</footer>

</body>
</html>