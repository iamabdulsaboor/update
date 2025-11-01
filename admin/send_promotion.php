<?php
require '../config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/src/Exception.php';
require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_ids = $_POST['user_ids']; 
    $message = trim($_POST['message']);

    if (!empty($user_ids) && !empty($message)) {
    
        $user_emails = [];
        foreach ($user_ids as $user_id) {
            $stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $user_emails[] = $row['email'];
            }
            $stmt->close();
        }

      
        $mail = new PHPMailer(true);

        try {
          
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'saboor2882@gmail.com'; 
            $mail->Password = 'qpadyxjexcrojlwr'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('saboor2882@gmail.com', 'Admin'); 
            $mail->Subject = 'New Promotion';
            $mail->Body = $message;
            $mail->isHTML(true);

          
            foreach ($user_emails as $email) {
                $mail->addAddress($email);
            }

            if ($mail->send()) {
             
                $user_ids_str = implode(',', $user_ids);
                $stmt = $conn->prepare("INSERT INTO promotions (user_ids, message) VALUES (?, ?)");
                $stmt->bind_param("ss", $user_ids_str, $message);
                $stmt->execute();
                $stmt->close();

                header("Location: Promotion.php?success=1"); 
                exit();
            } else {
                header("Location: Promotion.php?error=1"); 
                exit();
            }
        } catch (Exception $e) {
            header("Location: Promotion.php?error=1"); 
            exit();
        }
    } else {
        header("Location: Promotion.php?error=1"); 
        exit();
    }
}
?>
