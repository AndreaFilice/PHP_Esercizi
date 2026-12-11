<?php
//Uso della funzione extract
//Che estrae gli elementi dall array associativo $_POST
extract($_POST);
//Ogni campo diventa una variabile singola
echo "Username: $username <BR>";
echo "Stato civile: $civile <BR>";
echo "Argomento di interesse: ";
if(isset($tecnologia)){
    echo "Tecnologia";
}
if(isset($moto)){
    echo "Motori";
}
if(isset($viaggi)){
    echo "Viaggi";
}
echo "<BR>Passaparola: ";
if (isset($sito))
    echo $sito
?>