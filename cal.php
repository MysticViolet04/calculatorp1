<!DOCTYPE html>
<html>
<head>
    <title> calculator </title>

    <style>
        body{
            background-color: #101916;
            font-family: Arial,sans-serif;
        }
        .calculator{
            width: 300px;
            margin: 100px auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 10px #648374;
            text-align: center;
        }
        .calculator h2{
            margin-bottom: 20px;
            color: #101916;
        }

        input[type="text"]{
            padding: 8px 12px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            cursor: pointer;
            background-color: #E3E5D8;
            color: white;
        }
        input[type="submit"]{
            background-color: #AFC1B6;
            padding: 10px 14px;
            margin: 5px;
            border: none;
            border-radius: 6px;
            color: #101916;
            font-size: 14px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #8fa79a;
        }

        .button{
            margin-top:15px;
        }
        .result {
            margin-top: 20px;
            padding: 10px;
            background-color: #E3E5D8;
            border-radius: 6px;
            font-weight: bold;
            color: #101916;
        }
    </style>


</head>
<body>
<div class="calculator">
    <h2>Calculator</h2>
    <form method="get">

        <input type="text" name="num1" placeholder="">
        <input type="text" name="num2" placeholder="">

        <div class="buttons">
            <input type="submit" name="add" value="Add">
            <input type="submit" name="subtract" value="Subtract">
            <input type="submit" name="multiply" value="Multiply">
            <input type="submit" name="divide" value="Divide">
        </div>

    </form>

    <?php
    if(isset($_GET['num1']) && isset($_GET['num2'])) {

        $number1 = $_GET["num1"];
        $number2 = $_GET["num2"];
        $result = "";
        $operation = "";

        if (isset($_GET["add"])) {
            $result = $number1 + $number2;
            $operation = "Addition";
        }
        elseif (isset($_GET["subtract"])) {
            $result = $number1 - $number2;
            $operation = "Subtraction";
        }
        elseif (isset($_GET["multiply"])) {
            $result = $number1 * $number2;
            $operation = "Multiplication";
        }
        elseif (isset($_GET["divide"])) {
            if ($number2 == 0) {
                $result = "Error: cannot divide by zero";
                $operation = "Division";
            } else {
                $result = $number1 / $number2;
                $operation = "Division";
            }
        }
        echo "<div class='result'>$operation result: $result</div>";
    }
    ?>
</div>
</body>
</html>

<!--http://localhost/calculatorp1/cal.php-->