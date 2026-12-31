
<?
include_once 'Classes/Device.php';

$device1 = new Device;

$device1->pdo;  
$device1->gettoutedevice($pdo);

var_dump($device1);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
