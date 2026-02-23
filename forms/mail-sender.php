<?php
// Email Sender - Simplified version

function sendEmailViaFormspree($name, $email, $subject, $message) {
    // Try using curl first (more reliable)
    if (function_exists('curl_init')) {
        $url = 'https://formspree.io/f/xzzbpnpa';
        
        $fields = array(
            'name' => urlencode($name),
            'email' => urlencode($email),
            'subject' => urlencode($subject),
            'message' => urlencode($message)
        );
        
        $field_string = '';
        foreach($fields as $key => $value) {
            $field_string .= $key . '=' . $value . '&';
        }
        $field_string = rtrim($field_string, '&');
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $field_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $result = @curl_exec($ch);
        curl_close($ch);
        
        error_log("Formspree curl result: " . ($result ? "sent" : "failed"));
        return ($result !== false);
    }
    
    // Fallback: file_get_contents
    $data = array(
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message
    );
    
    $options = array(
        'http' => array(
            'method' => 'POST',
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query($data),
            'timeout' => 10
        )
    );
    
    $context = stream_context_create($options);
    $result = @file_get_contents('https://formspree.io/f/xzzbpnpa', false, $context);
    
    error_log("Formspree file_get_contents result: " . ($result ? "sent" : "failed"));
    return ($result !== false);
}

// Fallback: Try local mail() function
function sendEmailViaLocalMail($to, $subject, $message, $from_address, $from_name = '') {
    $headers = "From: {$from_name} <{$from_address}>\r\n";
    $headers .= "Reply-To: {$from_address}\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    $result = @mail($to, $subject, $message, $headers);
    error_log("Local mail result: " . ($result ? "sent" : "failed"));
    return $result;
}
?>
