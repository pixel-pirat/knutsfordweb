<?php
require_once 'config.php';

$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $studentID = $_POST['studentID'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];
    
    $stmt = $conn->prepare("INSERT INTO students (studentID, name, telephone, email) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $studentID, $name, $telephone, $email);
    
    if ($stmt->execute()) {
        $message = "<p style='color: green;'>Student added successfully!</p>";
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
    <title>Student Form</title>
</head>
<body>
    <h1>Student Form</h1>
    <?php echo $message; ?>
    
    <form method="post">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required><br><br>

        <label for="studentID">Student ID:</label>
        <input type="number" id="studentID" name="studentID" required><br><br>

        <label for="telephone">Telephone:</label>
        <input type="text" id="telephone" name="telephone" required><br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>

        <input type="submit" value="Submit">
    </form>
</body>
</html>
