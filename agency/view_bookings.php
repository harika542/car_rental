<?php
session_start();
require_once "../config/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'agency'){
    header("Location: ../auth/login.php");
    exit();
}

$agency_id = $_SESSION['user_id'];

$sql = "SELECT bookings.*, users.name AS customer_name, cars.model 
        FROM bookings
        JOIN users ON bookings.customer_id = users.id
        JOIN cars ON bookings.car_id = cars.id
        WHERE cars.agency_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $agency_id);
$stmt->execute();
$result = $stmt->get_result();
// Total Cars
$totalCarsQuery = $conn->query("SELECT COUNT(*) as total FROM cars WHERE agency_id = ".$_SESSION['user_id']);
$totalCars = $totalCarsQuery->fetch_assoc()['total'];

// Active Bookings
$activeQuery = $conn->query("SELECT COUNT(*) as active FROM bookings 
JOIN cars ON bookings.car_id = cars.id 
WHERE cars.agency_id = ".$_SESSION['user_id']." 
AND bookings.status = 'booked'");
$activeBookings = $activeQuery->fetch_assoc()['active'];

// Cancelled Bookings
$cancelQuery = $conn->query("SELECT COUNT(*) as cancelled FROM bookings 
JOIN cars ON bookings.car_id = cars.id 
WHERE cars.agency_id = ".$_SESSION['user_id']." 
AND bookings.status = 'cancelled'");
$cancelledBookings = $cancelQuery->fetch_assoc()['cancelled'];
?>
<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

.navbar{
    background:#222;
    padding:15px;
}

.navbar a{
    color:white;
    text-decoration:none;
    margin-right:20px;
    font-weight:bold;
}

.navbar a:hover{
    color:#667eea;
}

.container{
    width:80%;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
}
</style>

<div class="navbar">
    <a href="add_car.php">Add Car</a>
    <a href="view_bookings.php">View Bookings</a>
    <a href="../logout.php">Logout</a>
    <span style="color:white;margin-left:auto;">
Welcome <?php echo $_SESSION['name']; ?>
</span>

</div>

<div class="container">
<div style="display:flex; gap:20px; margin-bottom:20px;">
    
    <div style="background:#4CAF50;color:white;padding:15px;border-radius:8px;">
        <h3>Total Cars</h3>
        <p><?php echo $totalCars; ?></p>
    </div>

    <div style="background:#2196F3;color:white;padding:15px;border-radius:8px;">
        <h3>Active Bookings</h3>
        <p><?php echo $activeBookings; ?></p>
    </div>

    <div style="background:#f44336;color:white;padding:15px;border-radius:8px;">
        <h3>Cancelled</h3>
        <p><?php echo $cancelledBookings; ?></p>
    </div>

</div>

<h2>My Car Bookings</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Customer</th>
    <th>Car</th>
    <th>Start Date</th>
    <th>Days</th>
    <th>Total</th>
    <th>Status</th>
</tr>
<?php
while($row = $result->fetch_assoc()){
?>
<tr>
    <td><?php echo $row['customer_name']; ?></td>
    <td><?php echo $row['model']; ?></td>
    <td><?php echo $row['start_date']; ?></td>
    <td><?php echo $row['number_of_days']; ?></td>
    <td>₹<?php echo $row['total_amount']; ?></td>
    <td>
    <?php 
        if($row['status'] == 'booked'){
            echo "<span style='color:green;font-weight:bold;'>Booked</span>";
        } elseif($row['status'] == 'cancelled'){
            echo "<span style='color:red;font-weight:bold;'>Cancelled</span>";
        } else {
            echo "<span style='color:orange;font-weight:bold;'>Pending</span>";
        }
    ?>
</td>
</tr>
<?php } ?>
</table>
</div>