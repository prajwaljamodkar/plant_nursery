<?php
/**
 * Flora Heaven - Download Real Unique Botanical Images
 * Downloads highly accurate, distinct, premium plant images from Unsplash
 * to resolve all identical/copied image assignments in the catalog.
 * Run once: http://localhost/plant_nursery/database/download_real_images.php
 */

echo "<h2>Flora Heaven - Resolving Mismatched Image Assignments</h2>";
echo "<pre>";

$options = [
    'http' => [
        'method' => "GET",
        'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/58.0.3029.110 Safari/537.3\r\n"
    ]
];
$context = stream_context_create($options);

// 1. Copy local unique assets for matching varieties
$local_copies = [
    [
        'src' => __DIR__ . '/../Images/Indoor/Areca_Palm.webp',
        'dest' => __DIR__ . '/../Images/Seasonal/areca_monsoon.png',
        'name' => 'Areca Palm Premium'
    ],
    [
        'src' => __DIR__ . '/../Images/Religious/ParijatPlant.webp',
        'dest' => __DIR__ . '/../Images/Seasonal/parijat_monsoon.png',
        'name' => 'Monsoon Parijat Ganga'
    ]
];

foreach ($local_copies as $copy) {
    if (file_exists($copy['src'])) {
        if (copy($copy['src'], $copy['dest'])) {
            echo "✅ Copied local original asset for '{$copy['name']}' successfully.\n";
        } else {
            echo "❌ Failed to copy local asset for '{$copy['name']}'.\n";
        }
    } else {
        echo "ℹ️ Local source for '{$copy['name']}' not found at {$copy['src']}.\n";
    }
}

// 2. Download unique, beautiful Unsplash images for distinct plants
$downloads = [
    'Images/Seasonal/poinsettia.png' => [
        'url' => 'https://images.unsplash.com/photo-1607346256475-b6d05f329971?q=80&w=600&auto=format&fit=crop',
        'desc' => 'Crimson Poinsettia'
    ],
    'Images/Seasonal/petunia.png' => [
        'url' => 'https://images.unsplash.com/photo-1563201515-d91f2c25bbbf?q=80&w=600&auto=format&fit=crop',
        'desc' => 'Petunia Pink Cascade'
    ],
    'Images/Seasonal/pansy.png' => [
        'url' => 'https://images.unsplash.com/photo-1597848212624-a19eb35e2651?q=80&w=600&auto=format&fit=crop',
        'desc' => 'Pansy Tricolor Face'
    ],
    'Images/Seasonal/calendula.png' => [
        'url' => 'https://images.unsplash.com/photo-1596243545927-466d73f4e246?q=80&w=600&auto=format&fit=crop',
        'desc' => 'Calendula Shrub'
    ],
    'Images/Seasonal/rain_lily.png' => [
        'url' => 'https://images.unsplash.com/photo-1626806787461-102c1bfaaea1?q=80&w=600&auto=format&fit=crop',
        'desc' => 'Zephyr Rain Lily'
    ],
    'Images/Seasonal/peace_lily.png' => [
        'url' => 'https://images.unsplash.com/photo-1593696140826-c58b021acf8b?q=80&w=600&auto=format&fit=crop',
        'desc' => 'Monsoon Peace Lily'
    ],
    'Images/Fruits/guava.png' => [
        'url' => 'https://images.unsplash.com/photo-1594911776269-a1a7265e3c3b?q=80&w=600&auto=format&fit=crop',
        'desc' => 'Safeda Guava Plant'
    ],
    'Images/Religious/kadam_tree.png' => [
        'url' => 'https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?q=80&w=600&auto=format&fit=crop',
        'desc' => 'Kadam Tree Sapling'
    ],
    'Images/Bonsai/desert_rose.png' => [
        'url' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?q=80&w=600&auto=format&fit=crop',
        'desc' => 'Desert Rose Adenium'
    ],
    'Images/Cactus/christmas_cactus.png' => [
        'url' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=600&auto=format&fit=crop',
        'desc' => 'Christmas Cactus Rose'
    ],
    'Images/Bonsai/juniper_bonsai.png' => [
        'url' => 'https://images.unsplash.com/photo-1613143370830-4c6e975a9609?q=80&w=600&auto=format&fit=crop',
        'desc' => 'Juniper Bonsai Tree'
    ],
    'Images/Religious/soma_plant.png' => [
        'url' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?q=80&w=600&auto=format&fit=crop',
        'desc' => 'Soma Himalayan Ephedra'
    ]
];

foreach ($downloads as $path => $info) {
    $targetPath = __DIR__ . '/../' . $path;
    echo "Downloading '{$info['desc']}' image from Unsplash...\n";
    $data = @file_get_contents($info['url'], false, $context);
    if ($data !== false && strlen($data) > 1000) {
        if (file_put_contents($targetPath, $data)) {
            echo "✅ Successfully downloaded and saved unique image for '{$info['desc']}' to [{$path}] (" . strlen($data) . " bytes)\n";
        } else {
            echo "❌ Failed to save downloaded image for '{$info['desc']}'.\n";
        }
    } else {
        echo "❌ Failed to download image for '{$info['desc']}' from Unsplash.\n";
    }
}

echo "\nFinished downloading real botanical assets!\n";
echo "</pre>";
echo "<br><a href='../pages/user/main.php'>← Go to Homepage</a>";
