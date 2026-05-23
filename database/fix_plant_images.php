<?php
/**
 * Flora Heaven - Fix Plant Images (Local Self-Contained Assets)
 * Updates the image URLs for the 21 new plants in the products database
 * to use our premium, locally hosted, high-resolution plant photography assets.
 * Run once: http://localhost/plant_nursery/database/fix_plant_images.php
 */

include __DIR__ . '/../includes/db_connect.php';

echo "<h2>Flora Heaven - Synching Premium Locally-Hosted Plant Assets</h2>";
echo "<pre>";

$local_images = [
    'Boston Fern' => 'Images/Indoor/boston_fern.png',
    'Spider Plant' => 'Images/Indoor/spider_plant.png',
    'Cast Iron Plant' => 'Images/Indoor/cast_iron_plant.png',
    
    'Ashwagandha Plant' => 'Images/Medicinal/ashwagandha.png',
    'Ginseng Herb' => 'Images/Medicinal/ginseng.png',
    'Lemongrass Plant' => 'Images/Medicinal/lemongrass.png',
    
    'Safeda Guava Plant' => 'Images/Fruits/guava.png',
    'Anar Pomegranate Plant' => 'Images/Fruits/pomegranate.png',
    'Banana Tree Robusta' => 'Images/Fruits/banana_tree.png',
    
    'Rhododendron Shrub' => 'Images/Flowers/rhododendron.png',
    'Bougainvillea Pink' => 'Images/Flowers/bougainvillea.png',
    'Madan Mogra Jasmine' => 'Images/Flowers/jasmine.png',
    
    'Juniper Bonsai Tree' => 'Images/Bonsai/juniper_bonsai.png',
    'Desert Rose Adenium' => 'Images/Bonsai/desert_rose.png',
    'Ficus Benjamina Bonsai' => 'Images/Bonsai/ficus_benjamina.png',
    
    'Prickly Pear Cactus' => 'Images/Cactus/prickly_pear.png',
    'Christmas Cactus Rose' => 'Images/Cactus/christmas_cactus.png',
    'Old Man Cactus' => 'Images/Cactus/old_man_cactus.png',
    
    'Soma Himalayan Ephedra' => 'Images/Religious/soma_plant.png',
    'Kadam Tree Sapling' => 'Images/Religious/kadam_tree.png',
    'Krishna Tulsi Plant' => 'Images/Religious/krishna_tulsi.png',
];

$updated_count = 0;
foreach ($local_images as $name => $path) {
    $stmt = mysqli_prepare($conn, "UPDATE products SET image = ? WHERE name = ?");
    mysqli_stmt_bind_param($stmt, "ss", $path, $name);
    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $updated_count++;
            echo "📸 Synced '{$name}' with premium local plant asset: [{$path}]\n";
        } else {
            echo "ℹ️ Path for '{$name}' is already up-to-date.\n";
        }
    } else {
        echo "❌ Failed to update image for '{$name}'. Reason: " . mysqli_error($conn) . "\n";
    }
}

echo "\nSummary of Operations:\n";
echo "  - Plant images successfully updated: $updated_count / " . count($local_images) . "\n";
echo "\nLocal botanical asset sync completed successfully!\n";
echo "</pre>";
echo "<br><a href='../pages/user/main.php' style='padding: 10px 20px; background: #2D5F3E; color: white; text-decoration: none; border-radius: 5px;'>Go to Homepage</a>";
