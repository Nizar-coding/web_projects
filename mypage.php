
<?php

$user_name = $_POST["user_name"];
$pass = $_POST["pass"];

if ($user_name == "nizar" && $pass == "12345") {

    echo "تم تسجيل الدخول بنجاح";

} else {

    echo "اسم المستخدم أو كلمة المرور غير صحيحة";

}

?>
