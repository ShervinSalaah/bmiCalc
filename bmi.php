<?php
session_start();

$values = [
    'name' => "",
    'age' => "",
    'address' => "",
    'contact' => "",
];

$weight = "";
$height = "";

function test_input($data){
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($values as $key => $v) {
        if (isset($_POST[$key])) {
            $values[$key] = test_input($_POST[$key]);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMI Calculation</title>
<link rel="stylesheet" href="./style.css">
</head>

<body>

<div class="container">
<form method="post" action="report.php">

    <div class="field">
        <label>Full Name</label>
        <input type="text" name="name" required>
    </div>

    <div class="field">
        <label>Age</label>
        <input type="number" name="age" required>
    </div>

    <div class="field">
        <label>Address</label>
        <input type="text" name="address">
    </div>

    <div class="field">
        <label>Contact Number</label>
        <input type="text" name="contact">
    </div>

    <div class="field">
        <div class="measurement-row">
            <label>Weight (kg)</label>
            <label>Height (cm)</label>
        </div>

        <div class="measurement-inputs">
            <input type="number" step="0.1" name="weight" required>
            <input type="number" step="0.1" name="height" required>
        </div>
    </div>

    <button type="submit">Submit</button>
    <button type="reset">Clear</button>

</form>
</div>

</body>
</html>
