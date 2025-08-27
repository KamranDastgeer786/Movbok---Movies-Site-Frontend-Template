<?php $base_url = "http://" . $_SERVER['SERVER_NAME'] . '/'; ?>
<?php
// Function to load movie data from a specific JSON file
function loadMoviesFromFile($filePath)
{
    if (file_exists($filePath)) {
        $jsonData = file_get_contents($filePath);
        return json_decode($jsonData, true);
    }
    return [];
}

// Load all movies from the specified years
function loadAllMovies()
{
    $years = range(1900, 2020, 10);
    $movies = [];

    foreach ($years as $year) {
        $filePath = "json-flies/files/movies-{$year}s.json";
        $movies = array_merge($movies, loadMoviesFromFile($filePath));
    }

    return $movies;
}

// Function to filter movies based on search criteria
function filterMovies($movies, $title, $year)
{
    // If the year is within the range 1901-1919 or 2000, load all movies for that year
    if (($year >= 1901 && $year <= 1919) || $year == 2000) {
        $filePath = "json-flies/files/movies-{$year}s.json";
        return loadMoviesFromFile($filePath);
    }

    return array_filter($movies, function ($movie) use ($title, $year) {
        $titleMatch = empty($title) || stripos($movie['title'], $title) !== false;
        $yearMatch = empty($year) || stripos($movie['year'], $year) !== false;
        return $titleMatch && $yearMatch;
    });
}

// Load all movies
$allMovies = loadAllMovies();

// Get search parameters from the POST request
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$year = isset($_POST['year']) ? trim($_POST['year']) : '';

// Filter movies based on search criteria
$filteredMovies = filterMovies($allMovies, $title, $year);

// Pagination
$items_per_page = 24;
$total_movies = count($filteredMovies);
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $items_per_page;
$movies_to_display = array_slice($filteredMovies, $offset, $items_per_page);

// Default image URLs
$default_thumbnails = array(
    'img/m1.jpg',
    'img/m2.jpg',
    'img/m3.jpg'
);
?>


<!DOCTYPE html>
<html lang="en">
<!--Head start-->
<?php
include('layouts/head.php');
?>
<!--Head End-->

<body>
    <!-- Include the navbar -->
    <?php include('layouts/navbar.php'); ?>

    <div class="container mt-5">
        <h1 class="mb-4">Search Results</h1>


        <?php if (!empty($filteredMovies)) : ?>
            <div class="row">

                <?php
                $count = 0;
                foreach ($movies_to_display as $movie) :
                    // Randomly select a default thumbnail
                    $default_thumbnail = $default_thumbnails[array_rand($default_thumbnails)];
                ?>
                    <div class="col-xl-2 col-md-6 mb-4">
                        <div class="card m-card shadow-sm border-0">
                            <a href="movies_detail.php?title=<?php echo urlencode($movie['title']); ?>&year=<?php echo $movie['year']; ?>&cast=<?php echo isset($movie['cast']) ? urlencode(implode(', ', $movie['cast'])) : ''; ?>&genres=<?php echo isset($movie['genres']) ? urlencode(implode(', ', $movie['genres'])) : ''; ?>&extract=<?php echo $movie['extract'] ?? ''; ?>&thumbnail=<?php echo isset($movie['thumbnail']) ? $movie['thumbnail'] : ''; ?>&default_thumbnail=<?php echo $default_thumbnail; ?>" class="card-link">
                                <div class="m-card-cover">
                                    <div class="position-absolute bg-white shadow-sm-sm rounded text-center p-2 m-2 love-box">
                                        <h6 class="text-gray-900 mb-0 font-weight-bold" style="font-size: 13px;"><i class="fas fa-heart text-danger"></i> <?php echo $movie["title"]; ?></h6>
                                    </div>
                                    <img src="<?php echo !empty($movie['thumbnail']) ? $movie['thumbnail'] : $default_thumbnail; ?>" class="card-img-top" style="height: 235px;">
                                </div>
                                <div class="card-body p-3">
                                    <p class="card-text"><small class="text-white"><strong>Genres:</strong> <?php echo implode(', ', $movie['genres']); ?></small></p>
                                    <p class="card-text"><small class="text-danger ml-2"><i class="fas fa-calendar-alt fa-sm"></i> <?php echo $movie['year']; ?></small></p>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php
                    $count++;
                endforeach;
                ?>
            </div>

            <!-- Pagination -->
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center mt-4">
                    <?php
                    $total_pages = ceil($total_movies / $items_per_page);
                    // Show previous page button
                    if ($page > 1) {
                        echo '<li class="page-item">
                            <a class="page-link" href="?page=' . ($page - 1) . '" aria-label="Previous">
                                <span aria-show="true"> previous</span>
                            </a>
                          </li>';
                    }

                    // Calculate the starting page number
                    $starting_page = max(1, min($total_pages - 9, $page - 4));

                    // Loop through the pages to display pagination links
                    for ($i = $starting_page; $i <= min($total_pages, $starting_page + 9); $i++) {
                    ?>
                        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php
                    }

                    // Show next page button
                    if ($page < $total_pages) {
                        echo '<li class="page-item">
                            <a class="page-link" href="?page=' . ($page + 1) . '" aria-label="Next">
                                <span aria-show="true">Next</span>
                            </a>
                          </li>';
                    }
                    ?>
                </ul>
            </nav>
        <?php else : ?>
            <p>No movies found for the given search criteria.</p>
        <?php endif; ?>


    </div>

    <?php

    //footer start
    include('layouts/footer.php');

    //Script start
    include('layouts/script.php');
    ?>
</body>

</html>