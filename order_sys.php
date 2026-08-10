<?php


//constants

define("TAX", 0.14);
define("DISCOUNT", 0.10);

//variable
$price = 100;
$quantity = 5;
$total = $price * $quantity;
$tax = $total * TAX;
$total_after_tax = $total + $tax;

if ($quantity > 3) {
    $discount = $total_after_tax * DISCOUNT;
}
echo $discount;


if ($total_after_tax > 1000) {
    echo "vip order <br>";
} else {
    echo "normal order <br>";
}

$payment_method = "instapay";
switch ($payment_method) {

    case "cash":
        echo "cash <br>;";
        break;

    case "visa":
        echo "visa <br>";
        break;

    case "instapay":
        echo "instapay <br>";
        break;

    case "wallet":
        echo " wallet";
        break;

        default:
        echo"امشي من وشي";
}

$user_role="admin";
$massage=match ($user_role){
"admin" =>"full access",
"employe" =>"mange order",
"customer" =>"view order",
default =>"no access",

};
echo $massage ;


//while

$s=1;
while($s<=5){
    $s++;
    echo $s;
}

$i=10;
do{
$i--;
echo $i;
}while($i>=5);


for($h=1; $h<=10; $h++){
    echo (7 * $h)."<br>";
}

//array
$proudcts=["laptop","mobile","tablet","watch"];
foreach ($proudcts as $product){
    echo $product."<br>";
}


function calculateTotal($price, $quantity)
{
    echo $price * $quantity;
}

calculateTotal(100, 5);


?>

