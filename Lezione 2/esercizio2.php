<?php
//funzione con parametro formale di default
    function chiama($nome = "nessuno")
    {
        echo "il mio nome".$nome. "<BR>";
        return
    }
    
    //chiamata funzione senza parametro
    chiama();
    //chiamata con parametro
    chiama("testo di prova");
?>