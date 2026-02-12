<?php
session_start();
require_once "../config/db.php";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "agency";   // 👈 Difference ikkade

    $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $password, $role);

    if($stmt->execute()){
        header("Location: ../index.php?registered=1");
exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Agency Registration</title>
    <style>
        body{
            margin:0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg,#667eea,#764ba2);
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .card{
            background:white;
            padding:30px;
            width:350px;
            border-radius:12px;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
        }

        .card h2{
            text-align:center;
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:10px;
            margin:10px 0;
            border-radius:6px;
            border:1px solid #ccc;
            outline:none;
        }

        input:focus{
            border-color:#667eea;
        }

        button{
            width:100%;
            padding:10px;
            border:none;
            border-radius:6px;
            background:#667eea;
            color:white;
            font-weight:bold;
            cursor:pointer;
        }

        button:hover{
            background:#5563c1;
        }

        .link{
            text-align:center;
            margin-top:10px;
        }

        .link a{
            text-decoration:none;
            color:#667eea;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Agency Registration</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Agency Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
    </form>
    <div style="text-align:right; margin-bottom:10px;">
    <a href="../logout.php">Logout</a>
</div>

    <div class="link">
        Already have an account? <a href="login.php">Login</a>
    </div>
</div>

</body>
</html>


