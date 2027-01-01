
<?

include_once 'connexion.php';
include_once 'Classes/Device.php';
include_once 'Classes/Locations.php';

$device1 = new Device();

$result = $device1->gettoutedevice($pdo);


// var_dump($result);

$devices = $result->fetchAll(PDO::FETCH_ASSOC);
// var_dump($devices);


$Location1 = new Locations();

$resultLocation=$Location1->getLocations($pdo);

$locations = $resultLocation->fetchAll(PDO::FETCH_ASSOC);

var_dump($locations);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>


<? foreach($devices as $device) { ?>
  <p><?echo $device['numeroserie']?>
</p>

<p><?echo $device['nom']?>
</p> 

<p><?echo $device['etat']?>

</p> 
<p><?echo $device['lieu']?>

</p> 


<br>

<?}?>



<body>
    
</body>

<body>
    
