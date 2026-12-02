<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $user="admin"   
    if($user=="admin"){
        include "admin.php";
    }elseif{
        include "userPage.php"; 
        //required 
    }else{
        include "landingPage.php";
    }   
    echo"login successful";
    ?>
<body>
</html>