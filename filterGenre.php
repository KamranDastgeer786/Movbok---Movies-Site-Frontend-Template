<?php

$genre = $_POST['genreList'];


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

echo "<pre>";
print_r($finalMovies);
die;
