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
        <h1 class="h5 mb-0 float-left" style="padding-left:70px; padding-bottom: 28px; padding-top: 39px; font-size: 30px;font-weight: 900;color: black;">Movies Record Of - 2010 Years</h1>
    </div>

    <div class="row" style="padding-left: 51px; padding-right: 40px; margin-left: 0px; margin-right: 0px; ">
        <?php
        // Include your PHP logic here
        $json_files = array(
            'json-flies/files/movies-2010s.json'
        );
        $movies = array();

        foreach ($json_files as $key => $json_file) {
            if (file_exists($json_file)) {
                $json_data = file_get_contents($json_file);

                if (!empty($json_data)) {
                    $movies_data = json_decode($json_data, true);

                    if (is_array($movies_data)) {
                        // Define 'id' key for each movie and merge arrays
                        foreach ($movies_data as $movie) {
                            $movie['id'] = count($movies) + 1;
                            $movies[] = $movie;
                        }
                    } else {
                        echo "Error: Failed to decode JSON data from file: $json_file";
                    }
                } else {
                    echo "Error: JSON file is empty: $json_file";
                }
            } else {
                echo "Error: JSON file not found: $json_file";
            }
        }

        // Sort movies by 'id' key
        usort($movies, function ($a, $b) {
            return $a['id'] <=> $b['id'];
        });

        // Pagination
        $items_per_page = 30;
        $total_movies = count($movies);
        $total_pages = ceil($total_movies / $items_per_page);
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $offset = ($page - 1) * $items_per_page;
        $movies_to_display = array_slice($movies, $offset, $items_per_page);

        // Default image URLs
        $default_thumbnails = array(
            'img/m1.jpg',
            'img/m2.jpg',
            'img/m3.jpg'
        );

        // Display movies
        foreach ($movies_to_display as $key => $movie) {
            // Randomly select a default thumbnail
            $default_thumbnail = isset($movie['thumbnail']) ? $movie['thumbnail'] : $default_thumbnails[array_rand($default_thumbnails)];
        ?>
            <div class="col-xl-2 col-md-6 mb-4" style="margin-bottom: 2.5rem !important;">
                <div class="card m-card shadow-sm border-0">
                    <a href="movies_detail.php?title=<?php echo urlencode($movie['title']); ?>&year=<?php echo $movie['year']; ?>&cast=<?php echo isset($movie['cast']) ? urlencode(implode(', ', $movie['cast'])) : ''; ?>&genres=<?php echo isset($movie['genres']) ? urlencode(implode(', ', $movie['genres'])) : ''; ?>&extract=<?php echo $movie['extract'] ?? ''; ?>&thumbnail=<?php echo isset($movie['thumbnail']) ? $movie['thumbnail'] : ''; ?>&default_thumbnail=<?php echo $default_thumbnail; ?>" class="card-link">
                        <div class="m-card-cover">
                            <div class="position-absolute bg-white shadow-sm-sm rounded text-center p-2 m-2 love-box">
                                <h6 class="text-gray-900 mb-0 font-weight-bold" style="font-size: 13px;"><i class="fas fa-heart text-danger"></i><?php echo $movie["id"] . ' ' . $movie["title"]; ?></h6>
                            </div>
                            <img src="<?php echo !empty($movie['thumbnail']) ? $movie['thumbnail'] : $default_thumbnail; ?>" class="card-img-top" style="height: 235px;">
                        </div>

                        <div class="card-body p-3">
                            <h5 class="card-title text-white mb-1"><strong>Genres:</strong> <?php echo implode(', ', $movie['genres']); ?></h5>
                            <p class="card-text"><small class="text-danger ml-2"><i class="fas fa-calendar-alt fa-sm"></i> <?php echo $movie['year']; ?></small></p>
                        </div>
                    </a>
                </div>
            </div>
        <?php
        }
        ?>
    </div>

    <div>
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
                            <span aria-hidden="true">Next</span>
                        </a>
                      </li>';
                    }
                }
                ?>
            </ul>
        </nav>

    </div>


    <?php
    //footer start
    include('layouts/footer.php');

    //Script start
    include('layouts/script.php');
    ?>
</body>

</html>