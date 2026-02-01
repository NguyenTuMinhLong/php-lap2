<!-- Write a PHP script to return the sum and average of 3 integer numbers.
Hint: Use function with parameters. -->
<!DOCTYPE html>
<html>
    <body>
        <?php
        $a = 5;
        $b = 10;
        $c = 15;
        echo "<h2>Sum and Average of ($a, $b, $c) <br></h2>";
        echo sum_and_average($a, $b, $c);
        function sum_and_average($a, $b, $c){
            $sum = $a + $b + $c;
            $average = $sum / 3;
            echo "Sum of the array: " . $sum . "<br>";
            echo "Average of the array: " . $average . "<br>";
           }
        ?>
    </body>
</html>