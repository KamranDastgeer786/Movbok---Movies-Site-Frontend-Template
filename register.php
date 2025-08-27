<!DOCTYPE html>
<html lang="en">

<!--Head start-->
<?php
include('layouts/head.php');
?>
<!--Head End-->
<body class="bg-gradient-primary">
<div class="container">
<div class="card o-hidden border-0 shadow-lg my-5">
<div class="card-body p-0">

<div class="row">
<div class="col-lg-5 d-none d-lg-block bg-register-image"></div>
<div class="col-lg-7">
<div class="p-5">
<div class="text-center">
<h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
</div>
<form class="user" action="insert_register.php" method="post">
<div class="form-group row">
<div class="col-sm-6 mb-3 mb-sm-0">
<input type="text" class="form-control form-control-user" id="firstName" name="firstName"  placeholder="First Name">
</div>
<div class="col-sm-6">
<input type="text" class="form-control form-control-user" id="lastName" name="lastName"  placeholder="Last Name">
</div>
</div>
<div class="form-group">
<input type="email" class="form-control form-control-user" id="email" name="email" placeholder="Email Address">
</div>
<div class="form-group row">
<div class="col-sm-6 mb-3 mb-sm-0">
<input type="password" class="form-control form-control-user" id="password " name="password " placeholder="Password">
</div>
<div class="col-sm-6">
<input type="password" class="form-control form-control-user" id="repeatPassword" name="repeatPassword" placeholder="Repeat Password">
</div>
</div>
<a href="login.php" class="btn btn-primary btn-user btn-block">
Register Account
</a>

</form>
<hr>
<div class="text-center">
<a class="small" href="forgot-password.php">Forgot Password?</a>
</div>
<div class="text-center">
<a class="small" href="login.php">Already have an account? Login!</a>
</div>
</div>
</div>
</div>
</div>
</div>
</div>

<script src="vendor/jquery/jquery.min.js" type="90473351e35e2c3962a31531-text/javascript"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js" type="90473351e35e2c3962a31531-text/javascript"></script>

<script type="90473351e35e2c3962a31531-text/javascript" src="vendor/slick/slick.min.js"></script>

<script src="js/osahan.js" type="90473351e35e2c3962a31531-text/javascript"></script>
<script src="../../cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="90473351e35e2c3962a31531-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/v55bfa2fee65d44688e90c00735ed189a1713218998793" integrity="sha512-FIKRFRxgD20moAo96hkZQy/5QojZDAbyx0mQ17jEGHCJc/vi0G2HXLtofwD7Q3NmivvP9at5EVgbRqOaOQb+Rg==" data-cf-beacon='{"rayId":"87c102e13b6240ba","version":"2024.4.0","r":1,"token":"dd471ab1978346bbb991feaa79e6ce5c","b":1}' crossorigin="anonymous"></script>

<!-- Mirrored from askbootstrap.com/preview/movbok/register.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 29 Apr 2024 17:30:18 GMT -->
</html>