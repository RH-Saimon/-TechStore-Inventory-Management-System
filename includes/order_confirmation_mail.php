<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

function sendOrderConfirmationEmail($email, $customer_name, $product_name, $quantity, $total_price)
{
    $mailConfig = require __DIR__ . '/../config/mail.php';

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $mailConfig['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $mailConfig['username'];
        $mail->Password = $mailConfig['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $mailConfig['port'];

        $mail->setFrom($mailConfig['from_email'], 'TechStore');
        $mail->addAddress($email, $customer_name);

        $mail->isHTML(true);
        $mail->Subject = 'Order Confirmation - TechStore';

        $safe_name = htmlspecialchars($customer_name);
        $safe_product = htmlspecialchars($product_name);

        $mail->Body = "
            <div style='font-family:Arial,sans-serif;padding:20px;'>
                <h2 style='color:#2563eb;'>TechStore</h2>
                <h3>Order Confirmed!</h3>
                <p>Dear <strong>{$safe_name}</strong>,</p>
                <p>Thank you for shopping with TechStore.</p>
                <p>Your order has been successfully placed.</p>

                <table border='1' cellpadding='10' cellspacing='0'
                       style='border-collapse:collapse;width:100%;'>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                    </tr>
                    <tr>
                        <td>{$safe_product}</td>
                        <td>{$quantity}</td>
                        <td>৳" . number_format($total_price, 2) . "</td>
                    </tr>
                </table>

                <p><strong>Order Status:</strong> Confirmed</p>
                <p>Thank you for choosing TechStore!</p>
            </div>
        ";

        $mail->AltBody =
            "Dear $customer_name, your order for $product_name "
            . "($quantity pieces) has been confirmed. Total: ৳"
            . number_format($total_price, 2);

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Order confirmation email failed: " . $mail->ErrorInfo);
        return false;
    }
}