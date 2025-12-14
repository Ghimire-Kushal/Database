<?php

// Corrected mysqli_connect usage and syntax errors
$connection = mysqli_connect('localhost', 'root', '', 'colleges');

if (!$connection) {
    die('Could not connect to MySQL: ' . mysqli_connect_error());
}

?>

//connectdb.php - create a file name

<?php

DEFINE('DBHOST', 'localhost');
DEFINE('DBUSER', 'root');
DEFINE('DBPASSWORD', '');
DEFINE('DBNAME', 'colleges');

try {
    $connection = mysqli_connect(DBHOST, DBUSER, DBPASSWORD, DBNAME);

    if (!$connection) {
        throw new Exception('Could not connect to MySQL: ' . mysqli_connect_error());
    }
} catch (Exception $e) {
    echo $e->getMessage();
}
echo "# Database" >> README.md
?>