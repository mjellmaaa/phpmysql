<?php
session_start();
include "config.php";

// Optional filter: booking.php?destination_id=3 shows only stays near that destination
$destination_id = isset($_GET['destination_id']) ? (int) $_GET['destination_id'] : 0;

$stays = [];
$destination = null;

try {
    if ($destination_id > 0) {
        // Find the destination name for the page heading
        $q = $pdo->prepare("SELECT name FROM destinations WHERE id = ?");
        $q->execute([$destination_id]);
        $destination = $q->fetch(PDO::FETCH_ASSOC);

        $sql = "SELECT stays.*, destinations.name AS destination_name
                FROM stays
                JOIN destinations ON stays.destination_id = destinations.id
                WHERE stays.destination_id = ?
                ORDER BY stays.price ASC";
        $query = $pdo->prepare($sql);
        $query->execute([$destination_id]);
    } else {
        $sql = "SELECT stays.*, destinations.name AS destination_name
                FROM stays
                JOIN destinations ON stays.destination_id = destinations.id
                ORDER BY destinations.name ASC, stays.price ASC";
        $query = $pdo->query($sql);
    }
    $stays = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // If the stays table does not exist yet, the page shows the "no stays" message
    $stays = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book a Stay | ExploreKosovo</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;700&display=swap">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <?php include "header.php"; ?>

  <section class="page-head">
    <?php if ($destination) { ?>
      <h1>Stays near <?php echo htmlspecialchars($destination['name']); ?></h1>
    <?php } else { ?>
      <h1>Places to Stay</h1>
    <?php } ?>
    <p>Hotels, villas and guesthouses where you can book online.</p>
  </section>

  <p class="results">
    <?php echo count($stays); ?> place(s) found
    <?php if ($destination_id > 0) { ?> &middot; <a href="booking.php">Show all stays</a><?php } ?>
  </p>

  <section class="section list">
    <div class="cards">

      <?php foreach ($stays as $s) { ?>
        <article class="card">
          <div class="card-body">
            <span class="tag"><?php echo htmlspecialchars($s['type']); ?></span>
            <h3><?php echo htmlspecialchars($s['name']); ?></h3>
            <p class="place">
              Near <?php echo htmlspecialchars($s['destination_name']); ?>
              &middot; &euro;<?php echo htmlspecialchars($s['price']); ?>/night
            </p>
            <p><?php echo htmlspecialchars($s['location']); ?></p>
            <a href="<?php echo htmlspecialchars($s['booking_url']); ?>" target="_blank" rel="noopener" class="btn btn-outline">Book on Booking.com</a>
          </div>
        </article>
      <?php } ?>

      <?php if (count($stays) == 0) { ?>
        <p>No places to stay have been added yet. <a href="destinations.php">Browse destinations</a></p>
      <?php } ?>

    </div>
  </section>

  <footer class="footer">
    <p class="copy">&copy; 2026 ExploreKosovo. Discover the beauty. Experience Kosovo.</p>
  </footer>

</body>
</html>