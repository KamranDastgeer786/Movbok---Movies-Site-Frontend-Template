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

    //Movies card Start
    include('layouts1/movie_card1.php');

   //footer start
   include('layouts/footer.php');

   //Script start
   include('layouts/script.php');
  ?>
</body>
</html>