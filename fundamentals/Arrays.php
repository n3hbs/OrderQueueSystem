<?php
    //list
    $list = ["food", "drinks", "desserts"];
    echo $list[0]. "<br>";
    
    //key-value pairs
    $cashier = [
        "name" => "jose",
        "station" =>  4,
        "isLoggedIn" => true
    ];

    echo "Cashier: " . $cashier["name"] . "<br>Assigned at: Station " . $cashier['station'] . "<br>";
    //arrays inside arrays
    $user = [
        [
            "id" => 100,
            "role" => "admin"
        ],
        [
            "id" => 101,
            "role" => "cashier"
        ]
    ];
    echo $user[1]["id"] .  "<br>";


    //task1
    $statusList =  ["Pending", "Preparing", "Ready"];
    echo "The current order is $statusList[1] <br>";
    
    //task2
    $singleItem = [
        "name" => "Fries",
        "price" => 2.99,
        "stock" => 15
    ];
    echo "{$singleItem['name']} cost \${$singleItem['price']}. <br>";

    //task3
    $menu = [
        [
            "name" => "fries",
            "price" => 2.00,
            "stock" => 5,
        ],
        [
            "name" => "soda",
            "price" => 1.00,
            "stock" => 10,
        ],
        [
            "name" => "burger",
            "price" => 3.00,
            "stock" => 6,
        ]
    ];
    echo $menu[0]["name"] . " costs $" . $menu[2]['price'];
?>