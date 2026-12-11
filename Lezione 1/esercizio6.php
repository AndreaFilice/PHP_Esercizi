<?php
    echo "<TABLE><TR>";

    for($i = 33; $i<127; $i++) {
        echo "<TD>$i = " .chr($i). "</TD>";

        if(($i%16) == 0)
            echo "</TR>";
    }
?>