<?php

// Database connection parameters
$servername = 'localhost';
$username = 'root';
$password = '';
$database = 'movies_site';

// Function to establish database connection
function connectToDatabase($servername, $username, $password, $database) {
    $conn = new mysqli($servername, $username, $password, $database);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}

// Function to insert data into the database
function insertData($conn, $tableName, $moviesData) {
    $stmt = $conn->prepare("INSERT INTO $tableName (title, years, cast, genres, href, extract, thumbnail, thumbnail_width, thumbnail_height) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($moviesData as $item) {
        $title = $item['title'];
        $year = $item['year'];
        $cast = serialize($item['cast']);
        $genres = serialize($item['genres']);
        $href = isset($item['href']) ? serialize($item['href']) : null;
        $extract = isset($item['extract']) ? serialize($item['extract']) : null;
        $thumbnail = isset($item['thumbnail']) ? serialize($item['thumbnail']) : null;
        $thumbnail_width = isset($item['thumbnail_width']) ? $item['thumbnail_width'] : null;
        $thumbnail_height = isset($item['thumbnail_height']) ? $item['thumbnail_height'] : null;

        $stmt->bind_param("ssssssiii", $title, $year, $cast, $genres, $href, $extract, $thumbnail, $thumbnail_width, $thumbnail_height);
        // Execute the SQL statement
        $stmt->execute();
        ini_set('max_execution_time', 300);
        
    }

    $stmt->close();
}

// Function to import data from JSON files in a directory
function importFromJsonFiles($directory, $conn, $tableName) {
    $jsonFiles = glob("$directory/*.json");

    foreach ($jsonFiles as $file) {
        $jsonData = file_get_contents($file);
        $moviesData = json_decode($jsonData, true);
        insertData($conn, $tableName, $moviesData);
    }
}

// Main script
$conn = connectToDatabase($servername, $username, $password, $database);
$tableName = "movies"; // Fixed table name
$directory = "./files"; // Replace with your directory path
importFromJsonFiles($directory, $conn, $tableName);
$conn->close();

echo "Data imported successfully.";

?>
