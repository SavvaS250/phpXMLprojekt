<?php
$opilased = simplexml_load_file("opilased.xml");
//õpilase otsing
function erialaOtsing($paring){
    global $opilased;
    $tulemus = array();
    foreach($opilased->opilane as $opilane){
        if(substr(strtolower($opilane->eriala), 0, strlen($paring)) == strtolower($paring)){
            array_push($tulemus, $opilane);
        }
        else if(substr(strtolower($opilane->nimi), 0, strlen($paring)) == strtolower($paring)){
            array_push($tulemus, $opilane);}
        else if(substr(strtolower($opilane->isikukood), 0, strlen($paring)) == strtolower($paring)) {
                array_push($tulemus, $opilane);

        }
    }
    return $tulemus;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>XML faili kuvamine - opilased.xml</title>
</head>
<body>
<h1>XML faili kuvamine - opilased.xml</h1>
<?php
echo "1. õpilase nimi: ".$opilased->opilane[0]->nimi;
?>
<form action="?" method="post">
    <label for="otsing">Otsi:</label>
    <input type="text" name="otsing" id="otsing" placeholder="Nimi | Eriala | Isikukood">
    <input type="submit" value="OK">
</form>
<?php
//otsingu tulemus
if(!empty($_POST['otsing'])) {
    $tulemus = erialaOtsing($_POST['otsing']);
    foreach ($tulemus as $opilane) {
        echo "<table>
    <tr>
        <th>Õpilase nimi</th>
        <th>Isikukood</th>
        <th>Eriala</th>
        <th>Elukoht</th>
    </tr>";


        echo "<tr>";
        echo "<td>" . $opilane->nimi . "</td>";
        echo "<td>" . $opilane->isikukood . "</td>";
        echo "<td>" . $opilane->eriala . "</td>";
        echo "<td>" . $opilane->elukoht->linn . " ," . $opilane->elukoht->maakond . "</td>";
        echo "</tr>";
    }
}

else {


?>
<table>
        <tr>
            <th>Õpilase nimi</th>
            <th>Isikukood</th>
            <th>Eriala</th>
            <th>Elukoht</th>
        </tr>
        <?php
        foreach ($opilased->opilane as $opilane) {
            echo "<tr>";
            echo "<td>".$opilane->nimi."</td>";
            echo "<td>".$opilane->isikukood."</td>";
            echo "<td>".$opilane->eriala."</td>";
            echo "<td>".$opilane->elukoht->linn." ,".$opilane->elukoht->maakond."</td>";
            echo "</tr>";
        }
    }
?>
</table>
</body>
</html>
