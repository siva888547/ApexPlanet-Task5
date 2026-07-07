<?php
session_start();
include "db.php";

if(!isset($_SESSION['id']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: admin.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows==0){
    die("User not found!");
}

$row = $result->fetch_assoc();

$message="";

if(isset($_POST['update'])){

    $username = trim($_POST['username']);
    $role = $_POST['role'];

    if(empty($username) || empty($role)){
        $message="All fields are required!";
    }else{

        $update = $conn->prepare("UPDATE users SET username=?, role=? WHERE id=?");
        $update->bind_param("ssi",$username,$role,$id);

        if($update->execute()){
            header("Location: admin.php");
            exit();
        }else{
            $message="Update Failed!";
        }

        $update->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Edit User</h2>

<p style="color:red;"><?php echo $message; ?></p>

<form method="POST">

<input type="text" name="username"
value="<?php echo htmlspecialchars($row['username']); ?>" required>

<br><br>

<select name="role">

<option value="admin" <?php if($row['role']=="admin") echo "selected"; ?>>
Admin
</option>

<option value="user" <?php if($row['role']=="user") echo "selected"; ?>>
User
</option>

</select>

<br><br>

<button type="submit" name="update">Update</button>

</form>

<br>

<a href="admin.php">Back</a>

</div>

</body>
</html>