<?php
require('../../libs/fpdf/fpdf.php');
include "../../includes/db_connect.php";

if (!isset($_GET['order_id'])) {
    die("Invalid request");
}

$order_id = $_GET['order_id'];
$sql = "SELECT * FROM orders WHERE order_id='$order_id'";
$result = mysqli_query($conn, $sql);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    die("Order not found.");
}

$address = $order['address'] . ', ' .
           $order['village_city'] . ', ' .
           ($order['taluka'] ? $order['taluka'] . ', ' : '') .
           $order['district'] . ', ' .
           $order['state'] . ' - ' . $order['pincode'];

$pdf = new FPDF();
$pdf->AddPage();

// Colors
$green = [46, 139, 87];
$lightGreen = [234, 255, 234];
$gray = [245, 245, 245];
$darkText = [34, 34, 34];

// Header Box
$pdf->SetFillColor($lightGreen[0], $lightGreen[1], $lightGreen[2]);
$pdf->Rect(10, 10, 190, 30, 'F');

// Title - Flora Heaven Nursery
$pdf->SetFont('Arial', 'B', 22);
$pdf->SetTextColor($green[0], $green[1], $green[2]);
$pdf->SetXY(10, 12);
$pdf->Cell(190, 10, 'Flora Heaven Nursery', 0, 2, 'C');

$pdf->SetFont('Arial', 'I', 11);
$pdf->SetTextColor(60, 60, 60);
$pdf->Cell(190, 8, 'Contact: 7558427950 | www.floraheaven.com', 0, 1, 'C');
$pdf->Ln(8);

// Bill Title
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetFillColor($green[0], $green[1], $green[2]);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(0, 12, 'Payment Bill', 0, 1, 'C', true);
$pdf->Ln(5);

// Order Info
$pdf->SetFont('Arial', 'B', 13);
$pdf->SetTextColor($green[0], $green[1], $green[2]);
$pdf->Cell(0, 10, 'Order Details', 0, 1);

$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor($darkText[0], $darkText[1], $darkText[2]);
$pdf->SetFillColor($gray[0], $gray[1], $gray[2]);

$pdf->Cell(50, 10, 'Order ID:', 0, 0);
$pdf->Cell(0, 10, $order['order_id'], 0, 1, '', true);

$pdf->Cell(50, 10, 'Payment Method:', 0, 0);
$pdf->Cell(0, 10, $order['payment_method'], 0, 1, '', true);

if ($order['payment_method'] === 'Online Payment' && !empty($order['payment_id'])) {
    $pdf->Cell(50, 10, 'Payment ID:', 0, 0);
    $pdf->Cell(0, 10, $order['payment_id'], 0, 1, '', true);
}
$pdf->Ln(5);

// Customer Info
$pdf->SetFont('Arial', 'B', 13);
$pdf->SetTextColor($green[0], $green[1], $green[2]);
$pdf->Cell(0, 10, 'Customer Information', 0, 1);

$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor($darkText[0], $darkText[1], $darkText[2]);

$pdf->Cell(50, 10, 'Full Name:', 0, 0);
$pdf->Cell(0, 10, $order['full_name'], 0, 1);

$pdf->Cell(50, 10, 'Mobile Number:', 0, 0);
$pdf->Cell(0, 10, $order['mobile_number'], 0, 1);

$pdf->Cell(50, 10, 'Address:', 0, 1);
$pdf->MultiCell(0, 10, $address);
$pdf->Ln(5);

// Footer Message
$pdf->SetFont('Arial', 'I', 12);
$pdf->SetTextColor($green[0], $green[1], $green[2]);
$pdf->Cell(0, 10, 'Thank you for choosing Flora Heaven Nursery!', 0, 1, 'C');

$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(100);
$pdf->Cell(0, 10, 'This is a computer-generated bill. No signature required.', 0, 1, 'C');

// Output PDF in browser tab and allow download from there
$pdf->Output("I", "Bill_{$order_id}.pdf");
?>
