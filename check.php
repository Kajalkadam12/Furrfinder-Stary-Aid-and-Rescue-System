<?php 
$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'rescuestray03@gmail.com';
$mail->Password = 'your_app_password';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;
$mail->setFrom('rescuestray03@gmail.com', 'FurrFinder');
$mail->addAddress('yourtestemail@example.com');
$mail->Subject = 'SMTP Test';
$mail->Body = 'This is a test email.';
$mail->send();
echo 'Email sent successfully';
?>