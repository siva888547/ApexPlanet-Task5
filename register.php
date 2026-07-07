<?php
include "db.php";

$message = "";

if(isset($_POST['register'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if(empty($username) || empty($password)){
        $message = "Please fill all fields!";
    }else{

        $check = $conn->prepare("SELECT * FROM users WHERE username=?");
        $check->bind_param("s",$username);
        $check->execute();
        $result = $check->get_result();

        if($result->num_rows > 0){
            $message = "Username already exists!";
        }else{

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = "user";

            $stmt = $conn->prepare("INSERT INTO users(username,password,role) VALUES(?,?,?)");
            $stmt->bind_param("sss",$username,$hashedPassword,$role);

            if($stmt->execute()){
                $message = "Registration Successful!";
            }else{
                $message = "Registration Failed!";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>User Registration</h2>

<p style="color:red;"><?php echo $message; ?></p>

<form method="POST">

<input type="text" name="username" placeholder="Username" required><br><br>

<input type="password" name="password" placeholder="Password" required><br><br>

<button type="submit" name="register">Register</button>

</form>

<br>

Already have an account?
<a href="login.php">Login</a>

</div>

</body>
</html>