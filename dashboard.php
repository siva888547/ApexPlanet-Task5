<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>User Dashboard</h2>

    <h3>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</h3>

    <p>You have successfully logged in.</p>

    <hr>

    <h4>Your Role:
        <span style="color:green;">
            <?php echo htmlspecialchars($_SESSION['role']); ?>
        </span>
    </h4>

    <br>

    <a href="logout.php">
        <button>Logout</button>
    </a>

</div>

</body>
</html>