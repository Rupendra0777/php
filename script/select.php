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

mysqli_data_seek($result, 0);
?>
<body>
    <table border="1" cellpadding="5">
        <tr>
            <td>Author id </td>
            <td>name</td>
            <td>country</td>
            
        </tr>
       
        <?php
            while ($row = mysqli_fetch_assoc($result)){
                echo "<tr>";
                    echo "<td>" . $row["author_id"] . "</td>";
                    echo "<td>" . $row["name"] . "</td>";
                    echo "<td>" . $row["country"] . "</td>";
                 echo "</tr>";
            }
        ?>
    </table>
</body>
<?php
// Close connection
mysqli_close($conn);
?>
