<?php
echo "<strong>Name: Takada, Hikaru A.
<br>CYS: BSIS - 2A
<br>Subject: CT-WA 213</strong>";
?>

<?php

$takada_sts = 93;
$takada_rlw = 95;
$takada_mad = 90;
$takada_pe = 96;
$takada_isdcn = 98;
$takada_ctwa = 95;
$takada_dsa = 96;
$takada_ccim = 90;

$takada_average = (
    $takada_sts +
    $takada_rlw +
    $takada_mad +
    $takada_pe +
    $takada_isdcn +
    $takada_ctwa +
    $takada_dsa +
    $takada_ccim
) / 8;

if ($takada_average >= 74.5) {
    $takada_remarks = "Passed";
} else {
    $takada_remarks = "Failed";
}

if ($takada_average >= 90 && $takada_average <= 100) {
    $takada_scale = "A";
} elseif ($takada_average >= 80 && $takada_average < 89) {
    $takada_scale = "B";
} elseif ($takada_average >= 70 && $takada_average < 79) {
    $takada_scale = "C";
} elseif ($takada_average >= 60 && $takada_average < 69) {
    $takada_scale = "D";
} elseif ($takada_average >= 0 && $takada_average < 59) {
    $takada_scale = "E";
} else {
    $takada_scale = "Failed";
}

echo "<br><br><strong>Subject Grades</strong><br>";
echo "STS: $takada_sts<br>";
echo "RLW: $takada_rlw<br>";
echo "MAD: $takada_mad<br>";
echo "PE: $takada_pe<br>";
echo "IS-DCN: $takada_isdcn<br>";
echo "CT-WA: $takada_ctwa<br>";
echo "DSA: $takada_dsa<br>";
echo "CC-IM: $takada_ccim<br><br>";

echo "<strong>Average Grade:</strong> " . number_format($takada_average, 2) . "<br>";
echo "<strong>Remarks:</strong> " . $takada_remarks . "<br>";
echo "<strong>Grade Scale:</strong> $takada_scale<br>";
?>
