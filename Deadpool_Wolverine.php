<?php
$vida = readline("Ingrese la vida de Deadpool: ");
$vida1 = readline("Ingrese la vida de Wolverine:");
class personajes{
    public $nombre;
    public $vida;
    public $vida1;
    public $dañoaleatorio;
    public $porcentajeevasion;
}
$personaje1 = new personajes();
$personaje1->nombre = "Deadpool";
$personaje1->vida = $vida;
$personaje1->dañoaleatorio = rand(10, 100);
$personaje1->porcentajeevasion = 25;
$personaje2 = new personajes();
$personaje2->nombre = "Wolverine";
$personaje2->vida = $vida1;
$personaje2->dañoaleatorio = rand(10, 120);
$personaje2->porcentajeevasion = 20;
while ($personaje1->vida > 0 && $personaje2->vida > 0) {
    $evasion1 = rand(1, 100);
    if ($evasion1 > $personaje2->porcentajeevasion) {
        $personaje2->vida -= $personaje1->dañoaleatorio;
        echo $personaje1->nombre . " ataca a " . $personaje2->nombre . " y le quita " . $personaje1->dañoaleatorio . " de vida. Vida restante de " . $personaje2->nombre . ": " . $personaje2->vida . "\n";
    } else {
        echo $personaje2->nombre . " ha evadido el ataque de " . $personaje1->nombre . ".\n";
    }
    if ($personaje2->vida <= 0) {
        echo $personaje2->nombre . " ha sido derrotado. " . $personaje1->nombre . " gana la batalla!\n";
        break;
    }
    $evasion2 = rand(1, 100);
    if ($evasion2 > $personaje1->porcentajeevasion) {
        $personaje1->vida -= $personaje2->dañoaleatorio;
        echo $personaje2->nombre . " ataca a " . $personaje1->nombre . " y le quita " . $personaje2->dañoaleatorio . " de vida. Vida restante de " . $personaje1->nombre . ": " . $personaje1->vida . "\n";
    } else {
        echo $personaje1->nombre . " ha evadido el ataque de " . $personaje2->nombre . ".\n";
    }
    if ($personaje1->vida <= 0) {
        echo $personaje1->nombre . " ha sido derrotado. " . $personaje2->nombre . " gana la batalla!\n";
        break;
    }
}