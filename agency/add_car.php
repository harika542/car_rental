<?php
session_start();
require_once "../config/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'agency'){
    header("Location: ../auth/login.php");
    exit();
}

if(isset($_POST['add_car'])){

    $agency_id = $_SESSION['user_id'];
    $model = $_POST['model'];
    $vehicle_number = $_POST['vehicle_number'];
    $seating_capacity = $_POST['seating_capacity'];
    $rent_per_day = $_POST['rent_per_day'];

    $sql = "INSERT INTO cars (agency_id, model, vehicle_number, seating_capacity, rent_per_day)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issid", $agency_id, $model, $vehicle_number, $seating_capacity, $rent_per_day);

    if($stmt->execute()){
        echo "<script>alert('Car Added Successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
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
    width:400px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:6px;
}

button{
    width:100%;
    padding:10px;
    background:#667eea;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#5a67d8;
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
<h2>Add Car</h2>

<form method="POST">
    Model:
    <input type="text" name="model" required><br><br>

    Vehicle Number:
    <input type="text" name="vehicle_number" required><br><br>

    Seating Capacity:
    <input type="number" name="seating_capacity" required><br><br>

    Rent Per Day:
    <input type="number" step="0.01" name="rent_per_day" required><br><br>

    <button type="submit" name="add_car">Add Car</button>
</form>
</div>