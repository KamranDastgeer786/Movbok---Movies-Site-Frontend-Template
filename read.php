<?php
// Array to store movie data
$result_arry = [];
// Array of JSON file names
$jsonFiles = ['movies-1900s.json', 'movies-1910s.json', 'movies-1920s.json', 'movies-1930s.json', 'movies-1940s.json',
'movies-1950s.json', 'movies-1960s.json', 'movies-1970s.json', 'movies-1980s.json', 'movies-1990s.json', 'movies-2000s.json',
'movies-2010s.json', 'movies-2020s.json'];

foreach ($jsonFiles as $file) {
    $content = file_get_contents('json-flies/files/'.$file);
    
    $data = json_decode($content, true);
    
    $result = array_slice($data,0,4);

    $index = explode('.', $file);

    $result_arry[$index[0]] = $result;
}

foreach($result_arry as $result) {

   echo '<div class="row">';

   foreach($result as $row) { ?>


    <div class="col-xl-3 col-md-6 mb-4">
    <div class="card m-card shadow-sm border-0">
        <a href="movies-detail.php">
            <div class="m-card-cover">
                <div class="position-absolute bg-white shadow-sm-sm rounded text-center p-2 m-2 love-box">
                    <h6 class="text-gray-900 mb-0 font-weight-bold"><i class="fas fa-heart text-danger"></i> <?php echo  $row["title"];  ?></h6>
                </div>
                <!-- <img src="../json-flies/<?php echo  $row["thumbnail"];  ?>" class="card-img-top" alt="...">
                <h6 class="text-gray-900 mb-0 font-weight-bold"> <?php echo  $row["thumbnail_width"];  ?></h6>
                <h6 class="text-gray-900 mb-0 font-weight-bold"> <?php echo  $row["thumbnail_height"];  ?></h6> -->
                <img src="img/m1.jpg" class="card-img-top" alt="...">
            </div>
            <div class="card-body p-3">
                <h5 class="card-title text-white mb-1">Jumanji: The Next Level</h5>
                <p class="card-text"><small class="text-white">English</small> <small class="text-danger ml-2"><i class="fas fa-calendar-alt fa-sm"></i><?php echo  $row["years"];  ?></small> </p>
            </div>
        </a>
    </div>
</div>

 <?php  }

   echo '</div>';

}

?>










<?php
                    // Specify the directory path
                    $directory_path = 'C:/xampp/htdocs/movies-frontend/json-flies/files/';

                    // Get the list of JSON files in the directory
                    $files = glob($directory_path . '*.json');

                    // Check if there are any JSON files
                    if ($files) {
                        // Loop through each JSON file
                        foreach ($files as $file) {
                            // Read and parse JSON data
                            $json_data = file_get_contents($file);
                            $movies = json_decode($json_data, true);

                            // Pagination
                            $items_per_page = 24;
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
                            foreach ($movies_to_display as $movie) {
                                // Randomly select a default thumbnail
                                $default_thumbnail = $default_thumbnails[array_rand($default_thumbnails)];
                    ?>


<?php
                            }
                        }
                    }
                    ?>


<!-- Pagination -->
<nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center mt-4">
                        <?php
                        // Calculate the ending page number
                        $ending_page = min($total_pages, 3000);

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
