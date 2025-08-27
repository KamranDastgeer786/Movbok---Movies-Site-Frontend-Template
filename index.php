<?php $base_url = "http://" . $_SERVER['SERVER_NAME'] . '/'; ?>
<!DOCTYPE html>
<html lang="en">

<!--Head start-->
<?php
include('layouts/head.php');
?>
<!--Head End-->
<body>
    <?php
     //Navbar Start
     include('layouts/navbar.php');

     //Osahan-slider Start
     include('layouts/osahan_slider.php');

     // Offer card Start
     include('layouts/offer_card.php');

     //Movies card Start
     include('layouts/movie_card.php');

     //Collection Slider Start
     //include('layouts/collection_slider.php');

     //Events card Start
     include('layouts/event_card.php');

     // Sport card Start
     include('layouts/sport_card.php');

     //footer start
     include('layouts/footer.php');

     //Script start
     include('layouts/script.php');
    ?>
</body>
</html>

