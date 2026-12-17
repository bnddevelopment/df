<html>
<head>
    <meta charset="UTF-8">
    <title>Αποτελέσματα & Συμβουλές</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div id="div1">
	<a href="index2.php" class="button-style">Αρχική</a>
	<a href="ypologismos.php" class="button-style">Υπολογισμός</a>
	<a href="symvoules.php" class="button-style">Συμβουλές</a>
	<a href="plirofories.php" class="button-style">Πληροφορίες</a>
</div>

<h1>Αποτελέσματα & Προσωπικές Συμβουλές</h1>

<?php
if (isset($_POST['sub'])) {
    
    // 1. ΠΑΙΡΝΟΥΜΕ ΤΙΣ ΑΠΑΝΤΗΣΕΙΣ ΑΠΟ ΤΗ ΦΟΡΜΑ
    $siskeui = $_POST["siskeui"];
    $ores_video = (float) $_POST["ores_video"];
    $ores_consolas = (float) $_POST["ores_consolas"];
    $fortisi = $_POST["fortisi"];

    // 2. ΥΠΟΛΟΓΙΣΜΟΣ SCORE ΚΑΙ ΚΑΤΑΝΑΛΩΣΗΣ
    $score = 100;
    $score -= $ores_video * 3;
    $score -= $ores_consolas * 3;

    if ($fortisi == "mia") { $score -= 2; $charging_kwh = 0.02; }
    if ($fortisi == "dio") { $score -= 5; $charging_kwh = 0.04; }
    if ($fortisi == "treis") { $score -= 8; $charging_kwh = 0.06; }
    if ($fortisi == "perisoteres") { $score -= 10; $charging_kwh = 0.08; }

    if ($siskeui == "phone") { $score -= 5; }
    if ($siskeui == "tablet") { $score -= 8; }
    if ($siskeui == "tv") { $score -= 15; }
    if ($siskeui == "pc") { $score -= 10; }

    if (isset($_POST['fotovoltaika'])) { $score += 10; }
    if (isset($_POST['parakolouthisi'])) { $score -= 5; }

    // Έλεγχος για τα checkboxes (ti_kano)
    $wifi = "oxi";
    $download = "oxi";
    $off = "oxi";
    $energy = "oxi";
    $apps = "oxi";

    if (isset($_POST['ti_kano'])) {
        foreach ($_POST['ti_kano'] as $activity) {
            if ($activity == "wifi") { $score += 5; $wifi = "nai"; }
            if ($activity == "download") { $score += 5; $download = "nai"; }
            if ($activity == "off") { $score += 10; $off = "nai"; }
            if ($activity == "energy") { $score += 5; $energy = "nai"; }
            if ($activity == "apps") { $score -= 5; $apps = "nai"; }
        }
    }

    if ($score > 100) { $score = 100; }
    if ($score < 0) { $score = 0; }

    $video_kwh = $ores_video * 0.05;
    $console_kwh = $ores_consolas * 0.15;
    $total_kwh = $video_kwh + $console_kwh + $charging_kwh;
    $total_co2 = $total_kwh * 0.40;

    // ΕΜΦΑΝΙΣΗ ΑΠΟΤΕΛΕΣΜΑΤΩΝ
    echo "<h2>Το Score σου είναι: $score / 100</h2>";
    echo "Συνολική Ενέργεια: " . round($total_kwh, 3) . " kWh<br>";
    echo "Συνολικό CO2: " . round($total_co2, 3) . " kg CO2<hr>";

    // 3. ΣΥΜΒΟΥΛΕΣ ΜΕ ΑΠΛΑ IF
    echo "<h2>Οι συμβουλές σου:</h2>";
    echo "<ul>";

    if ($ores_video > 3) {
        echo "<li>Βλέπεις πολλές ώρες βίντεο. Μείωσε την ποιότητα εικόνας (π.χ. 720p) για εξοικονόμηση ενέργειας.</li>";
    }
    if ($siskeui == "tv") {
        echo "<li>Η τηλεόραση καίει πολύ ρεύμα. Προτίμησε κινητό ή tablet για μικρά βίντεο.</li>";
    }
    if ($siskeui == "pc") {
        echo "<li>Ο υπολογιστής καταναλώνει αρκετή ενέργεια. Βάλε τον σε αναστολή λειτουργίας (Sleep) όταν φεύγεις.</li>";
    }
    if ($ores_consolas > 2) {
        echo "<li>Παίζεις αρκετές ώρες κονσόλα. Κλείνε την εντελώς όταν τελειώνεις το παιχνίδι.</li>";
    }
    if ($fortisi == "treis") {
        echo "<li>Φορτίζεις 3 φορές τη μέρα. Μείωσε τη φωτεινότητα της οθόνης σου.</li>";
    }
    if ($fortisi == "perisoteres") {
        echo "<li>Φορτίζεις πάνω από 3 φορές τη μέρα. Κλείσε το Bluetooth και το GPS όταν δεν τα χρειάζεσαι.</li>";
    }
    if ($wifi == "oxi") {
        echo "<li>Χρησιμοποίησε Wi-Fi αντί για δεδομένα, γιατί τα δεδομένα τρώνε γρήγορα την μπαταρία.</li>";
    }
    if ($download == "oxi") {
        echo "<li>Κατέβαζε τα αγαπημένα σου βίντεο αντί να τα βλέπεις συνεχώς online.</li>";
    }
    if ($off == "oxi") {
        echo "<li>Κλείνε τις συσκευές σου όταν δεν τις χρησιμοποιείς.</li>";
    }
    if ($energy == "oxi") {
        echo "<li>Ενεργοποίησε τη λειτουργία εξοικονόμησης ενέργειας στη συσκευή σου.</li>";
    }
    if ($apps == "nai") {
        echo "<li>Μην αφήνεις πολλές εφαρμογές ανοιχτές στο παρασκήνιο.</li>";
    }
    if (!isset($_POST['fotovoltaika'])) {
        echo "<li>Η εγκατάσταση φωτοβολταϊκών βοηθάει στην παραγωγή καθαρής ενέργειας.</li>";
    }
    if (isset($_POST['parakolouthisi'])) {
        echo "<li>Όταν μπορείς, βλέπε ταινίες με παρέα σε μία οθόνη αντί για ξεχωριστές συσκευές.</li>";
    }

    echo "</ul>";

} else {
    echo "<p>Δεν έχεις συμπληρώσει ακόμα τη φόρμα. Πήγαινε στον <a href='ypologismos.php'>Υπολογισμό</a>.</p>";
}
?>

<style>
#div1 {
  border-radius: 25px;
  background-color:#80D1FF;
  padding: 20px;
  width: 40%;
  height: 50px;
}
</style>

</body>
</html>
