<?php 
require_once "connection_script.php";

// SQL query selecting your three specific fields
$query = "SELECT author_id, name, country FROM authors";   
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Connect failed: " . mysqli_error($conn));
} else {
    echo "Data retrieved successfully <br><br>";
}

echo "Select returned " . mysqli_num_rows($result) . " rows.<br><br>";

// Check if results exist
if (mysqli_num_rows($result) > 0) {
    // Output data of each row
    while ($row = mysqli_fetch_assoc($result)) {
        echo "Author ID: " . $row["author_id"] . 
             " - Name: " . $row["name"] . 
             " - Country: " . $row["country"] . "<br>";
    }
} else {
    echo "0 results";
}

// Close connection
mysqli_close($conn);
?>
