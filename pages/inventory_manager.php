<?php
    include '../dev/db.php';

    $results = $connection->query("SELECT * FROM Inv_item")->fetchall();

    echo "<p><a href = '../index.html'>Return to main page</a></p>";

    echo "<h1>Inventory</h1>";


    // options
    echo "<form method ='post'>
        <button name='displayItems'>display items</button>
    </form>";

    echo "<form method ='post'>
        <button name='editItem'>Edit Item</button>
    </form>";

    echo "<form method ='post'>
        <button name='newItem'>New Item</button>
    </form>";


    // SECTION: cases for each button option


    // case: display items
    if (isset($_POST['displayItems'])) {
        // display items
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
    }

    // case: edit Item
    if (isset($_POST['editItem'])) {


        // TODO: This can probably be made cleaner, shouldn't need to be iterating through each attirbute if not using them.
        foreach($results as $rowNum => $row){

            foreach($row as $attribute => $value){

                if($attribute == 'inv_item_id'){
                    echo"<hr>Item: $value";
                }

                if($attribute == 'item_name'){
                    echo"<br>Name: $value";
                }
            }

            $inv_item_id = $row["inv_item_id"];
            $item_type = $row["item_type"];
            $item_name = $row["item_name"];
            $retail_price = $row["retail_price"];
            $retail_location = $row["retail_location"];
            $vendor_price = $row["vendor_price"];
            $vendor_location = $row["vendor_location"];
            $client_charge = $row["client_charge"];
            $picture = base64_encode($row["picture"]);
            

            echo "<form method ='post' action ='../tools/edit_item.php'>
                <input type ='hidden' name ='inv_item_id' value ='$inv_item_id'>
                <input type ='hidden' name ='item_type' value ='$item_type'>
                <input type ='hidden' name ='item_name' value ='$item_name'>
                <input type ='hidden' name ='retail_price' value ='$retail_price'>
                <input type ='hidden' name ='retail_location' value ='$retail_location'>
                <input type ='hidden' name ='vendor_price' value ='$vendor_price'>
                <input type ='hidden' name ='vendor_location' value ='$vendor_location'>
                <input type ='hidden' name ='client_charge' value ='$client_charge'>
                <input type ='hidden' name ='picture' value ='$picture'>
                <input type ='submit' value ='edit'>
            </form>";

        }
    }

    // case: new Item
    if (isset($_POST['newItem'])) {

    }
?>