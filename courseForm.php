<?php
require_once 'config.php';

$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseID = $_POST['courseID'];
    $courseName = $_POST['courseName'];
    $lecturer = $_POST['lecturer'];
    $level = $_POST['level'];
    $startTime = $_POST['startTime'];
    $endTime = $_POST['endTime'];
    
    $stmt = $conn->prepare("INSERT INTO courses (courseID, courseName, lecturer, level, startTime, endTime) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $courseID, $courseName, $lecturer, $level, $startTime, $endTime);
    
    if ($stmt->execute()) {
        $message = "<p style='color: green;'>Course added successfully!</p>";
    } else {
        $message = "<p style='color: red;'>Error: " . $stmt->error . "</p>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">    
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Form</title>
</head>
<body>
    <h1>Course Form</h1>
    <?php echo $message; ?>
    
    <form method="post">
        <label for="courseID">Course ID:</label>
        <input type="text" id="courseID" name="courseID" required><br><br>

        <label for="courseName">Name:</label>
        <input type="text" id="courseName" name="courseName" required><br><br>

        <label for="lecturer">Lecturer:</label>
        <input type="text" id="lecturer" name="lecturer" required><br><br>
        
        <label for="level">Level:</label>
        <select id="level" name="level" required>
            <option value="100">100</option>
            <option value="200">200</option>
            <option value="300">300</option>
            <option value="400">400</option>
        </select><br><br>
        
        <label for="startTime">Start Time:</label>
        <input type="time" id="startTime" name="startTime" required><br><br>
        
        <label for="endTime">End Time:</label>
        <input type="time" id="endTime" name="endTime" required><br><br>

        <input type="submit" value="Submit">
    </form>
</body>
</html>
