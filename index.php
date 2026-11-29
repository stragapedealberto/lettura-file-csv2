<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lettura File CSV</title>

    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: sans-serif;
        }

        table {
            margin: 20px;
            border: 2px solid #ccc;
            border-collapse: collapse; /* Mantiene i bordi puliti */
        }

        td, th {
            padding: 12px 16px;       /* Distanza identica interna in tutte le celle */
            border: 1px solid #ccc;  /* Bordi delle celle */
            text-align: center;      /* Testo centrato nelle celle */
        }
    </style>

</head>
<body>

    <?php
        $file = fopen("pokemon.csv", "r");
        if(!$file){
            die("Errore nell'apertura del File");
        }
        
        fgetcsv($file);

        $data = [];

        while (($row = fgetcsv($file, 0, ",")) !== false){
            $data[] = [
                "#"          => (int) $row[0],
                "Name"       => (string) $row[1],
                "Type 1"     => (string) $row[2],
                "Type 2"     => (string) $row[3],
                "Total"      => (int) $row[4],
                "HP"         => (int) $row[5],
                "Attack"     => (int) $row[6],
                "Defense"    => (int) $row[7],
                "Sp. Atk"    => (int) $row[8],
                "Sp. Def"    => (int) $row[9],
                "Speed"      => (int) $row[10],
                "Generation" => (int) $row[11],
                "Legendary"  => (bool) $row[12]
            ];
            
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

        var_dump($data);

    ?>
    
</body>
</html>