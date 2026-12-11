<?php
    function nazione_per_cita($vet,$citta){
        if(isset($vet[$citta])){
            echo "La città: " .$citta. " è in: " .$vet[$citta]. "<HR>";
        }
    }
    function citta_per_nazione($vet,$nazione){
        if($a=array_search($nazione,$vet))
            echo "La capitale della: " .$nazione. " è in: " .$a;
        else
            echo "nazione non trovata";
        echo "<HR>";
    }
    function stampa_tutto($vet){
        reset($vet);
        $tmp=current($vet);
        if($tmp){
            echo "$tmp <BR>";
            while($tmp = next($vet))
                echo "$tmp <BR>";
        }
        else
            echo "Array vuoto";
        echo "<HR>;"
    }
?>