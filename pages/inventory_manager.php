<?php
    include '../dev/db.php';

    $results = $connection->query("SELECT * FROM inv_item")->fetchall();

    echo "<p><a href = '../index.html'>Return to main page</a></p>";

    echo "<h1>Inventory</h1>";

    // display Inv items
    foreach($results as $rowNum => $row){
        echo"<hr>";
        foreach($row as $attribute => $value){

            if($attribute == 'picture'){

                $imageData = base64_encode($value);

                echo "<br><b>$attribute:</b><br>";
                echo "<img src='data:image/jpeg;base64,$imageData' width='200' alt='Inventory Image'><br>";

            }else{
                echo "<br><b>$attribute:</b> $value<br>";
            }
        }

        // edit and remove options
        echo "<br><button>click me twin</button";

    }
?>