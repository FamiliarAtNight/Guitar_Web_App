

<!-- TODO: cut down html, make into clean php. does not need to be presentable as not user facing -->















<?php
    include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="./frontend/style.css">
        <title>GuitarsWithToes</title>
    </head>

    <body>
        <main>
            <div class="container">
                <h1>Dev tools page</h1>
                <a href="../index.html">Return to main page</a>
            </div>

            <br><hr><br>


            <!-- SECTION: table readout for debug purposes -->
            <div class="container">
                <?php
                    // retreives all tables and echos links to each table page
                    $results = $connection->query("SHOW TABLES")->fetchall();

                    foreach($results as $key => $value){

                        $table = $value["Tables_in_guitar_db"];

                        // TODO: VERY UNSECURE, change passed table out of URL, do this better L dumbass

                        echo "$key. <a href = 'tables.php?table=$table'>";
                        echo "$table </a><br>";
                    }
                ?>
            </div>

            <br><hr><br>


            <!-- SECTION: BD query form for debug purposes -->
            <div class="container">
                <b> Query me daddy: </b>
                <p>inlcudes support for: SELECT, INSERT, UPDATE, and DELETE</p>
                <p>
                    <form action="query.php" method="get">
                        <input type="text" name="sql">
                        <input type="submit">
                    </form>
                </p>
            </div>




        </main>
        <script src="./frontend/app.js"></script>
    </body>

</html>