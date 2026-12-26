<?php
    include '../dev/db.php';

    $results = $connection->query("SELECT * FROM transaction")->fetchall();

    echo "<p><a href = '../index.html'>Return to main page</a></p>";

    echo "<h1>Transaction Catalog</h1>";

    // display transactions
    foreach($results as $rowNum => $row){
        echo"<hr>";
        foreach($row as $attribute => $value){

            echo "<br><b>$attribute:</b> $value<br>";
        }

        // edit and remove options
        echo "<br><button>click me twin</button";

    }
?>