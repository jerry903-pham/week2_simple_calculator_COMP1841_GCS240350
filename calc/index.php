<?php
if (!isset($_POST['val1'])) {
    include 'templates/form.html.php'; 
} else 
{
    if (is_numeric($_POST['val1']) && is_numeric($_POST['val2'])) 
    {
        $val1 = (float) $_POST['val1'];
        $val2 = (float) $_POST['val2'];
        $calc = $_POST['calc'];

        switch ($calc) {
            case 'add':
                $result = $val1 + $val2;
                break;
            case 'sub':
                $result = $val1 - $val2;
                break;
            case 'mul':
                $result = $val1 * $val2;
                break;
            case 'div':
                if ($val2 != 0) 
                {
                    $result = $val1 / $val2;
                } 
                else 
                {
                    $result = "Error: Division by zero";
                }
                break;
            default:
                $result = "Invalid operation";
        }

        $output = "The result: " . $result;
        include 'templates/result.html.php'; 

    } else 
    {
        $error = "Error: Both inputs must be numeric values. Please enter valid numbers.";
        include 'templates/error.html.php';
    }
}
?>
