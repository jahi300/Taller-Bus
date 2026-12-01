<?php
namespace Controller;

use Model\Bus;
use View\ViewBus;

class ControllerBus
{
    private $vista;

    public function __construct(ViewBus $vista)
    {
        $this->vista = $vista;
    }

    public function creacionBuses(): void
    {
        $bus1 = new Bus("ABC-123", 40, 3000, 0, 0);
        $subida1 = $bus1->subirPasajeros(5);
        $bajada1 = $bus1->bajarPasajeros(3);
        $total1 = $bus1->dineroAcumulado();

        $bus2 = new Bus("DEF-456", 30, 2500, 10, 0);
        $subida2 = $bus2->subirPasajeros(4);
        $total2 = $bus2->dineroAcumulado();

        $resultados = [
            [
                'titulo' => 'ESTE ES EL PRIMER BUS',
                'subir' => $subida1,
                'bajar' => $bajada1,
                'total' => $total1,
            ],
            [
                'titulo' => 'ESTE ES EL SEGUNDO BUS',
                'subir' => $subida2,
                'bajar' => null,
                'total' => $total2,
            ],
        ];

        $this->vista->mostrarResultados($resultados);
    }
}