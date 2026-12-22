
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>

<body>
    <form action="" method="GET">
        <label for="">name</label>
        <input type="text" name="member" id="">
        <br>
        <label for="">country</label>
        <input type="text" name="mcountry" id="">
        <br>

        <input type="submit" name="register" value="Register">
    </form>

    <?php
        $member = $_GET['member'];
        $country = $_GET['mcountry'];
        echo "Member: " . $member . "<br>";
        echo "Country: " . $country . "<br>";

        <!-- $insert_sql = "INSERT INTO authors (name, country) VALUES ('$member', '$country')";
        if (mysqli_query($conn, $insert_sql)) {
            echo "member added";
        } else {
            echo "Error: " . mysqli_ connect_error();
        }

        mysqli_close($conn); -->
    ?>
    <?php echo 2 + 2; ?>


</body>

</html>