<?php
session_start();
include("db.php");

$message = "";
$error = "";

if(isset($_POST['save'])) {
    $plate = mysqli_real_escape_string($conn, $_POST['plateNumber']);
    $package = mysqli_real_escape_string($conn, $_POST['packageNumber']);
    $date = $_POST['serviceDate'];

    // Validate that plate exists in Car table
    $plateCheck = mysqli_query($conn, "SELECT PlateNumber FROM Car WHERE PlateNumber = '$plate'");
    if(mysqli_num_rows($plateCheck) == 0) {
        $error = "Error: Plate Number '$plate' does not exist in the system.";
    }

    // Validate that package exists in Package table
    $packageCheck = mysqli_query($conn, "SELECT PackageNumber FROM Package WHERE PackageNumber = '$package'");
    if(mysqli_num_rows($packageCheck) == 0) {
        $error = "Error: Package Number '$package' does not exist in the system.";
    }

    if(empty($error)) {
        $sql = "INSERT INTO ServicePackage 
                (ServiceDate, PlateNumber, PackageNumber)
                VALUES ('$date', '$plate', '$package')";
        
        if(mysqli_query($conn, $sql)) {
            $message = "Service record saved successfully!";
        } else {
            $error = "Error saving record: " . mysqli_error($conn);
        }
    }
}
?>

<?php include("includes/header.php"); ?>

<h2>Service Record</h2>

<?php if(!empty($message)) { echo "<p style='color: green;'>$message</p>"; } ?>
<?php if(!empty($error)) { echo "<p style='color: red;'>$error</p>"; } ?>

<form method="POST">
    <input type="text" name="plateNumber" placeholder="Plate Number" required>
    <input type="number" name="packageNumber" placeholder="Package Number" required>
    <input type="date" name="serviceDate" required>
    <button type="submit" name="save">Save</button>
</form>
<h3>All Service Records</h3>

<table class="dashboard-table">
<tr>
    <th>ID</th>
    <th>Plate</th>
    <th>Package</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM ServicePackage");

while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['RecordNumber']; ?></td>
    <td><?php echo $row['PlateNumber']; ?></td>
    <td><?php echo $row['PackageNumber']; ?></td>
    <td><?php echo $row['ServiceDate']; ?></td>
    <td>
        <a href="edit.php?id=<?php echo $row['RecordNumber']; ?>">Edit</a>
        <a href="delete.php?id=<?php echo $row['RecordNumber']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>
</table>

<?php include("includes/footer.php"); ?>