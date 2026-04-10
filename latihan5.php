<!DOCTYPE html>
<html>
<head>
    <title>Tugas Mandiri PHP - Perbandingan Looping</title>
    <style>
        body { font-family: sans-serif; }
        .wrapper { display: flex; justify-content: space-around; flex-wrap: wrap; gap: 20px; }
        table { border-collapse: collapse; margin-top: 10px; width: 250px; }
        th, td { border: 1px solid black; padding: 10px; text-align: center; }
        th { background-color: #f2f2f2; }
        .title { font-weight: bold; text-align: center; color: #2c3e50; }
    </style>
</head>
<body>

<div class="wrapper">
    <?php
    $brush_price = 5;

    
    echo "<div>";
    echo "<div class='title'>1. FOR LOOP</div>";
    echo "<table>";
    echo "<tr><th>Quantity</th><th>Price</th></tr>";
    
    
    for ($counter = 10; $counter <= 100; $counter += 10) {
        echo "<tr><td>$counter</td><td>" . ($brush_price * $counter) . "</td></tr>";
    }
    echo "</table></div>";


    
    echo "<div>";
    echo "<div class='title'>2. WHILE LOOP</div>";
    echo "<table>";
    echo "<tr><th>Quantity</th><th>Price</th></tr>";
    
    $counter = 10; 
    while ($counter <= 100) {
        echo "<tr><td>$counter</td><td>" . ($brush_price * $counter) . "</td></tr>";
        $counter += 10; 
    }
    echo "</table></div>";


   
    echo "<div>";
    echo "<div class='title'>3. DO-WHILE LOOP</div>";
    echo "<table>";
    echo "<tr><th>Quantity</th><th>Price</th></tr>";
    
    $counter = 10; 
    
    do {
        echo "<tr><td>$counter</td><td>" . ($brush_price * $counter) . "</td></tr>";
        $counter += 10; 
    } while ($counter <= 100);
    echo "</table></div>";
    ?>
</div>

</body>
</html>