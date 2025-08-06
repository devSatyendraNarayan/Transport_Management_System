<?php

// Function to send an email with the new password
function email_sms($email, $mobile, $name, $newPassword)
{
  $subject = "Password Reset Notification";

  // Email message body
  $message = "Dear $name,\n\n";
  $message .= "Your new password is: $newPassword\n\n";
  $message .= "Please log in and change your password immediately.\n";
  $message .= "If you did not request a password reset, please ignore this email.\n\n";
  $message .= "Thank you,\n";
  $message .= "GGR Transport Team";

  // Email headers
  $headers = "From: noreply@ggrtransport.com\r\n"; // Change this to your sender email address
  $headers .= "Reply-To: noreply@ggrtransport.com\r\n"; // Change this if you want replies
  $headers .= "Content-type: text/plain; charset=UTF-8\r\n"; // Set content type to plain text

  // Attempt to send the email
  if (mail($email, $subject, $message, $headers)) {
    return true; // Email sent successfully
  } else {
    return false; // Email failed to send
  }
}
