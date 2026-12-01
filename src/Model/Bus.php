<?php

namespace Model;

class Bus{
    private $placa;
    private $capacidadPasajeros;
    private $preciosPasaje;
    private $pasajerosActuales;
    private $totalPasajeros;

    public function __construct($placa, $capacidadPasajeros, $preciosPasaje,$pasajerosActuales,$totalPasajeros) {
        $this->placa = $placa;
        $this->capacidadPasajeros = $capacidadPasajeros;
        $this->preciosPasaje = $preciosPasaje;
        $this->pasajerosActuales = $pasajerosActuales;
        $this->totalPasajeros = $totalPasajeros;
    }
// METODOS GET///////////
    public function getPlaca() {
        return $this->placa;
    }

    public function getCapacidadPasajeros() {
        return $this->capacidadPasajeros;
    }
    public function getPreciosPasaje() {
        return $this->preciosPasaje;
    }

    public function getPasajerosActuales() {
        return $this->pasajerosActuales;
    }
    public function getTotalPasajeros() {
        return $this->totalPasajeros;
    }
// METODOS SET//////////////
    public function setPlaca($placa) {
        $this->placa = $placa;
    }

    public function setCapacidadPasajeros($capacidadPasajeros) {
        $this->capacidadPasajeros = $capacidadPasajeros;
    }
    public function setPreciosPasaje($preciosPasaje) {
        $this->preciosPasaje = $preciosPasaje;
    }
    public function setPasajerosActuales($pasajerosActuales) {
        $this->pasajerosActuales = $pasajerosActuales;
    }
    public function setTotalPasajeros($totalPasajeros) {
        $this->totalPasajeros = $totalPasajeros;
    }
    
    public function subirPasajeros($aumento)
{
    if ($this->pasajerosActuales < $this->capacidadPasajeros) {
        $this->pasajerosActuales = $this->pasajerosActuales + $aumento;
        $this->totalPasajeros = $this->totalPasajeros + $aumento;
        return $this->pasajerosActuales;
    } else {
        return "Supera la Capacidad";
    }
}

    
    public function bajarPasajeros ($disminucion){
        if($this->pasajerosActuales>=$disminucion){
             $this->pasajerosActuales=$this->pasajerosActuales-$disminucion;
            return $this->pasajerosActuales;
       } else{
            return "Valor imposible o incorrecto";
        }

        
    }

    public function dineroAcumulado(){
        $ganancia=$this->totalPasajeros*$this->preciosPasaje;
        return $ganancia;

    }

}
