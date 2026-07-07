<?php
session_start();
include "db.php";

$message = "";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if(empty($username) || empty($password)){
        $message = "Please fill all fields!";
    }else{

        $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if($result->num_rows == 1){

            $user = $result->fetch_assoc();

            if(password_verify($password, $user['password'])){

                $_SESSION['id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if($user['role'] == "admin"){
                    header("Location: admin.php");
                }else{
                    header("Location: dashboard.php");
                }
                exit();

            }else{
                $message = "Incorrect Password!";
            }

        }else{
            $message = "User Not Found!";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>User Login</h2>

<p style="color:red;"><?php echo $message; ?></p>

<form method="POST">

<input type="text" name="username" placeholder="Username" required><br><br>

<input type="password" name="password" placeholder="Password" required><br><br>

<button type="submit" name="login">Login</button>

</form>

<br>

Don't have an account?
<a href="register.php">Register</a>

</div>

</body>
</html>