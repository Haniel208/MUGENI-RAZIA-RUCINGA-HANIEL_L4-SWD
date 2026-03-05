<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
}
include("db.php");

$id = $_GET['id'];

if(isset($_POST['update'])) {
    $date = $_POST['serviceDate'];
    mysqli_query($conn, 
    "UPDATE ServicePackage 
     SET ServiceDate='$date' 
     WHERE RecordNumber='$id'");
    header("Location: service.php");
}
?>

<?php include("includes/header.php"); ?>

<h2>Edit Service Record</h2>

<form method="POST">
    <label>Service Date</label>
    <input type="date" name="serviceDate" required>
    <button type="submit" name="update">Update</button>
</form>

<?php include("includes/footer.php"); ?>