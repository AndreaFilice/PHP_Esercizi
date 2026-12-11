<?php
    if(isset($_POST['os'])) {
        if($_POST['os'] == "altro") {
            echo "<FORM ACTION='" .$_SERVER['PHP_SELF']. "' METHOD=POST>";
            echo "<LABEL for=os>Ti bastano?</LABEL><BR>";
            echo "<SELECT id=os name='os'>";
            echo "<OPTION value='windows9'>Windows 9</OPTION>";
            echo "<OPTION value='gentoo'>Linux Gentoo</OPTION>";
            echo "<OPTION value='redHat'>Linux Red Hat</OPTION>";
            echo "<OPTION value='solaris'>Linux Solaris</OPTION>";
            echo "</SELECT>";
            echo "<BR><BR><INPUT TYPE=submit NAME=osSelected VALUE='Seleziona'></FORM>";
        }
        else{
            echo "OS Selezionato: " .$_POST['os']. "<BR>";
        }
    }
    else {
        echo "<FORM ACTION='" .$_SERVER['PHP_SELF']. "' METHOD=POST>";
        echo "<LABEL for=os>Seleziona l'OS che preferisci</LABEL><BR>";
        echo "<SELECT id=os name='os'>";
        echo "<OPTION value='windowsxp'>Windows XP</OPTION>";
        echo "<OPTION value='windows7'>Windows 7</OPTION>";
        echo "<OPTION value='windows8'>Windows 8</OPTION>";
        echo "<OPTION value='ubuntu'>Linux Ubuntu</OPTION>";
        echo "<OPTION value='fedora'>Linux Fedora</OPTION>";
        echo "<OPTION value='macOs'>MacOS</OPTION>";
        echo "<OPTION value='altro'>Altro...</OPTION>";
        echo "</SELECT>";
        echo "<BR><BR><INPUT TYPE=submit NAME=osSelected VALUE='Seleziona'></FORM>";
    }
?>