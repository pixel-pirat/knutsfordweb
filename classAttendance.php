<?php
require_once 'config.php';

$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseID = $_POST['courseID'];
    $studentID = $_POST['studentID'];
    $timeIn = $_POST['timeIn'];
    $timeOut = $_POST['timeOut'];
    $date = $_POST['date'];
    
    $stmt = $conn->prepare("INSERT INTO attendance (courseID, studentID, date, timeIn, timeOut) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisss", $courseID, $studentID, $date, $timeIn, $timeOut);
    
    if ($stmt->execute()) {
        $message = "<p style='color: green;'>Attendance recorded successfully!</p>";
    } else {
        $message = "<p style='color: red;'>Error: " . $stmt->error . "</p>";
    }
    $stmt->close();
}

// Fetch courses for dropdown
$courses = $conn->query("SELECT courseID, courseName FROM courses ORDER BY courseName");

// Fetch students for dropdown
$students = $conn->query("SELECT studentID, name FROM students ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Attendance</title>
</head>
<body>
    <h1>Class Attendance</h1>
    <?php echo $message; ?>

    <form method="post">
        <label for="courseID">Course ID:</label>
        <select id="courseID" name="courseID" required>
            <option value="">Select a course</option>
            <?php while($course = $courses->fetch_assoc()): ?>
                <option value="<?php echo htmlspecialchars($course['courseID']); ?>">
                    <?php echo htmlspecialchars($course['courseID'] . ' - ' . $course['courseName']); ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>
        
        <label for="studentID">Student ID:</label>
        <select id="studentID" name="studentID" required>
            <option value="">Select a student</option>
            <?php while($student = $students->fetch_assoc()): ?>
                <option value="<?php echo htmlspecialchars($student['studentID']); ?>">
                    <?php echo htmlspecialchars($student['studentID'] . ' - ' . $student['name']); ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>

        <label for="timeIn">Time In:</label>
        <input type="time" id="timeIn" name="timeIn" required><br><br>

        <label for="timeOut">Time Out:</label>
        <input type="time" id="timeOut" name="timeOut" required><br><br>

        <label for="date">Date:</label>
        <input type="date" id="date" name="date" required><br><br>
        
        <input type="submit" value="Submit">
    </form>
</body>
</html>
