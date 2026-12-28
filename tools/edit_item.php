<?php

    include '../dev/db.php';

    // pull from post, store in vars
    // TODO: probabaly will need a check empty case after form is allowed to have null values
    $inv_item_id = htmlspecialchars($_POST["inv_item_id"]);
    $item_type = htmlspecialchars($_POST["item_type"]);
    $item_name = htmlspecialchars($_POST["item_name"]);
    $retail_price = htmlspecialchars($_POST["retail_price"]);
    $retail_location = htmlspecialchars($_POST["retail_location"]);
    $vendor_price = htmlspecialchars($_POST["vendor_price"]);
    $vendor_location = htmlspecialchars($_POST["vendor_location"]);
    $client_charge = htmlspecialchars($_POST["client_charge"]);
    $picture = htmlspecialchars($_POST["picture"]);

    // pretty stuff
    echo "<p><a href = '../pages/inventory_manager.php'>Return to Inventory Manager</a></p>";
    echo "<h1>Edit Item $inv_item_id</h1>";

    // give oppertunity to change post data
    // TODO: change input types and set limits in parody with DB, such as allowing seconday phone to be null
    echo"<form method ='post'>
        <input type ='hidden' name ='inv_item_id' value ='$inv_item_id'>

        <br><label>TEMP: </label>
        <input type ='text' value = '$_POST[item_type]' name ='item_type' required>
        
        <br><label>TEMP: </label>
        <input type ='text' value = '$_POST[item_name]' name ='item_name' required>
        
        <br><label>TEMP: </label>
        <input type ='text' value = '$_POST[retail_price]' name ='retail_price' required>
        
        <br><label>TEMP: </label>
        <input type ='text' value = '$_POST[retail_location]' name ='retail_location' required>
        
        <br><label>TEMP: </label>
        <input type ='text' value = '$_POST[vendor_price]' name ='vendor_price' required>

        <br><label>TEMP: </label>
        <input type ='text' value = '$_POST[vendor_location]' name ='vendor_location' required>

        <br><label>TEMP: </label>
        <input type ='text' value = '$_POST[client_charge]' name ='client_charge' required>

        <br><label>TEMP: </label>
        <input type ='file' value = '$_POST[picture]' name ='picture' required>

        <br><input type ='submit' value ='save edit'>
    </form>";

    // update vars from post
    $inv_item_id = htmlspecialchars($_POST["inv_item_id"]);
    $item_type = htmlspecialchars($_POST["item_type"]);
    $item_name = htmlspecialchars($_POST["item_name"]);
    $retail_price = htmlspecialchars($_POST["retail_price"]);
    $retail_location = htmlspecialchars($_POST["retail_location"]);
    $vendor_price = htmlspecialchars($_POST["vendor_price"]);
    $vendor_location = htmlspecialchars($_POST["vendor_location"]);
    $client_charge = htmlspecialchars($_POST["client_charge"]);
    $picture = htmlspecialchars($_POST["picture"]);

    // update db from vars
    // TODO: use prepared statements to stop sql injection from post
    $sql = "UPDATE Inv_item SET item_type ='$item_type', item_name ='$item_name', retail_price ='$retail_price', retail_location ='$retail_location', vendor_price ='$vendor_price', vendor_location ='$vendor_location', client_charge ='$client_charge', picture ='$picture' WHERE inv_item_id = $inv_item_id";
    $connection->exec($sql);

?>