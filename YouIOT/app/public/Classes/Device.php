<?php

class Device {
private int $id;
private string $numeroSerie;

private string $nom;
private string $etat;
// getters
public function getId():int {
    return $this->id;
}

public function getNom():string{
    return $this->nom;
}

public function getNumeroSerie():string {
    return $this->numeroSerie;
}

public function getEtat():string{
    return $this->etat;
}



public function setId(int $id) {
    $this->id = $id;
}

public function setNom(string $nom) {
    $this->nom = $nom;
}
public function setNumeroSerie(string $numeroSerie) {
$this->numeroSerie = $numeroSerie;
}

public function setEtat(string $etat) {
    $this->etat = $etat;
}


    public   function gettoutedevice(PDO $pdo) {

    $query = "SELECT d.* , l.Nom as lieu from Devices d inner join Locations l on l.idL = d.idLocations ";
    $stmt=$pdo->prepare($query);
    $stmt->execute();
    return $stmt;

    }

};



  



$device1 = new Device();


?>