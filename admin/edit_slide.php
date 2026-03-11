<?php
include '../db_config.php';

$id = $_GET['id'];
$slide_sql="SELECT * FROM slides WHERE id='$id'";
$q = mysqli_query($conn,$slide_sql);
$row = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Slide</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>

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
.form-box{
max-width:600px;
margin:auto;
background:#fff;
padding:30px;
border-radius:8px;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.input-group{
position:relative;
margin-bottom:22px;
}

.input-group input,
.input-group textarea{
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:4px;
outline:none;
}

.input-group label{
position:absolute;
left:12px;
top:50%;
transform:translateY(-50%);
background:#fff;
padding:0 4px;
color:#777;
font-size:12px;
pointer-events:none;
transition:0.25s;
}

.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label,
.input-group textarea:focus + label,
.input-group textarea:not(:placeholder-shown) + label{
top:-1px;
font-size:12px;
}

#preview{
margin-top:10px;
border-radius:6px;
}
.sidebar.active {
    left: 0;
}
@media only screen and (max-width: 768px){
    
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

    .sidebar {
        left: -250px; 
        position: fixed;
        transition: left 0.3s ease;
        z-index: 1000;
    }

    .flex-grow-1 {
        margin-left: 0;
        padding: 20px;
    }
    
}
</style>

</head>

<body>

<div id="sidebarToggle">&#9776;</div>

<?php include 'sidebar.php'; ?>

<div class="d-flex">

<div class="flex-grow-1 p-4">

<h4>Edit Slide</h4>


<div class="container mt-5">

<div class="form-box">

<h4 class="mb-4 text-center">Edit Slide</h4>

<form action="update_slide.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<div class="input-group">

<input type="text" name="tab_name" value="<?php echo $row['tab_name']; ?>" placeholder=" " required>

<label>Tab Name</label>

</div>


<div class="input-group">

<input type="text" name="title" value="<?php echo $row['title']; ?>" placeholder=" " required>

<label>Title</label>

</div>


<div class="input-group">

<textarea name="description" rows="4" placeholder=" " required><?php echo $row['description']; ?></textarea>

<label>Description</label>

</div>



<div class="mb-3">

<label class="form-label">Change Image</label>

<input type="file" name="image" id="image" class="form-control">

<br>

<img src="../files/images/<?php echo $row['image']; ?>" width="120" id="preview">

</div>

<button class="btn btn-success w-100">

Update Slide

</button>

</form>

</div>

</div>
</div>

</div>
<script>

$("#image").change(function(){

var reader=new FileReader();

reader.onload=function(e){

$("#preview").attr("src",e.target.result);

}

reader.readAsDataURL(this.files[0]);

});

$('#sidebarToggle').click(function(){
    $('.sidebar').toggleClass('active');
});
</script>
</body>
</html>