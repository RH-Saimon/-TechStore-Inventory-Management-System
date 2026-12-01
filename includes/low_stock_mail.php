<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

function sendLowStockEmail($product_name, $brand, $stock)
{
    $mailConfig = require __DIR__ . '/../config/mail.php';

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = $mailConfig['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $mailConfig['username'];
        $mail->Password   = $mailConfig['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $mailConfig['port'];

        $mail->setFrom($mailConfig['from_email'], $mailConfig['from_name']);
        $mail->addAddress($mailConfig['admin_email']);

        $mail->isHTML(true);
        $mail->Subject = 'Low Stock Alert - TechStore';

        $mail->Body = "
            <h2>Low Stock Alert</h2>
            <p>A product in your inventory has low stock.</p>
            <table border='1' cellpadding='10' cellspacing='0'>
                <tr>
                    <th>Product</th>
                    <td>{$product_name}</td>
                </tr>
                <tr>
                    <th>Brand</th>
                    <td>{$brand}</td>
                </tr>
                <tr>
                    <th>Remaining Stock</th>
                    <td>{$stock}</td>
                </tr>
            </table>
            <p>Please restock this product soon.</p>
        ";

        $mail->AltBody =
            "Low Stock Alert!\nProduct: $product_name\nBrand: $brand\nRemaining Stock: $stock";

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Low stock email failed: " . $mail->ErrorInfo);
        return false;
    }
}