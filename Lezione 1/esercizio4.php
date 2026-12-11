<?php
    $somma = 0;
    echo "<TABLE border=1><TR>";

    while($somma < 90) {
        /// Simulazione lancio di un dado
        $numeroCasuale = random_int(1, 6);
        echo "<TD>$numeroCasuale</TD>";
        $somma += $numeroCasuale;
    }

    echo "</TR></TABLE>";
    echo "<BR> Somma Risultati: $somma";
?>