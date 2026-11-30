<?php
// PHP mail() - Week 9 "PHP Email" lecture (COMP1841)
// and PHP Group (2024) mail. https://www.php.net/manual/en/function.mail.php
if(isset($_POST['message'])){
    // Put YOUR OWN email address here - never the lecturer's
    $to = 'your.email@example.com';
    $subject = 'Message from the Internet Joke Database';

    $email = trim($_POST['email']);
    $errors = [];
    if (trim($_POST['message']) == '') {
        $errors[] = 'Please type a message.';
    }
    // FILTER_VALIDATE_EMAIL also stops extra header lines being injected into "Reply-To"
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (empty($errors)) {
        $message = "Name: " . $_POST['name'] . "\n";
        $message .= "Email: " . $email . "\n\n";
        $message .= $_POST['message'];
        $headers = "From: noreply@ijdb.local\r\nReply-To: " . $email;

        if (mail($to, $subject, $message, $headers)) {
            $output = '<p>Thank you, your message has been sent.</p>';
        } else {
            $output = '<p>Sorry, the message could not be sent. Mail is not set up on this server.</p>';
        }
    } else {
        ob_start();
        include 'templates/mailform.html.php';
        $output = ob_get_clean();
    }
    $title = 'Contact us';
}else{
    $errors = [];
    $title = 'Contact us';
    ob_start();
    include 'templates/mailform.html.php';
    $output = ob_get_clean();
}
include 'templates/layout.html.php';
