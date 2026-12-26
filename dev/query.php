<?php
    include 'db.php';

    // receive sql from GET protocol
    $sql = $_GET["sql"];

    echo "<p><a href = 'dev_tools.php'>Return to dev page</a></p>";

    // CASE: sql statement contains any "drop" keywords
    if(str_contains(strtoupper($sql), "DROP")){
        echo "ERROR: any query cannot contain any DROP statements";

    // CASE: sql is a select query
    }elseif(str_starts_with(strtoupper($sql), "SELECT")){
        try{
            $results = $connection->query($sql)->fetchall();
        }catch(PDOException $e){
            echo "ERROR: $e.getMessage()";
        }

        echo "<h1>QUERY RESULT PAGE</h1><br>
        <p>Your query: $sql</p>";

        // display results of query
        // IMPORTANT!!!!!!!!!!!!!!!!!!!!!! keep in parody with tables.php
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

    // CASE: sql is an insert, update, or delete query
    }elseif(str_starts_with(strtoupper($sql), "INSERT") || str_starts_with(strtoupper($sql), "UPDATE") || str_starts_with(strtoupper($sql), "DELETE")){
        try{
            $connection->exec($sql);
            echo "Your SQL was executed successfully";
        }catch(PDOException $e){
            echo "Your SQL was not able to be executed successfully: <br>ERROR: $e.getMessage()";
        }
    }else{
        echo "ERROR: all queries must begin with 'select', 'insert', or 'update' (not case sensitive)";
    }
?>