<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

if (isset($_POST['submit'])) {
    $name    = strip_tags($_POST['name']);
    $email   = strip_tags($_POST['email']);
    $subject = strip_tags($_POST['subject']);
    $message = strip_tags($_POST['message']);

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'reader90j@gmail.com';
        $mail->Password   = 'ontqgzbqnbqplyvr';   // ← تأكد إنه صحيح
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // الحل المهم لمشكلة XAMPP
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        $mail->setFrom('reader90j@gmail.com', 'نموذج الاتصال');
        $mail->addAddress('reader90j@gmail.com');

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "
            <h3>رسالة جديدة من نموذج الاتصال</h3>
            <p><strong>الاسم:</strong> $name</p>
            <p><strong>الإيميل:</strong> $email</p>
            <p><strong>الموضوع:</strong> $subject</p>
            <hr>
            <p>$message</p>
        ";

        if ($mail->send()) {
            header("Location: index.php?status=success");
            exit();
        }

    } catch (Exception $e) {
        echo "<h2 style='color:red; text-align:center; margin-top:50px;'>خطأ في الإرسال:</h2>";
        echo "<p style='text-align:center;'>" . $mail->ErrorInfo . "</p>";
        echo "<p style='text-align:center;'><a href='index.php'>← رجوع للنموذج</a></p>";
    }
}