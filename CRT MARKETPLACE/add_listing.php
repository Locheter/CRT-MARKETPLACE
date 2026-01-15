<?php
include('connect.php');

// Fetch categories for dropdown
$categories = $conn->query("SELECT * FROM categories");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $seller = $_POST['seller'];
    $cond = $_POST['condition'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // Handle image upload
    $image = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $image = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
    }

    // Insert listing
    $stmt = $conn->prepare("INSERT INTO listings (title, category_id, seller, cond, price, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sissdss", $title, $category_id, $seller, $cond, $price, $description, $image);

    if ($stmt->execute()) {
        header("Location: index.php?added=1");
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
  <title>Add Listing - CRT Marketplace</title>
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
<nav class="navbar shadow-sm px-4 py-3">
  <span class="navbar-brand mb-0 h4 fw-semibold">CRT Marketplace</span>
  <span class="small">Add New Listing</span>
  <a href="index.php" class="btn btn-outline-secondary rounded-pill">⬅ Back to Listings</a>
</nav>

<div class="container my-5">
  <h4 class="fw-semibold mb-4">➕ Add Item</h4>

  <!-- Preview Box -->
  <div id="listingPreview" class="card mb-4" style="display:none;">
    <div class="card-body text-center">
      <h5 id="previewTitle" class="fw-semibold"></h5>
      <p id="previewSeller" class="text-muted"></p>
      <p><strong>Category:</strong> <span id="previewCategory"></span></p>
      <p><strong>Condition:</strong> <span id="previewCondition"></span></p>
      <p><strong>Price:</strong> ₱<span id="previewPrice"></span></p>
      <p id="previewDescription"></p>
      <img id="previewImg" src="" alt="Preview" class="img-thumbnail mt-3" style="max-height: 250px; object-fit: cover;">
    </div>
  </div>

  <form method="POST" enctype="multipart/form-data" class="row g-3" id="listingForm">
    <!-- Title -->
    <div class="col-md-6">
      <label class="form-label">Item Title</label>
      <input type="text" name="title" class="form-control" id="titleInput" required>
    </div>

    <!-- Seller -->
    <div class="col-md-6">
      <label class="form-label">Seller Name</label>
      <input type="text" name="seller" class="form-control" id="sellerInput" required>
    </div>

    <!-- Category -->
    <div class="col-md-6">
      <label class="form-label">Category</label>
      <select name="category_id" class="form-select" id="categoryInput" required>
        <option value="" disabled selected>Select a category</option>
        <?php while($cat = $categories->fetch_assoc()): ?>
          <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <!-- Condition -->
    <div class="col-md-6">
      <label class="form-label">Condition</label>
      <select name="condition" class="form-select" id="conditionInput" required>
        <option value="" disabled selected>Select condition</option>
        <option value="New">New</option>
        <option value="Like New">Like New</option>
        <option value="Good">Good</option>
        <option value="Fair">Fair</option>
      </select>
    </div>

    <!-- Price -->
    <div class="col-md-6">
      <label class="form-label">Price (₱)</label>
      <input type="number" step="0.01" name="price" class="form-control" id="priceInput" required>
    </div>

    <!-- Image Upload -->
    <div class="col-md-6">
      <label class="form-label">Upload Image</label>
      <input type="file" name="image" class="form-control" accept="image/*" id="imageInput">
    </div>

    <!-- Description -->
    <div class="col-md-12">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="4" id="descriptionInput"></textarea>
    </div>

    <!-- Submit + Cancel -->
    <div class="col-12 d-flex justify-content-between">
      <button type="submit" class="btn btn-success rounded-pill">Add Listing</button>
      <button type="button" class="btn btn-danger rounded-pill" onclick="cancelListing()">Cancel</button>
    </div>
  </form>
</div>

<script>
function updatePreview() {
  document.getElementById("previewTitle").innerText = document.getElementById("titleInput").value;
  document.getElementById("previewSeller").innerText = "by " + document.getElementById("sellerInput").value;
  document.getElementById("previewCategory").innerText = document.getElementById("categoryInput").options[document.getElementById("categoryInput").selectedIndex].text;
  document.getElementById("previewCondition").innerText = document.getElementById("conditionInput").value;
  document.getElementById("previewPrice").innerText = document.getElementById("priceInput").value;
  document.getElementById("previewDescription").innerText = document.getElementById("descriptionInput").value;
  document.getElementById("listingPreview").style.display = "block";
}

document.querySelectorAll("#titleInput, #sellerInput, #categoryInput, #conditionInput, #priceInput, #descriptionInput").forEach(el => {
  el.addEventListener("input", updatePreview);
});

document.getElementById("imageInput").addEventListener("change", function(event) {
  const file = event.target.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById("previewImg").src = e.target.result;
      document.getElementById("listingPreview").style.display = "block";
    };
    reader.readAsDataURL(file);
  }
});

function cancelListing() {
  if (confirm("Are you sure you want to cancel this listing?")) {
    document.getElementById("listingForm").reset();
    document.getElementById("listingPreview").style.display = "none";
  }
}
</script>

<script src="js/loader.js"></script>
</body>
</html>
