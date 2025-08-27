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
    ?>

    <div class="d-sm-flex align-items-center justify-content-between mt-4 mb-3 overflow-hidden">
        <h1 class="h5 mb-0 float-left" style="padding-left: 354px; padding-bottom: 28px; padding-top: 39px; font-size: 30px;font-weight: 900;color: black;">Movies</h1>
    </div>

    <?php

    // Default image URLs
    $default_thumbnails = array(
        'img/m1.jpg',
        'img/m2.jpg',
        'img/m3.jpg'
    );

    $genre = isset($_POST['genreList']) ? $_POST['genreList'] : array();

    $json_files = array(
        'json-flies/files/movies-1900s.json',
        'json-flies/files/movies-1910s.json',
        'json-flies/files/movies-1920s.json',
        'json-flies/files/movies-1930s.json',
        'json-flies/files/movies-1940s.json',
        'json-flies/files/movies-1950s.json',
        'json-flies/files/movies-1960s.json',
        'json-flies/files/movies-1970s.json',
        'json-flies/files/movies-1980s.json',
        'json-flies/files/movies-1990s.json',
        'json-flies/files/movies-2000s.json',
        'json-flies/files/movies-2010s.json',
        'json-flies/files/movies-2020s.json'
    );

    // Array to hold all movies
    $movies = array();

    // Loop through each JSON file
    foreach ($json_files as $json_file) {
        // Read and parse JSON data
        $json_data = file_get_contents($json_file);
        $movies_data = json_decode($json_data, true);

        // Merge movies data
        $movies = array_merge($movies, $movies_data);
    }

    $finalMovies = [];

    foreach ($movies as $mov) {
        if (count($mov['genres']) <= 0) {
            continue;
        }
        $common = array_intersect($mov['genres'], $genre);
        if (count($common) > 0) {
            $finalMovies[] = $mov;
        }
    }

    // Display 20 movie cards per page
    $items_per_page = 20;
    $total_movies = count($finalMovies);
    $total_pages = ceil($total_movies / $items_per_page);
    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $offset = ($page - 1) * $items_per_page;
    $movies_to_display = array_slice($finalMovies, $offset, $items_per_page);

    // Display filtered movies without pagination
    ?>
    <!-- Your HTML code with filters and movies display -->
    <div class="col-xl-10 col-lg-10">
        <div class="row list-bp" style="padding-left: 51px; padding-right: 40px; margin-left: 0px; margin-right: 0px; ">
            <div class="row" style="padding-left: 275px;  margin-left: 0px; margin-right: 0px; ">
                <?php foreach ($finalMovies as $movie) : ?>
                    <div class="col-xl-3 col-md-6 mb-4" style="margin-bottom: 2.5rem !important;">
                        <div class="card m-card shadow-sm border-0">
                            <a href="movies-detail.php">
                                <div class="m-card-cover">
                                    <div class="position-absolute bg-white shadow-sm-sm rounded text-center p-2 m-2 love-box">
                                        <h6 class="text-gray-900 mb-0 font-weight-bold" style="font-size: 13px;"><i class="fas fa-heart text-danger"></i> <?php echo $movie["title"]; ?></h6>
                                    </div>
                                    <img src="<?php echo !empty($movie['thumbnail']) ? $movie['thumbnail'] : $default_thumbnails[array_rand($default_thumbnails)]; ?>" class="card-img-top" style="height: 270px;">
                                </div>
                                <div class="card-body p-3">
                                    <p class="card-title text-white mb-1"><small class="text-white"><strong>Genres:</strong> <?php echo implode(', ', $movie['genres']); ?></small></p>
                                    <p class="card-text"><small class="text-danger ml-2"><i class="fas fa-calendar-alt fa-sm"></i> <?php echo $movie['year']; ?></small></p>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- Pagination -->
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center mt-4">
                    <?php
                    // Calculate the ending page number
                    $ending_page = min($total_pages, 10);

                    if ($total_pages > 1) {
                        // Show previous page button
                        if ($page > 1) {
                            echo '<li class="page-item">
                                <a class="page-link" href="?page=' . ($page - 1) . '" aria-label="Previous">
                                    <span aria-hidden="true"> previous</span>
                                </a>
                            </li>';
                        }

                        // Calculate the starting page number
                        $starting_page = max(1, min($total_pages - 9, $page - 4));

                        // Loop through the pages to display pagination links
                        for ($i = $starting_page; $i <= min($total_pages, $starting_page + 9); $i++) {
                            echo '<li class="page-item ' . ($i == $page ? 'active' : '') . '">
                                <a class="page-link" href="?page=' . $i . '">' . $i . '</a>
                            </li>';
                        }

                        // Show next page button
                        if ($page < $total_pages) {
                            echo '<li class="page-item">
                                <a class="page-link" href="?page=' . ($page + 1) . '" aria-label="Next">
                                    <span aria-hidden="true">Next</span>
                                </a>
                            </li>';
                        }
                    }
                    ?>
                </ul>
            </nav>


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