<?php
    function prova_scope()
    {
        $a=true;
        if($a)
            //variabile $b è locale alla funzione
            $b="attualmente;"
    }
    //la variabile locale $b non è visibile al di fuori della funzione
    if(isset($b))
        echo $b;
    else
        echo "variabile non visibile";
?>