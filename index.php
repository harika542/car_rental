<?php
if(isset($_GET['registered'])){
    echo "<p style='color:green;text-align:center;'>Registration Successful! Please Login.</p>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Car Rental System</title>
    <style>
        body{
            margin:0;
            font-family:Arial;
            background: linear-gradient(135deg,#667eea,#764ba2);
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .card{
            background:white;
            padding:40px;
            border-radius:12px;
            text-align:center;
            width:350px;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
        }
        a{
            display:block;
            margin:15px 0;
            padding:10px;
            text-decoration:none;
            background:#667eea;
            color:white;
            border-radius:6px;
        }
        a:hover{
            background:#5a67d8;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Car Rental System</h2>

    <a href="auth/login.php">Login</a>
    <a href="auth/register_customer.php">Register as Customer</a>
    <a href="auth/register_agency.php">Register as Agency</a>
</div>

</body>
</html>

