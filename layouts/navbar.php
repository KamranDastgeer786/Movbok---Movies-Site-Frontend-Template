<?php $base_url = "http://" . $_SERVER['SERVER_NAME'] . '/'; ?>
<nav class="navbar navbar-expand navbar-dark topbar static-top shadow-sm bg-dark osahan-nav-top">
    <div class="container">

        <a class="navbar-brand" href="index.php"><img src="img/logo.png" alt></a>

        <form class="d-none d-sm-inline-block form-inline mr-auto my-2 my-md-0 mw-100 navbar-search" method="POST" action="search_filter.php">
            <div class="input-group">
                <input type="text" class="form-control bg-white border-0 small" name="title" placeholder="Search for Movies by Title..." aria-label="Search" aria-describedby="basic-addon2">
                <input type="hidden" class="form-control bg-white border-0 small" name="year" id="selected-year" value="">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit" value="submit">
                        <i class="fas fa-search fa-sm"></i>
                    </button>
                </div>
            </div>
        </form>


        <ul class="navbar-nav ml-auto">

            <!-- <li class="nav-item dropdown no-arrow d-sm-none">
                <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-search fa-fw"></i>
                </a>

                <div class="dropdown-menu dropdown-menu-right p-3 shadow-sm animated--grow-in" aria-labelledby="searchDropdown">
                    <form class="form-inline mr-auto w-100 navbar-search" method="POST" action="search_filter.php">
                        <div class="input-group">
                            <input type="text" class="form-control bg-white border-0 small" name="title" placeholder="Search for Movies by Title..." aria-label="Search" aria-describedby="basic-addon2">
                            <input type="hidden" class="form-control bg-white border-0 small" name="year" id="selected-year" value="" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit" value="submit">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </li> -->

            <li class="nav-item no-arrow mx-1">
                <a class="nav-link" href="<?php echo $base_url; ?>movies-frontend/offers.php">
                    <i class="fas fa-fire fa-fw"></i>

                    <span class="badge badge-danger bg-gradient-danger">NEW</span>
                </a>
            </li>
            <li class="nav-item dropdown no-arrow mx-1">
                <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-bell fa-fw"></i>

                    <span class="badge badge-danger badge-counter">8+</span>
                </a>

                <div class="dropdown-list dropdown-menu dropdown-menu-right shadow-sm animated--grow-in" aria-labelledby="alertsDropdown">
                    <h6 class="dropdown-header">
                        Alerts
                    </h6>
                    <a class="dropdown-item d-flex align-items-center" href="#">
                        <div class="mr-3">
                            <div class="icon-circle bg-primary text-white">
                                KN
                            </div>
                        </div>
                        <div>
                            <div class="small text-gray-500">December 12, 2019</div>
                            <span class="font-weight-bold">Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                            </span>
                        </div>
                    </a>
                    <a class="dropdown-item d-flex align-items-center" href="#">
                        <div class="dropdown-list-image mr-3">
                            <img class="rounded-circle w-60" src="img/s1.png" alt>
                            <div class="status-indicator bg-success"></div>
                        </div>
                        <div>
                            <div class="text-truncate">Duis vel est sit amet ipsum egestas efficitur.</div>
                            <div class="small text-gray-500">Gurdeep Osahan · 58m</div>
                        </div>
                    </a>
                    <a class="dropdown-item d-flex align-items-center" href="#">
                        <div class="dropdown-list-image mr-3">
                            <img class="rounded-circle w-60" src="img/s2.png" alt>
                            <div class="status-indicator"></div>
                        </div>
                        <div>
                            <div class="text-truncate">Pellentesque euismod diam sit amet nibh molestie, imperdiet feugiat mi feugiat.</div>
                            <div class="small text-gray-500">Jae Chun · 1d</div>
                        </div>
                    </a>
                    <a class="dropdown-item d-flex align-items-center" href="#">
                        <div class="dropdown-list-image mr-3">
                            <img class="rounded-circle w-60" src="img/s3.png" alt>
                            <div class="status-indicator bg-warning"></div>
                        </div>
                        <div>
                            <div class="text-truncate">Quisque ac justo bibendum nunc fringilla pharetra nec sit amet mauris.</div>
                            <div class="small text-gray-500">Morgan Alvarez · 2d</div>
                        </div>
                    </a>
                    <a class="dropdown-item d-flex align-items-center" href="#">
                        <div class="mr-3">
                            <div class="icon-circle bg-success">
                                <i class="fas fa-donate text-white"></i>
                            </div>
                        </div>
                        <div>
                            <div class="small text-gray-500">December 7, 2019</div>
                            Sed aliquet nibh nec odio congue, in condimentum massa dapibus.
                        </div>
                    </a>
                    <a class="dropdown-item d-flex align-items-center" href="#">
                        <div class="mr-3">
                            <div class="icon-circle bg-warning">
                                <i class="fas fa-exclamation-triangle text-white"></i>
                            </div>
                        </div>
                        <div>
                            <div class="small text-gray-500">December 2, 2019</div>
                            Pellentesque sit amet nunc consectetur, porta sapien a, bibendum dolor.
                        </div>
                    </a>
                    <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
                </div>
            </li>

            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle pr-0" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="mr-2 d-none d-lg-inline text-white small">Askbootstrap</span>
                    <img class="img-profile rounded-circle" src="img/s4.png">
                </a>

                <div class="dropdown-menu dropdown-menu-right shadow-sm animated--grow-in" aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/profile.php">
                        <i class="fas fa-user-circle fa-sm fa-fw mr-2 text-gray-400"></i>
                        Profile
                    </a>
                    <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/profile.php">
                        <i class="fas fa-heart fa-sm fa-fw mr-2 text-gray-400"></i>
                        Watchlist
                    </a>
                    <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/profile.php">
                        <i class="fas fa-list-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                        Your Lists
                    </a>
                    <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/profile.php">
                        <i class="fas fa-cog fa-sm fa-fw mr-2 text-gray-400"></i>
                        Account Settings
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                        Logout
                    </a>
                </div>
            </li>
        </ul>
    </div>
</nav>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark osahan-nav-mid">
    <div class="container">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $base_url; ?>movies-frontend/index.php">
                    <i class="fa-solid fa-house"></i>
                    <span>Home</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $base_url; ?>movies-frontend/movies.php">
                    <i class="fas fa-fw fa-film"></i>
                    <span>Movies</span></a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownPortfolio" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Years list</a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownPortfolio">
                    <?php
                    $years = range(1900, 2020, 10);
                    foreach ($years as $year) {
                        echo '<a class="dropdown-item" href="#" onclick="setSelectedYear(\'' . $year . '\')">' . $year . '</a>';
                    }
                    ?>
                    <div id="selectedYearContainer"></div>
                </div>
            </li>
            <script>
                function setSelectedYear(year) {
                    document.getElementById('selected-year').value = year;
                    document.querySelector('.navbar-search').submit();
                }
            </script>

            <li class="nav-item">
                <a class="nav-link" href="<?php echo $base_url; ?>movies-frontend/events.php">
                    <i class="fas fa-fw fa-glass-cheers"></i>
                    <span>Events</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $base_url; ?>movies-frontend/people.php">
                    <i class="fas fa-fw fa-users"></i>
                    <span>People</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $base_url; ?>movies-frontend/sports.php">
                    <i class="fas fa-fw fa-futbol"></i>
                    <span>Sports</span></a>
            </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_url; ?>movies-frontend/offers.php">
                        Offers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_url; ?>movies-frontend/about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_url; ?>movies-frontend/contact.php">Contact</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownPortfolio" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Pages
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownPortfolio">
                        <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/movies.php">Movies</a>
                        <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/movies-detail.php">Movie Detail</a>
                        <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/events.php">Events</a>
                        <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/events-detail.php">Event Detail</a>
                        <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/people.php">People</a>
                        <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/people-detail.php">People Detail</a>
                        <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/sports.php">Sports</a>
                        <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/sports-detail.php">Sport Detail</a>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownBlog" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Other Pages
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownBlog">
                        <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/login.php">Login</a>
                        <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/register.php">Register</a>
                        <a class="dropdown-item" href="forgot-password.php">Forgot Password</a>
                        <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/faq.php">FAQ</a>
                        <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/404.php">404 Page</a>
                        <a class="dropdown-item" href="<?php echo $base_url; ?>movies-frontend/blank.php">Blank Page</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>