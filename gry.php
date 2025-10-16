<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Gry komputerowe</title>
</head>
<body>
    <header>
        <h1>Ranking gier komputerowych</h1>
    </header>
    <main>
        <section class="left">
            <h3>Top 5 gier w tym miesiącu</h3>
            <ul>
                <?php
                $db=mysqli_connect('localhost','root','','gry');

                $zapytanie3="SELECT nazwa, punkty from gry order by punkty DESC limit 5;";
                $wynik=mysqli_query($db, $zapytanie3);
                while($w=mysqli_fetch_array($wynik))
                {
                    echo "<li>";
                    echo "<span>".$w['nazwa']."</span><span class='punkt'>".$w['punkty']."</span>";
                    echo"</li>";
                }

                mysqli_close($db);
                ?>
            </ul>
            <h3>Nasz sklep</h3>
            <a href="http://sklep.gry.pl">Tu kupisz gry</a>
            <h3>Stronę wykonał:</h3>
            <p>000 000 000</p>
        </section>
        <section class="center">
        <?php
        $db=mysqli_connect('localhost','root','','gry');

        $zapytanie1="SELECT id, nazwa, zdjecie from gry;";
        $wynik=mysqli_query($db,$zapytanie1);
        while($w=mysqli_fetch_array($wynik))
        {
            echo "<div class='gry'>";
            echo "<img src='{$w['zdjecie']}' alt='{$w['nazwa']}' title='{$w['id']}'>";
            echo "<p>{$w['nazwa']}</p></div>";
        }

        mysqli_close($db);
        ?>
        </section>
        <section class="right">
            <h3>Dodaj nową grę</h3>
            <form action="gry.php" method="POST">
                <label for="nazwa">nazwa</label>
                <br>
                <input type="text" name="nazwa" id="nazwa">
                <br>
                <label for="opis">opis</label>
                <br>
                <input type="text" name="opis" id="opis">
                <br>
                <label for="cena">cena</label>
                <br>
                <input type="text" name="cena" id="cena">
                <br>
                <label for="zdjecie">zdjęcie</label>
                <br>
                <input type="text" name="zdjecie" id="zdjecie">
                <button type="submit" name="dodaj">DODAJ</button>
                <?php
                $db=mysqli_connect('localhost','root','','gry');
                $dodaj=$_POST['dodaj'];
                $nazwa=$_POST['nazwa'];
                if(isset($dodaj) && !empty($nazwa)) {
                $opis=$_POST['opis'];
                $cena=$_POST['cena'];
                $zdjecie=$_POST['zdjecie'];
                $zapytanie4="INSERT INTO gry VALUES ('','$nazwa', '$opis', 0, $cena, '$zdjecie');";
                mysqli_query($db,$zapytanie4);
                }
                mysqli_close($db);
                ?>
            </form>
        </section>
    </main>
    <footer>
        <form action="gry.php" method="POST">
            <input type="text" name="id" id="id">
            <button type="submit">Pokaż opis</button>
            <?php
            $db=mysqli_connect('localhost','root','','gry');
            $id=@$_POST['id'];

            $zapytanie2="Select nazwa, LEFT(opis, 100) as 'opis', punkty, cena from gry where id='$id';";
            $wynik=mysqli_query($db,$zapytanie2);
            while($w=mysqli_fetch_array($wynik))
            {
                echo "<h2>".$w['nazwa']." ".$w['punkty']." puktów,".$w['cena']." zł</h2>";
                echo "<p>".$w['opis']."</p>";
            }
            ?>
        </form>
    </footer>
</body>
</html>