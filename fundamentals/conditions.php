<?php
    $isOpen = true;
    $isClose = true;
    if ($isOpen && $isClose){
        echo "Ok <br>";
    }
    else{
        echo "No <br>";
    }
    //task1
    $currentStock = 5;
    $requestQuantity = 4;

    if ($currentStock >= $requestQuantity){
        echo "Ordered accepted <br>";
    }
    else {
        echo "Error: Not enough stock available <br>";
    }

    //task2
    $totalSpent = 55.00;
    $isVip = true;
    if ($totalSpent >= 60 && $isVip){
        echo "Awesome! You get a 20% VIP discount.";
    }
    elseif ($totalSpent >= 60){
        echo "Great job! You get a standard 10% discount.";
    }
    else {
        echo "Spend $50 or more to get a discount!";
    }

    //task3
    $orderStatus = "Preparing";
    $textColor = "";
    if ($orderStatus == "Ready"){
        $orderStatus = "Ready";
        $textColor = "green";
    }
    elseif ($orderStatus == "Preparing"){
        $textColor = "orange";
    }
    else {
        $orderStatus = "Pending";
        $textColor = "red";
    }
    echo "<h2 style='color: $textColor;'>Order Status: $orderStatus</h2>";
?>