<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
}
include("db.php");
?>

<?php include("includes/header.php"); ?>

<h2>Dashboard & Reports</h2>

<div style="display: flex; gap: 20px; margin-bottom: 30px;">
    <div style="flex: 1; background: #e8f4f8; padding: 20px; border-radius: 8px; text-align: center;">
        <h3>Today's Payments</h3>
        <?php
        $countQuery = mysqli_query($conn, "SELECT COUNT(*) as count FROM Payment WHERE PaymentDate = CURDATE()");
        $todayCount = 0;
        if($countQuery) {
            $countResult = mysqli_fetch_assoc($countQuery);
            $todayCount = $countResult['count'] ?? 0;
        }
        ?>
        <div style="font-size: 2em; color: #004080;"><?php echo $todayCount; ?></div>
    </div>

    <div style="flex: 1; background: #e8f8e8; padding: 20px; border-radius: 8px; text-align: center;">
        <h3>Today's Revenue</h3>
        <?php
        $revenueQuery = mysqli_query($conn, "SELECT SUM(AmountPaid) as total FROM Payment WHERE PaymentDate = CURDATE()");
        $todayRevenue = 0;
        if($revenueQuery) {
            $revenueResult = mysqli_fetch_assoc($revenueQuery);
            $todayRevenue = $revenueResult['total'] ?? 0;
        }
        ?>
        <div style="font-size: 2em; color: #008000;">$<?php echo number_format($todayRevenue, 2); ?></div>
    </div>

    <div style="flex: 1; background: #fff2e8; padding: 20px; border-radius: 8px; text-align: center;">
        <h3>Total Services</h3>
        <?php
        $servicesQuery = mysqli_query($conn, "SELECT COUNT(*) as count FROM ServicePackage");
        $totalServices = 0;
        if($servicesQuery) {
            $servicesResult = mysqli_fetch_assoc($servicesQuery);
            $totalServices = $servicesResult['count'] ?? 0;
        }
        ?>
        <div style="font-size: 2em; color: #ff6600;"><?php echo $totalServices; ?></div>
    </div>
</div>

<h3>Today's Payment Details</h3>

<?php
$sql = "
SELECT c.PlateNumber,
       COALESCE(p.PackageName, 'N/A') as PackageName,
       COALESCE(p.PackageDescription, 'N/A') as PackageDescription,
       pay.AmountPaid,
       pay.PaymentDate
FROM Payment pay
JOIN ServicePackage sp ON pay.RecordNumber = sp.RecordNumber
JOIN Car c ON sp.PlateNumber = c.PlateNumber
LEFT JOIN Package p ON sp.PackageNumber = p.PackageNumber
WHERE pay.PaymentDate = CURDATE()
ORDER BY pay.PaymentDate DESC
";

$result = mysqli_query($conn, $sql);

if($result && mysqli_num_rows($result) > 0) {
?>
<table class="dashboard-table">
<tr>
    <th>Plate Number</th>
    <th>Package Name</th>
    <th>Description</th>
    <th>Amount Paid</th>
    <th>Payment Date</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['PlateNumber']; ?></td>
    <td><?php echo $row['PackageName']; ?></td>
    <td><?php echo $row['PackageDescription']; ?></td>
    <td>$<?php echo number_format($row['AmountPaid'], 2); ?></td>
    <td><?php echo $row['PaymentDate']; ?></td>
</tr>
<?php } ?>
</table>
<?php
} else {
    echo "<p>No payments found for today.</p>";
}
?>

<?php include("includes/footer.php"); ?>