
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تاريخ الميلاد</title>
</head>
<body dir="rtl">

<h2>حدد تاريخ ميلادك</h2>

<form method="post">

    اليوم:
    <select name="day">
        <?php
        for ($i = 1; $i <= 31; $i++) {
            echo "<option value='$i'>$i</option>";
        }
        ?>
    </select>

    الشهر:
    <select name="month">
        <?php
        for ($i = 1; $i <= 12; $i++) {
            echo "<option value='$i'>$i</option>";
        }
        ?>
    </select>

    السنة:
    <select name="year">
        <?php
        for ($i = 1980; $i <= 2026; $i++) {
            echo "<option value='$i'>$i</option>";
        }
        ?>
    </select>

    <br><br>
    <input type="submit" name="send" value="إرسال">

</form>

<?php

if (isset($_POST["send"])) {

    $day = $_POST["day"];
    $month = $_POST["month"];
    $year = $_POST["year"];

    echo "تاريخ ميلادك هو: ";
    echo $day . "/" . $month . "/" . $year;
}

?>

</body>
</html>
