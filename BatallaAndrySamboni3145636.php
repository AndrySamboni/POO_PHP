<?php

class Personaje {
    public $nombre;
    public $vida;
    public $danoMin;
    public $danoMax;
    public $probabilidadEvasion;
    public $evasionExitosa = false;
    public $turnosInactivo = 0;

    public function __construct($nombre, $vida, $danoMin, $danoMax, $probabilidadEvasion) {
        $this->nombre = $nombre;
        $this->vida = $vida;
        $this->danoMin = $danoMin;
        $this->danoMax = $danoMax;
        $this->probabilidadEvasion = $probabilidadEvasion;
    }

    public function atacar(Personaje $oponente) {

        if ($this->turnosInactivo > 0) {
            echo "{$this->nombre} está aturdido y no puede atacar en este turno.\n";
            $this->turnosInactivo--;
            return;
        }

        if ($oponente->evadir()) {
            echo "¡{$oponente->nombre} ha evadido el ataque de {$this->nombre}!\n";
            $oponente->evasionExitosa = true;
            return;
        } else {
            $oponente->evasionExitosa = false;
        }

        $dano = rand($this->danoMin, $this->danoMax);
        $danoMaximo = ($dano == $this->danoMax);

        echo "{$this->nombre} ataca a {$oponente->nombre} y causa {$dano} puntos de daño.\n";
        
        $oponente->vida -= $dano;

        if ($danoMaximo) {
            echo "¡El ataque de {$this->nombre} fue tan fuerte que {$oponente->nombre} no puede atacar en el siguiente turno!\n";
            $oponente->turnosInactivo = 1;
        }
    }

    public function evadir() {
        
        $probabilidad = rand(1, 100);
        return $probabilidad <= $this->probabilidadEvasion;
    }

    public function estaVivo() {
        return $this->vida > 0;
    }
}


echo "¡DEEPOOL VS WOLVARINE";

$vidaDeadpool = (int)readline("Introduce la vida inicial de Deadpool: ");

$vidaWolverine = (int)readline("Introduce la vida inicial de Wolverine: ");

$deadpool = new Personaje("Deadpool", $vidaDeadpool, 10, 100, 25);
$wolverine = new Personaje("Wolverine", $vidaWolverine, 10, 120, 20);

echo "Que comience la batalla";

$turno = 1;


while ($deadpool->estaVivo() && $wolverine->estaVivo()) {
    echo "--- Turno {$turno} ---\n";
    
    echo "Es el turno de {$deadpool->nombre}.\n";
    $deadpool->atacar($wolverine);
    
    if ($wolverine->estaVivo()) {
        echo "\nEs el turno de {$wolverine->nombre}.\n";
        $wolverine->atacar($deadpool);
    }

    echo "\n--- Estado de la vida al final del turno {$turno} ---\n";
    echo "Vida de Deadpool: {$deadpool->vida}\n";
    echo "Vida de Wolverine: {$wolverine->vida}\n";
    
    sleep(1);
    
    echo "\n";
    $turno++;
}

echo "FIN DE LA PELEA";


if ($deadpool->estaVivo()) {
    echo "¡Deadpool ha ganado la batalla con {$deadpool->vida} puntos de vida restantes!\n";
} else if ($wolverine->estaVivo()) {
    echo "¡Wolverine ha ganado la batalla con {$wolverine->vida} puntos de vida restantes!\n";
} else {
    echo "La batalla ha terminado en un empate. ¡Ambos han caído!\n";
}


?>