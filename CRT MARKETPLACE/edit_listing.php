<?php
include('connect.php');

// Get listing ID
if (!isset($_GET['id'])) {
    die("Listing ID not provided.");
}
$id = intval($_GET['id']);

// Fetch listing details
$stmt = $conn->prepare("SELECT * FROM listings WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();

if (!$item) {
    die("Listing not found.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $seller = $_POST['seller'];
    $cond = $_POST['condition'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // Handle image upload (optional)
    $image = $item['image']; // keep old image if none uploaded
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $image = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
    }

    $stmt = $conn->prepare("UPDATE listings 
                            SET title=?, category_id=?, seller=?, cond=?, price=?, description=?, image=? 
                            WHERE id=?");
    $stmt->bind_param("sissdssi", $title, $category_id, $seller, $cond, $price, $description, $image, $id);

    if ($stmt->execute()) {
        header("Location: details.php?id=$id&updated=1");
        exit();
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . $conn->error . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Listing - CRT Marketplace</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="css/market.css">
</head>
<body>
<div id="loader">
  <div class="circle-spinner">
    <div></div><div></div><div></div><div></div><div></div><div></div>
  </div>
</div>
  <!-- Header -->
  <nav class="navbar navbar-light bg-white shadow-sm px-4 py-3">
    <span class="navbar-brand mb-0 h4 fw-semibold text-primary">CRT Marketplace</span>
    <span class="text-muted small">Edit Listing</span>
  </nav>

  <div class="container my-5">
    <h4 class="fw-semibold mb-4">Edit Item</h4>

    <form method="POST" enctype="multipart/form-data" class="row g-3">
      <!-- Title -->
      <div class="col-md-6">
        <label class="form-label">Item Title</label>
        <input type="text" name="title" class="form-control" value="<?php echo $item['title']; ?>" required>
      </div>

      <!-- Seller -->
      <div class="col-md-6">
        <label class="form-label">Seller Name</label>
        <input type="text" name="seller" class="form-control" value="<?php echo $item['seller']; ?>" required>
      </div>

      <!-- Category -->
      <div class="col-md-6">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select" required>
          <?php
          $categories = $conn->query("SELECT * FROM categories");
          while($cat = $categories->fetch_assoc()) {
              $selected = ($cat['id'] == $item['category_id']) ? "selected" : "";
              echo "<option value='".$cat['id']."' $selected>".$cat['name']."</option>";
          }
          ?>
        </select>
      </div>

      <!-- Condition -->
      <div class="col-md-6">
        <label class="form-label">Condition</label>
        <select name="condition" class="form-select" required>
          <?php
          $conditions = ["New", "Like New", "Good", "Fair"];
          foreach ($conditions as $c) {
              $selected = ($c == $item['cond']) ? "selected" : "";
              echo "<option value='$c' $selected>$c</option>";
          }
          ?>
        </select>
      </div>

      <!-- Price -->
      <div class="col-md-6">
        <label class="form-label">Price (₱)</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $item['price']; ?>" required>
      </div>

      <!-- Image Upload -->
      <div class="col-md-6">
        <label class="form-label">Upload New Image (optional)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        <?php if(!empty($item['image'])): ?>
          <div class="mt-2">
            <p class="text-muted mb-1">Current Image:</p>
            <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" 
                alt="Current Image" 
                class="img-thumbnail" 
                style="max-height: 200px; object-fit: cover;">
          </div>
        <?php endif; ?>

      </div>

      <!-- Description -->
      <div class="col-md-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4"><?php echo $item['description']; ?></textarea>
      </div>

      <!-- Submit -->
      <div class="col-12">
        <button type="submit" class="btn btn-primary w-100 rounded-pill">Update Listing</button>
      </div>
    </form>
  </div>
<script src="js/loader.js"></script>
</body>
</html>
