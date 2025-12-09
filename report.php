<?php
session_start();
function test_input($data){
    return $data = htmlspecialchars(stripslashes(trim($data)));
} 
$name = test_input($_POST['name']);
$age = test_input($_POST['age']);
$address = test_input($_POST['address']);
$contact = test_input($_POST['contact']);
$weight = (float)test_input($_POST['weight']);
$height = (float)test_input($_POST['height']);
 
$height /= 100;  
$category = "";
$BMI = $weight / ($height * $height);

if($BMI < 18.5){
    $category = "Under Healthy Weight"; 
} elseif ($BMI > 18.5 && $BMI <25) {
    $category = "Healthy Weight"; 
} elseif($BMI>24.9 && $BMI< 30 ){
    $category = "Overweight";
} elseif($BMI >29.9 && $BMI < 35){
    $category = "Obese I ";
} elseif($BMI>34.9 && $BMI < 40){
    $category = "Obese II";
} elseif($BMI>=40){
    $category = "Obese III";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report</title>
</head>
<body>
    <h1> BMI Report of <?php echo $name; ?> </h1>
    <p> Age: <?php echo $age; ?> </p>
    <p> Address: <?php echo $address; ?> </p>
    <p> Contact Number: <?php echo $contact; ?> </p>

    <table>
<tr>
    <th> Weight (kg)</th>
    <th> Height (m) </th>
    <th> BMI </th>
</tr>

<tr> 
    <td> <?php echo $weight; ?> </td>
    <td> <?php echo $height; ?> </td>
    <td> <?php echo $BMI; ?> </td>
</tr>

<tr>
    <th> </th>
    <th> Category </th>
    <th> <?php echo $category; ?> </th>
</tr>

</table>

</body>
</html>