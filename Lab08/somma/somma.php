<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Somma di due numeri</title>
    <style>
        div,h2 {
            padding: 1rem;
        }
    </style>
</head>
<body>
    <h2>Calcola la somma di due numeri</h2>
    <!-- 
    E' possibile inviare una richiesta GET con il comando curl
        curl "http://localhost/somma/somma.php"
    viene restituito il form. Viene anche eseguito il codice PHP che 
    però non produce output in quanto non si tratta di una richiesta POST. 

    Possiamo mandare una richiesta POST con un comando tipo
        curl -X POST http://localhost/somma/somma.php -d "num1=22&num2=44"
        
    Possiamo inviare una richiesta malformata:
        curl -X POST http://localhost/somma/somma.php -d "num1=ABC&num2=44"    
        
    -->
    <form method="post" action="somma.php">
        <div>
            <label for="num1">Numero 1:</label>
            <input type="number" name="num1" id="num1" required>
        </div>
        <div>
            <label for="num2">Numero 2:</label>
            <input type="number" name="num2" id="num2" required>
        </div>
        <div>
            <input type="submit" value="Calcola Somma">
        </div>
    </form>

    <hr>

    <?php
    // Controllo se si tratta di una richiesta POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num1 = $_POST["num1"];
        $num2 = $_POST["num2"];
        if(isset($num1) && isset($num2)
            && is_numeric($num1) && is_numeric($num2)) {
            $somma = $num1 + $num2;
            echo "<b>Risultato:</b>";
            echo "<p>La somma di $num1 e $num2 è <strong>$somma</strong>.</p>";
        } else {
            echo "<p>Inserire due numeri...</p>";
        }
    }
    ?>
</body>
</html>