<?php
session_start();
include("db.php");

if(isset($_POST['save'])) {
    $recordNumber = $_POST['recordNumber'];
    $amountPaid = $_POST['amountPaid'];
    $paymentDate = $_POST['paymentDate'];

    $sql = "INSERT INTO Payment 
            (RecordNumber, AmountPaid, PaymentDate)
            VALUES ('$recordNumber', '$amountPaid', '$paymentDate')";
    mysqli_query($conn, $sql);
}
?>

<?php include("includes/header.php"); ?>

<h2>Make Payment</h2>

<form method="POST" action="">
    <label>Service Record Number</label>
    <input type="number" name="recordNumber" required>

    <label>Amount Paid</label>
    <input type="number" name="amountPaid" required>

    <label>Payment Date</label>
    <input type="date" name="paymentDate" required>

    <button type="submit" name="save">Save Payment</button>
</form>

<?php include("includes/footer.php"); ?>