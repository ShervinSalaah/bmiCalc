<?php
session_start();

function test_input($data){
    return htmlspecialchars(stripslashes(trim($data)));
}

/* ---- INPUT ---- */
$name = test_input($_POST['name']);
$age = test_input($_POST['age']);
$address = test_input($_POST['address']);
$contact = test_input($_POST['contact']);

$weight_kg = (float)$_POST['weight'];
$height_cm = (float)$_POST['height'];

/* ---- CONVERSIONS ---- */
$weight_lbs = round(($weight_kg * 2.205) / 5) * 5;
$height_in = round($height_cm / 2.54);

/* ---- LOAD BMI CHART ---- */
$lines = file("bmi_chart.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$BMI = "N/A";
$category = "Not Found";

foreach ($lines as $line) {
    if ($line[0] === '#') continue;

    list($h, $w, $bmi) = explode(" ", $line);
    if ($h == $height_in && $w == $weight_lbs) {
        $BMI = $bmi;

        if ($BMI < 18.5) $category = "Under Healthy weight";
        elseif ($BMI <= 24.9) $category = "Healthy Weight";
        elseif ($BMI <= 29.9) $category = "Overweight";
        elseif ($BMI <= 34.9) $category = "Obese I";
        elseif ($BMI <= 39.9) $category = "Obese II";
        else $category = "Obese III";

        break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BMI Medical Report</title>
<link rel="stylesheet" href="./style.css">
</head>

<body>

<div class="report-container">

    <!-- REPORT HEADER -->
    <h1>Body Mass Index (BMI) Report</h1>
    <hr>

    <!-- PATIENT DETAILS -->
    <h2 style="color:#0d5060;margin-bottom:10px;">Patient Information</h2>

    <table class="report-table">
        <tr>
            <th>Full Name</th>
            <td><?= $name ?></td>
        </tr>
        <tr>
            <th>Age</th>
            <td><?= $age ?></td>
        </tr>
        <tr>
            <th>Address</th>
            <td><?= $address ?></td>
        </tr>
        <tr>
            <th>Contact No</th>
            <td><?= $contact ?></td>
        </tr>
    </table>

    <!-- MEASUREMENTS -->
    <h2 style="color:#0d5060;margin-top:25px;">Body Measurements</h2>

    <table class="report-table">
        <tr>
            <th>Height (cm)</th>
            <th>Height (in)</th>
            <th>Weight (kg)</th>
            <th>Weight (lbs)</th>
        </tr>
        <tr>
            <td><?= $height_cm ?></td>
            <td><?= $height_in ?></td>
            <td><?= $weight_kg ?></td>
            <td><?= $weight_lbs ?></td>
        </tr>
    </table>

    <!-- BMI RESULT -->
    <h2 style="color:#0d5060;margin-top:25px;">BMI Result</h2>

    <table class="report-table">
        <tr>
            <th>BMI Value</th>
            <th>Category</th>
        </tr>
        <tr>
            <td><strong><?= $BMI ?></strong></td>
            <td class="report-category"><?= $category ?></td>
        </tr>
    </table>

    <!-- FOOTER -->
    <p style="margin-top:30px;font-size:13px;color:#555;text-align:center;">
        This report is generated automatically based on standard BMI reference charts.
    </p>

</div>

</body>
</html>
