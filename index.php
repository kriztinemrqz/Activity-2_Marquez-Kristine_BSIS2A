<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kristine E. Marquez</title>
</head>
<body>

<?php

//Nickname: Tine

/* Name: Kristine E. Marquez
    Age: 19
    Address: Blk 53 Lot 41 Northville V Batia Bocaue Bulacan
    Hobbies: Reading and Baking
    Dream Job: Data Analyst
    Course: Bachelor of Science in Information Systems
    School: Bulacan Polythecnic College
*/

$me = [
    "name" => "Kristine E. Marquez",
    "age" => 19,
    "address" => "Blk 53 Lot 41 Northville V Batia Bocaue Bulacan",
    "hobbies" => "Reading and Baking",
    "dream_job" => "Data Analyst",
    "course" => "Bachelor of Science in Information Systems",
    "school" => "Bulacan Polythecnic College"
];

echo "<h1>About Me</h1>";
echo "<br>";
echo "<b>Name:</b> ";
echo $me["name"];
echo "<br>";
echo "<b>Age:</b> ";
echo $me["age"];
echo "<br>";
echo "<b>Address:</b> ";
echo $me["address"];
echo "<br>";
echo "<b>Hobbies:</b> " ;
echo $me["hobbies"];
echo "<br>";
echo "<b>Dream Job:</b> " ;
echo $me["dream_job"];
echo "<br>";
echo "<b>Course:</b> ";
echo $me["course"];
echo "<br>";
echo "<b>School:</b> " ;
echo $me["school"];

echo "<br><br>";

print "<i>I am " . $me["name"] . ", a " . $me["age"] . "-year-old student from " . $me["address"] . ". My hobbies include " . $me["hobbies"] . ", and my dream job is to become a " . $me["dream_job"] . ". I am currently pursuing a " . $me["course"] . " at " . $me["school"] . ".</i>";

?>
    
</body>
</html>