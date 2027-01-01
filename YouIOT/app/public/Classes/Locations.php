<?
class Locations {
    private int $id;
    private string $nom;

    private string $adresse;
    
    private string $description;

    public function getId(): int {
        return $this->id;
    }
    public function getNom() : string {
        return $this->nom;
    }

     public function getadresse() : string {
        return $this->adresse;
    }

     public function getdescription() : string {
        return $this->description;
    }
    

   public function  setId(int $id) {
     $this->id = $id;
   } 
    public function  setNom(int $nom) {
     $this->nom = $nom;
   } 
    public function  setAdresse(int $adresse) {
     $this->adresse = $adresse;
   } 
    public function  setDescription(int $description) {
     $this->description = $description;
   } 


   public function getLocations(PDO $pdo) {
    $querry = "SELECT * from Locations ";
    $stmt = $pdo->prepare($querry);
    $stmt->execute();
    return $stmt;

   }

}

?>