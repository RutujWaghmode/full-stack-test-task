<?php

include '../db_config.php';

$tab = $_POST['tab'];

 $sql = "SELECT * FROM slides WHERE tab_name='$tab'";
$q = mysqli_query($conn,$sql);

echo '<div class="slider">';

while($row = mysqli_fetch_assoc($q)){

?>

<div class="slide-box">

<img src="files/images/<?php echo $row['image']; ?>" class="slide-img">

<h5><?php echo $row['title']; ?></h5>

<p><?php echo $row['description']; ?></p>

</div>

<?php
}

echo '</div>';

?>