<?php
/**
 * Flora Heaven - Add Seasonal Plants (Winter & Monsoon)
 * Inserts 8 brand new seasonal botanical specimens across categories,
 * each with high-quality descriptions and integrated into the Climate-Smart Recommendation engine.
 * Run once: http://localhost/plant_nursery/database/add_seasonal_plants.php
 */

include __DIR__ . '/../includes/db_connect.php';

echo "<h2>Flora Heaven - Populating Advanced Seasonal Catalog</h2>";
echo "<pre>";

$seasonal_plants = [
    // 1. Winter Plants (Cool Season)
    [
        'category_id' => 4, // Flowers
        'name' => 'Crimson Poinsettia',
        'price' => 380.00,
        'description' => 'Euphorbia pulcherrima, the Crimson Poinsettia, displays magnificent flame-red star-shaped bracts. An iconic winter foliage specimen that thrives in mild sun and cool evening breezes. Perfect for Himalayan regions.',
        'image' => 'Images/Seasonal/poinsettia.png',
        'stock' => 15,
        'climate_zone' => 'Himalayan',
        'season' => 'winter'
    ],
    [
        'category_id' => 4, // Flowers
        'name' => 'Petunia Pink Cascade',
        'price' => 120.00,
        'description' => 'Petunia grandiflora features trailing stems covered in brilliant, velvety pink blossoms. A spectacular winter annual that fills flower beds with vibrant colors under mild sun. Thrives in Subtropical Plains.',
        'image' => 'Images/Seasonal/petunia.png',
        'stock' => 30,
        'climate_zone' => 'Subtropical-Plains',
        'season' => 'winter'
    ],
    [
        'category_id' => 4, // Flowers
        'name' => 'Pansy Tricolor Face',
        'price' => 99.00,
        'description' => 'Viola tricolor, the Pansy, features delightful velvety flowers in tricolor patterns of purple, gold, and white. Thrives in chilly temperatures and moist, well-draining soil. Perfect for Himalayan areas.',
        'image' => 'Images/Seasonal/pansy.png',
        'stock' => 25,
        'climate_zone' => 'Himalayan',
        'season' => 'winter'
    ],
    [
        'category_id' => 2, // Medicinal
        'name' => 'Calendula Shrub',
        'price' => 149.00,
        'description' => 'Calendula officinalis produces brilliant bright orange blooms packed with healing skin properties. Easy growing winter medicinal herb that loves bright sun and cool soils. Excellent for Subtropical Plains.',
        'image' => 'Images/Seasonal/calendula.png',
        'stock' => 20,
        'climate_zone' => 'Subtropical-Plains',
        'season' => 'winter'
    ],

    // 2. Monsoon Plants (Rainy Season)
    [
        'category_id' => 4, // Flowers
        'name' => 'Zephyr Rain Lily',
        'price' => 89.00,
        'description' => 'Zephyranthes, or Rain Lily, produces elegant star-like pink and white blossoms that burst into bloom immediately following the first monsoon showers. Extremely easy care and thrives in Tropical Wet climates.',
        'image' => 'Images/Seasonal/rain_lily.png',
        'stock' => 40,
        'climate_zone' => 'Tropical-Wet',
        'season' => 'monsoon'
    ],
    [
        'category_id' => 1, // Indoor
        'name' => 'Monsoon Peace Lily',
        'price' => 299.00,
        'description' => 'Spathiphyllum, the Peace Lily, features dark green glossy leaves and elegant hooded white blooms. Loves the heavy warm humidity and damp air of the monsoon rains. Perfect for Tropical Wet environments.',
        'image' => 'Images/Seasonal/peace_lily1.png',
        'stock' => 18,
        'climate_zone' => 'Tropical-Wet',
        'season' => 'monsoon'
    ],
    [
        'category_id' => 1, // Indoor
        'name' => 'Areca Palm Premium',
        'price' => 240.00,
        'description' => 'A large, vigorously growing premium Areca Palm. Grows rapidly in the humid, moist atmospheric conditions of the rainy season, adding an instant lush tropical feel. Thrives in Tropical Wet zones.',
        'image' => 'Images/Seasonal/areca_monsoon.png',
        'stock' => 12,
        'climate_zone' => 'Tropical-Wet',
        'season' => 'monsoon'
    ],
    [
        'category_id' => 7, // Religious
        'name' => 'Monsoon Parijat Ganga',
        'price' => 180.00,
        'description' => 'Nyctanthes arbor-tristis, the Parijat or night jasmine, releases heavy, intoxicating sweet fragrance during rainy nights and drops its orange-stemmed blossoms at dawn. Highly revered, thrives in Subtropical Plains.',
        'image' => 'Images/Seasonal/parijat_monsoon.png',
        'stock' => 15,
        'climate_zone' => 'Subtropical-Plains',
        'season' => 'monsoon'
    ]
];

$inserted = 0;
$skipped = 0;

foreach ($seasonal_plants as $plant) {
    // Check if plant already exists
    $stmt = mysqli_prepare($conn, "SELECT id FROM products WHERE name = ?");
    mysqli_stmt_bind_param($stmt, "s", $plant['name']);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($res) == 0) {
        $insert = mysqli_prepare($conn, "INSERT INTO products (category_id, name, price, description, image, stock, climate_zone, season) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param(
            $insert,
            "isdssiss",
            $plant['category_id'],
            $plant['name'],
            $plant['price'],
            $plant['description'],
            $plant['image'],
            $plant['stock'],
            $plant['climate_zone'],
            $plant['season']
        );
        if (mysqli_stmt_execute($insert)) {
            $inserted++;
            echo "🌱 Successfully added seasonal plant: {$plant['name']} [Season: {$plant['season']} | Zone: {$plant['climate_zone']}]\n";
        } else {
            echo "❌ Failed to insert plant: {$plant['name']}. Reason: " . mysqli_error($conn) . "\n";
        }
    } else {
        $skipped++;
        echo "ℹ️ Seasonal plant already exists: {$plant['name']} (Skipped)\n";
    }
}

echo "\nSummary of Operations:\n";
echo "  - Added brand new seasonal specimens: $inserted\n";
echo "  - Already in catalog                  : $skipped\n";

// Count total inventory
$total_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
$total_row = mysqli_fetch_assoc($total_q);
echo "\nTotal plants now in catalog: " . $total_row['total'] . " plants.\n";

// Distribution check of seasons
$counts = mysqli_query($conn, "SELECT season, COUNT(*) as qty FROM products GROUP BY season");
echo "\nUpdated Seasonal Distribution:\n";
while ($row = mysqli_fetch_assoc($counts)) {
    $season = $row['season'] ?? 'GENERAL';
    if (empty($season)) {
        $season = 'GENERAL';
    }
    echo "  - " . str_pad($season, 20) . ": " . $row['qty'] . " plants\n";
}

echo "\nSeasonal Population completed successfully!\n";
echo "</pre>";
echo "<br><a href='../pages/user/main.php' style='padding: 10px 20px; background: #2D5F3E; color: white; text-decoration: none; border-radius: 5px;'>Go to Homepage</a>";
