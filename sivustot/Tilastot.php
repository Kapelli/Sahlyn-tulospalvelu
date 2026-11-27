<?php

$mysqli = require __DIR__ . '/../config/db.php';

  $Kausivuosi = 'SELECT kausi FROM kaudet';

include "../components/navbar.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salibandy - Tilastot</title>
    <style>
  
</style>
</head>

<body onload = Tilastotnimi()>
    


<script src="../js/script.js">


</script>


</body>
</html>