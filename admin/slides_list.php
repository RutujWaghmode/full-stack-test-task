<?php
include '../db_config.php';
$slides_sql="SELECT * FROM slides ORDER BY id DESC";
$q=mysqli_query($conn,$slides_sql);
?>

<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Slides Management</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body{
background:#f4f6f9;
}


.sidebar{
width:230px;
height:100vh;
background:#2c3e50;
position:fixed;
left:0;
top:0;
padding:20px;
color:#fff;
}

.sidebar h4{
color:#fff;
margin-bottom:20px;
}

.sidebar a{
display:block;
color:#ddd;
padding:10px;
text-decoration:none;
border-radius:4px;
margin-bottom:5px;
}

.sidebar a:hover{
background:#34495e;
color:#fff;
}



.main{
margin-left:250px;
padding:30px;
}

.table img{
border-radius:6px;
}
@media only screen and (max-width: 600px) {

    
    .sidebar {
        position: fixed;
        width: 230px;
        left: -250px; 
        top: 0;
        height: 100vh;
        transition: left 0.3s ease;
        z-index: 1000;
    }

    .sidebar.active {
        left: 0; 
    }

    
    #sidebarToggle {
        display: block;
        position: fixed;
        top: 15px;
        left: 15px;
        font-size: 24px;
        cursor: pointer;
        z-index: 1100;
        color: #2c3e50;
    }

    
    .main {
        margin-left: 0;
        padding: 15px;
        margin-top: 62px;
    }

     .table-responsive {
        overflow-x: auto;
    }

    .table th, .table td {
        font-size: 13px;
        white-space: nowrap; 
    }

    .table img {
        width: 50px;
        height: auto;
    }

    .btn {
        font-size: 12px;
        padding: 5px 8px;
    }
}
</style>

</head>

<body>
<div id="sidebarToggle">&#9776;</div>

<?php include 'sidebar.php'; ?>

<div class="main">

<div class="d-flex justify-content-between mb-3">

<h4>Slides Management</h4>

<a href="add_slide.php" class="btn btn-primary">Add Slide</a>

</div>
<div class="table-responsive">
<table class="table table-bordered table-hover bg-white">

<tr>

<th>ID</th>
<th>Tab</th>
<th>Title</th>
<th>Image</th>
<th width="180">Action</th>

</tr>

<?php $i=1;
while($row=mysqli_fetch_assoc($q)){ ?>

<tr>

<td><?php echo $i; ?></td>

<td><?php echo $row['tab_name']; ?></td>

<td><?php echo $row['title']; ?></td>

<td>

<img src="../files/images/<?php echo $row['image']; ?>" width="70">

</td>

<td>

<a href="edit_slide.php?id=<?php echo $row['id']; ?>" 
class="btn btn-warning btn-sm">Edit</a>

<button class="btn btn-danger btn-sm deleteBtn"
data-id="<?php echo $row['id']; ?>">
Delete
</button>

</td>

</tr>

<?php $i++;}  ?>

</table>
</div>
</div>

<script>


$(document).ready(function(){

    
    <?php if(isset($_GET['updated']) && $_GET['updated']==1){ ?>
        Swal.fire({
            title: 'Updated!',
            text: 'Slide has been updated successfully.',
            icon: 'success',
            confirmButtonText: 'OK'
        });
    <?php } ?>

    // Delete slide confirmation
    $('.deleteBtn').click(function(){
        var id = $(this).data('id');
        Swal.fire({
            title: 'Delete Slide?',
            text: 'You will not be able to recover it!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes Delete'
        }).then((result)=>{
            if(result.isConfirmed){
                window.location = "delete_slide.php?id="+id;
            }
        });
    });

    $('#sidebarToggle').click(function(){
        $('.sidebar').toggleClass('active');
    });

});
</script>


</body>

</html>