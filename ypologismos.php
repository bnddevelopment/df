<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div id="div1">
	<a href="index2.php" class="button-style">Αρχική</a>
	<a href="ypologismos.php" class="button-style">Υπολογισμός</a>
	<a href="plirofories.php" class="button-style">Πληροφορίες</a>
	<a href="symboules.php" class="button-style">Συμβουλές</a>
</div>







<form method="post" action="symboules.php">

    <h3>ΠΟΣΕΣ ΩΡΕΣ ΒΛΕΠΕΙΣ ΒΙΝΤΕΟ;</h3>
    <input type="text" name="ores_video">
    <br>
    <h3>ΑΠΟ ΠΟΙΑ ΣΥΣΚΕΥΗ;</h3>
    <select name="siskeui">
        <option value="tablet">tablet</option>
        <option value="phone">τηλέφωνο</option>
        <option value="tv">τηλεόραση</option>
        <option value="pc">υπολογιστή</option>
    </select>
    <br>
    <h3>ΠΟΣΕΣ ΩΡΕΣ ΠΑΙΖΕΙΣ ΜΕ ΚΟΝΣΟΛΕΣ;</h3>
    <input type="text" name="ores_consolas">
    <br>
    <h3>ΠΟΣΕΣ ΦΟΡΕΣ ΦΟΡΤΙΖΕΙΣ;</h3>
    <select name="fortisi">
        <option value="mia">1</option>
        <option value="dio">2</option>
        <option value="treis">3</option>
        <option value="perisoteres">>3</option>
    </select>
    <br>
    <h3>ΤΙ ΑΠΟ ΤΑ ΚΑΤΩ ΚΑΝΕΙΣ;</h3>
    <p>Χρησιμοποιώ Wi-Fi αντί για δεδομένα;</p>
    <input type="checkbox" name="ti_kano[]" value="wifi">
    <p>Κατεβάζω βίντεο αντί να τα βλέπω συνεχώς online;</p>
    <input type="checkbox" name="ti_kano[]" value="download">
    <p>Κλείνω τις συσκευές όταν δεν τις χρησιμοποιώ;</p>
    <input type="checkbox" name="ti_kano[]" value="off">
    <p>Χρησιμοποιώ λειτουργία εξοικονόμησης ενέργειας;</p>
    <input type="checkbox" name="ti_kano[]" value="energy">
    <p>Αφήνω πολλές εφαρμογές ανοιχτές;</p>
    <input type="checkbox" name="ti_kano[]" value="apps">
    <br>
    <h3>ΕΧΕΙΣ ΦΩΤΟΒΟΛΤΑΪΚΑ;</h3>
    <input type="checkbox" name="fotovoltaika">
    <br>
    <h3>ΠΑΡΑΚΟΛΟΥΘΕΙΣ ΒΙΝΤΕΟ ΜΟΝΟΣ ΣΟΥ;</h3>
    <input type="checkbox" name="parakolouthisi">
    <br><br>
    <input type="submit" value="SUBMIT" name="sub">
</form>
<?php
if (isset($_POST['sub'])) {
    $score = 100;
    $siskeui = $_POST["siskeui"];
    $ores_video = (float) $_POST["ores_video"];
    $ores_consolas = (float) $_POST["ores_consolas"];
    $fortisi = $_POST["fortisi"];
    // TI KANO
    if (isset($_POST['ti_kano'])) {
        foreach ($_POST['ti_kano'] as $activity) {

            if ($activity == "wifi") {
                $score += 5;
            }

            if ($activity == "download") {
                $score += 5;
            }

            if ($activity == "off") {
                $score += 10;
            }

            if ($activity == "energy") {
                $score += 5;
            }

            if ($activity == "apps") {
                $score -= 5;
            }
        }
    }
    // VIDEO HOURS
    $score -= $ores_video * 3;
    // CHARGING
    if ($fortisi == "mia") {
        $score -= 2;
    }
    elseif ($fortisi == "dio") {
        $score -= 5;
    }
    elseif ($fortisi == "treis") {
        $score -= 8;
    }
    elseif ($fortisi == "perisoteres") {
        $score -= 10;
    }
    // DEVICE
    if ($siskeui == "phone") {
        $score -= 5;
    }
    elseif ($siskeui == "tablet") {
        $score -= 8;
    }
    elseif ($siskeui == "tv") {
        $score -= 15;
    }
    elseif ($siskeui == "pc") {
        $score -= 10;
    }
    // CONSOLE HOURS
    $score -= $ores_consolas * 3;
    // SOLAR PANELS
    if (isset($_POST['fotovoltaika'])) {
        $score += 10;
    }
    // WATCHING ALONE
    if (isset($_POST['parakolouthisi'])) {
        $score -= 5;
    }
    // SCORE LIMITS
    if ($score > 100) {
        $score = 100;
    }
    else {
        if ($score < 0) {
            $score = 0;
        }
    }
    echo "<h2>Το Score σου είναι: $score / 100</h2>";
    // VIDEO (DEVICE CONSUMPTION)
    $video_kwh = $ores_video * 0.05;
    // CONSOLE CONSUMPTION
    $console_kwh = $ores_consolas * 0.15;
    // CHARGING CONSUMPTION
    if ($fortisi == "mia") {
        $charging_kwh = 0.02;
    }
    elseif ($fortisi == "dio") {
        $charging_kwh = 0.04;
    }
    elseif ($fortisi == "treis") {
        $charging_kwh = 0.06;
    }
    elseif ($fortisi == "perisoteres") {
        $charging_kwh = 0.08;
    }
    // TOTAL KWH
    $total_kwh = $video_kwh + $console_kwh + $charging_kwh;
    // CO2 CALCULATION
    $co2_factor = 0.40;
    $total_co2 = $total_kwh * $co2_factor;

    // DISPLAY RESULTS
    echo "<h2>Energy Consumption</h2>";
    echo "Video: " . round($video_kwh, 3) . " kWh<br>";
    echo "Console: " . round($console_kwh, 3) . " kWh<br>";
    echo "Charging: " . round($charging_kwh, 3) . " kWh<br>";

    echo "<h3>Total Energy: " . round($total_kwh, 3) . " kWh</h3>";

    echo "<h2>Total CO2: " . round($total_co2, 3) . " kg CO2</h2>";
}
else {

    echo "ΔΩΣΕ ΣΤΟΙΧΕΙΑ";

}
?>
<style>
#div1 {
  border-radius: 25px;
  background-color:#80D1FF;
  padding: 20px;
  width: 30%;
height: 50px;}
  </style>