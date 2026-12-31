<?php

class Reservation {

    private $date;
    private $nombrePlace;
    private $status;
    private $passagerId;
    private $trajetId;

    public function __construct($date, $nombrePlace, $status, $passagerId, $trajetId) {
        $this->date = $date;
        $this->nombrePlace = $nombrePlace;
        $this->status = $status;
        $this->passagerId = $passagerId;
        $this->trajetId = $trajetId;
    }

    public function getDate() {
        return $this->date;
    }

    public function getNombrePlace() {
        return $this->nombrePlace;
    }

    public function getStatus() {
        return $this->status;
    }

    public function getPassagerId() {
        return $this->passagerId;
    }

    public function getTrajetId() {
        return $this->trajetId;
    }

    public function setDate($date) {
        $this->date = $date;
    }

    public function setNombrePlace($nombrePlace) {
        $this->nombrePlace = $nombrePlace;
    }

    public function setStatus($status) {
        $this->status = $status;
    }

    public function confirmer() {

    }

    public function annuler() {

    }
}