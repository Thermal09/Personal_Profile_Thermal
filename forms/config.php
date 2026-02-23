<?php
// Gmail SMTP Configuration
// To use this, you need to:
// 1. Enable "Less secure app access" in Gmail account settings, OR
// 2. Create an App Password at https://myaccount.google.com/apppasswords
//    (If you have 2FA enabled, you MUST use an App Password)

define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'thaboswaba@gmail.com');
define('MAIL_PASSWORD', 'your_app_password_here'); // Replace with Gmail App Password
define('MAIL_FROM_NAME', 'Thabo Swaba - Portfolio');
define('MAIL_FROM_EMAIL', 'thaboswaba@gmail.com');
define('MAIL_TO', 'thaboswaba@gmail.com');
?>
