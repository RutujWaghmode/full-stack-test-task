<?php

session_start();
include '../db_config.php';


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: #f4f6f9;
}
.sidebar {
    width: 220px;
    height: 100vh;
    background: #2c3e50;
    position: fixed;
    left: 0;
    top: 0;
    padding: 20px;
    color: #fff;
}
.sidebar h4 {
    margin-bottom: 20px;
}
.sidebar a {
    display: block;
    color: #ddd;
    padding: 10px;
    text-decoration: none;
    border-radius: 4px;
    margin-bottom: 5px;
}
.sidebar a:hover {
    background: #34495e;
    color: #fff;
}
.main {
    margin-left: 240px;
    padding: 30px;
}
.card {
    border-radius: 8px;
}
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main">
    <h2 class="mb-4">Dashboard</h2>
    
    <?php

$result = mysqli_query($conn, "SELECT COUNT(*) as total_slides FROM slides"); 
$row = mysqli_fetch_assoc($result);
$total_slides = $row['total_slides'];
?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-3 shadow-sm">
            <h5>Total Slides</h5>
            <p class="fs-4"><?php echo $total_slides; ?></p>
        </div>
    </div>
</div>
    <div class="mt-5">
        <h4>Quick Actions</h4>
        <a href="add_slide.php" class="btn btn-primary me-2">Add New Slide</a>
        <a href="../index.php" class="btn btn-success" target="_blank">View Blog</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>