<?php
require_once 'config.php';

echo "Hello wrold!!";
// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    echo "Helloooo!!!";
    // Sanitize and get form data
    $name = mysqli_real_escape_string($conn, $_POST['fullname']);
    $number = mysqli_real_escape_string($conn, $_POST['mobileno']);
    $email = mysqli_real_escape_string($conn, $_POST['emailid']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $blood = mysqli_real_escape_string($conn, $_POST['blood']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    // Insert data into database
    $sql = "INSERT INTO donor_details (donor_name, donor_number, donor_mail, donor_age, donor_gender, donor_blood, donor_address) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
            
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssss", $name, $number, $email, $age, $gender, $blood, $address);
    
    if (mysqli_stmt_execute($stmt)) {
        // Show success message using JavaScript and redirect
        echo "<script>
            alert('Data added Successfully.');
            window.location.href = 'home.php';
        </script>";
        exit();
    } else {
        // Show error message using JavaScript and redirect back to form
        echo "<script>
            alert('Error adding data. Please try again.');
            window.location.href = 'donate_blood.php';
        </script>";
        exit();
    }
    
    mysqli_stmt_close($stmt);
} else {
    // If someone tries to access this file directly
    header("Location: donate_blood.php");
    exit();
}

mysqli_close($conn);
?>
