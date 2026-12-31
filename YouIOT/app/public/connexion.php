<?


$host = "postgres";
$dbname = "database";
$user = "aya_user";
$password ="aya_password";

try{
    $pdo = new PDO(
         "pgsql:host=$host;port=5432;dbname=$dbname",
         $user,
         $password
    );
    }
    catch(PDOException $e) {
    echo 'Erreur' . " "  . $e->getMessage();
    }


