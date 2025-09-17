<?php
// Set up a default message variable to prevent errors.
$message = '';
$uploadOk = true;

// This condition checks if the form was submitted using the POST method.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ---- The form has been submitted, now process the data ----

    // Database connection details
    $conn = new mysqli("localhost", "root", "", "pacepro");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Collect and initialize variables from the form
    // The ?? '' syntax provides an empty string as a default if the variable isn't set.
    $fullName = $_POST['full_name'] ?? '';
    $matricNo = $_POST['matric_no'] ?? '';
    $department = $_POST['department'] ?? '';
    $faculty = $_POST['faculty'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $product = $_POST['product'] ?? '';
    $upfrontPercentage = $_POST['upfront_percentage'] ?? '';

    // Create directories if they don't exist
    $studentIdDir = "uploads/student_ids/";
    $passportDir = "uploads/passports/";

    if (!is_dir($studentIdDir)) mkdir($studentIdDir, 0777, true);
    if (!is_dir($passportDir)) mkdir($passportDir, 0777, true);

    // Handle file uploads
    $studentIdFile = $_FILES['student_id'] ?? null;
    $passportFile = $_FILES['passport'] ?? null;

    $studentIdPath = '';
    $passportPath = '';

    // Move student ID file
    if ($studentIdFile && $studentIdFile['error'] == UPLOAD_ERR_OK) {
        $studentIdPath = $studentIdDir . basename($studentIdFile['name']);
        if (!move_uploaded_file($studentIdFile['tmp_name'], $studentIdPath)) {
            $uploadOk = false;
            $message .= "<p>❌ Error uploading Student ID.</p>";
        }
    } else {
        $uploadOk = false;
        $message .= "<p>❌ Student ID file not uploaded or an error occurred.</p>";
    }

    // Move passport file
    if ($passportFile && $passportFile['error'] == UPLOAD_ERR_OK) {
        $passportPath = $passportDir . basename($passportFile['name']);
        if (!move_uploaded_file($passportFile['tmp_name'], $passportPath)) {
            $uploadOk = false;
            $message .= "<p>❌ Error uploading Passport.</p>";
        }
    } else {
        $uploadOk = false;
        $message .= "<p>❌ Passport file not uploaded or an error occurred.</p>";
    }
    
    // If files uploaded successfully, insert data into the database
    if ($uploadOk) {
        $stmt = $conn->prepare("INSERT INTO applications (full_name, matric_no, department, faculty, phone, product, upfront_percentage, student_id, passport) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssiss", $fullName, $matricNo, $department, $faculty, $phone, $product, $upfrontPercentage, $studentIdPath, $passportPath);

        if ($stmt->execute()) {
            $message = "<h2>Application Submitted Successfully ✅</h2>";
            $message .= "<p>✅ Application saved successfully, Check your whatsApp.</p>";
        } else {
            $message = "<h2>⚠ Application failed.</h2>";
            $message .= "<p>❌ Error saving application: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        $message = "<h2>⚠ Application failed.</h2>" . $message;
    }

    $conn->close();
} else {
    // ---- This is the default message for when the page is loaded directly ----
    $message = "<h2>Welcome to the application page.</h2><p>Please use the form to submit your application.</p>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Status</title>
</head>
<body>
    <?php echo $message; ?>
</body>
</html>