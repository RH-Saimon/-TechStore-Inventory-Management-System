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

function sendStoreOrderConfirmationEmail(
    $email,
    $customer_name,
    $order_id,
    $products,
    $total_amount
) {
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
        $mail->Subject = "Order #{$order_id} Confirmation - TechStore";

        $safe_name = htmlspecialchars($customer_name);
        $product_rows = '';

        foreach ($products as $product) {
            $safe_product_name = htmlspecialchars($product['product_name']);
            $quantity = (int)$product['quantity'];
            $subtotal = number_format($product['subtotal'], 2);

            $product_rows .= "
                <tr>
                    <td style='padding:10px;border:1px solid #ddd;'>
                        {$safe_product_name}
                    </td>
                    <td style='padding:10px;border:1px solid #ddd;'>
                        {$quantity}
                    </td>
                    <td style='padding:10px;border:1px solid #ddd;'>
                        ৳{$subtotal}
                    </td>
                </tr>
            ";
        }

        $formatted_total = number_format($total_amount, 2);

        $mail->Body = "
            <div style='font-family:Arial,sans-serif;padding:25px;color:#333;'>
                <h2 style='color:#2563eb;'>TechStore</h2>

                <h3>Your Order Has Been Confirmed!</h3>

                <p>Dear <strong>{$safe_name}</strong>,</p>

                <p>Thank you for shopping with TechStore.
                Your order has been successfully placed.</p>

                <p><strong>Order ID:</strong> #{$order_id}</p>

                <table style='border-collapse:collapse;width:100%;'>
                    <thead>
                        <tr style='background:#f3f4f6;'>
                            <th style='padding:10px;border:1px solid #ddd;'>Product</th>
                            <th style='padding:10px;border:1px solid #ddd;'>Quantity</th>
                            <th style='padding:10px;border:1px solid #ddd;'>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        {$product_rows}
                    </tbody>
                </table>

                <h3 style='margin-top:20px;'>
                    Total Amount: ৳{$formatted_total}
                </h3>

                <p><strong>Payment Method:</strong> Cash on Delivery</p>
                <p><strong>Order Status:</strong> Pending</p>

                <p>We will process your order soon.</p>

                <p>Thank you for choosing TechStore!</p>
            </div>
        ";

        $mail->AltBody =
            "Dear {$customer_name}, your TechStore order #{$order_id} "
            . "has been placed successfully. Total: ৳{$formatted_total}. "
            . "Payment: Cash on Delivery.";

        $mail->send();

        return true;

    } catch (Exception $e) {
        error_log(
            "Store order confirmation email failed: " . $mail->ErrorInfo
        );
        return false;
    }
}

function sendOrderStatusEmail($email, $customer_name, $order_id, $status)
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
        $mail->Subject = "Order #{$order_id} Status Updated - TechStore";

        $safe_name = htmlspecialchars($customer_name);
        $safe_status = htmlspecialchars($status);

        $mail->Body = "
            <div style='font-family:Arial,sans-serif;padding:25px;color:#333;'>
                <h2 style='color:#2563eb;'>TechStore</h2>

                <h3>Your Order Has Been Confirmed!</h3>

                <p>Dear <strong>{$safe_name}</strong>,</p>

                <p>Good news! Your order has been confirmed by TechStore.</p>

                <p><strong>Order ID:</strong> #{$order_id}</p>

                <p>
                    <strong>Current Order Status:</strong>
                    <span style='color:green;'>{$safe_status}</span>
                </p>

                <p>We will process your order soon.</p>

                <p>Thank you for choosing TechStore!</p>
            </div>
        ";

        $mail->AltBody =
            "Dear {$customer_name}, your order #{$order_id} "
            . "has been confirmed by TechStore.";

        $mail->send();
        return true;

    }   catch (Exception $e) {
        error_log("Order status email failed: " . $e->getMessage());
        error_log("SMTP Error: " . $mail->ErrorInfo);
        return false;
    }
}