<?php
require_once __DIR__ . '/src/Model/Bus.php';

$bus = new Bus("ABC-123",40,3000,0,0);
$bus2= new Bus("DEF-456",30,2500,10,0);
echo "ESTE ES EL PRIMER BUS <br>";
echo "Subir 5: " . $bus->subirPasajeros(5) . "<br>";
echo "Bajar 3: " . $bus->bajarPasajeros(3) . "<br>";
echo "Dinero acumulado: " . $bus->dineroAcumulado() . "<br>";
echo "ESTE ES EL SEGUNDO BUS <br>";
echo "se suben 4: " . $bus2->subirPasajeros(4) . "<br>";
echo "Dinero acumulado: " . $bus2->dineroAcumulado() . "<br>";