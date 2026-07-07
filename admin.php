<?php
session_start();
include "db.php";

if(!isset($_SESSION['id']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit();
}

// Search
$search = "";
if(isset($_GET['search'])){
    $search = trim($_GET['search']);
}

// Pagination
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1){
    $page = 1;
}
$start = ($page - 1) * $limit;

// Count total users
$countQuery = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE username LIKE ?");
$searchValue = "%".$search."%";
$countQuery->bind_param("s",$searchValue);
$countQuery->execute();
$countResult = $countQuery->get_result();
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

// Fetch users
$stmt = $conn->prepare("SELECT * FROM users WHERE username LIKE ? LIMIT ?,?");
$stmt->bind_param("sii",$searchValue,$start,$limit);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Admin Dashboard</h2>

<h3>Welcome <?php echo $_SESSION['username']; ?></h3>

<a href="create.php">
<button>Create User</button>
</a>

<br><br>

<a href="logout.php">
<button>Logout</button>
</a>

<br><br>

<form method="GET">

<input type="text"
name="search"
placeholder="Search Username"
value="<?php echo htmlspecialchars($search); ?>">

<button type="submit">Search</button>

</form>

<br>

<table border="1" width="100%" cellpadding="10">

<tr>
<th>ID</th>
<th>Username</th>
<th>Role</th>
<th>Action</th>
</tr>

<?php
while($row = $result->fetch_assoc()){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['username']); ?></td>

<td><?php echo $row['role']; ?></td>

<td>

<a href="edit.php?id=<?php echo $row['id']; ?>">
<button type="button">Edit</button>
</a>

<a href="delete.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this user?');">

<button type="button">Delete</button>

</a>

</td>

</tr>

<?php
}
?>

</table>

<br>

<?php

for($i=1;$i<=$totalPages;$i++){

echo "<a href='admin.php?page=$i&search=$search'>$i</a> ";

}

?>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>