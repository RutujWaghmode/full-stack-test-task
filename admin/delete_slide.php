<?php
include '../db_config.php';

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM slides WHERE id='$id'");

header("location:slides_list.php");

?>