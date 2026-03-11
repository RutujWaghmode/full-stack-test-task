<?php
include '../db_config.php';

$id = $_POST['id'];
$tab = $_POST['tab_name'];
$title = $_POST['title'];
$desc = $_POST['description'];

$image = $_FILES['image']['name'];

if($image != ""){
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "../files/images/".$image);
    mysqli_query($conn, "UPDATE slides 
        SET tab_name='$tab', title='$title', description='$desc', image='$image'
        WHERE id='$id'");
} else {
    mysqli_query($conn, "UPDATE slides 
        SET tab_name='$tab', title='$title', description='$desc'
        WHERE id='$id'");
}


header("location:slides_list.php?updated=1");
exit;
?>