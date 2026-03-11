<?php
include '../db_config.php';

$tab = $_POST['tab_name'];
$title = $_POST['title'];
$desc = $_POST['description'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../files/images/".$image);

mysqli_query($conn,"INSERT INTO slides(tab_name,title,description,image)
VALUES('$tab','$title','$desc','$image')");

header("Location: add_slide.php?added=1");
exit;
?>