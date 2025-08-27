<html>
    <body>
        <h1>Hello, from Liberty Libre!</h1>
    </body>
</html>

<?php
     echo "Hello, World! <br><br>";

     $x = 150;
     $y = 5;
     $sum = $x + $y;
     $difference = $x - $y;
     $product = $x * $y;
     $quotient = ($y != 0) ? $x / $y : "Cannot divide by zero";

     echo "The sum is $sum. ";
     echo "The difference is $difference. ";
     echo "The product is $product. ";
     echo "The quotient is $quotient. <br>";

     
     if ($y != 0 && $x % $y == 0){
        echo "$y is a factor of $x <br>";
     } else {
        echo "$y is not a factor of $x <br>";
     }

     echo "Multiples of 3 or 5: <br>";

     for ($i = 1; $i <= 100; $i++){
        if ($i % 3 == 0 || $i % 5 == 0){
            echo $i . ", ";
        }
     }

     echo "<br><br>";

     
     $products = array(
        array("name"=>"Product A", "price"=>10.50, "stock"=>12),
        array("name"=>"Product B", "price"=>5.60, "stock"=>7),
        array("name"=>"Product C", "price"=>7.00, "stock"=>5)
     );

     foreach($products as $p){
        echo $p["name"] . " is " . $p["price"] . " pesos <br>";
     }
?>

