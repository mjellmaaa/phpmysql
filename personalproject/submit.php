<?php
session_start();
include "config.php";

// Only logged-in users can submit a place
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = "";
$sent = isset($_GET['sent']);
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = trim($_POST['name']);
    $city = trim($_POST['city']);
    $description = trim($_POST['description']);
    $photo = $_FILES['photo'];
    $ext = strtolower(pathinfo($photo['name'], PATHINFO_EXTENSION));

    if ($name == "" || $city == "") {
        $error = "Name and city are required.";
    } elseif ($photo['error'] != 0) {
        $error = "Please choose a photo.";
    } elseif (!in_array($ext, ["jpg", "jpeg", "png", "webp"])) {
        $error = "Only jpg, png and webp photos are allowed.";
    } elseif ($photo['size'] > 3 * 1024 * 1024) {
        $error = "The photo must be smaller than 3 MB.";
    } else {
        $newName = uniqid() . "." . $ext;
        move_uploaded_file($photo['tmp_name'], "destinationimages/" . $newName);

        // status 'pending' means it is hidden until an admin approves it
        $sql = "INSERT INTO destinations (name, city, category_id, description, image, status, user_id)
                VALUES (?, ?, ?, ?, ?, 'pending', ?)";
        $pdo->prepare($sql)->execute([$name, $city, $_POST['category_id'], $description, $newName, $_SESSION['user_id']]);

        header("Location: submit.php?sent=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Submit a place | ExploreKosovo</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;700&display=swap">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include "header.php"; ?>
  <section class="page-head"><h1>Share a Place</h1><p>Know a beautiful place in Kosovo? An admin will review it before it appears.</p></section>

  <section class="admin">
    <?php if ($sent) { ?><div class="msg msg-ok">Thank you! Your place was sent for approval.</div><?php } ?>
    <?php if ($error != "") { ?><div class="msg msg-error"><?php echo $error; ?></div><?php } ?>

    <form action="submit.php" method="post" enctype="multipart/form-data" class="admin-form">
      <input type="text" name="name" placeholder="Place name" required>
      <input type="text" name="city" placeholder="City" required>
      <select name="category_id">
        <?php foreach ($categories as $c) { ?>
          <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
        <?php } ?>
      </select>
      <textarea name="description" rows="5" placeholder="Describe the place"></textarea>
      <input type="file" name="photo" accept="image/*" required>
      <input type="submit" value="Submit for approval">
    </form>
  </section>
</body>
</html>
