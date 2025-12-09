<?php 
session_start();
$values=[
    'name' => "",
    'age' => "",
    'address' => "",
    'contact' => "",
];
$weight = 0; 
$height = 0;

function test_input($data){
    return $data = htmlspecialchars(stripslashes(trim($data)));
}
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $values['name'] = test_input($_POST['name']);
    $values['age'] = test_input($_POST['age']);
    $values['address'] = test_input($_POST['address']);
    $values['contact'] = test_input($_POST['contact']);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculation</title>
</head>
<body>
    

<div class = "container">
    <form method = "post" action = "report.php">
        <div class = "field">
            <label> Full Name: </label>
            <br>
            <input type = "text" name = "name" value = " <?php echo $values['name']; ?> "> 

        </div>
        <div class = "field" >
            <label> Age: </label>
            <br>
            <input type = "number" name= "age" value = " <?php echo $values['age']; ?> "> 
        </div>
        <div class = "field" >
            <label> Address: </label>
            <br>
            <input type = "text" name= "address" value = " <?php echo $values['address']; ?> "> 
        </div>
        <div class = "field" >
            <label> Contact Number: </label>
            <br>
            <input type = "text" name= "contact" value = " <?php echo $values['contact']; ?> "> 
        </div>
<div class = "field">
    <label> Weight (Kg) </label>  
    <label> Height (cm) </label> 
    <br>
    <input type = "number" name = "weight" value = " <?php echo $weight; ?> "> 
    <input type = "number" name = "height" value = " <?php echo $height; ?> "> 
</div>    
<button type = "submit" > Submit </button> 
<button type = "reset" > Clear </button> 






    </div>




</body>
</html>