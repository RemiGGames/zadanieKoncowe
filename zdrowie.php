<!DOCTYPE html>
<html lang="pl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Wykaz chorób</title>
        <link rel="stylesheet" href="styl.css">
    </head>
    <body>
        <?php

            $conn = mysqli_connect("localhost", "root", "", "choroby");
            
            $sql1 = "SELECT choroby.nazwa FROM choroby WHERE choroby.zakazna = 'T' ORDER BY choroby.nazwa ASC;";
            $sql2 = "SELECT choroby.id, choroby.nazwa FROM choroby;";
            $sql3 = "SELECT objawy.nazwa FROM objawy JOIN choroby_objawy ON objawy.id = choroby_objawy.id_objawy JOIN choroby ON choroby.id = choroby_objawy.id_choroby WHERE choroby.id = {$_POST['wybor']};";

        ?>

        <header>
            <h1>Informacja o chorobach w Polsce</h1>
        </header>
        <nav>
            <a href="https://szpitale.pl/" target="_blank">Szpitale</a>
            <a href="https://www.przychodnie.pl/" target="_blank">Przychodnie</a>
            <a href="https://www.nfz.gov.pl/" target="_blank">NFZ</a>
        </nav>
        <main class="flex">
            <section class="sekcjaLewa">
                <h2>Choroby zakaźne</h2>
                <ol>
                    <?php

                        $query1 = mysqli_query($conn, $sql1);

                        while($array = mysqli_fetch_array($query1)) {
                            echo "<li>{$array['nazwa']}</li>";
                        }

                    ?>
                </ol>
            </section>
            <section class="sekcjaPrawa">
                <h2>Objawy chorób</h2>
                <form method="POST">
                    <select name="wybor">
                        <?php

                            $query2 = mysqli_query($conn, $sql2);

                            while($array = mysqli_fetch_array($query2)) {
                                echo "<option value='{$array['id']}'>{$array['nazwa']}</option>";
                            }

                        ?>
                    </select>
                    <input type="submit" value="Sprawdź">
                    <section class="wynik">
                        <?php

                            if($_SERVER["REQUEST_METHOD"] == "POST") {

                                if(isset($_POST['wybor'])) {

                                    $query3 = mysqli_query($conn, $sql3);

                                    while($array = mysqli_fetch_array($query3)) {
                                        echo " <span>{$array['nazwa']}</span> ";
                                    }

                                }

                            }

                        ?>
                    </section>
                </form>
            </section>
        </main>
        <footer>
            <p>Stronę opracował: Remigiusz Michnol</p>
        </footer>

        <img src="zdrowia.png" alt="Życzymy zdrowia!">

        <?php mysqli_close($conn) ?>
    </body>
</html>