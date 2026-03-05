<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
}
include("includes/header.php");
?>

<h2>Welcome to CWSMS Dashboard</h2>
<p>Hello <?php echo $_SESSION['username']; ?> 👋</p>

<div style="background: #fffbf0; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #F1C40F;">
    <h3>Quick Actions</h3>
    <p>Use the menu above to manage your car wash services, or click below to go to the comprehensive dashboard:</p>
    <a href="dashboard.php" style="background: #F1C40F; color: #1E1E1E; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px; font-weight: 600;">View Full Dashboard</a>
</div>

<p><strong>Available Features:</strong></p>
<ul>
    <li><strong>Dashboard:</strong> Complete overview of all system data and statistics</li>
    <li><strong>Car Registration:</strong> Register new cars with driver information</li>
    <li><strong>Packages:</strong> Create and manage service packages</li>
    <li><strong>Service Records:</strong> Track car wash services</li>
    <li><strong>Payments:</strong> Process and record payments</li>
    <li><strong>Reports:</strong> View daily payment reports</li>
</ul>

<?php include("includes/footer.php"); ?>