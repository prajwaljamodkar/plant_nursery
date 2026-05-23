<?php
/**
 * Flora Heaven - Add More Plants (3 per category)
 * Inserts 21 brand new botanical specimens across all 7 categories,
 * each with high-quality descriptions and integrated into the Climate-Smart Recommendation engine.
 * Run once: http://localhost/plant_nursery/database/add_more_plants.php
 */

include __DIR__ . '/../includes/db_connect.php';

echo "<h2>Flora Heaven - Populating Advanced Botanical Inventory</h2>";
echo "<pre>";

$new_plants = [
    // 1. Indoor Plants (Category 1)
    [
        'category_id' => 1,
        'name' => 'Boston Fern',
        'price' => 249.00,
        'description' => 'The Boston Fern (Nephrolepis exaltata) features lush green, cascading, feather-like fronds. It thrives in high-humidity environments and filtered shade, making it a perfect indoor foliage choice. Thrives in Tropical Wet coastal climates.',
        'image' => 'https://images.unsplash.com/photo-1580889224139-01ec306ee755?q=80&w=600&auto=format&fit=crop',
        'stock' => 20,
        'climate_zone' => 'Tropical-Wet'
    ],
    [
        'category_id' => 1,
        'name' => 'Spider Plant',
        'price' => 189.00,
        'description' => 'Chlorophytum comosum, the Spider Plant, displays elegant arching green leaves striped with cream. Highly resilient, adaptable, and a champion air purifier. Very easy care, thriving in Subtropical Plains.',
        'image' => 'https://images.unsplash.com/photo-1545241047-6083a3684587?q=80&w=600&auto=format&fit=crop',
        'stock' => 25,
        'climate_zone' => 'Subtropical-Plains'
    ],
    [
        'category_id' => 1,
        'name' => 'Cast Iron Plant',
        'price' => 320.00,
        'description' => 'Aspidistra elatior, the Cast Iron Plant, lives up to its name with extreme toughness. Glossy dark green leaves shrug off cold drafts, low light, and neglect. Thrives in Himalayan temperate cool conditions.',
        'image' => 'https://images.unsplash.com/photo-1596547609652-9cf5d8d76921?q=80&w=600&auto=format&fit=crop',
        'stock' => 15,
        'climate_zone' => 'Himalayan'
    ],

    // 2. Medicinal Plants (Category 2)
    [
        'category_id' => 2,
        'name' => 'Ashwagandha Plant',
        'price' => 129.00,
        'description' => 'Withania somnifera, known as Ashwagandha or Indian Ginseng, is a legendary adaptogenic herb in Ayurvedic medicine. Helps manage stress and boost energy. Extremely drought-resistant, ideal for Arid climates.',
        'image' => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?q=80&w=600&auto=format&fit=crop',
        'stock' => 30,
        'climate_zone' => 'Arid'
    ],
    [
        'category_id' => 2,
        'name' => 'Ginseng Herb',
        'price' => 450.00,
        'description' => 'Panax ginseng is highly valued for boosting cognitive health and immune function. It demands patience and cooler temperatures, preferring moist, shaded organic woodland soil. Perfect for Himalayan regions.',
        'image' => 'https://images.unsplash.com/photo-1588615419957-bf66d53c6b49?q=80&w=600&auto=format&fit=crop',
        'stock' => 10,
        'climate_zone' => 'Himalayan'
    ],
    [
        'category_id' => 2,
        'name' => 'Lemongrass Plant',
        'price' => 99.00,
        'description' => 'Cymbopogon, or Lemongrass, is a highly aromatic tropical grass widely used in citrus herbal teas, cooking, and insect repelling. Fast-growing and loves warm humidity. Thrives in Tropical Wet coastal zones.',
        'image' => 'https://images.unsplash.com/photo-1569428034239-f9565e32e224?q=80&w=600&auto=format&fit=crop',
        'stock' => 40,
        'climate_zone' => 'Tropical-Wet'
    ],

    // 3. Fruits (Category 3)
    [
        'category_id' => 3,
        'name' => 'Safeda Guava Plant',
        'price' => 179.00,
        'description' => 'Psidium guajava (Allahabad Safeda) produces abundant white-fleshed guavas rich in Vitamin C. Highly adaptable tree that flourishes in the central plains. Prefers warm climates and moderate water.',
        'image' => 'https://images.unsplash.com/photo-1534432586043-ead5b99229fb?q=80&w=600&auto=format&fit=crop',
        'stock' => 18,
        'climate_zone' => 'Subtropical-Plains'
    ],
    [
        'category_id' => 3,
        'name' => 'Anar Pomegranate Plant',
        'price' => 199.00,
        'description' => 'Punica granatum produces juicy, antioxidant-packed ruby pomegranate fruits. Highly resilient and drought-tolerant, this shrub flourishes in dry heat and sandy loams. Ideal for Arid climates.',
        'image' => 'https://images.unsplash.com/photo-1601004890684-d8cbf643f5f2?q=80&w=600&auto=format&fit=crop',
        'stock' => 22,
        'climate_zone' => 'Arid'
    ],
    [
        'category_id' => 3,
        'name' => 'Banana Tree Robusta',
        'price' => 249.00,
        'description' => 'Musa acuminata "Robusta" banana plant adds instant dramatic jungle foliage to any garden. Demands heavy watering, organic fertilizers, and high humidity to produce sweet clusters. Thrives in Tropical Wet.',
        'image' => 'https://images.unsplash.com/photo-1528825871115-3581a5387919?q=80&w=600&auto=format&fit=crop',
        'stock' => 15,
        'climate_zone' => 'Tropical-Wet'
    ],

    // 4. Flowers (Category 4)
    [
        'category_id' => 4,
        'name' => 'Rhododendron Shrub',
        'price' => 349.00,
        'description' => 'Rhododendron arboreum displays spectacular clusters of vibrant bell-shaped blossoms. The signature state flower of alpine regions, thriving in acidic, cool mountain soils. Excellent for Himalayan areas.',
        'image' => 'https://images.unsplash.com/photo-1567608285969-48e2abfb5675?q=80&w=600&auto=format&fit=crop',
        'stock' => 12,
        'climate_zone' => 'Himalayan'
    ],
    [
        'category_id' => 4,
        'name' => 'Bougainvillea Pink',
        'price' => 149.00,
        'description' => 'Bougainvillea spectabilis produces an endless display of paper-thin pink and purple bracts. Thrives on neglect, heavy direct sunlight, and dry soil, making it extremely drought-resilient. Fits Arid zones.',
        'image' => 'https://images.unsplash.com/photo-1589146197282-3d5fdfc5a61b?q=80&w=600&auto=format&fit=crop',
        'stock' => 28,
        'climate_zone' => 'Arid'
    ],
    [
        'category_id' => 4,
        'name' => 'Madan Mogra Jasmine',
        'price' => 120.00,
        'description' => 'Jasminum sambac variety with double-petaled jasmine flowers. Releases a heavy, sweet tropical fragrance during evenings. Highly popular in coastal nurseries. Thrives in Tropical Wet conditions.',
        'image' => 'https://images.unsplash.com/photo-1508780709619-79562169bc51?q=80&w=600&auto=format&fit=crop',
        'stock' => 30,
        'climate_zone' => 'Tropical-Wet'
    ],

    // 5. Bonsai (Category 5)
    [
        'category_id' => 5,
        'name' => 'Juniper Bonsai Tree',
        'price' => 1200.00,
        'description' => 'Juniperus procumbens features beautifully styled evergreen needle foliage. A highly resilient traditional bonsai that handles frost and winter cold with grace. Perfect for Himalayan regions.',
        'image' => 'https://images.unsplash.com/photo-1613143370830-4c6e975a9609?q=80&w=600&auto=format&fit=crop',
        'stock' => 8,
        'climate_zone' => 'Himalayan'
    ],
    [
        'category_id' => 5,
        'name' => 'Desert Rose Adenium',
        'price' => 850.00,
        'description' => 'Adenium obesum, the Desert Rose Bonsai, is prized for its swollen succulent trunk (caudex) and striking trumpet pink flowers. Requires dry soil and full sun. Ideal choice for Arid climates.',
        'image' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?q=80&w=600&auto=format&fit=crop',
        'stock' => 10,
        'climate_zone' => 'Arid'
    ],
    [
        'category_id' => 5,
        'name' => 'Ficus Benjamina Bonsai',
        'price' => 950.00,
        'description' => 'Ficus benjamina (Weeping Fig) styled as a mature bonsai tree. Highly robust with dynamic cascading leafy branches and beautiful aerial roots. Thrives in humid warmth. Excellent for Tropical Wet climates.',
        'image' => 'https://images.unsplash.com/photo-1599599810769-bcde5a160d32?q=80&w=600&auto=format&fit=crop',
        'stock' => 12,
        'climate_zone' => 'Tropical-Wet'
    ],

    // 6. Cactus (Category 6)
    [
        'category_id' => 6,
        'name' => 'Prickly Pear Cactus',
        'price' => 220.00,
        'description' => 'Opuntia ficus-indica features large, sculptural flat paddles adorned with protective spines and yellow summer blossoms. Edible pads and fruit. Extremely hardy and drought-resilient. Perfect for Arid.',
        'image' => 'https://images.unsplash.com/photo-1508849789987-4e5333c12b78?q=80&w=600&auto=format&fit=crop',
        'stock' => 25,
        'climate_zone' => 'Arid'
    ],
    [
        'category_id' => 6,
        'name' => 'Christmas Cactus Rose',
        'price' => 280.00,
        'description' => 'Schlumbergera bridgesii is a unique jungle cactus with segmented spineless flat green leaves. Unlike desert cacti, it demands humidity and regular misting to yield neon winter blooms. Thrives in Tropical Wet.',
        'image' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=600&auto=format&fit=crop',
        'stock' => 18,
        'climate_zone' => 'Tropical-Wet'
    ],
    [
        'category_id' => 6,
        'name' => 'Old Man Cactus',
        'price' => 310.00,
        'description' => 'Cephalocereus senilis is a rare collector cactus covered in shaggy wool-like white fibers which shield it from blazing desert sun. Very slow growing, requires dry warmth and bright direct sun. Fits Arid zones.',
        'image' => 'https://images.unsplash.com/photo-1519331379826-f10be5486c6f?q=80&w=600&auto=format&fit=crop',
        'stock' => 14,
        'climate_zone' => 'Arid'
    ],

    // 7. Religious Plants (Category 7)
    [
        'category_id' => 7,
        'name' => 'Soma Himalayan Ephedra',
        'price' => 399.00,
        'description' => 'Ephedra gerardiana, representing the ancient sacred Soma plant referenced in Vedic literature. Jointed green shoots growing in cool rocky Himalayan slopes. Thrives in Himalayan cold climates.',
        'image' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?q=80&w=600&auto=format&fit=crop',
        'stock' => 10,
        'climate_zone' => 'Himalayan'
    ],
    [
        'category_id' => 7,
        'name' => 'Kadam Tree Sapling',
        'price' => 220.00,
        'description' => 'Neolamarckia cadamba, the sacred Kadam tree, is revered in Hindu myths and linked to Krishna. Bears highly unique fragrant orange globe flowers. Fast growing and perfect for Subtropical Plains.',
        'image' => 'https://images.unsplash.com/photo-1596436889106-be35e843f974?q=80&w=600&auto=format&fit=crop',
        'stock' => 15,
        'climate_zone' => 'Subtropical-Plains'
    ],
    [
        'category_id' => 7,
        'name' => 'Krishna Tulsi Plant',
        'price' => 79.00,
        'description' => 'Ocimum sanctum, the dark purple-leaved Krishna Tulsi, is highly sacred, purifies surrounding air, and is loaded with health remedies. A highly resilient garden centerpiece. Perfect for Subtropical Plains.',
        'image' => 'https://images.unsplash.com/photo-1609142646270-4d4554b5dfd4?q=80&w=600&auto=format&fit=crop',
        'stock' => 50,
        'climate_zone' => 'Subtropical-Plains'
    ]
];

$inserted = 0;
$skipped = 0;

foreach ($new_plants as $plant) {
    // Check if plant name already exists to prevent duplicate runs
    $stmt = mysqli_prepare($conn, "SELECT id FROM products WHERE name = ?");
    mysqli_stmt_bind_param($stmt, "s", $plant['name']);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($res) == 0) {
        $insert = mysqli_prepare($conn, "INSERT INTO products (category_id, name, price, description, image, stock, climate_zone) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param(
            $insert,
            "isdssis",
            $plant['category_id'],
            $plant['name'],
            $plant['price'],
            $plant['description'],
            $plant['image'],
            $plant['stock'],
            $plant['climate_zone']
        );
        if (mysqli_stmt_execute($insert)) {
            $inserted++;
            echo "🌱 Successfully added plant: {$plant['name']} [Climate: {$plant['climate_zone']} | Category ID: {$plant['category_id']}]\n";
        } else {
            echo "❌ Failed to insert plant: {$plant['name']}. Reason: " . mysqli_error($conn) . "\n";
        }
    } else {
        $skipped++;
        echo "ℹ️ Plant already exists: {$plant['name']} (Skipped)\n";
    }
}

echo "\nSummary of Operations:\n";
echo "  - Added brand new specimens: $inserted\n";
echo "  - Already in inventory      : $skipped\n";

// Count total inventory
$total_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
$total_row = mysqli_fetch_assoc($total_q);
echo "\nTotal plants now in catalog: " . $total_row['total'] . " plants.\n";

// Distribution check
$counts = mysqli_query($conn, "SELECT climate_zone, COUNT(*) as qty FROM products GROUP BY climate_zone");
echo "\nUpdated Climate Distribution:\n";
while ($row = mysqli_fetch_assoc($counts)) {
    $zone = $row['climate_zone'] ?? 'UNTAGGED';
    echo "  - " . str_pad($zone, 20) . ": " . $row['qty'] . " plants\n";
}

echo "\nInventory Population completed successfully!\n";
echo "</pre>";
echo "<br><a href='../pages/user/main.php' style='padding: 10px 20px; background: #2D5F3E; color: white; text-decoration: none; border-radius: 5px;'>Go to Homepage</a>";
