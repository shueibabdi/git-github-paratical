<?php

echo "Eng Shuceyb Cabdi";

$email = "shuceyb@example.com";
echo "<br>Email: " . $email;


$tools = array("Git", "GitHub", "VS Code");

echo "<br>Tools I Use:";

foreach($tools as $tool){
    echo "<br>- " . $tool;
}

$projects = array(
    "School Management System",
    "Hospital System",
    "Portfolio Website"
);

echo "<br>My Projects:";

foreach($projects as $project){
    echo "<br>- " . $project;
}

$langueges = array("HTML", "CSS", "PHP", "JavaScript");

foreach ($langueges as $value) {
    echo "<br>langueges: " . $value;
    
}

echo "<br>Favorite Language: PHP";
echo "<br>Experience: Building Web Applications";

function sayHello() {
    echo "<br>Hello from Shuceyb!";
}

$name = "Eng Shucyeb";
echo "<br>String Length: " . strlen($name);
echo "<br>Uppercase Conversion: " . strtoupper($name);
$age = 25;
echo "<br>Age: " . $age;
$country = "Somalia";
echo "<br>Location: " . $country;


$skill = "Full Stack Web Developer";
echo "<br>Bio: " . $name . " is a " . $skill;
echo "<br>";
echo $name;

$x = 10;
$y = 20;
echo "<br>Calculation Result: " . ($x + $y);

print($name);

if (isset($name)) {
    echo "<br>User is logged in.";
}

?>