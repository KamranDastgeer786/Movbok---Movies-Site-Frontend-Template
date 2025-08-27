<?php $base_url = "http://" . $_SERVER['SERVER_NAME'] . '/'; ?>
<div class="container">

    <div class="d-sm-flex align-items-center justify-content-between mt-5 mb-3 overflow-hidden">
        <h1 class="h5 mb-0 float-left">Movies</h1>
        <a href="#" class="float-right d-sm-inline-block btn btn-sm btn-primary shadow-sm-sm">Reset Filters <i class="fas fa-times fa-sm text-white-50"></i></a>
    </div>

    <div class="row">
        <div class="col-xl-3 col-lg-4">
            <div class="filters mobile-filters shadow-sm rounded bg-white mb-4 d-none d-block d-md-none">
                <div class="border-bottom">
                    <a class="h6 font-weight-bold text-dark d-block m-0 p-3" data-toggle="collapse" href="#mobile-filters" role="button" aria-expanded="false" aria-controls="mobile-filters">Filter By <i class="fas fa-angle-down float-right mt-1"></i></a>
                </div>
                <div id="mobile-filters" class="filters-body collapse multi-collapse">
                    <div id="accordion">
                        <div class="filters-card border-bottom p-3">
                            <div class="filters-card-header" id="headingOffer">
                                <h6 class="mb-0">
                                    <a href="#" class="btn-link" data-toggle="collapse" data-target="#collapseSort" aria-expanded="true" aria-controls="collapseSort">
                                        Sort by Products <i class="fas fa-angle-down float-right"></i>
                                    </a>
                                </h6>
                            </div>
                            <div id="collapseSort" class="collapse" aria-labelledby="headingOffer" data-parent="#accordion">
                                <div class="filters-card-body card-shop-filters">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="osahan111">
                                        <label class="custom-control-label" for="osahan111">Relevance </label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="osahan112">
                                        <label class="custom-control-label" for="osahan112">Price (Low to High)
                                        </label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="osahan113">
                                        <label class="custom-control-label" for="osahan113">Price (High to Low)
                                        </label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="osahan114">
                                        <label class="custom-control-label" for="osahan114">Discount (High to Low)
                                        </label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="osahan115">
                                        <label class="custom-control-label" for="osahan115">Name (A to Z)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="filters-card border-bottom p-3">
                            <div class="filters-card-header" id="headingTwo">
                                <h6 class="mb-0">
                                    <a href="#" class="btn-link" data-toggle="collapse" data-target="#collapsetwo" aria-expanded="true" aria-controls="collapsetwo">
                                        Genre
                                        <i class="fas fa-angle-down float-right"></i>
                                    </a>
                                </h6>
                            </div>
                            <div id="collapsetwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                <div class="filters-card-body card-shop-filters">
                                    <form class="filters-search mb-3">
                                        <div class="form-group">
                                            <i class="fas fa-search"></i>
                                            <input type="text" class="form-control" placeholder="Start typing to search...">
                                        </div>
                                    </form>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="osahan116">
                                        <label class="custom-control-label" for="osahan116">Action <small class="text-black-50">156</small></label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="osahan117">
                                        <label class="custom-control-label" for="osahan117">Adventure <small class="text-black-50">120</small></label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="osahan118">
                                        <label class="custom-control-label" for="osahan118">Animation <small class="text-black-50">130</small></label>
                                    </div>
                                    <div class="mt-2"><button type="submit" form="form1" value="Submit">Filter</button></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="filters shadow-sm rounded bg-white mb-3 d-none d-sm-none d-md-block">
                <div class="filters-header border-bottom p-3">
                    <h6 class="m-0 text-dark">Filter By</h6>
                </div>
                <div class="filters-body">
                    <div id="accordion">
                        <div class="filters-card border-bottom p-3">
                            <div class="filters-card-header" id="headingTwo">
                                <h6 class="mb-0">
                                    <a href="#" class="btn-link" data-toggle="collapse" data-target="#collapsetwo" aria-expanded="true" aria-controls="collapsetwo">
                                        Genre
                                        <i class="fas fa-angle-down float-right"></i>
                                    </a>
                                </h6>
                            </div>
                            <div id="collapsetwo" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordion">
                                <div class="filters-card-body card-shop-filters">
                                    <form class="filters-search mb-3">
                                        <div class="form-group">
                                            <i class="fas fa-search"></i>
                                            <input type="text" class="form-control" placeholder="Start typing to search...">
                                        </div>
                                    </form>
                                    <form class="filters-search mb-3" method="POST" action="genere_filter.php">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" value="Drama" name="genreList[]" id="osahan11q">
                                            <label class="custom-control-label" for="osahan11q">Drama <small class="text-black-50">156</small></label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="osahan11w" value="Romance" name="genreList[]">
                                            <label class="custom-control-label" for="osahan11w">Romance <small class="text-black-50">120</small></label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="osahan11e" value="Comedy" name="genreList[]">
                                            <label class="custom-control-label" for="osahan11e">Comedy <small class="text-black-50">130</small></label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="osahan11r" value="Horror" name="genreList[]">
                                            <label class="custom-control-label" for="osahan11r">Horror <small class="text-black-50">120</small></label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="osahan11y" value="Fantasy" name="genreList[]">
                                            <label class="custom-control-label" for="osahan11y"> Fantasy <small class="text-black-50">111</small></label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="osahan11u" value="Historical" name="genreList[]">
                                            <label class="custom-control-label" for="osahan11u"> Historical <small class="text-black-50">95</small></label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="osahan11i" value="Musical" name="genreList[]">
                                            <label class="custom-control-label" for="osahan11i">Musical <small class="text-black-50">50</small></label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="osahan11p" value="Crime" name="genreList[]">
                                            <label class="custom-control-label" for="osahan11p"> Crime<small class="text-black-50">32</small></label>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="osahan11po" value="War" name="genreList[]">
                                            <label class="custom-control-label" for="osahan11po"> War <small class="text-black-50">156</small></label>
                                        </div>
                                        <div class="mt-2"><button type="submit" value="Submit">Filter</button></div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-9 col-lg-8">

            <div class="row list-bp">

                <div class="row" style="padding-left: 51px; padding-right: 40px; margin-left: 0px; margin-right: 0px; ">
                    <?php
                    // Include your PHP logic here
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
                    $items_per_page = 12;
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
                        <div class="col-xl-3 col-md-6 mb-4" style="margin-bottom: 2.5rem !important;">
                            <div class="card m-card shadow-sm border-0">
                                <a href="movies_detail.php?title=<?php echo urlencode($movie['title']); ?>&year=<?php echo $movie['year']; ?>&cast=<?php echo isset($movie['cast']) ? urlencode(implode(', ', $movie['cast'])) : ''; ?>&genres=<?php echo isset($movie['genres']) ? urlencode(implode(', ', $movie['genres'])) : ''; ?>&extract=<?php echo $movie['extract'] ?? ''; ?>&thumbnail=<?php echo isset($movie['thumbnail']) ? $movie['thumbnail'] : ''; ?>&default_thumbnail=<?php echo $default_thumbnail; ?>" class="card-link">
                                    <div class="m-card-cover">
                                        <div class="position-absolute bg-white shadow-sm-sm rounded text-center p-2 m-2 love-box">
                                            <h6 class="text-gray-900 mb-0 font-weight-bold" style="font-size: 11px; font-family: sans-serif;"><i class="fas fa-heart text-danger"></i><?php echo $movie["id"] . ' ' . $movie["title"]; ?></h6>
                                        </div>
                                        <img src="<?php echo isset($movie['thumbnail']) ? $movie['thumbnail'] : $default_thumbnail; ?>" class="card-img-top" style="height: 235px;">
                                    </div>
                                    <div class="card-body p-3">
                                        <h5 class="card-title text-white mb-1"><strong>Genres:</strong> <?php echo isset($movie['genres']) ? implode(', ', $movie['genres']) : ''; ?></h5>
                                        <p class="card-text"><small class="text-white">English</small> <small class="text-danger ml-2"><i class="fas fa-calendar-alt fa-sm"></i><?php echo $movie['year']; ?></small> </p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
                <!-- Pagination -->
                <nav aria-label="Page navigation" style="padding-left: 215px; padding-bottom: 100px;">
                    <ul class="pagination justify-content-center mt-4">
                        <?php
                        // Include pagination logic here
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
        </div>
    </div>
</div>
</div>