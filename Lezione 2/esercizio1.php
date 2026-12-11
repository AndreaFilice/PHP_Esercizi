<?php
    $nome1= "Cognome";
    $nome2= "Nome";
    $nome3= "Indirizzo";
    $nome4= "Cap";
    $nome5= "Citta";
    $nome6= "Regione";
    $nome7= "Provincia";
    $nome8= "Telefono";
    $nome9= "Fax";
    $nome10= "Codice";
    echo "<TABLE>";
    for($i=1; $i<11; $i++)
        {
            $temp = "nome$i";
            $valore=$$temp;
            echo "<TR><TD>" .$valore.": </TD><TD><INPUT TYPE=text NAME=nome$i VALUE= $valore></TR>";
        }
    echo "</TABLE>";

?>