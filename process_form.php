<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    //PHP Validation
    if (empty($name) || empty($email) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.php?status=error");
        exit();
    }

    $to = 'dami.mro@outlook.com';
    $subject = 'Nowa wiadomość z formularza kontaktowego';
    $body = "Imię: $name\n";
    $body .= "E-mail: $email\n";
    $body .= "Wiadomość:\n$message";
    $headers = "From: $email";

    // Send mail
    if (mail($to, $subject, $body, $headers)) {
    // if (true){
        header("Location: index.php?status=success");
    } else {
        header("Location: index.php?status=error");
    }

    exit();

} else {
    header("Location: index.php");
    exit();
}
?>