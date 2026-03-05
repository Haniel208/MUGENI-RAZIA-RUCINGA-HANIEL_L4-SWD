<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
}
include("db.php");

$id = $_GET['id'];

if(isset($_GET['confirm'])) {
    mysqli_query($conn, 
    "DELETE FROM ServicePackage WHERE RecordNumber='$id'");
    header("Location: service.php");
}
?>

<?php include("includes/header.php"); ?>

<h2>Delete Service Record</h2>
<p>Are you sure you want to delete this service record?</p>

<a href="delete.php?id=<?php echo $id; ?>&confirm=1" style="background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Yes, Delete</a>
<a href="service.php" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-left: 10px;">Cancel</a>

<?php include("includes/footer.php"); ?>