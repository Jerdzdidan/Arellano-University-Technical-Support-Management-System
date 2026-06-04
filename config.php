<?php
// define database connection
define('DB_SERVER', '127.0.0.1');
define('DB_USERNAME', 'Jerdan');
define('DB_PASSWORD', 'Gondayao');
define('DB_NAME', 'itc127-cs2a-2025');

// attempt to connect to the database
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// checking if connection is unsuccessful
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

// set timezone
date_default_timezone_set('Asia/Manila');
?>