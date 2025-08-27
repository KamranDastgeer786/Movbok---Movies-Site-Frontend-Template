<?php $base_url = "http://" . $_SERVER['SERVER_NAME'] . '/'; ?>


<div class="row">
    <?php
    // Read and parse JSON data from movies-1900s.json
    $json_data = file_get_contents('json-flies/files/movies-1920s.json');
    $movies = json_decode($json_data, true);

    // Limiting to 8 cards
    $movies_to_display = array_slice($movies, 0, 8);

    // Default image URLs
    $default_thumbnails = array(
        'img/m1.jpg',
        'img/m2.jpg',
        'img/m3.jpg'
    );

    // Display movies
    foreach ($movies_to_display as $movie) {
        // Randomly select a default thumbnail
        $default_thumbnail = $default_thumbnails[array_rand($default_thumbnails)];
    ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card m-card shadow-sm border-0">
                <a href="movies-detail.php">
                    <div class="m-card-cover">
                        <div class="position-absolute bg-white shadow-sm-sm rounded text-center p-2 m-2 love-box">
                            <h6 class="text-gray-900 mb-0 font-weight-bold"><i class="fas fa-heart text-danger"></i> <?php echo $movie["title"]; ?></h6>
                        </div>
                        <img src="<?php echo !empty($movie['thumbnail']) ? $movie['thumbnail'] : $default_thumbnail; ?>" class="card-img-top" style="height: 315px;">
                    </div>
                    <div class="card-body p-3">
                        <h5 class="card-title text-white mb-1">Jumanji: The Next Level</h5>
                        <p class="card-text"><small class="text-danger ml-2"><i class="fas fa-calendar-alt fa-sm"></i> <?php echo $movie["year"]; ?></small></p>
                        <!-- <p class="card-text"><small class="text-white">English</small> <small class="text-danger ml-2"><i class="fas fa-calendar-alt fa-sm"></i><?php echo  $row["years"];  ?></small> </p> -->
                    </div>
                </a>
            </div>
        </div>
    <?php
    }
    ?>
</div>

</div>