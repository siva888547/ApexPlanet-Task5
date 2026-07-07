<?php
session_start();
include 'db.php';

// 🔐 Session check
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// 🔍 Search
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

// 📄 Pagination
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// SQL Query
if ($search != "") {
    $sql = "SELECT * FROM posts 
            WHERE title LIKE '%$search%' OR content LIKE '%$search%' 
            LIMIT $limit OFFSET $offset";

    $countQuery = "SELECT COUNT(*) as total FROM posts 
                   WHERE title LIKE '%$search%' OR content LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM posts LIMIT $limit OFFSET $offset";
    $countQuery = "SELECT COUNT(*) as total FROM posts";
}

$result = $conn->query($sql);
$countResult = $conn->query($countQuery);
$row = $countResult->fetch_assoc();
$totalPages = ceil($row['total'] / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2 class="text-center mb-4">📘 Blog Dashboard</h2>

<!-- Logout -->
<div class="text-end mb-3">
    <a href="logout.php" class="btn btn-danger">Logout</a>
</div>

<!-- 🔍 Search Bar -->
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control"
               placeholder="Search posts..." value="<?php echo $search; ?>">
        <button class="btn btn-primary">Search</button>
    </div>
</form>

<!-- Add Post -->
<a href="create.php" class="btn btn-success mb-3">➕ Add Post</a>

<!-- Table -->
<table class="table table-bordered text-center">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Content</th>
        <th>Actions</th>
    </tr>

    <?php if ($result->num_rows > 0) { ?>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['content']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this post?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    <?php } else { ?>
        <tr><td colspan="4">No posts found</td></tr>
    <?php } ?>
</table>

<!-- Pagination -->
<nav>
<ul class="pagination justify-content-center">

<?php if ($page > 1) { ?>
<li class="page-item">
<a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo $search; ?>">Previous</a>
</li>
<?php } ?>

<?php for ($i = 1; $i <= $totalPages; $i++) { ?>
<li class="page-item <?php if ($i == $page) echo 'active'; ?>">
<a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
</li>
<?php } ?>

<?php if ($page < $totalPages) { ?>
<li class="page-item">
<a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo $search; ?>">Next</a>
</li>
<?php } ?>

</ul>
</nav>

</body>
</html>