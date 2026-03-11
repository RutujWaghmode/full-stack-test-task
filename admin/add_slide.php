<?php
include '../db_config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Slide</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>
body {
    background:#f4f6f9;
    overflow-x: hidden;
    font-family: Arial, sans-serif;
}


.sidebar {
    width: 230px;
    height: 100vh;
    background:#2c3e50;
    position: fixed;
    left: 0; 
    top:0;
    padding:20px;
    color:#fff;
    transition: left 0.3s ease;
    z-index: 1000;
}

.sidebar.active {
    left: 0;
}

.sidebar h4{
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

#overlay {
    position: fixed;
    display: none;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.4);
    z-index: 900;
}

#sidebarToggle {
    position: fixed;
    top: 15px;
    left: 15px;
    font-size: 24px;
    cursor: pointer;
    color: #2c3e50;
    z-index: 1100;
    display: none; 
}

.main {
    margin-left: 250px;
    padding:30px;
    min-height:100vh;
}

@media only screen and (max-width: 768px){
    #sidebarToggle { display: block; }
    .main { margin-left: 0;margin-top: 62px; }
     .sidebar {
        left: -250px;
    }
}

.form-box{
  max-width:600px;
  width:100%;
  background:#fff;
  padding:30px;
  border-radius:8px;
  box-shadow:0 3px 10px rgba(0,0,0,0.1);
  margin:auto;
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
    transition:all 0.25s ease;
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
    width:120px;
}

</style>
</head>
<body>


<div id="sidebarToggle">&#9776;</div>

<?php include 'sidebar.php'; ?>

<div id="overlay"></div>

<div class="main">
<h4 class="mb-4 text-center">Add Slide</h4>
<div class="form-box">

<form action="insert_slide.php" method="POST" enctype="multipart/form-data">

<div class="input-group">
<input type="text" name="tab_name" placeholder=" " required>
<label>Tab Name</label>
</div>

<div class="input-group">
<input type="text" name="title" placeholder=" " required>
<label>Title</label>
</div>

<div class="input-group">
<textarea name="description" rows="4" placeholder=" " required></textarea>
<label>Description</label>
</div>

<div class="mb-3">
<label class="form-label">Upload Image</label>
<input type="file" name="image" id="image" class="form-control" required>
<img id="preview">
</div>

<button type="submit" class="btn btn-primary w-100">Save Slide</button>

</form>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){

    <?php if(isset($_GET['added']) && $_GET['added'] == 1) { ?>
Swal.fire({
    title: 'Added!',
    text: 'Slide has been added successfully.',
    icon: 'success',
    confirmButtonText: 'OK'
});
<?php } ?>

$("#image").change(function(){
    var reader = new FileReader();
    reader.onload = function(e){
        $("#preview").attr("src", e.target.result);
    }
    reader.readAsDataURL(this.files[0]);
});
    $('#sidebarToggle').click(function(){
        $('.sidebar').toggleClass('active');
        $('#overlay').fadeToggle();
    });
    $('#overlay').click(function(){
        $('.sidebar').removeClass('active');
        $(this).fadeOut();
    });

});
</script>


</body>
</html>