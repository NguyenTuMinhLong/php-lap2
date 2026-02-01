<!-- ❖ Exercise 8:
Write a PHP script to check if an input string is a palindrome or not.
Hint:
● Use function with parameters.
● A palindrome is a word, phrase, or sequence that reads the same
backwards and forwards, e.g., madam or nurses run. -->
<!DOCTYPE html>
<html>
    <body>
        <?php
        $string = "";
        function check_palindrome($string){
            if ($string == strrev($string)){
                echo "<b>$string</b>" . " is a palindrome.<br>";
            } else {
                echo $string . " is not a palindrome.<br>";
            }
        }
        check_palindrome('madam');
        check_palindrome('hello');
        check_palindrome('nurses run');
        check_palindrome('php');
    ?>
    </body>
</html>
