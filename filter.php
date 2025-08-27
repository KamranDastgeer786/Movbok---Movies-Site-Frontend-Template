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

                <?php foreach ($filteredMovies as $movie) : ?>
                    <div class="col-xl-2 col-md-6 mb-4">
                        <div class="card m-card shadow-sm border-0">
                            <a href="movies-detail.php">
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

                    

                <?php endforeach; ?>
            </div>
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