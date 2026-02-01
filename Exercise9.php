<!-- ❖ Exercise 9:
Write a PHP function that checks if a string is all in lowercase. -->
<!DOCTYPE html>
<html>
    <body>
        <?php
        $str1 = "";
        function is_all_lowercase($str1){
            if ($str1 === strtolower($str1)){
                echo "<b>$str1</b>" . " is all in lowercase.<br>";
            } else {
                echo "$str1" . " is not all in lowercase.<br>";
            }
        }
        is_all_lowercase('hello world');
        is_all_lowercase('Hello World');
        is_all_lowercase('php is fun');
    ?>
    </body>
</html>