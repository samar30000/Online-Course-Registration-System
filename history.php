<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM enrollments WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $delete_id, $user_id);
    $stmt->execute();
    header("Location: history.php");
    exit();
}

if (isset($_POST['update_status'])) {
    $enroll_id = intval($_POST['enroll_id']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE enrollments SET status = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sii", $status, $enroll_id, $user_id);
    $stmt->execute();
    header("Location: history.php");
    exit();
}

$query = "SELECT enrollments.id, courses.course_name, courses.instructor, enrollments.enrolled_at, enrollments.status
          FROM enrollments
          JOIN courses ON enrollments.course_id = courses.id
          WHERE enrollments.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Enrollment History - MPA Providers</title>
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
    <h2>Enrollment History</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Course</th>
            <th>Instructor</th>
            <th>Enrollment Date</th>
            <th>Status</th>
            <th>Update</th>
            <th>Delete</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['course_name']; ?></td>
            <td><?php echo $row['instructor']; ?></td>
            <td><?php echo $row['enrolled_at']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="enroll_id" value="<?php echo $row['id']; ?>">
                    <select name="status">
                        <option value="Enrolled">Enrolled</option>
                        <option value="Completed">Completed</option>
                        <option value="Dropped">Dropped</option>
                    </select>
                    <button type="submit" name="update_status">Update</button>
                </form>
            </td>
            <td>
                <a href="history.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this enrollment?')">Delete</a>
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