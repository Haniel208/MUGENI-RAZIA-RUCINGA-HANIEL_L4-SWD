<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
}
include("db.php");
?>

<?php include("includes/header.php"); ?>

<h2>System Dashboard</h2>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <!-- Summary Cards -->
    <div style="background: #e8f4f8; padding: 20px; border-radius: 8px; text-align: center;">
        <h3>Total Cars</h3>
        <?php
        $carsQuery = mysqli_query($conn, "SELECT COUNT(*) as count FROM Car");
        $totalCars = 0;
        if($carsQuery) {
            $carsResult = mysqli_fetch_assoc($carsQuery);
            $totalCars = $carsResult['count'] ?? 0;
        }
        ?>
        <div style="font-size: 2em; color: #004080;"><?php echo $totalCars; ?></div>
    </div>

    <div style="background: #e8f8e8; padding: 20px; border-radius: 8px; text-align: center;">
        <h3>Total Packages</h3>
        <?php
        $packagesQuery = mysqli_query($conn, "SELECT COUNT(*) as count FROM Package");
        $totalPackages = 0;
        if($packagesQuery) {
            $packagesResult = mysqli_fetch_assoc($packagesQuery);
            $totalPackages = $packagesResult['count'] ?? 0;
        }
        ?>
        <div style="font-size: 2em; color: #008000;"><?php echo $totalPackages; ?></div>
    </div>

    <div style="background: #fff2e8; padding: 20px; border-radius: 8px; text-align: center;">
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

    <div style="background: #f8e8f8; padding: 20px; border-radius: 8px; text-align: center;">
        <h3>Total Payments</h3>
        <?php
        $paymentsQuery = mysqli_query($conn, "SELECT COUNT(*) as count FROM Payment");
        $totalPayments = 0;
        if($paymentsQuery) {
            $paymentsResult = mysqli_fetch_assoc($paymentsQuery);
            $totalPayments = $paymentsResult['count'] ?? 0;
        }
        ?>
        <div style="font-size: 2em; color: #800080;"><?php echo $totalPayments; ?></div>
    </div>

    <div style="background: #e8f8f8; padding: 20px; border-radius: 8px; text-align: center;">
        <h3>Total Revenue</h3>
        <?php
        $revenueQuery = mysqli_query($conn, "SELECT SUM(AmountPaid) as total FROM Payment");
        $totalRevenue = 0;
        if($revenueQuery) {
            $revenueResult = mysqli_fetch_assoc($revenueQuery);
            $totalRevenue = $revenueResult['total'] ?? 0;
        }
        ?>
        <div style="font-size: 2em; color: #008080;">$<?php echo number_format($totalRevenue, 2); ?></div>
    </div>

    <div style="background: #f8f8e8; padding: 20px; border-radius: 8px; text-align: center;">
        <h3>Today's Revenue</h3>
        <?php
        $todayRevenueQuery = mysqli_query($conn, "SELECT SUM(AmountPaid) as total FROM Payment WHERE PaymentDate = CURDATE()");
        $todayRevenue = 0;
        if($todayRevenueQuery) {
            $todayRevenueResult = mysqli_fetch_assoc($todayRevenueQuery);
            $todayRevenue = $todayRevenueResult['total'] ?? 0;
        }
        ?>
        <div style="font-size: 2em; color: #808000;">$<?php echo number_format($todayRevenue, 2); ?></div>
    </div>
</div>

<!-- Data Tables Section -->
<h3>All Cars</h3>
<?php
$carsResult = mysqli_query($conn, "SELECT * FROM Car ORDER BY PlateNumber");
if($carsResult && mysqli_num_rows($carsResult) > 0) {
?>
<table class="dashboard-table">
<tr>
    <th>Plate Number</th>
    <th>Car Type</th>
    <th>Car Size</th>
    <th>Driver Name</th>
    <th>Phone Number</th>
</tr>
<?php while($car = mysqli_fetch_assoc($carsResult)) { ?>
<tr>
    <td><?php echo $car['PlateNumber']; ?></td>
    <td><?php echo $car['CarType']; ?></td>
    <td><?php echo $car['CarSize']; ?></td>
    <td><?php echo $car['DriverName']; ?></td>
    <td><?php echo $car['PhoneNumber']; ?></td>
</tr>
<?php } ?>
</table>
<?php } else { echo "<p>No cars registered yet.</p>"; } ?>

<h3>All Packages</h3>
<?php
$packagesResult = mysqli_query($conn, "SELECT * FROM Package ORDER BY PackageNumber");
if($packagesResult && mysqli_num_rows($packagesResult) > 0) {
?>
<table class="dashboard-table">
<tr>
    <th>Package Number</th>
    <th>Package Name</th>
    <th>Description</th>
    <th>Price</th>
</tr>
<?php while($package = mysqli_fetch_assoc($packagesResult)) { ?>
<tr>
    <td><?php echo $package['PackageNumber']; ?></td>
    <td><?php echo $package['PackageName']; ?></td>
    <td><?php echo $package['PackageDescription']; ?></td>
    <td>$<?php echo number_format($package['PackagePrice'], 2); ?></td>
</tr>
<?php } ?>
</table>
<?php } else { echo "<p>No packages created yet.</p>"; } ?>

<h3>All Service Records</h3>
<?php
$servicesResult = mysqli_query($conn, "SELECT sp.*, c.DriverName, p.PackageName FROM ServicePackage sp LEFT JOIN Car c ON sp.PlateNumber = c.PlateNumber LEFT JOIN Package p ON sp.PackageNumber = p.PackageNumber ORDER BY sp.ServiceDate DESC");
if($servicesResult && mysqli_num_rows($servicesResult) > 0) {
?>
<table class="dashboard-table">
<tr>
    <th>Record Number</th>
    <th>Plate Number</th>
    <th>Driver Name</th>
    <th>Package</th>
    <th>Service Date</th>
</tr>
<?php while($service = mysqli_fetch_assoc($servicesResult)) { ?>
<tr>
    <td><?php echo $service['RecordNumber']; ?></td>
    <td><?php echo $service['PlateNumber']; ?></td>
    <td><?php echo $service['DriverName'] ?? 'N/A'; ?></td>
    <td><?php echo $service['PackageName'] ?? 'N/A'; ?></td>
    <td><?php echo $service['ServiceDate']; ?></td>
</tr>
<?php } ?>
</table>
<?php } else { echo "<p>No service records yet.</p>"; } ?>

<h3>All Payments</h3>
<?php
$paymentsResult = mysqli_query($conn, "SELECT pay.*, sp.PlateNumber, c.DriverName FROM Payment pay LEFT JOIN ServicePackage sp ON pay.RecordNumber = sp.RecordNumber LEFT JOIN Car c ON sp.PlateNumber = c.PlateNumber ORDER BY pay.PaymentDate DESC");
if($paymentsResult && mysqli_num_rows($paymentsResult) > 0) {
?>
<table class="dashboard-table">
<tr>
    <th>Record Number</th>
    <th>Plate Number</th>
    <th>Driver Name</th>
    <th>Amount Paid</th>
    <th>Payment Date</th>
</tr>
<?php while($payment = mysqli_fetch_assoc($paymentsResult)) { ?>
<tr>
    <td><?php echo $payment['RecordNumber']; ?></td>
    <td><?php echo $payment['PlateNumber'] ?? 'N/A'; ?></td>
    <td><?php echo $payment['DriverName'] ?? 'N/A'; ?></td>
    <td>$<?php echo number_format($payment['AmountPaid'], 2); ?></td>
    <td><?php echo $payment['PaymentDate']; ?></td>
</tr>
<?php } ?>
</table>
<?php } else { echo "<p>No payments recorded yet.</p>"; } ?>

<?php include("includes/footer.php"); ?>