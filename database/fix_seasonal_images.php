<?php
/**
 * Run this file ONCE in browser to update seasonal plant images in DB.
 * URL: http://localhost/plant_nursery/database/fix_seasonal_images.php
 */
include __DIR__ . '/../includes/db_connect.php';

$updates = [
    'Fiddle Leaf Fig' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCw2fl4gzrhv291n-jqYxJAZPX_L6rotxVhvf7lgTDBQ1jkOFTaoNfMkvGNt-xAz1PyZI6NQgyxW9s9SaLGUdke-bPqQ-rMgGIy1OUnvvnpaJLEsm5OxDuJfqfsK3tVJWJR6ZW84M6XgKOtLw8ftcuJVl9iCTZLXGAFfPtgwvtl2xCQLczFAdvuFdEkDH3RSSerFFOBTiVCaCftadV0MqcE9e2Wrks498BcI2I25akNai6y7ZBZl23OZ0kvBfcLGnXcQ9o1AoVuRTY',
    'Pinstripe Calathea' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC0rE9IQrcUn3q_0uOi2VtNrPyG0lAhZOkwpdeBkumtf_Q4RPLMMiGh1dgvdjEhdrkUoRBj-xLvel5CQYR8V4bgXIY40aWOHhnnJvPmsE3DaRkRnCpyL5u3phURAN3XYYIi-tW3auFipcUfbSlZ2Oe-_cPVvG3HPiAszaQb_X-ACSdSPpkLKCEnDYV9E7DuSwMAAKhvaM-9gyy9boFRJV8CtKnN43xX1LUe5UK4JwpZOXtCZ2e4SjrHG27aeLQcZ4enb7dJekBntwI',
    'Swiss Cheese Plant' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDIFKRnEE9SQuRcWQlg4AzH8tdx1Y5V9mlLJI0D2s5E7_5eO2HFFMU1NXaRfW6wckgkCNmIUPiy3f0_mFCCNUpR5ncyJ421I4Itrux0O6tMv-CIzjmaKcRpRLZQZ7ML3JnsEPNNj1DBjF3pSq7gdqc3Cxrij0tHRQS69GjGxKjooc0siwPCy49fjKb27Tof4_uqDXNK9zDHNQ6A7UxPujhWAcQkBiYiCnZYYu-1Z_ZW_dwgG04rroHy6H0ooCVpoG1jE1M3KZD_GyY',
    'Maidenhair Fern' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAcjnARpRZ5YSwu6tOOD3LtAUT_fW6I-DoAr2HdaHCVrGt8Ittc3ck7aZftLWxNaAQdNfZmAUxuztywP9uHfJiJoLQLuEZVhGP-A49C5xkupXo5QyeO4GJlMmhUupM--4IOQ81vUqfVUdz_KHRWwfoVdHMoiJjUJ_xKGq9Afabm-PYz3D15dUwkoocfMj3ww12DRwl37aRna84ab4kwmTCGDqGYoZtId0BLStvSmus_OXmdBR0tLK0x6lklqGXLcMXl5N_lYxHE358',
];

// Also ensure cart table exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_cart_item (user_id, product_id)
)");

// Ensure image column can hold longer URLs
mysqli_query($conn, "ALTER TABLE products MODIFY COLUMN image VARCHAR(500) NOT NULL");

// Ensure season column exists
mysqli_query($conn, "ALTER TABLE products ADD COLUMN IF NOT EXISTS season VARCHAR(20) DEFAULT NULL");

// Clean up any duplicate seasonal products, keeping the earliest one
foreach (array_keys($updates) as $name) {
    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE name = ? AND id NOT IN (SELECT min_id FROM (SELECT MIN(id) AS min_id FROM products WHERE name = ?) AS tmp)");
    mysqli_stmt_bind_param($stmt, "ss", $name, $name);
    mysqli_stmt_execute($stmt);
}

$fixed = 0;
$inserted = 0;

foreach ($updates as $name => $url) {
    // Check if plant exists
    $stmt = mysqli_prepare($conn, "SELECT id FROM products WHERE name = ?");
    mysqli_stmt_bind_param($stmt, "s", $name);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        // Update existing
        $update = mysqli_prepare($conn, "UPDATE products SET image = ?, season = 'summer' WHERE name = ?");
        mysqli_stmt_bind_param($update, "ss", $url, $name);
        mysqli_stmt_execute($update);
        $fixed++;
        echo "✅ Updated image for: $name<br>";
    } else {
        // Insert new
        $desc = match($name) {
            'Fiddle Leaf Fig' => 'The Fiddle Leaf Fig (Ficus lyrata) is a stunning tropical plant known for its large, glossy, violin-shaped leaves. Perfect for bright rooms, this easy-care indoor plant adds a dramatic focal point to any space. It thrives in summer warmth and bright indirect light.',
            'Pinstripe Calathea' => 'Calathea ornata, the Pinstripe Calathea, features dark green leaves adorned with striking pink pinstripes. This stunning tropical plant is perfect for adding a pop of color to shaded spots. Medium care level — keep the soil moist and mist regularly in summer.',
            'Swiss Cheese Plant' => 'The iconic Monstera deliciosa, known as the Swiss Cheese Plant, is beloved for its dramatic split leaves and easy-going nature. A true statement piece that thrives in warm summer months. Give it bright, indirect light and watch it grow into a magnificent specimen.',
            'Maidenhair Fern' => 'The delicate Maidenhair Fern (Adiantum raddianum) features cascading, fan-shaped fronds on thin, dark stems. While it requires more attention — daily misting and consistent moisture — the elegant result is well worth the care. Thrives in humid summer conditions.',
            default => ''
        };
        $prices = ['Fiddle Leaf Fig' => 499, 'Pinstripe Calathea' => 650, 'Swiss Cheese Plant' => 380, 'Maidenhair Fern' => 280];
        $stocks = ['Fiddle Leaf Fig' => 25, 'Pinstripe Calathea' => 18, 'Swiss Cheese Plant' => 30, 'Maidenhair Fern' => 15];
        $price = $prices[$name];
        $stock = $stocks[$name];
        $cat = 1;
        $season = 'summer';
        
        $insert = mysqli_prepare($conn, "INSERT INTO products (name, description, price, image, category_id, stock, season) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($insert, "ssissis", $name, $desc, $price, $url, $cat, $stock, $season);
        mysqli_stmt_execute($insert);
        $inserted++;
        echo "🌱 Inserted new plant: $name<br>";
    }
}

echo "<br><strong>Done! Fixed: $fixed | Inserted: $inserted</strong>";
echo "<br><br><a href='../pages/user/main.php'>← Go to Homepage</a>";
?>
