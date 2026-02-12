<?php
session_start();
require_once "../config/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("Location: ../auth/login.php");
    exit();
}

// Booking form submit ayithe
if(isset($_POST['book'])){
    
    $customer_id = $_SESSION['user_id'];
    $car_id = $_POST['car_id'];
    $start_date = $_POST['start_date'];
    $days = $_POST['number_of_days'];

    // Fetch rent_per_day and agency_id
    $sql = "SELECT rent_per_day FROM cars WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $car = $result->fetch_assoc();

    $total = $car['rent_per_day'] * $days;
   // Check if already booked for same date
$check = $conn->prepare("
    SELECT * FROM bookings 
    WHERE car_id = ? 
    AND status = 'booked'
    AND start_date = ?
");

$check->bind_param("is", $car_id, $start_date);
$check->execute();
$result_check = $check->get_result();

if($result_check->num_rows > 0){
    echo "<script>alert('Car already booked for this date!');</script>";
} else {

    // Insert booking
    $insert = "INSERT INTO bookings (customer_id, car_id, start_date, number_of_days, total_amount)
               VALUES (?, ?, ?, ?, ?)";

    $stmt2 = $conn->prepare($insert);
    $stmt2->bind_param("iisid", $customer_id, $car_id, $start_date, $days, $total);
    $stmt2->execute();

    // Update availability
    $update = "UPDATE cars SET availability = 0 WHERE id = ?";
    $stmt3 = $conn->prepare($update);
    $stmt3->bind_param("i", $car_id);
    $stmt3->execute();

    echo "<script>alert('Car Booked Successfully!');</script>";
}}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Available Cars</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
            margin:0;
            padding:20px;
        }

        h2{
            text-align:center;
        }

        .container{
            display:flex;
            flex-wrap:wrap;
            justify-content:center;
            gap:20px;
            margin-top:30px;
        }

        .card{
            background:white;
            width:300px;
            padding:20px;
            border-radius:10px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        .card h3{
            margin:0 0 10px;
        }

        .card p{
            margin:5px 0;
        }

        input{
            width:100%;
            padding:8px;
            margin:6px 0;
        }

        button{
            width:100%;
            padding:10px;
            background:#667eea;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }

        button:hover{
            background:#5a67d8;
        }
    </style>
</head>
<body>
<div style="background:#333;padding:10px;color:white;">
    <a href="rent_car.php" style="color:white;margin-right:15px;">Rent Car</a>
    <a href="my_bookings.php" style="color:white;margin-right:15px;">My Bookings</a>
    <a href="../logout.php" style="color:white;">Logout</a>
    <span style="color:white;margin-left:auto;">
Welcome <?php echo $_SESSION['name']; ?>
</span>

</div>
<h2>Available Cars</h2>

<div class="container">

<?php
$sql = "SELECT cars.*, users.name AS agency_name 
        FROM cars 
        JOIN users ON cars.agency_id = users.id
        WHERE availability = 1";

$result = $conn->query($sql);

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
?>

    <div class="card">
        <h3><?php echo $row['model']; ?></h3>
        <p><strong>Agency:</strong> <?php echo $row['agency_name']; ?></p>
        <p><strong>Seats:</strong> <?php echo $row['seating_capacity']; ?></p>
        <p><strong>Rent/Day:</strong> ₹<?php echo $row['rent_per_day']; ?></p>

        <form method="POST">
            <input type="hidden" name="car_id" value="<?php echo $row['id']; ?>">

            <input type="date" name="start_date" required>
            <input type="number" name="number_of_days" placeholder="Number of Days" min="1" required>

            <button type="submit" name="book">Book Now</button>
        </form>

    </div>

<?php
    }
}else{
    echo "<p>No Cars Available</p>";
}
?>

</div>

</body>
</html>
