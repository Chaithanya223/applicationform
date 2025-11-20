<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $course = $_POST['course'];
    $usn = $_POST['usn'];
    $branch = $_POST['branch'];
    $semester = $_POST['semester'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Application Submitted</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form-container">
    <h1>✅ Application Submitted Successfully</h1>
    <p><strong>Name:</strong> <?= $firstname . " " . $lastname ?></p>
    <p><strong>Email:</strong> <?= $email ?></p>
    <p><strong>Phone:</strong> <?= $phone ?></p>
    <p><strong>Date of Birth:</strong> <?= $dob ?></p>
    <p><strong>Gender:</strong> <?= $gender ?></p>
    <p><strong>Address:</strong> <?= nl2br($address) ?></p>
    <p><strong>Course:</strong> <?= $course ?></p>
    <p><strong>USN:</strong> <?= $usn ?></p>
    <p><strong>Branch:</strong> <?= $branch ?></p>
    <p><strong>Semester:</strong> <?= $semester ?></p>
    <a href="index.html"><button>Back to Form</button></a>
  </div>
</body>
</html>
