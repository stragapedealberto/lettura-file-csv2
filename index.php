<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lettura File CSV</title>
</head>
<body>

    <?php
        $file = fopen("pokemon.csv", "r");

        if(!$file){
            die("Errore nell'apertura del File");
        }

        echo "<table>";
        while(!feof($file)){
            $riga = fgets($file);
            $elemento = explode("," , $riga);

            if($elemento[0] === "#"){
                echo "<tr><th>" . $elemento[0] . "</th><th>" . $elemento[1] . "</th><th>"  . $elemento[2] . "</th><th>"  . $elemento[3] . "</th><th>"
                . $elemento[4] . "</th><th>"  . $elemento[5] . "</th><th>"  . $elemento[6] . "</th><th>"  . $elemento[7] . "</th><th>"  . $elemento[8] . "</th><th>"
                . $elemento[9] . "</th><th>"  . $elemento[10] . "</th><th>"  . $elemento[11] . "</th><th>"  . $elemento[12] . "</th></tr>";
            }else{
                echo "<tr><td>" . $elemento[0] . "</td><td>" . $elemento[1] . "</td><td>"  . $elemento[2] . "</td><td>"  . $elemento[3] . "</td><td>"
                . $elemento[4] . "</td><td>"  . $elemento[5] . "</td><td>"  . $elemento[6] . "</td><td>"  . $elemento[7] . "</td><td>"  . $elemento[8] . "</td><td>"
                . $elemento[9] . "</td><td>"  . $elemento[10] . "</td><td>"  . $elemento[11] . "</td><td>"  . $elemento[12] . "</td></tr>";
            }
        }
        echo "</table>";

        fclose($file);

    ?>
    
</body>
</html>