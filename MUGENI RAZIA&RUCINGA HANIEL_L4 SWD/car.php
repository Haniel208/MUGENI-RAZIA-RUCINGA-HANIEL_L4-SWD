<?php
session_start();
include("db.php");

if(isset($_POST['save'])) {
    $plateNumber = $_POST['plateNumber'];
    $carType = $_POST['carType'];
    $carSize = $_POST['carSize'];
    $driverName = $_POST['driverName'];
    $phoneNumber = $_POST['phoneNumber'];

    $sql = "INSERT INTO Car 
            (PlateNumber, CarType, CarSize, DriverName, PhoneNumber)
            VALUES ('$plateNumber', '$carType', '$carSize', '$driverName', '$phoneNumber')";
    mysqli_query($conn, $sql);
}
?>

<?php include("includes/header.php"); ?>

<h2>Register Car</h2>

<form method="POST" action="">
    <label>Plate Number</label>
    <input type="text" name="plateNumber" required>

    <label>Car Type</label>
    <input type="text" name="carType" required>

    <label>Car Size</label>
    <input type="text" name="carSize" required>

    <label>Driver Name</label>
    <input type="text" name="driverName" required>

    <label>Phone Number</label>
    <input type="text" name="phoneNumber" required>

    <button type="submit" name="save">Save Car</button>
</form>

<?php include("includes/footer.php"); ?>