<?php
if($_POST["oper"]=="+"){
    echo $_POST["n1"]+$_POST["n2"];
    echo "<BR/>";
    echo "<A HREF='calc.html'>Torna alla calcolatrice</A>";
}
if($_POST["oper"]=="-"){
    echo $_POST["n1"]-$_POST["n2"];
    echo "<BR/>";
    echo "<A HREF='calc.html'>Torna alla calcolatrice</A>";
}
if($_POST["oper"]=="*"){
    echo $_POST["n1"]*$_POST["n2"];
    echo "<BR/>";
    echo "<A HREF='calc.html'>Torna alla calcolatrice</A>";
}
if($_POST["oper"]=="/"){
    if($_POST["n2"]!=0){
        echo $_POST["n1"]/$_POST["n2"];
        echo "<BR/>";
        echo "<A HREF='calc.html'>Torna alla calcolatrice</A>";
    }
    else{
        echo "Errore";
        echo "<BR/>";
        echo "<A HREF='calc.html'>Torna alla calcolatrice</A>";
    }
}
?>