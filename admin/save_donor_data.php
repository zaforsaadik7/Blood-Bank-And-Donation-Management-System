<?php
include 'session.php';
include 'conn.php';

if(isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['fullname']);
    $number = mysqli_real_escape_string($conn, $_POST['mobileno']);
    $email = mysqli_real_escape_string($conn, $_POST['emailid']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $blood = mysqli_real_escape_string($conn, $_POST['blood']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $sql = "INSERT INTO donor_details (donor_name, donor_number, donor_mail, donor_age, donor_gender, donor_blood, donor_address) 
            VALUES ('$name', '$number', '$email', '$age', '$gender', '$blood', '$address')";
            
    if(mysqli_query($conn, $sql)) {
        $_SESSION['success_message'] = "Donor Added Successfully";
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Error adding donor: " . mysqli_error($conn);
        header("Location: add_donor.php");
        exit();
    }
    
    mysqli_close($conn);
} else {
    header("Location: add_donor.php");
    exit();
}
?>
