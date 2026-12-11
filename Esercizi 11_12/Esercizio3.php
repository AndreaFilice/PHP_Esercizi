<?php
    if(isset($_POST['send'])){
        echo "<H1>Dati del Film</H1><BR>";
        echo "Regista: " .$_POST['regista']. "<BR>";
        echo "Titolo: " .$_POST['titolo']. "<BR>";
        echo "Nazione: " .$_POST['nazione']. "<BR>";
        echo "Anno: " .$_POST['anno']. "<BR>";
        echo "Generi: ";
        foreach($_POST['genere'] as $key => $value){
            echo "$value, ";
        }
    }
    else {
        echo "<TABLE BORDER='1'>";
        echo "<TR><TD>";
        echo "<FORM ACTION='" . $_SERVER['PHP_SELF'] . "' METHOD='POST'>";
        echo "<TABLE BORDER='1' WIDTH='100%'>";
        echo "<TR><TH COLSPAN='2'>Dati film</TH></TR>";
        echo "<TR><TD>Regista:</TD><TD><INPUT TYPE='text' NAME='regista'></TD></TR>";
        echo "<TR><TD>Titolo:</TD><TD><INPUT TYPE='text' NAME='titolo'></TD></TR>";
        echo "<TR><TD>Nazione:</TD><TD><INPUT TYPE='text' NAME='nazione'></TD></TR>";
        echo "<TR><TD>Anno:</TD><TD><INPUT TYPE='text' NAME='anno'></TD></TR>";

        echo "<TR><TH COLSPAN='2'>Genere:</TH></TR>";
        echo "<TR><TD>";
        echo "<INPUT TYPE='checkbox' NAME='genere[]' VALUE='Drammatico'> Drammatico<BR>";
        echo "<INPUT TYPE='checkbox' NAME='genere[]' VALUE='Thriller'> Thriller<BR>";
        echo "<INPUT TYPE='checkbox' NAME='genere[]' VALUE='Horror'> Horror<BR>";
        echo "<INPUT TYPE='checkbox' NAME='genere[]' VALUE='Western'> Western<BR>";
        echo "<INPUT TYPE='checkbox' NAME='genere[]' VALUE='Commedia'> Commedia<BR>";
        echo "<INPUT TYPE='checkbox' NAME='genere[]' VALUE='Fantascienza'> Fantascienza<BR>";
        echo "<INPUT TYPE='checkbox' NAME='genere[]' VALUE='Western'> Western<BR>";
        echo "<INPUT TYPE='checkbox' NAME='genere[]' VALUE='Animazione'> Animazione";
        echo "</TD><TD></TD></TR>";

        echo "<TR><TD COLSPAN='2' ALIGN='center'>";
        echo "<INPUT TYPE='submit' name='send' VALUE='Invia'> ";
        echo "<INPUT TYPE='reset' VALUE='Cancella'>";
        echo "</TD></TR>";
        echo "</TABLE>";
        echo "</FORM>";
        echo "</TD></TR></TABLE>";
    }
?>