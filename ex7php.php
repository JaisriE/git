<!DOCTYPE html>
<html>
<body>
<center>

<?php
// Database name : student
$conn = mysqli_connect("localhost", "root", "", "studentdetails");

if ($conn == false) {
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

$first_name = $_REQUEST['first_name'];
$last_name  = $_REQUEST['last_name'];
$gender     = $_REQUEST['gender'];
$mobile_no  = $_REQUEST['mobile_no'];
$email      = $_REQUEST['email'];

$sql = "INSERT INTO details (first_name, last_name, gender, mobile_no, email)
        VALUES ('$first_name', '$last_name', '$gender', '$mobile_no', '$email')";

if (mysqli_query($conn, $sql)) {
    echo "<h3>Data stored in database successfully.</h3>";
    echo nl2br("\n$first_name $last_name\n$gender\n$mobile_no\n$email");
} else {
    echo "ERROR: Sorry $sql. " . mysqli_error($conn);
}

mysqli_close($conn);
?>

</center>
</body>
</html>
