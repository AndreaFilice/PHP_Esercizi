<?php
    if(isset($_POST['send'])){
        echo "<H1>Dati dell'utente</H1><BR>";
        echo "Nome: " .$_POST['username']. "<BR>";
        echo "Cognome: " .$_POST['cognome']. "<BR>";
        echo "Luogo di Nascita: " .$_POST['luogoNascita']. "<BR>";
        echo "Data di Nascita: " .$_POST['dataNascita']. "<BR>";
        echo "Sesso: " .$_POST['sesso']. "<BR>";
        echo "Indirizzo: " .$_POST['indirizzo']. "<BR>";
        echo "Numero: " .$_POST['numero']. "<BR>";
        echo "CAP: " .$_POST['cap']. "<BR>";
        echo "Città: " .$_POST['city']. "<BR>";
        echo "Provincia: " .$_POST['provincia']. "<BR>";
    }
    else{
        echo "<TABLE><TR><TD>";
        echo "<FORM ACTION='" .$_SERVER['PHP_SELF']. "' METHOD=POST> <FIELDSET>";
        echo "<LEGEND>Dati di Registrazione</LEGEND>";
        echo "<TABLE><TR><TD>Nome:
        <TD><INPUT TYPE=text NAME=username>
        <TR><TD>Cognome:
        <TD><INPUT TYPE=text NAME=cognome>
        <TR><TD>Luogo di Nascita:
        <TD><INPUT TYPE=text NAME=luogoNascita>
        <TR><TD>Data di Nascita:
        <TD><INPUT TYPE=date NAME=dataNascita>
        <TR><TD>Sesso:
        <INPUT TYPE=radio NAME=sesso VALUE='maschile'>
        <LABEL for=maschile>Maschile</LABEL>
        <INPUT TYPE=radio NAME=sesso VALUE='femminile'>
        <LABEL for femminile>Femminile</LABEL>
        </TD></TR></TABLE></FIELDSET></TD>";

        echo "<TD><LEGEND>Dati di Residenza</LEGEND>";
        echo "<FIELDSET><TABLE><TR><TD>Indirizzo:
        <TD><INPUT TYPE=text NAME=indirizzo><BR>
        <TR><TD>Numero:
        <TD><INPUT TYPE=number NAME=numero><BR>
        <TR><TD>CAP:
        <TD><INPUT TYPE=text NAME=cap><BR>
        <TR><TD>Città:
        <TD><INPUT TYPE=text NAME=city><BR>
        <TR><TD>Provincia:
        <TD><INPUT TYPE=text NAME=provincia><BR>
        </TD></TR></TABLE></FIELDSET><INPUT TYPE=submit NAME=send VALUE='Invia'></FORM></TD></TR></TABLE>";
    }
?>