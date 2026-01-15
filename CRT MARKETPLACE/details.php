<?php
include('connect.php');

// Get listing ID from URL
if (!isset($_GET['id'])) {
    die("Listing ID not provided.");
}
$id = intval($_GET['id']);

// Fetch listing details
$stmt = $conn->prepare("SELECT l.*, c.name AS category FROM listings l 
                        JOIN categories c ON l.category_id = c.id 
                        WHERE l.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();

if (!$item) {
    die("Listing not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $item['title']; ?> - CRT Marketplace</title>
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
    <span class="text-muted small">View Listing Details</span>
  </nav>

  <div class="container my-5">
    <div class="row">
      <!-- Image -->
      <div class="col-md-5">
        <?php if(!empty($item['image'])): ?>
          <!-- Image triggers modal -->
          <img src="uploads/<?php echo $item['image']; ?>" 
              class="img-fluid rounded border mb-3 zoom-img" 
              alt="<?php echo $item['title']; ?>"
              data-bs-toggle="modal" data-bs-target="#imageModal">
        <?php else: ?>
          <div class="text-muted">No image available</div>
        <?php endif; ?>
      </div>


      <!-- Details -->
      <div class="col-md-7">
        <h3 class="fw-semibold"><?php echo $item['title']; ?></h3>
        <span class="badge bg-light text-secondary border mb-3"><?php echo $item['category']; ?></span>
        
        <p><strong>Seller:</strong> <?php echo $item['seller']; ?></p>
        <p><strong>Condition:</strong> <?php echo $item['cond']; ?></p>
        <p><strong>Price:</strong> ₱<?php echo $item['price']; ?></p>
        <p><strong>Description:</strong><br><?php echo nl2br($item['description']); ?></p>

        <!-- Contact Seller -->
        <a href="mailto:<?php echo strtolower(str_replace(' ', '', $item['seller'])); ?>@google.com" 
           class="btn btn-success rounded-pill mt-3">
          📧 Contact Seller
        </a>

        <!-- Back -->
        <a href="index.php" class="btn btn-outline-primary rounded-pill mt-3">⬅ Back to Listings</a>
        <a href="edit_listing.php?id=<?php echo $item['id']; ?>" class="btn btn-warning rounded-pill mt-3">✏️ Edit Listing</a>
        <a href="delete_listing.php?id=<?php echo $item['id']; ?>" 
        class="btn btn-danger rounded-pill mt-3"
        onclick="return confirm('Are you sure you want to delete this listing?');">
        🗑 Delete Listing
        </a>
      </div>
    </div>
  </div>

<!-- Full View Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0">
      <button type="button" class="btn-close btn-close-white ms-auto me-2 mt-2" 
              data-bs-dismiss="modal" aria-label="Close"></button>
      <img src="uploads/<?php echo $item['image']; ?>" 
           class="img-fluid rounded" alt="<?php echo $item['title']; ?>">
    </div>
  </div>
</div>
<script src="js/loader.js"></script>
</body>
</html>
