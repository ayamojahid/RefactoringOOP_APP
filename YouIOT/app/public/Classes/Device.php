<?php

class Device {
private int $id;
private string $numeroSerie;

private string $nom;
private string $etat;


public PDO $pdo;
    public static function gettoutedevice($pdo) {

    $querry = "SELECT * from Devices";
    $stmt=$pdo->prepare($querry);
   return $stmt->execute();
  

    }

};



  



$device1 = new Device();


?>