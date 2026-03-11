<?php
include 'db_config.php';

$tab_query = mysqli_query($conn,"SELECT DISTINCT tab_name FROM slides");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>

<link rel="stylesheet" href="css/style.css">
<style>
   @media only screen and (max-width: 600px) {

    .container {
        padding: 0 10px;
        margin-top: 20px;
    }

    .row {
        display: block;
    }

    
    .col-md-3 {
        width: 100%;
        margin-bottom: 15px;
    }

    .tab-btn {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        padding: 10px 15px;
        margin-bottom: 8px;
        font-size: 14px;
        cursor: pointer;
        border-radius: 5px;
        background: #f1f1f1;
    }

    .tab-btn.active {
        background: #dfe6e9;
    }

    .tab-btn .toggle-icon {
        width: 16px;
        height: auto;
    }

    
    .col-md-5 {
        width: 100%;
        margin-bottom: 15px;
    }

    #slider-data .slider img {
        width: 100%;
        height: auto;
    }

    
    .col-md-4 {
        width: 100%;
        text-align: center;
    }

    #main-image {
        width: 100%;
        max-width: 300px;
        height: auto;
        margin: 10px auto 20px auto;
        display: block;
    }

    
    .slick-prev, .slick-next {
        width: 30px;
        height: 30px;
    }

    .slick-prev img, .slick-next img {
        width: 100%;
        height: auto;
    }
}
    </style>
</head>

<body>

<div class="container mt-5">

<div class="row">


<div class="col-md-3">

<?php
$i=0;
while($tab=mysqli_fetch_assoc($tab_query)){
?>

<div class="tabs tab-btn <?php if($i==0) echo 'active'; ?>" 
data-tab="<?php echo $tab['tab_name']; ?>">

<span><?php echo $tab['tab_name']; ?></span>

<img src="files/images/plus-01.svg" class="toggle-icon">

</div>

<?php
$i++;
}
?>

</div>


<div class="col-md-5">

<div id="slider-data"></div>

</div>


<div class="col-md-4">

<img id="main-image" class="main-img">

</div>

</div>

</div>
<script>
$(document).ready(function(){

    function loadSlides(tab, container){
        $.ajax({
            url:'ajax/get_slides.php',
            type:'POST',
            data:{tab:tab},
            success:function(data){
                container.html(data);

                container.find('.slider').slick({
                    arrows:true,
                    prevArrow:'<button class="slick-prev"><img src="files/images/arrow-right.svg" style="transform:rotate(180deg)"></button>',
                    nextArrow:'<button class="slick-next"><img src="files/images/arrow-right.svg"></button>'
                });

                
                setTimeout(function(){
                    var img = container.find('.slick-current img').attr('src');
                    $('#main-image').attr('src',img);
                },200);
            }
        });
    }

    
    var firstTab = $('.tab-btn').first().data('tab');
    loadSlides(firstTab, $('#slider-data'));

    $(document).on('click','.tab-btn',function(){
        $('.tab-btn').removeClass('active');
        $(this).addClass('active');

        
        $('.tab-btn .toggle-icon').attr('src','files/images/plus-01.svg');
        $(this).find('.toggle-icon').attr('src','files/images/minus-01.svg');

        var tab = $(this).data('tab');
        loadSlides(tab, $('#slider-data'));
    });

    $(document).on('afterChange','.slider', function(event, slick, currentSlide){
        var img = $(this).find('.slick-current img').attr('src');
        $('#main-image').attr('src',img);
    });

});
</script>
</body>
</html>