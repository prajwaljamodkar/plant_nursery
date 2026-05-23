<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Default to current month
$period = isset($_GET['period']) ? $_GET['period'] : 'month';
$title = "Monthly";

// Calculate date ranges
$now = new DateTime();
$date_from = clone $now;
$date_to = clone $now;

switch ($period) {
    case 'day':
        $title = "Daily";
        $date_from->modify('today');
        $date_to->modify('today');
        break;
    case 'week':
        $title = "Weekly";
        $date_from->modify('monday this week');
        $date_to->modify('sunday this week');
        break;
    case 'year':
        $title = "Yearly";
        $date_from->modify('first day of january this year');
        $date_to->modify('last day of december this year');
        break;
    default: // month
        $date_from->modify('first day of this month');
        $date_to->modify('last day of this month');
}

// Format dates for SQL query
$date_from_str = $date_from->format('Y-m-d');
$date_to_str = $date_to->format('Y-m-d');

// Get sales data
$query = "SELECT p.name, SUM(o.quantity) as total_quantity, 
          SUM(o.total_price) as total_sales, p.id
          FROM orders o
          JOIN products p ON o.product_id = p.id
          WHERE o.order_date BETWEEN ? AND ?
          AND o.order_status != 'Cancelled'
          GROUP BY p.id
          ORDER BY total_sales DESC";
          
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $date_from_str, $date_to_str);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sales Statistics</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="sales_statistics.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="statistics-container">
        <div class="page-header">
            <h1 style="font-size: 1.8rem; color: #2c3e50; font-weight: 600; display: flex; align-items: center; gap: 0.8rem;">
                <i class="fas fa-chart-line"></i> Sales Statistics
            </h1>
            <a href="admin_dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
        
        <div class="period-selector">
            <a href="?period=day" class="period-btn <?php echo $period == 'day' ? 'active' : ''; ?>">Daily</a>
            <a href="?period=week" class="period-btn <?php echo $period == 'week' ? 'active' : ''; ?>">Weekly</a>
            <a href="?period=month" class="period-btn <?php echo $period == 'month' ? 'active' : ''; ?>">Monthly</a>
            <a href="?period=year" class="period-btn <?php echo $period == 'year' ? 'active' : ''; ?>">Yearly</a>
        </div>
        
        <h3><?php echo $title; ?> Sales Report</h3>
        <p><?php echo $date_from->format('M d, Y'); ?> to <?php echo $date_to->format('M d, Y'); ?></p>
        
        <div class="chart-container">
            <canvas id="salesChart"></canvas>
        </div>
        
        <div class="total-sales">
            <?php
            $total_query = "SELECT SUM(total_price) as grand_total 
                           FROM orders 
                           WHERE order_date BETWEEN ? AND ?
                           AND order_status != 'Cancelled'";
            $stmt = $conn->prepare($total_query);
            $stmt->bind_param("ss", $date_from_str, $date_to_str);
            $stmt->execute();
            $total_result = $stmt->get_result();
            $total_row = $total_result->fetch_assoc();
            ?>
            <strong>Total Sales:</strong> ₹<?php echo number_format($total_row['grand_total'] ?? 0, 2); ?>
        </div>
        
        <table class="sales-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity Sold</th>
                    <th>Total Sales</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo $row['total_quantity']; ?></td>
                            <td>₹<?php echo number_format($row['total_sales'], 2); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 20px;">
                            <i class="fas fa-chart-pie" style="font-size: 2rem; color: #ddd; margin-bottom: 10px;"></i>
                            <p>No sales data available for this period</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <script>
        // Prepare data for chart
        const products = [];
        const salesData = [];
        const colors = [];
        
        <?php 
        mysqli_data_seek($result, 0);
        while ($row = $result->fetch_assoc()): 
            // Generate random color for each product
            $color = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
        ?>
            products.push('<?php echo addslashes($row['name']); ?>');
            salesData.push(<?php echo $row['total_sales']; ?>);
            colors.push('<?php echo $color; ?>');
        <?php endwhile; ?>
        
        // Create chart
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: products,
                datasets: [{
                    label: 'Sales (₹)',
                    data: salesData,
                    backgroundColor: colors,
                    borderColor: colors.map(c => c + 'cc'),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₹' + value.toLocaleString();
                            }
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return '₹' + context.raw.toLocaleString();
                            }
                        }
                    },
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
</body>
</html>