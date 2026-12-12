<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
        
    <title>Doctor</title>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
</style>
</head>
<body>
<?php


session_start();

// Redirect if user not logged in or not an admin
if (!isset($_SESSION["user"]) || $_SESSION["user"] === "" || $_SESSION["usertype"] !== 'a') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include("../connection.php");

    // Get and trim form data
    $name = trim($_POST['name']);
    $nic = trim($_POST['nic']);
    $spec = trim($_POST['spec']);
    $email = trim($_POST['email']);
    $tele = trim($_POST['Tele']);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if (!$name || !$nic || !$spec || !$email || !$tele || !$password || !$cpassword) {
        header("Location: doctors.php?action=add&error=5"); // Missing fields
        exit();
    }

    // Check if passwords match
    if ($password !== $cpassword) {
        header("Location: doctors.php?action=add&error=2"); // Passwords don't match
        exit();
    }

    // Check if email already exists
    $stmt = $database->prepare("SELECT * FROM webuser WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        header("Location: doctors.php?action=add&error=1"); // Email exists
        exit();
    }
 // Debugging line
    // Insert doctor details
    $stmt1 = $database->prepare("INSERT INTO doctor (docemail, docname, docpassword, docnic, doctel, specialties) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt1->bind_param("ssssss", $email, $name, $password, $nic, $tele, $spec);

    // Insert web user record
    $stmt2 = $database->prepare("INSERT INTO webuser (email, usertype) VALUES (?, 'd')");
    $stmt2->bind_param("s", $email);

    // Execute both inserts
    if ($stmt1->execute() && $stmt2->execute()) {
        header("Location: doctors.php?action=add&error=4"); // Success
    } else {
        header("Location: doctors.php?action=add&error=6"); // DB error
    }

    // Close connections
    $stmt->close();
    $stmt1->close();
    $stmt2->close();
    $database->close();
} else {
    header("Location: doctors.php?action=add&error=3"); // Invalid request
    exit();
}
?>

    
   

</body>
</html>