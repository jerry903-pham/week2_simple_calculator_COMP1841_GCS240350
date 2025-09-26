<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Simple Calculator - Form</title>
    <link rel="stylesheet" href="/COMP1841/week2/calc/style.css" />

</head>
<body>
    <h1>Simple Calculator</h1>
    <form action="" method="post">
        <label for="val1">Value 1:</label>
        <input type="text" name="val1" id="val1" required />
        <br><br>

        <label for="val2">Value 2:</label>
        <input type="text" name="val2" id="val2" required />
        <br><br>

        <label>
            <input type="radio" name="calc" value="add" checked /> Add
        </label>
        <label>
            <input type="radio" name="calc" value="sub" /> Subtract
        </label>
        <label>
            <input type="radio" name="calc" value="mul" /> Multiply
        </label>
        <label>
            <input type="radio" name="calc" value="div" /> Divide
        </label>
        <br><br>

        <input type="submit" value="Calculate" />
    </form>
</body>
</html>
