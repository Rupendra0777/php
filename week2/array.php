<?php
// $student = ["Ram", "sam", "hari"] // we can make array like this too
$student = array("Ram", "sam", "hari");

echo "First student: " . $student[0] . "<br>";
echo "<pre>";
var_dump($student);
print_r($student);
echo "</pre>";
echo "Number of students: " . count($student) . "<br>";
echo "Is hari in the array? " . (in_array("hari", $student) ? "Yes" : "No");
for ($i = 0; $i < count($student); $i++) {
    echo "Student" . $student[$i] . "<br>";
}
$isActive=true
if ($isActive) {
    echo "The student is active";
} else {
    echo "The student is not active";
}
$status =($isActive) ? "Active" : "Not Active";
echo"<br>Status=$status";
$orderAmount=8000;
$dicount = 20;
// >=100:20% , >=7000:10% , >=5000:5%
$discountAmount = ($orderAmount * $dicount) / 100;
if ($orderAmount>=10000){
    echo"you have get 20% discount";
}
elseif($orderAmount>=7000){
    echo"you have get 10% discount";
}
?>
