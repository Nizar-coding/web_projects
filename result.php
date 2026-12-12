
<?php

$mark = 0;

if (isset($_POST["q1"]) && $_POST["q1"] == "2") {
    $mark += 2;
}

if (isset($_POST["q2"]) && $_POST["q2"] == "3") {
    $mark += 2;
}

if (isset($_POST["q3"]) && $_POST["q3"] == "1") {
    $mark += 2;
}

echo "<h2>نتيجة الاختبار</h2>";
echo "درجتك هي: " . $mark . " من 6";

?>
