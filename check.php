
<?php

if (isset($_POST["username"]) && isset($_POST["usernumber"])) {

    $username = $_POST["username"];
    $usernumber = $_POST["usernumber"];

    if ($username == "nizar" && $usernumber == "12345") {

        echo "تم تسجيل الدخول بنجاح";

    } else {

        echo "خطأ: اسم المستخدم أو الرقم غير صحيح";

    }

} else {

    echo "لم يتم إرسال البيانات";

}

?>
