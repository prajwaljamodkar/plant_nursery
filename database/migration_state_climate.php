<?php
/**
 * Flora Heaven - Climate Database Migration
 * Adds necessary fields to users and products tables and populates climate mapping.
 * Run once: http://localhost/plant_nursery/database/migration_state_climate.php
 */

include __DIR__ . '/../includes/db_connect.php';

echo "<h2>Flora Heaven - Climate Recommendations Database Migration</h2>";
echo "<pre>";

// 1. Check if 'state' column exists in 'users' table, if not add it
$check_user_state = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'state'");
if (mysqli_num_rows($check_user_state) == 0) {
    $alter_users = "ALTER TABLE users ADD COLUMN state VARCHAR(100) DEFAULT NULL";
    if (mysqli_query($conn, $alter_users)) {
        echo "✅ Added 'state' column to 'users' table successfully.\n";
    } else {
        echo "❌ Error adding 'state' column to 'users' table: " . mysqli_error($conn) . "\n";
    }
} else {
    echo "ℹ️ Column 'state' already exists in 'users' table.\n";
}

// 2. Check if 'climate_zone' column exists in 'products' table, if not add it
$check_prod_climate = mysqli_query($conn, "SHOW COLUMNS FROM products LIKE 'climate_zone'");
if (mysqli_num_rows($check_prod_climate) == 0) {
    $alter_products = "ALTER TABLE products ADD COLUMN climate_zone VARCHAR(50) DEFAULT NULL";
    if (mysqli_query($conn, $alter_products)) {
        echo "✅ Added 'climate_zone' column to 'products' table successfully.\n";
    } else {
        echo "❌ Error adding 'climate_zone' column to 'products' table: " . mysqli_error($conn) . "\n";
    }
} else {
    echo "ℹ️ Column 'climate_zone' already exists in 'products' table.\n";
}

// 3. Seed climate zones for all existing plants in the database based on our scientific taxonomy
echo "\nSeeding plant climate zones...\n";

$queries = [
    // Cactus (category 6) -> Arid
    "UPDATE products SET climate_zone = 'Arid' WHERE category_id = 6",
    
    // Medicinal (category 2) -> Arid for Aloe, Babool, Adusa; Subtropical-Plains for others
    "UPDATE products SET climate_zone = 'Arid' WHERE category_id = 2 AND name IN ('Aloe Vera Plant', 'Babool Plant', 'Adusa Plant')",
    "UPDATE products SET climate_zone = 'Subtropical-Plains' WHERE category_id = 2 AND name NOT IN ('Aloe Vera Plant', 'Babool Plant', 'Adusa Plant')",
    
    // Fruits (category 3) -> Himalayan for Apple, Strawberry; Tropical-Wet for others
    "UPDATE products SET climate_zone = 'Himalayan' WHERE category_id = 3 AND name IN ('Apple Plant', 'Strawberry Plant')",
    "UPDATE products SET climate_zone = 'Tropical-Wet' WHERE category_id = 3 AND name NOT IN ('Apple Plant', 'Strawberry Plant')",
    
    // Flowers (category 4) -> Himalayan for Lavender; Subtropical-Plains for others
    "UPDATE products SET climate_zone = 'Himalayan' WHERE category_id = 4 AND name = 'Levandr Plant'",
    "UPDATE products SET climate_zone = 'Subtropical-Plains' WHERE category_id = 4 AND name != 'Levandr Plant'",
    
    // Bonsai (category 5) -> Himalayan for Cypress and Boxwoods; Arid for Jade; Subtropical-Plains for others
    "UPDATE products SET climate_zone = 'Himalayan' WHERE category_id = 5 AND name IN ('Sliver Cypress Bonsai Plant', 'Buxus-Bonsai-Plant', 'Boxwood Bonsai Plant')",
    "UPDATE products SET climate_zone = 'Arid' WHERE category_id = 5 AND name = 'Jade Bonsai Plant'",
    "UPDATE products SET climate_zone = 'Subtropical-Plains' WHERE category_id = 5 AND name NOT IN ('Sliver Cypress Bonsai Plant', 'Buxus-Bonsai-Plant', 'Boxwood Bonsai Plant', 'Jade Bonsai Plant')",
    
    // Indoor (category 1) -> Arid for Snake, Air plants; Tropical-Wet for others
    "UPDATE products SET climate_zone = 'Arid' WHERE category_id = 1 AND name IN ('Snake Plant', 'Air plant')",
    "UPDATE products SET climate_zone = 'Tropical-Wet' WHERE category_id = 1 AND name NOT IN ('Snake Plant', 'Air plant')",
    
    // Religious (category 7) -> Tropical-Wet for Lotus, Coconut; Subtropical-Plains for others
    "UPDATE products SET climate_zone = 'Tropical-Wet' WHERE category_id = 7 AND name IN ('Lotus Plant', 'Coconut Plant')",
    "UPDATE products SET climate_zone = 'Subtropical-Plains' WHERE category_id = 7 AND name NOT IN ('Lotus Plant', 'Coconut Plant')",
    
    // Trending (category 9) -> Specific assignments
    "UPDATE products SET climate_zone = 'Arid' WHERE name = 'The Top 4 Die Hard Succulents Pack'",
    "UPDATE products SET climate_zone = 'Subtropical-Plains' WHERE name = 'Set of 3 Outdoor Flowering Plants'",
    "UPDATE products SET climate_zone = 'Tropical-Wet' WHERE name IN ('Top 4 Plants For Healthy Homes', 'Best 4 plants to Kill Indoor Pollution')"
];

$success_count = 0;
foreach ($queries as $sql) {
    if (mysqli_query($conn, $sql)) {
        $success_count++;
    } else {
        echo "❌ Error executing: $sql. Reason: " . mysqli_error($conn) . "\n";
    }
}

echo "✅ Executed $success_count / " . count($queries) . " update statements successfully.\n";

// Count products categorized under each climate zone to verify
$counts = mysqli_query($conn, "SELECT climate_zone, COUNT(*) as qty FROM products GROUP BY climate_zone");
echo "\nResults Summary:\n";
while ($row = mysqli_fetch_assoc($counts)) {
    $zone = $row['climate_zone'] ?? 'UNTAGGED';
    echo "  - " . str_pad($zone, 20) . ": " . $row['qty'] . " plants\n";
}

echo "\nMigration finished successfully!\n";
echo "</pre>";
echo "<br><a href='../pages/user/main.php' style='padding: 10px 20px; background: #2D5F3E; color: white; text-decoration: none; border-radius: 5px;'>Go to Homepage</a>";
