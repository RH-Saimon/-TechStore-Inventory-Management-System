<?php
include '../config/db.php';
include '../includes/auth.php';

require_once '../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$order_id = intval($_GET['id'] ?? 0);

if ($order_id <= 0) {
    die("Invalid Order ID");
}

// Fetch order
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Order not found");
}

// Fetch order items
$stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items = $stmt->get_result();

// Build invoice HTML
$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; color: #333; font-size: 12px; }
    .header { text-align: center; margin-bottom: 25px; }
    .header h1 { color: #2563eb; margin-bottom: 5px; }
    .details { margin-bottom: 20px; line-height: 1.7; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
    th { background: #2563eb; color: white; }
    .total { text-align: right; margin-top: 20px; font-size: 16px; font-weight: bold; }
    .footer { text-align: center; margin-top: 40px; color: #777; }
</style>
</head>
<body>

<div class="header">
    <h1>TechStore</h1>
    <p>Order Invoice</p>
</div>

<div class="details">
    <strong>Invoice / Order ID:</strong> #' . $order_id . '<br>
    <strong>Order Date:</strong> ' . htmlspecialchars($order['order_date']) . '<br>
    <strong>Customer:</strong> ' . htmlspecialchars($order['customer_name']) . '<br>
    <strong>Phone:</strong> ' . htmlspecialchars($order['phone']) . '<br>
    <strong>Email:</strong> ' . htmlspecialchars($order['email']) . '<br>
    <strong>Address:</strong> ' . htmlspecialchars($order['address']) . '<br>
    <strong>Payment Method:</strong> ' . htmlspecialchars($order['payment_method']) . '<br>
    <strong>Order Status:</strong> ' . htmlspecialchars($order['order_status']) . '
</div>

<table>
<thead>
<tr>
    <th>Product</th>
    <th>Unit Price</th>
    <th>Quantity</th>
    <th>Subtotal</th>
</tr>
</thead>
<tbody>';

$calculated_total = 0;

while ($item = $items->fetch_assoc()) {
    $calculated_total += (float)$item['subtotal'];

    $html .= '
    <tr>
        <td>' . htmlspecialchars($item['product_name']) . '</td>
        <td>৳' . number_format((float)$item['price'], 2) . '</td>
        <td>' . (int)$item['quantity'] . '</td>
        <td>৳' . number_format((float)$item['subtotal'], 2) . '</td>
    </tr>';
}

$html .= '
</tbody>
</table>

<div class="total">
    Grand Total: ৳' . number_format((float)$order['total_amount'], 2) . '
</div>

<div class="footer">
    <p>Thank you for shopping with TechStore!</p>
</div>

</body>
</html>';

// Generate PDF
$options = new Options();
$options->set('isRemoteEnabled', false);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$dompdf->stream("TechStore-Invoice-" . $order_id . ".pdf", [
    "Attachment" => true
]);

exit;
