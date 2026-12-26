<?php

    include '../dev/db.php';

    // pull from post, store in vars
    // TODO: probabaly will need a check empty case after form is allowed to have null values
    $client_id = htmlspecialchars($_POST["client_id"]);
    $name = htmlspecialchars($_POST["name"]);
    $phone_number = htmlspecialchars($_POST["phone_number"]);
    $secondary_phone_number = htmlspecialchars($_POST["secondary_phone_number"]);
    $email = htmlspecialchars($_POST["email"]);
    $address = htmlspecialchars($_POST["address"]);

    // pretty stuff
    echo "<p><a href = '../pages/client_catalog.php'>Return to client catalog</a></p>";
    echo "<h1>Edit Client $client_id</h1>";

    // give oppertunity to change post data
    // TODO: change input types and set limits in parody with DB, such as allowing seconday phone to be null
    echo"<form method ='post'>
        <input type ='hidden' name ='client_id' value ='$client_id'>

        <br><label>name: </label>
        <input type ='text' value = '$_POST[name]' name ='name' required>
        
        <br><label>Phone number: </label>
        <input type ='text' value = '$_POST[phone_number]' name ='phone_number' required>
        
        <br><label>secondary phone number: </label>
        <input type ='text' value = '$_POST[secondary_phone_number]' name ='secondary_phone_number' required>
        
        <br><label>email: </label>
        <input type ='text' value = '$_POST[email]' name ='email' required>
        
        <br><label>address: </label>
        <input type ='text' value = '$_POST[address]' name ='address' required>

        <br><input type ='submit' value ='save edit'>
    </form>";

    // update vars from post
    $client_id = htmlspecialchars($_POST["client_id"]);
    $name = htmlspecialchars($_POST["name"]);
    $phone_number = htmlspecialchars($_POST["phone_number"]);
    $secondary_phone_number = htmlspecialchars($_POST["secondary_phone_number"]);
    $email = htmlspecialchars($_POST["email"]);
    $address = htmlspecialchars($_POST["address"]);

    // update db from vars
    // TODO: use prepared statements to stop sql injection from post
    $sql = "UPDATE client SET name = '$name', phone_number = '$phone_number', secondary_phone_number = '$secondary_phone_number', email = '$email', address = '$address' WHERE client_id = $client_id";
    $connection->exec($sql);

?>