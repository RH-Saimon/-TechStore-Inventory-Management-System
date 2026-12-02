
<?php
session_start();

if (!isset($_SESSION['last_order_id'])) {
    die("Unauthorized access.");
}

$order_id = intval($_GET['id'] ?? 0);

if ($order_id !== (int)$_SESSION['last_order_id']) {
    die("You are not authorized to view this invoice.");
}

include '../config/db.php';
require_once '../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Order not found.");
}

$stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items = $stmt->get_result();

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    @page {
        margin: 35px;
    }

    body {
        font-family: DejaVu Sans, sans-serif;
        color: #334155;
        font-size: 12px;
    }

    .header {
        background: #172554;
        color: white;
        padding: 25px;
        border-radius: 8px;
    }

    .header h1 {
        margin: 0;
        font-size: 28px;
        color: white;
    }

    .header p {
        margin: 6px 0 0;
        color: #cbd5e1;
    }

    .invoice-title {
        text-align: right;
        margin-top: 25px;
        margin-bottom: 20px;
    }

    .invoice-title h2 {
        color: #2563eb;
        font-size: 23px;
        margin-bottom: 5px;
    }

    .info-table {
        width: 100%;
        margin-top: 15px;
        border-collapse: collapse;
    }

    .info-table td {
        padding: 7px 5px;
        vertical-align: top;
    }

    .label {
        color: #64748b;
        font-weight: bold;
    }

    .section-title {
        font-size: 15px;
        color: #172554;
        margin-top: 25px;
        margin-bottom: 10px;
    }

    .product-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 12px;
    }

    .product-table th {
        background: #172554;
        color: white;
        padding: 12px 8px;
        text-align: left;
    }

    .product-table td {
        border-bottom: 1px solid #e2e8f0;
        padding: 12px 8px;
    }

    .total-box {
        margin-top: 20px;
        text-align: right;
        padding: 15px;
        background: #eff6ff;
        color: #172554;
        font-size: 18px;
        font-weight: bold;
    }

    .note {
        margin-top: 30px;
        padding: 12px;
        background: #f8fafc;
        border-left: 4px solid #2563eb;
    }

    .footer {
        text-align: center;
        margin-top: 40px;
        color: #64748b;
        border-top: 1px solid #e2e8f0;
        padding-top: 15px;
    }
</style>
</head>

<body>

<div class="header">
    <h1>TechStore</h1>
    <p>Computer & Technology Products</p>
</div>

<div class="invoice-title">
    <h2>ORDER INVOICE</h2>
    <strong>Invoice No:</strong> TS-' . $order_id . '<br>
    <strong>Date:</strong> ' . htmlspecialchars($order['order_date']) . '
</div>

<h3 class="section-title">Customer Information</h3>

<table class="info-table">
<tr>
    <td width="50%">
        <span class="label">Customer Name:</span><br>
        ' . htmlspecialchars($order['customer_name']) . '
    </td>
    <td width="50%">
        <span class="label">Phone:</span><br>
        ' . htmlspecialchars($order['phone']) . '
    </td>
</tr>
<tr>
    <td>
        <span class="label">Email:</span><br>
        ' . htmlspecialchars($order['email']) . '
    </td>
    <td>
        <span class="label">Payment Method:</span><br>
        ' . htmlspecialchars($order['payment_method']) . '
    </td>
</tr>
<tr>
    <td colspan="2">
        <span class="label">Delivery Address:</span><br>
        ' . htmlspecialchars($order['address']) . '
    </td>
</tr>
</table>

<h3 class="section-title">Order Items</h3>

<table class="product-table">
<thead>
<tr>
    <th>Product</th>
    <th>Unit Price</th>
    <th>Quantity</th>
    <th>Subtotal</th>
</tr>
</thead>
<tbody>';

while ($item = $items->fetch_assoc()) {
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

<div class="total-box">
    Grand Total: ৳' . number_format((float)$order['total_amount'], 2) . '
</div>

<div class="note">
    <strong>Order Status:</strong>
    ' . htmlspecialchars($order['order_status']) . '<br><br>
    <strong>Payment:</strong>
    Cash on Delivery
</div>

<div class="footer">
    <strong>Thank You for Shopping with TechStore!</strong>
    <p>We appreciate your business.</p>
</div>

</body>
</html>';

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
