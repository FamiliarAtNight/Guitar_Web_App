<?php
    include '../dev/db.php';

    $results = $connection->query("SELECT * FROM client")->fetchall();

    echo "<p><a href = '../index.html'>Return to main page</a></p>";

    echo "<h1>Client Catalog</h1>";


    // options
    echo "<form method ='post'>
        <button name='displayClients'>display clients</button>
    </form>";

    echo "<form method ='post'>
        <button name='editClient'>Edit Client</button>
    </form>";

    echo "<form method ='post'>
        <button name='newClient'>New Client</button>
    </form>";


    // SECTION: cases for each button option


    // case: display clients
    if (isset($_POST['displayClients'])) {
        // display clients
        foreach($results as $rowNum => $row){
            echo"<hr>";
            foreach($row as $attribute => $value){

                echo "<br><b>$attribute:</b> $value<br>";
            }

        }
    }

    // case: edit client
    if (isset($_POST['editClient'])) {


        // TODO: This can probably be made cleaner, shouldn't need to be iterating through each attirbute if not using them.
        foreach($results as $rowNum => $row){

            foreach($row as $attribute => $value){

                if($attribute == 'client_id'){
                    echo"<hr>Client: $value";
                }

                if($attribute == 'name'){
                    echo"<br>Name: $value";
                }
            }

            $client_id = $row["client_id"];
            $name = $row["name"];
            $phone_number = $row["phone_number"];
            $secondary_phone_number = $row["secondary_phone_number"];
            $email = $row["email"];
            $address = $row["address"];

            echo "<form method ='post' action ='../tools/edit_client.php'>
                <input type ='hidden' name ='client_id' value ='$client_id'>
                <input type ='hidden' name ='name' value ='$name'>
                <input type ='hidden' name ='phone_number' value ='$phone_number'>
                <input type ='hidden' name ='secondary_phone_number' value ='$secondary_phone_number'>
                <input type ='hidden' name ='email' value ='$email'>
                <input type ='hidden' name ='address' value ='$address'>
                <input type ='submit' value ='edit'>
            </form>";

        }
    }

    // case: new client
    if (isset($_POST['newClient'])) {

    }
?>