<?php
function LisaOpilane()
{
    $xmlDoc = new DOMDocument("1.0", "UTF-8");
    $xmlDoc->preserveWhiteSpace = false;
    $xmlDoc->load("opilased.xml");
    $xmlDoc->formatOutput = true;
    $xmlOpilane = $xmlDoc->createElement("opilane");
    $xmlDoc->appendChild($xmlOpilane);
    $xmlRoot = $xmlDoc->documentElement;
    $xmlRoot->appendChild($xmlOpilane);
    $elukoht = $xmlDoc->createElement("elukoht");
    $xmlOpilane->appendChild($elukoht);
    $aine = $xmlDoc->createElement("aine");
    $xmlOpilane->appendChild($aine);
    $pilt = $xmlDoc->createElement("pilt");
    $xmlOpilane->appendChild($pilt);

    unset($_POST["submit"]);
    foreach ($_POST as $voti => $vaartus)
    {
        $kirje = $xmlDoc->createElement($voti, $vaartus);

        if ($voti == "linn" || $voti == "maakond")
            $elukoht->appendChild($kirje);
        else if ($voti == "aine")
            $aine->appendChild($xmlDoc->createElement("nimetus", $vaartus));
        else if ($voti == "hinne")
            $aine->appendChild($xmlDoc->createElement("hinne", $vaartus));
        else if ($voti == "pilt")
            $pilt->appendChild($kirje);
        else
            $xmlOpilane->appendChild($kirje);
    }

    $xmlDoc->save("opilased.xml");
    header("Refresh:0");
}
$opilased=simplexml_load_file("opilased.xml");



//õpilase otsing
function erialaOtsing($paring){
    global $opilased;
    $tulemus=array();
    foreach($opilased->opilane as $opilane) {
        if (substr(strtolower($opilane->eriala), 0, strlen($paring))
            == strtolower($paring)) {
            array_push($tulemus, $opilane);
        } else if (substr(strtolower($opilane->nimi), 0, strlen($paring))
            == strtolower($paring)) {
            array_push($tulemus, $opilane);
        } else if (substr(strtolower($opilane->isikukood), 0, strlen($paring))
            == strtolower($paring)) {
            array_push($tulemus, $opilane);
        } else if (substr(strtolower($opilane->aine->nimetus), 0, strlen($paring))
            == strtolower($paring)) {
            array_push($tulemus, $opilane);
        }

    }
    return $tulemus;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>XML faili kuvamine - Opilased.xml</title>
</head>
<link rel="stylesheet" href="style.css">
<body>
<h1>XML faili kuvamine - Opilased.xml</h1>
<?php
//1.õpilase nimi
//echo "1.õpilase nimi: ".$opilased->opilane[0]->nimi;
//kõik õpilased
?>
<form action="?" method="post">
    <label for="otsing">Otsi:</label>
    <input type="text" name="otsing" id="otsing" placeholder="Nimi | Eriala | isikukood">
    <input type="submit" value="OK">
</form>
<?php
//otsingu tulemus:
if(!empty($_POST['otsing'])){
    $tulemus=erialaOtsing($_POST['otsing']);

    echo "  <table>
    <tr>
        <th>Õpilase nimi</th>
        <th>Isikukood</th>
        <th>Eriala</th>
        <th>Elukoht</th>
        <th>Pilt</th>
        <th>Aine</th>
    </tr>";
    foreach($tulemus as $opilane){
        echo "<tr>";
        echo "<td>".$opilane->nimi."</td>";
        echo "<td>".$opilane->isikukood."</td>";
        echo "<td>".$opilane->eriala."</td>";
        echo "<td>".$opilane->elukoht->linn.", ".
            $opilane->elukoht->maakond."</td>";
        echo "<td>".$opilane->pilt."</td>";
        echo "<td>".$opilane->aine->nimetus.", ".
            $opilane->aine->hinne."</td>";
        echo "</tr>";
    }
    echo "</table>";

} else {
?>
<table>
    <tr>
        <th>Õpilase nimi</th>
        <th>Isikukood</th>
        <th>Eriala</th>
        <th>Elukoht</th>
        <th>Pilt</th>
        <th>Aine</th>
    </tr>
    <?php
    foreach($opilased->opilane as $opilane){
        echo "<tr>";
        echo "<td>".$opilane->nimi."</td>";
        echo "<td>".$opilane->isikukood."</td>";
        echo "<td>".$opilane->eriala."</td>";
        echo "<td>".$opilane->elukoht->linn.", ".
            $opilane->elukoht->maakond."</td>";
        echo "<td><img src='".$opilane->pilt. "'</td>";
        echo "<td>".$opilane->aine->nimetus.", ".
            $opilane->aine->hinne."</td>";
        echo "</tr>";
    }
    }
    ?>
</table>
<h2>Õpilase lisamine</h2>
<table>
    <form action="" method="post" name="vorm1">
        <tr>
            <td><label for="nimi">Nimi:</label></td>
            <td><input type="text" name="nimi" id="nimi" ></td>
        </tr>
        <tr>
            <td><label for="eriala">Eriala:</label></td>
            <td><input type="text" name="eriala" id="eriala" ></td>
        </tr>
        <tr>
            <td><label for="isikukood">Isikukood:</label></td>
            <td><input type="text" name="isikukood" id="isikukood" ></td>
        </tr>
        <tr>
            <td><label for="linn">Linn</label></td>
            <td><input type="text" name="linn" id="linn" ></td>
        </tr>
        <tr>
            <td><label for="maakond">Maakond:</label></td>
            <td><input type="text" name="maakond" id="maakond" ></td>
        </tr>
        <tr>
            <td><label for="pilt">Pildi URL:</label></td>
            <td><input type="text" name="pilt" id="pilt" ></td>
        </tr>
        <tr>
            <td><label for="nimetus">Aine:</label></td>
            <td><input type="text" name="aine" id="nimetus" ></td>
        </tr>
        <tr>
            <td><label for="hinne">Hinne:</label></td>
            <td><input type="number" name="hinne" id="hinne" max="5" min="1"></td>
        </tr>
        <tr>
            <td><input type="submit" name="submit" id="submit" value="Sisesta"></td>
            <td></td>
        </tr>

    </form>
    <?php
    if (isset($_POST["submit"])) {
        LisaOpilane();
        echo "<p>Õpilane on edukalt lisatud!</p>";
    }
    ?>
</body>
</html>
