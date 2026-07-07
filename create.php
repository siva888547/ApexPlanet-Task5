<?php
session_start();
include "db.php";

if(!isset($_SESSION['id']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit();
}

$message="";

if(isset($_POST['create'])){

    $username=trim($_POST['username']);
    $password=$_POST['password'];
    $role=$_POST['role'];

    if(empty($username) || empty($password) || empty($role)){
        $message="All fields are required!";
    }else{

        $check=$conn->prepare("SELECT id FROM users WHERE username=?");
        $check->bind_param("s",$username);
        $check->execute();
        $result=$check->get_result();

        if($result->num_rows>0){

            $message="Username already exists!";

        }else{

            $hashedPassword=password_hash($password,PASSWORD_DEFAULT);

            $stmt=$conn->prepare("INSERT INTO users(username,password,role) VALUES(?,?,?)");
            $stmt->bind_param("sss",$username,$hashedPassword,$role);

            if($stmt->execute()){
                header("Location: admin.php");
                exit();
            }else{
                $message="Failed to create user!";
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

<title>Create User</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2>Create User</h2>

<p style="color:red;"><?php echo $message; ?></p>

<form method="POST">

<input type="text" name="username" placeholder="Username" required><br><br>

<input type="password" name="password" placeholder="Password" required><br><br>

<select name="role" required>
<option value="">Select Role</option>
<option value="admin">Admin</option>
<option value="user">User</option>
</select>

<br><br>

<button type="submit" name="create">Create User</button>

</form>

<br>

<a href="admin.php">Back to Dashboard</a>

</div>

</body>
</html>