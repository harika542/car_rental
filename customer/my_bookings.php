<?php
session_start();
require_once "../config/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("Location: ../auth/login.php");
    exit();
}
if(isset($_GET['cancel_id'])){

    $booking_id = $_GET['cancel_id'];

    // Get car id
    $getCar = $conn->prepare("SELECT car_id FROM bookings WHERE id = ?");
    $getCar->bind_param("i", $booking_id);
    $getCar->execute();
    $res = $getCar->get_result();
    $data = $res->fetch_assoc();
    $car_id = $data['car_id'];

    // Delete booking
    // Update booking status instead of delete
$updateBooking = $conn->prepare("UPDATE bookings SET status='cancelled' WHERE id=?");
$updateBooking->bind_param("i", $booking_id);
$updateBooking->execute();


    // Make car available again
    $update = $conn->prepare("UPDATE cars SET availability = 1 WHERE id = ?");
    $update->bind_param("i", $car_id);
    $update->execute();

    header("Location: my_bookings.php");
    exit();
}

$customer_id = $_SESSION['user_id'];

$sql = "SELECT bookings.*, cars.model 
        FROM bookings
        JOIN cars ON bookings.car_id = cars.id
        WHERE bookings.customer_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<style>
.navbar {
    background: #1f2937;
    padding: 12px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.nav-left a {
    color: white;
    text-decoration: none;
    margin-right: 20px;
    font-weight: 500;
}

.nav-left a:hover {
    color: #60a5fa;
}

.nav-right a {
    color: white;
    text-decoration: none;
    background: #ef4444;
    padding: 6px 14px;
    border-radius: 6px;
}

.nav-right a:hover {
    background: #dc2626;
}
</style>
<div style="background:#333;padding:10px;color:white;">
    <a href="rent_car.php" style="color:white;margin-right:15px;">Rent Car</a>
    <a href="my_bookings.php" style="color:white;margin-right:15px;">My Bookings</a>
    <a href="../logout.php" style="color:white;">Logout</a>
    <span style="color:white;margin-left:auto;">
Welcome <?php echo $_SESSION['name']; ?>
</span>

</div>

<h2>My Bookings</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Car</th>
    <th>Start Date</th>
    <th>Days</th>
    <th>Total</th>
    <th>Action</th>
    <th>Status</th>

</tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['model']; ?></td>
    <td><?php echo $row['start_date']; ?></td>
    <td><?php echo $row['number_of_days']; ?></td>
    <td>₹<?php echo $row['total_amount']; ?></td>
   <td>
    <?php if($row['status'] == 'booked'){ ?>
        <a href="my_bookings.php?cancel_id=<?php echo $row['id']; ?>" 
           style="color:red;">Cancel</a>
    <?php } else { ?>
        <span style="color:gray;">Cancelled</span>
    <?php } ?>
</td>

<td><?php echo $row['status']; ?></td>

</tr>
<?php } ?>
</table>
