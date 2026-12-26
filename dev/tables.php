<?php
    include 'db.php';
    
    $whichTable = $_GET['table'];

    $results = $connection->query("SELECT * FROM $whichTable")->fetchall();

    echo "<p><a href = 'dev_tools.php'>Return to dev page</a></p>";

    echo "<h1>$whichTable</h1>";

    // display results
        // IMPORTANT!!!!!!!!!!!!!!!!!!!!!! keep in parody with query.php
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
    }
?>