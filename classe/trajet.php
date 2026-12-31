<?php

class Trajet {

    private $villeDepart;
    private $villeFinal;
    private $prix;
    private $conducteurId;

    public function __construct($villeDepart, $villeFinal, $prix, $conducteurId) {
        $this->villeDepart = $villeDepart;
        $this->villeFinal = $villeFinal;
        $this->prix = $prix;
        $this->conducteurId = $conducteurId;
    }

    public function getVilleDepart() {
        return $this->villeDepart;
    }

    public function getVilleFinal() {
        return $this->villeFinal;
    }

    public function getPrix() {
        return $this->prix;
    }

    public function getConducteurId() {
        return $this->conducteurId;
    }

    public function setVilleDepart($villeDepart) {
        $this->villeDepart = $villeDepart;
    }

    public function setVilleFinal($villeFinal) {
        $this->villeFinal = $villeFinal;
    }

    public function setPrix($prix) {
        $this->prix = $prix;
    }

    public function creer() {

    }

    public function modifier() {

    }

    public function supprimer() {

    }
}