
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>بيانات الطالب</title>
</head>
<body dir="rtl">

<h2>نموذج بيانات الطالب</h2>

<form method="post">

    الاسم الأول:
    <input type="text" name="first_name">
    <br><br>

    الاسم الأخير:
    <input type="text" name="last_name">
    <br><br>

    رقم الهاتف:
    <input type="text" name="phone">
    <br><br>

    البريد الإلكتروني:
    <input type="text" name="email">
    <br><br>

    الرمز البريدي:
    <input type="text" name="postal">
    <br><br>

    <input type="submit" name="send" value="إرسال">

    <input type="reset" value="مسح">

</form>

<?php

if (isset($_POST["send"])) {

    $first = $_POST["first_name"];
    $last = $_POST["last_name"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $postal = $_POST["postal"];

    if (empty($first) || empty($last) ||
        empty($phone) || empty($email) ||
        empty($postal)) {

        echo "يرجى تعبئة جميع الحقول";

    } else {

        // حذف جميع الرموز غير الرقمية من الهاتف
        $phone = preg_replace("/[^0-9]/", "", $phone);

        // التحقق من البريد الإلكتروني
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            echo "البريد الإلكتروني غير صحيح";

        } elseif (!preg_match("/^[0-9]{5}$/", $postal)) {

            echo "الرمز البريدي يجب أن يتكون من خمسة أرقام";

        } elseif (!preg_match("/^[0-9]+$/", $phone)) {

            echo "رقم الهاتف غير صحيح";

        } else {

            echo "<h3>تم تسجيل بيانات الطالب بنجاح</h3>";

            echo "الاسم الأول: " . htmlspecialchars($first) . "<br>";
            echo "الاسم الأخير: " . htmlspecialchars($last) . "<br>";
            echo "رقم الهاتف: " . htmlspecialchars($phone) . "<br>";
            echo "البريد الإلكتروني: " . htmlspecialchars($email) . "<br>";
            echo "الرمز البريدي: " . htmlspecialchars($postal);

        }

    }

}

?>

</body>
</html>
