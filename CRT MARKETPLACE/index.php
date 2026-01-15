<?php
// Database connection
include('connect.php');
if (!$conn) {
  die("Database connection failed.");
}

// Handle search
$search = "";
if (isset($_GET['search'])) {
  $search = $_GET['search'];
}

// Fetch categories
$categories = $conn->query("
  SELECT c.id, c.name, c.icon, COUNT(l.id) AS item_count
  FROM categories c
  LEFT JOIN listings l ON l.category_id = c.id
  GROUP BY c.id, c.name, c.icon
");

// Fetch listings (with search filter if provided)
$categoryFilter = "";
if (isset($_GET['category'])) {
  $categoryId = intval($_GET['category']);
  $categoryFilter = "AND l.category_id = $categoryId";
}

// Sorting logic
$orderBy = "l.id DESC"; // default newest first
if (isset($_GET['sort'])) {
  switch ($_GET['sort']) {
    case "price_asc":
      $orderBy = "l.price ASC";
      break;
    case "price_desc":
      $orderBy = "l.price DESC";
      break;
    case "alpha_asc":
      $orderBy = "l.title ASC";
      break;
    case "alpha_desc":
      $orderBy = "l.title DESC";
      break;
    case "newest":
      $orderBy = "l.id DESC";
      break;
    case "oldest":
      $orderBy = "l.id ASC";
      break;
  }
}

$listings = $conn->query("
  SELECT l.*, c.name AS category 
  FROM listings l 
  JOIN categories c ON l.category_id = c.id
  WHERE (l.title LIKE '%$search%' OR l.description LIKE '%$search%')
  $categoryFilter
  ORDER BY $orderBy
");


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CRT Marketplace</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" type="text/css" href="css/market.css">
</head>
<body>
<div id="loader">
  <div class="circle-spinner">
    <div></div><div></div><div></div><div></div><div></div><div></div>
  </div>
</div>



  <!-- Header -->
  <nav class="navbar navbar-light shadow-sm px-4 py-3">
    <span class="navbar-brand mb-0 h4 fw-semibold">CRT Marketplace</span>
    <span class="text-muted small">Student Buy & Sell Platform</span>
  </nav>
  <div class="d-flex">

  <!-- Seller/Buyer Sidebar -->
  <nav id="dashboardSidebar" class=" p-4" style="width: 250px; min-height: 100vh;">
    <h4 class="fw-bold mb-4">👤 Dashboard</h4>
    <ul class="nav flex-column">
      <li class="nav-item mb-2">
        <a href="profile.php" class="nav-link">📄 Profile</a>
      </li>
      <li class="nav-item mb-2">
        <a href="seller_dashboard.php" class="nav-link">📊 Seller Dashboard</a>
      </li>
      <li class="nav-item mb-2">
        <a href="buyer_dashboard.php" class="nav-link">🛒 Buyer Dashboard</a>
      </li>
      <li class="nav-item mb-2">
        <a href="my_listings.php" class="nav-link">📂 My Listings</a>
      </li>
      <li class="nav-item mb-2">
        <a href="orders.php" class="nav-link">📦 Orders</a>
      </li>
      <li class="nav-item mb-2">
        <a href="settings.php" class="nav-link">⚙️ Settings</a>
      </li>
      <li class="nav-item mt-4">
        <a href="login.php" class="btn btn-outline-light w-100">Logout</a>
      </li>
    </ul>
  </nav>

  <!-- Page Content -->
  <div class="flex-grow-1">

  <!-- Main Container -->
  <div class="container my-5">

    <?php if (isset($_GET['added'])): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        ✅ Listing added successfully!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php elseif (isset($_GET['error'])): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        ❌ There was an error adding the listing.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>


    <!-- Search Bar -->
    <form method="GET" class="row mb-4 justify-content-center">
      <div class="col-md-8">
        <input type="text" name="search" class="form-control search-bar" placeholder="🔍 Search for listings..." value="<?php echo htmlspecialchars($search); ?>">
      </div>
    </form>

    <!-- Categories -->
  <h5 class="mb-3 fw-semibold">Browse Categories</h5>
<div class="row g-3 mb-5">

  <!-- Show All Option -->
  <div class="col-md-3 col-sm-6">
    <a href="index.php" class="text-decoration-none">
      <div class="category-card text-center p-4 rounded-4">
        <div class="fs-3 mb-2">📋</div>
        <h6 class="fw-semibold mb-1 text-dark">Show All</h6>
        <p class="text-muted small mb-0">All listings</p>
      </div>
    </a>
  </div>

  <?php while($cat = $categories->fetch_assoc()): ?>
    <div class="col-md-3 col-sm-6">
      <a href="index.php?category=<?php echo $cat['id']; ?>" class="text-decoration-none">
        <div class="category-card text-center p-4 rounded-4">
          <div class="fs-3 mb-2"><?php echo $cat['icon']; ?></div>
          <h6 class="fw-semibold mb-1 text-dark"><?php echo $cat['name']; ?></h6>
          <p class="text-muted small mb-0"><?php echo $cat['item_count']; ?> items</p>
        </div>
      </a>
    </div>
  <?php endwhile; ?>
</div>


    <!-- Available Listings -->

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="fw-semibold mb-0">Available Listings</h5>
  <form method="GET" class="d-flex align-items-center">
    <!-- Preserve search and category filters -->
    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
    <?php if(isset($_GET['category'])): ?>
      <input type="hidden" name="category" value="<?php echo intval($_GET['category']); ?>">
    <?php endif; ?>

    <select name="sort" class="form-select form-select-sm me-2" style="width:auto;" onchange="this.form.submit()">
      <option value="">Sort by...</option>
      <option value="price_asc" <?php if(isset($_GET['sort']) && $_GET['sort']=='price_asc') echo 'selected'; ?>>Price: Low to High</option>
      <option value="price_desc" <?php if(isset($_GET['sort']) && $_GET['sort']=='price_desc') echo 'selected'; ?>>Price: High to Low</option>
      <option value="alpha_asc" <?php if(isset($_GET['sort']) && $_GET['sort']=='alpha_asc') echo 'selected'; ?>>Alphabetical: A → Z</option>
      <option value="alpha_desc" <?php if(isset($_GET['sort']) && $_GET['sort']=='alpha_desc') echo 'selected'; ?>>Alphabetical: Z → A</option>
      <option value="newest" <?php if(isset($_GET['sort']) && $_GET['sort']=='newest') echo 'selected'; ?>>Newest First</option>
      <option value="oldest" <?php if(isset($_GET['sort']) && $_GET['sort']=='oldest') echo 'selected'; ?>>Oldest First</option>
    </select>

    <!-- Clear Sort Button -->
    <?php if(isset($_GET['sort']) && $_GET['sort'] != ""): ?>
      <a href="index.php?<?php 
        $params = $_GET; 
        unset($params['sort']); 
        echo http_build_query($params); 
      ?>" class="btn btn-outline-secondary btn-sm">Clear Sort</a>
    <?php endif; ?>
  </form>
</div>

<?php if(isset($_GET['sort']) && $_GET['sort'] != ""): ?>
  <p class="text-muted mb-4">
    Sorted by: 
    <?php
      switch($_GET['sort']) {
        case "price_asc": echo "Price (Low → High)"; break;
        case "price_desc": echo "Price (High → Low)"; break;
        case "alpha_asc": echo "Alphabetical (A → Z)"; break;
        case "alpha_desc": echo "Alphabetical (Z → A)"; break;
        case "newest": echo "Newest First"; break;
        case "oldest": echo "Oldest First"; break;
      }
    ?>
  </p>
<?php endif; ?>



    <!-- Add Listing Button -->
    <div class="d-flex justify-content-end mb-3">
      <a href="add_listing.php" class="btn btn-success rounded-pill">
        ➕ Add New Listing
      </a>
    </div>

    <div class="row g-4">
      <?php while($item = $listings->fetch_assoc()): ?>
        <div class="col-md-4">
          <div class="listing-card p-4 border rounded-4 h-100 text-center">
            <?php if(!empty($item['image'])): ?>
              <div class="mb-3">
                <a href="details.php?id=<?php echo $item['id']; ?>">
                  <img src="uploads/<?php echo $item['image']; ?>" 
                      class="img-thumbnail" 
                      style="max-height: 180px; object-fit: cover;" 
                      alt="<?php echo $item['title']; ?>">
                </a>
              </div>
            <?php endif; ?>
            
            <h6 class="fw-semibold">
              <?php echo $item['title']; ?>
              <span class="badge bg-light text-secondary border ms-2"><?php echo $item['category']; ?></span>
            </h6>
            <p class="text-muted small mb-1">by <?php echo $item['seller']; ?></p>
            <p class="mb-1"><strong>Condition:</strong> <?php echo $item['cond']; ?></p>
            <p class="mb-3"><strong>Price:</strong> ₱<?php echo $item['price']; ?></p>
            <a href="details.php?id=<?php echo $item['id']; ?>" class="btn btn-primary w-100 rounded-pill">View Details</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>


  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/loader.js"></script>


</body>
</html>
