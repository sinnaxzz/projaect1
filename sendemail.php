<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "info.georgesma@gmail.com";
    $user_email = $_POST['email'];
    $name = $_POST['name'];
    $message = $_POST['message'];

    if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        die("อีเมลไม่ถูกต้อง");
    }

    $subject = "$header";

    $body = "คุณได้รับข้อความใหม่:\n\n";
    $body .= "ชื่อ: $name\n";
    $body .= "อีเมล: $user_email\n";
    $body .= "ข้อความ:\n$message\n";

    $headers = "From: $user_email\r\n";
    $headers .= "Reply-To: $user_email\r\n";

    if (mail($to, $subject, $body, $headers)) {
        echo "ส่งอีเมลเรียบร้อยแล้ว!";
    } else {
        echo "ไม่สามารถส่งอีเมลได้ กรุณาลองใหม่อีกครั้ง";
    }
} else {
    echo "ไม่อนุญาตให้เข้าถึงโดยตรง";
}
?>
