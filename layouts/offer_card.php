<?php $base_url = "http://" . $_SERVER['SERVER_NAME'] . '/'; ?>
<div class="container">
    <div class="d-sm-flex align-items-center justify-content-between mt-5 mb-3 overflow-hidden">
        <h1 class="h5 mb-0 float-left">Comedy & Adventure Movies</h1>
        <a href="<?php echo $base_url; ?>movies-frontend/movies.php" class="d-sm-inline-block text-xs float-right">View All <i class="fas fa-eye fa-sm"></i></a>
    </div>
    <div class="row">
        <?php
        // Include your PHP logic here
        $json_files = array(
            'json-flies/files/movies-1920s.json'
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

        // Limiting to 8 cards
        $movies_to_display = array_slice($movies, 0, 8);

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
            <div class="col-xl-3 col-md-4 mb-4">
                <div class="card m-card shadow-sm border-0">
                <a href="movies_detail.php?title=<?php echo urlencode($movie['title']); ?>&year=<?php echo $movie['year']; ?>&cast=<?php echo isset($movie['cast']) ? urlencode(implode(', ', $movie['cast'])) : ''; ?>&genres=<?php echo isset($movie['genres']) ? urlencode(implode(', ', $movie['genres'])) : ''; ?>&extract=<?php echo $movie['extract'] ?? ''; ?>&thumbnail=<?php echo isset($movie['thumbnail']) ? $movie['thumbnail'] : ''; ?>&default_thumbnail=<?php echo $default_thumbnail; ?>" class="card-link">
                        <div class="m-card-cover">
                            <div class="position-absolute bg-white shadow-sm-sm rounded text-center p-2 m-2 love-box">
                                <h6 class="text-gray-900 mb-0 font-weight-bold" style="font-size: 13px;"><i class="fas fa-heart text-danger"></i> <?php echo $movie["id"] . ' ' . $movie["title"]; ?></h6>
                            </div>
                            <img src="<?php echo isset($movie['thumbnail']) ? $movie['thumbnail'] : $default_thumbnail; ?>" class="card-img-top" style="height: 272px;">
                        </div>

                        <div class="card-body p-3">
                            <h5 class="card-title text-white mb-1"><strong>Genres:</strong> <?php echo implode(', ', $movie['genres']); ?></h5>
                            <p class="card-text cast text-white"><strong>Cast:</strong> <?php echo implode(', ', $movie['cast']); ?></p>
                        </div>
                    </a>
                </div>
            </div>
        <?php
        }
        ?>
    </div>