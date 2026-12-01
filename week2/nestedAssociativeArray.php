<?php
$emp=[ 
    "emp1"=>["name"=>"ram","age"=>20,"city"=>"kathmandu"],
    "emp2"=>["name"=>"hari","age"=>30,"city"=>"pokhara"],
];
// foreach($emp as $empid){
//     echo"$empid<br>";
//     print_r($empid);
//     foreach($empid as $key=>$value){
//         echo"$key=>$value<br>";
//     }
// }
foreach($emp as $empid=>$empinfo){
    echo"$empid<br>";
    print_r($empinfo);
    foreach($empinfo as $key=>$value){
        echo"$key=>$value<br>";
    }
}
?>