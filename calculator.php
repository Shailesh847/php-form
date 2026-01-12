<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
    <style>
        .container {
            background-color: white;
            padding: 10px;
            margin: 10px;
            border: 2px solid black;
            width: 50%;
            text-align: center;
        }
        fieldset {
            text-align: center;
        }
        legend {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <form method="post" action="">
            <fieldset>
                <legend>Calculator</legend>
                <label for="Num1">Enter 1st Number</label>
                <input type="number" name="Num1" id="Num1"><br><br>
                <label for="Num2">Enter 2nd Number</label>
                <input type="number" name="Num2" id="Num2"><br><br>
                <label for="operation">Select Operation</label>
                <select name="operation">
                    <option value="add">Addition</option>
                    <option value="subtract">Subtraction</option>
                    <option value="multiply">Multiplication</option>
                    <option value="divide">Division</option>
                </select><br><br>
                <input type="submit" name="submit" value="Calculate"><br>
            </fieldset>
        </form>
    </div>
</body>
</html>
<?php
if (!empty($_POST['Num1']) && !empty($_POST['Num2']) && !empty($_POST['operation'])) {
    $Num1 = $_POST['Num1'];
    $Num2 = $_POST['Num2'];
    $operation = $_POST['operation'];
    $result = "";

    switch ($operation) {
        case "add":
            $result = $Num1 + $Num2;
            break;
        case "subtract":
            $result = $Num1 - $Num2;
            break;
        case "multiply":
            $result = $Num1 * $Num2;
            break;
        case "divide":
            if ($Num2 != 0) {
                $result = $Num1 / $Num2;
            } else {
                $result = "Cannot divide by zero.";
            }
            break;
    }
    echo "Result: " . $result;
} else {
    echo "Please enter both numbers and select an operation.";
}
?>