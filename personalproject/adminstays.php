<?php
session_start();
include "config.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["delete_id"])) {
        // DELETE a stay
        $pdo->prepare("DELETE FROM stays WHERE id = ?")->execute([$_POST["delete_id"]]);
    } elseif (trim($_POST["name"]) != "") {
        // CREATE a stay
        $sql = "INSERT INTO stays (destination_id, name, stay_type, location_note, price_per_night, booking_site, booking_url)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $pdo->prepare($sql)->execute([
            $_POST["destination_id"],
            trim($_POST["name"]),
            $_POST["type"],
            trim($_POST["location"]),
            $_POST["price"],
            "Booking.com",
            trim($_POST["booking_url"])
        ]);
    }
    header("Location: adminstays.php");
    exit;
}

$destinations = $pdo->query("SELECT id, name FROM destinations ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$stays = $pdo->query("SELECT stays.*, destinations.name AS destination_name
                      FROM stays
                      JOIN destinations ON stays.destination_id = destinations.id
                      ORDER BY stays.id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage stays | ExploreKosovo</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;700&display=swap">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include "header.php"; ?>
  <section class="page-head"><h1>Manage Stays</h1><p>Add hotels and villas with their Booking.com link.</p></section>

  <section class="admin">
    <form action="adminstays.php" method="post" class="admin-form">
      <select name="destination_id">
        <?php foreach ($destinations as $d) { ?>
          <option value="<?php echo $d["id"]; ?>"><?php echo htmlspecialchars($d["name"]); ?></option>
        <?php } ?>
      </select>
      <input type="text" name="name" placeholder="Name of the hotel or villa" required>
      <select name="type"><option>Hotel</option><option>Villa</option><option>Guesthouse</option></select>
      <input type="text" name="location" placeholder="Location (village or street)">
      <input type="number" name="price" placeholder="Price per night (EUR)" min="0" step="1" required>
      <input type="url" name="booking_url" placeholder="Booking.com link (https://...)" required>
      <input type="submit" value="Add stay">
    </form>

    <table>
      <tr><th>Name</th><th>Type</th><th>Near</th><th>Price</th><th>Action</th></tr>
      <?php foreach ($stays as $s) { ?>
      <tr>
        <td><?php echo htmlspecialchars($s["name"]); ?></td>
        <td><?php echo htmlspecialchars($s["stay_type"]); ?></td>
        <td><?php echo htmlspecialchars($s["destination_name"]); ?></td>
        <td>&euro;<?php echo htmlspecialchars($s["price_per_night"]); ?></td>
        <td>
          <form action="adminstays.php" method="post" class="inline" onsubmit="return confirm('Delete this stay?');">
            <input type="hidden" name="delete_id" value="<?php echo $s["id"]; ?>">
            <button type="submit" class="btn btn-outline">Delete</button>
          </form>
        </td>
      </tr>
      <?php } ?>
    </table>
  </section>
</body>
</html>