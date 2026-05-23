<?php
/**
 * Flora Heaven - Fix Trending Images (Consistent Local Asset Paths)
 * Updates the image paths for the 4 trending plants to use the 'Images/' directory,
 * matching the standard structure of the rest of the botanical catalog.
 * Run once: http://localhost/plant_nursery/database/fix_trending_images.php
 */

include __DIR__ . '/../includes/db_connect.php';

echo "<h2>Flora Heaven - Updating Trending Products Image Paths</h2>";
echo "<pre>";

$updates = [
    1 => 'Images/tending1.jpg',
    2 => 'Images/tending2.webp',
    3 => 'Images/tending3.jpg',
    4 => 'Images/tending4.jpg'
];

$updated_count = 0;
foreach ($updates as $id => $path) {
    $stmt = mysqli_prepare($conn, "UPDATE products SET image = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $path, $id);
    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $updated_count++;
            echo "📸 Updated Product #{$id} image path to [{$path}]\n";
        } else {
            echo "ℹ️ Product #{$id} image path is already [{$path}] or product not found.\n";
        }
    } else {
        echo "❌ Failed to update Product #{$id}. Reason: " . mysqli_error($conn) . "\n";
    }
}

echo "\nSummary of Operations:\n";
echo "  - Trending product images successfully updated: $updated_count / " . count($updates) . "\n";
echo "\nTrending image synchronization completed successfully!\n";
echo "</pre>";
echo "<br><a href='../pages/user/main.php' style='padding: 10px 20px; background: #2D5F3E; color: white; text-decoration: none; border-radius: 5px;'>Go to Homepage</a>";
