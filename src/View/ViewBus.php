<?php

namespace View;

class ViewBus
{
    public function mostrarResultados(array $resultados): void
    {
        foreach ($resultados as $bus) {
            echo $bus['titulo'] . "<br>";
            echo "Subir: " . $bus['subir'] . "<br>";

            if ($bus['bajar'] !== null) {
                echo "Bajar: " . $bus['bajar'] . "<br>";
            }

            echo "Dinero acumulado: " . $bus['total'] . "<br><br>";
        }
    }
}