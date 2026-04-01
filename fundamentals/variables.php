<?php
    $name = "jose";
    $number = 1;
    $decimal = 150.00;
    $isTrue = true;

    echo "my name is " . $name . " and i have " . $decimal . " pesos <br>";
    echo "my name is $name and i have $decimal pesos. <br>";

    //task 1
    $cashierName = "Marie";
    $terminalNumber = 3;
    $isOnline = true;
    echo "Terminal $terminalNumber is currently staffed by $cashierName <br>";

    //task 2
    $itemName = "Soda";
    $itemPrice = 1.99;
    $quantityOrdered = 4;
    $subtotal = $itemPrice * $quantityOrdered;
    echo "You ordered $quantityOrdered " . $itemName . "s. The subtotal is $" . $subtotal;

    //task 3
    $OrderNumber = 104;
    $CustomerName = "John";
    $TotalAmount = 12.50;
    echo "<h2>Order #$OrderNumber</h2> 
        <p>Customer: $CustomerName</p>
        <ul>
            <li>Total to pay: \$$TotalAmount</li>
            <li>Status: Pending</li>
        </ul>";

?>
