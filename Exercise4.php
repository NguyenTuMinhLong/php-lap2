<!DOCTYPE html>
<html>
    <body>
        <?php
           function sum ($a, $b) {
               $c = $a + $b;
               return $c;
           }
           echo "5 + 10 = " . sum(5, 10). "<br>";
           echo "7 + 13 = " . sum(7,13) . "<br>";
           echo "2 + 4 = " . sum(2,4);
        ?>
    </body>
</html>
