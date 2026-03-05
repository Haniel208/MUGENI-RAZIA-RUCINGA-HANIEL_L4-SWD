<?php
session_start();
include("db.php");

if(isset($_POST['save'])) {
    $packageName = $_POST['packageName'];
    $packageDescription = $_POST['packageDescription'];
    $packagePrice = $_POST['packagePrice'];

    $sql = "INSERT INTO Package 
            (PackageName, PackageDescription, PackagePrice)
            VALUES ('$packageName', '$packageDescription', '$packagePrice')";
    mysqli_query($conn, $sql);
}
?>

<?php include("includes/header.php"); ?>

<h2>Add Package</h2>

<form method="POST" action="">
    <label>Package Name</label>
    <input type="text" name="packageName" required>

    <label>Description</label>
    <textarea name="packageDescription"></textarea>

    <label>Price</label>
    <input type="number" name="packagePrice" required>

    <button type="submit" name="save">Save Package</button>
</form>

<?php include("includes/footer.php"); ?>