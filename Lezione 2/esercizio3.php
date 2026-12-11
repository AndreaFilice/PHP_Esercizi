<?php
    function passaValore($numero1,$numero2)
    {
        $numero1=$numero1+100;
        $numero2=$numero2+100;
    }

    function passaIndirizzo(&$numero1,$numero2)
    {
        $numero1=$numero1+100;
        $numero2=$numero2+100;
    }
    $a=20;
    $b=30;
    echo "<HR>Prima della chiamata a passaValore <BR>";
    echo "$a,$b <BR>";

    passaValore($a,$b);
    echo "Dopo la chiamata passaValore <BR>";
    echo "$a,$b <BR>";

    echo "<HR>Prima della chiamata a passaIndirizzo <BR>";
    echo "$a,$b <BR>";;

    passaIndirizzo($a,$b);
    echo "Dopo la chiamata passaValore <BR>";
    echo "$a,$b <BR>;
?>