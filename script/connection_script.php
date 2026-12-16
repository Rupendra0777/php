<?php
//echo "Test message";
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "library_db";
$conn = mysqli_connect($servername, $username, $password, $dbname) ;
if (!$conn){
    die("connect failed" . mysqli_connect_error());
}else{
    echo "connected to $dbname"."<br><br>";

}
?>