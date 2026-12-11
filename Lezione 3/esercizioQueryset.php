<?php
//Variabile predefinita che indica l'indirizzo della pagina
$me=$_SERVER['PHP_SELF'];
//Se la pagina è stata richiamata $_GET restituisce true
if($_GET){
    //Stampa valore prelevato dall'arraqy associativo $_GET
    echo "Marca selezionata:".$_GET['marca']."<BR>";
    echo "Modello selezionato:".$_GET['modello']."<BR>";
}
else{
    //In questo caso si tratta del primo accesso quindi sono mostrati i link
    echo "<A HREF=".$me."?marca=Fiat&modello=Panda>Panda</A><BR>";
    echo "<A HREF=".$me."?marca=AlfaRomeo&modello=Giulietta>Alfa Giulietta</A><BR>";
    echo "<A HREF=".$me."?marca=Opel&modello=Astra>Opel Astra</A><BR>";
    echo "<A HREF=".$me."?marca=Citroen&modello=DS4>Citroen DS4</A><BR>";
    echo "<A HREF=".$me."?marca=Ford&modello=Ka>Ford Ka</A><BR>";
}
?>