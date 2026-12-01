<?php
// Run this page ONCE in the browser, then delete the file. It needs no SQL knowledge.
include "config.php";

// 1. Table for places to stay (booking links)
$pdo->exec("CREATE TABLE IF NOT EXISTS stays (
  id INT AUTO_INCREMENT PRIMARY KEY,
  destination_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  type VARCHAR(50) NOT NULL,
  location VARCHAR(150),
  price DECIMAL(8,2) DEFAULT 0,
  booking_url VARCHAR(500)
)");

// 2. Table for reviews
$pdo->exec("CREATE TABLE IF NOT EXISTS reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  destination_id INT NOT NULL,
  rating INT NOT NULL,
  comment TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// 3. More destinations (only added if you still have the first 6)
$count = $pdo->query("SELECT COUNT(*) FROM destinations")->fetchColumn();
if ($count <= 6) {
    $more = [
        ['Gjeravica Peak', 'Deçan', 1, 'One of the highest peaks in the Accursed Mountains, with glacial lakes and wild trails.', 'gjeravica.jpg', 4.7],
        ['Via Ferrata Rugova', 'Peja', 6, 'A secured climbing route along the walls of the Rugova canyon.', 'viaferrata.jpg', 4.6],
        ['Deçan Monastery', 'Deçan', 3, 'A 14th-century monastery and UNESCO World Heritage Site, known for its frescoes.', 'decani.jpg', 4.8],
        ['Patriarchate Monastery of Peja', 'Peja', 3, 'A medieval monastery complex at the mouth of the Rugova gorge.', 'patriarchate.jpg', 4.6],
        ['Graçanicë Monastery', 'Graçanicë', 3, 'A 14th-century monastery near Prishtina, also a UNESCO site.', 'gracanica.jpg', 4.5],
        ['Gjakova Old Bazaar', 'Gjakova', 3, 'An Ottoman-era market street with workshops, cafes and the Hadum Mosque.', 'gjakova.jpg', 4.7],
        ['Novobërdë Fortress', 'Novobërdë', 3, 'Ruins of a medieval fortress and mining town with wide views.', 'novoberde.jpg', 4.4],
        ['Prishtina City Centre', 'Prishtina', 4, 'Mother Teresa Boulevard, cafes, museums and the Newborn monument.', 'prishtina.jpg', 4.5],
        ['Radoniq Lake', 'Gjakova', 5, 'A large lake surrounded by hills, popular for walks and picnics.', 'radoniq.jpg', 4.3],
        ['Batllava Lake', 'Podujevë', 5, 'A quiet reservoir lake in the north, popular for camping and fishing.', 'batllava.jpg', 4.3],
        ['Kaçanik Gorge', 'Kaçanik', 5, 'A dramatic gorge carved by the Lepenc river, with a fortress above it.', 'kacanik.jpg', 4.4],
        ['Rahovec Wine Region', 'Rahovec', 5, 'Kosovo\'s main wine region, with vineyards, wineries and tastings.', 'rahovec.jpg', 4.5]
    ];
    $insert = $pdo->prepare("INSERT INTO destinations (name, city, category_id, description, image, rating) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($more as $m) {
        $insert->execute($m);
    }
    echo "12 destinations added.<br>";
}

echo "Setup finished. Delete setup.php now.";
?>
