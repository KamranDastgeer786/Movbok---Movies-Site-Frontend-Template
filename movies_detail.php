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
    ?>
    <div class="cover-pic">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <?php
                    // Retrieve movie details from query parameters
                    $title = isset($_GET['title']) ? $_GET['title'] : '';
                    $year = isset($_GET['year']) ? $_GET['year'] : '';
                    $cast = isset($_GET['cast']) ? $_GET['cast'] : '';
                    $genres = isset($_GET['genres']) ? $_GET['genres'] : '';
                    $thumbnail = isset($_GET['thumbnail']) ? $_GET['thumbnail'] : '';
                    $images = isset($_GET['images']) ? $_GET['images'] : '';
                    $extract = isset($_GET['extract']) ? $_GET['extract'] : '';

                    // URL decode cast and genres
                    $cast = urldecode($cast);
                    $genres = urldecode($genres);

                    // Check if cast and genres are empty
                    if (empty($cast)) {
                        $cast = "N/A";
                    }

                    if (empty($genres)) {
                        $genres = "N/A";
                    }

                    // URL decode cast and genres
                    $cast = urldecode($cast);
                    $genres = urldecode($genres);

                    // Check if cast and genres are empty
                    if (empty($cast)) {
                        $cast = "N/A";
                    }

                    if (empty($genres)) {
                        $genres = "N/A";
                    }

                    // Define default thumbnail images
                    $default_thumbnails = array(
                        'img/m1.jpg',
                        'img/m2.jpg',
                        'img/m3.jpg'
                    );


                    // Randomly select a default thumbnail
                    $default_thumbnail = $default_thumbnails[array_rand($default_thumbnails)];
                    ?>
                    <div class="position-absolute bg-white shadow-sm-sm rounded text-center p-2 mt-4 love-box">
                        <h6 class="text-gray-900 mb-0 font-weight-bold"><i class="fas fa-heart text-danger"></i> 50%</h6>
                        <small class="text-muted">8,784</small>
                    </div>
                </div>
            </div>
        </div>
        <img src="<?php echo !empty($thumbnail) ? $thumbnail : $default_thumbnail; ?>" class="img-fluid rounded" alt="..." style="width: 100%; height: 435px;">
    </div>
    <div class="container">
        <div class="row mb-4 pb-2 list-bp">
            <div class="col-xl-3 col-lg-3">


                <div class="bg-white p-3 widget shadow-sm rounded mb-4">
                    <img src="<?php echo !empty($thumbnail) ? $thumbnail : $default_thumbnail; ?>" class="img-fluid rounded" alt="...">
                    <h1 class="h6 mb-0 mt-3 font-weight-bold text-gray-900">Title</h1>
                    <p><?php echo $title; ?></p>
                    <h1 class="h6 mb-0 mt-3 font-weight-bold text-gray-900">Year</h1>
                    <p><?php echo $year; ?></p>
                    <h1 class="h6 mb-0 mt-3 font-weight-bold text-gray-900">Cast</h1>
                    <p><?php echo $cast; ?></p>
                    <h1 class="h6 mb-0 mt-3 font-weight-bold text-gray-900">Genres</h1>
                    <p><?php echo $genres; ?></p>
                </div>
            </div>
            <div class="col-xl-9 col-lg-9">
                <div class="bg-white info-header shadow-sm rounded mb-4">
                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                        <div>
                            <h3 class="mb-0 mt-0 font-weight-bold"><?php echo $title; ?><small><?php echo $year; ?></small></h3>
                            <p class="mb-0 text-gray-800"><small class="text-muted"><i class="fas fa-film fa-fw fa-sm mr-1"></i> Action / Adventure / Science Fiction / 3D</small></p>
                        </div>
                        <div>
                            <a href="#" class="d-sm-inline-block btn btn-primary shadow-sm-sm"><i class="fas fa-share-alt"></i></a>
                            <a href="#" class="d-sm-inline-block btn btn-danger shadow-sm-sm"> Add to Watchlist <i class="fas fa-plus fa-sm  ml-1"></i></a>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-3 px-3">
                        <div>
                            <a href="#" class="btn btn-sm btn-primary btn-circle">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="btn btn-sm btn-danger btn-circle">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="#" class="btn btn-sm btn-warning btn-circle">
                                <i class="fab fa-snapchat-ghost"></i>
                            </a>
                            <a href="#" class="btn btn-sm btn-info btn-circle">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-3 widget shadow-sm rounded mb-4">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">extract</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <p><?php echo $extract; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <?php
    //footer start
    include('layouts/footer.php');

    //Script start
    include('layouts/script.php');
    ?>
</body>

</html>