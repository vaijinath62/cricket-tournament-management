<?php
session_start();
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
// Include the database configuration file
include('db_config.php');
$sql = "SELECT * FROM matches";
$stmt = $pdo->prepare($sql); $stmt->execute();
$matches = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SPL - Shevgaon Premier League</title>
  <link rel="icon" type="image/x-icon" href="images/favicon/favicon.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
  <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-8RD6GF3L70"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-8RD6GF3L70');
    </script>
  <style>
    /* Global Styles */
    body {
      background: linear-gradient(135deg, #eef3f9, #e1e9f3);
      font-family: 'Poppins', sans-serif;
      color: #333;
    }

    .container {
      max-width: 430px;
      margin: auto;
      background: #fff;
      /* border-radius: 20px; */
      overflow: hidden;
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
      padding: 0px;      
    }

    /* Logo Section */
    .logo {
      text-align: center;
      margin-bottom: 0px;
      display: flex;
      justify-content: space-between;
    }

    .logo img {
      max-width: 100px;
    }

    /* Menu Section */
    .menu {
      display: none;
      position: relative;
      box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
    }
    .bars {
      background: transparent;
      color: white;
      padding: 10px 15px;
      border: none;
      cursor: pointer;
    }

    /* Menu Section */
    .menu-bar {
        display: flex;
        justify-content: space-around;
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
        padding: 10px 0;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(7px);
        -webkit-backdrop-filter: blur(7px);
        border: 1px solid rgba(255, 255, 255, 0.54);
    }

    .menu-item {
      /* text-align: center; */
      font-size: 0.8rem;
      color: #fff;
      border-radius: 10px;
      padding: 5px 5px;
      /* transition: all 0.2s ease-in-out;
      cursor: pointer; */
    }

    .menu-item i {
      font-size: 1.2rem;
      color: red;
      margin-bottom: 5px;
    }

    .menu-item.active,
    .menu-item:hover {
      color: #fff;
      background: #1877f2;
      padding: 5px 10px;
      border-radius: 10px;
    }

    /* Promo Banner */
    .promo-banner {
      position: relative;
      margin: 0px 0px 15px 0px;
      background: linear-gradient(135deg, #1e62d0, #1877f2);
      border-radius: 15px;
      color: white;
      padding: 20px;
      text-align: left;
      overflow: hidden;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }

    .promo-banner img {
      position: absolute;
      right: 10px;
      bottom: -15px;
      width: 100px;
      transform: rotate(-10deg);
    }

    .promo-banner h2 {
      font-size: 1.5rem;
      font-weight: bold;
      line-height: 1.4;
    }

    .promo-label {
      background: white;
      color: #1877f2;
      padding: 5px 15px;
      border-radius: 20px;
      font-size: 0.8rem;
      position: absolute;
      top: 15px;
      left: 15px;
      font-weight: bold;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Categories */
    .categories {
      display: flex;
      gap: 5px;
      margin-bottom: 20px;
      overflow-x: auto;
      padding-bottom: 5px;
    }

    .category {
      flex: 1;
      text-align: center;
      padding: 5px 5px;
      font-size: 0.9rem;
      border-radius: 10px;
      border: 1px solid #1877f2;
      background: white;
      color: #1877f2;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .category.active {
      background: #1877f2;
      color: white;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    }   

    .coffee-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .coffee-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }

    .coffee-card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
    }

    .coffee-card .card-body {
      padding: 15px;
    }

    .coffee-card h5 {
      font-size: 1rem;
      font-weight: bold;
      margin-bottom: 5px;
    }

    .coffee-card p {
      font-size: 0.8rem;
      color: #777;
    }

    .price-rating {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 0.9rem;
      font-weight: bold;
      color: #555;
    }

    .price-rating span:first-child {
      color: #1877f2;
    }

    .bottom-navbar {
        border-top: 1px solid #ddd;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
    }

    .bottom-navbar a.active {
        color: #ff7a42;
    }

    .bottom-navbar a:hover {
        color: #1877f2;
    }

    .lazy-image {
        width: 100%;
        height: auto;
        display: block;
        opacity: 0; /* Initially hidden */
        transition: opacity 0.5s ease-in-out;
    }

    .lazy-image.visible {
        opacity: 1; /* Fade-in effect when the image is loaded */
    }

  </style>
</head>
<body>
  <div class="container">
    <div style="padding: 15px; position: relative; background-image: url('images/header-back.jpg'); background-size: cover; background-position: center center;">
        <!-- Logo -->
        <div class="logo" >
            <a href="index.php"><img src="images/logo2.png" alt="Logo"></a>
            <button class="bars" id="barsButton">☰ Menu</button>
        </div>

        <!-- Menu Bar -->
        <div class="menu" id="menuDiv"><?php include('header_menu.php'); ?></div>
    </div>
    <div style="padding: 15px;">
    <!-- Promo Banner -->
    <div class="promo-banner" style="background-image: url('images/poster.png'); background-size: cover; background-position: center center;">
      <!-- <div class="promo-label"></div> -->
      <h2 style="color: transparent;">Buy one get one FREE</h2>
      <!-- <img src="images/poster.png" alt="Coffee"> -->
    </div>
    <h2 style="color: darkcyan;"><b>Matches</b></h2>
    <!-- Categories -->
     <hr>
    <!-- Tabs for Categories -->
    <ul class="nav nav-pills mb-3 justify-content-center" style="gap: 5px;" id="categoryTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" style="padding: 10px; border: solid 1px;"  id="batsman-tab" data-bs-toggle="pill" data-bs-target="#batsman" type="button" role="tab" aria-controls="batsman" aria-selected="true">
            <b>Live</b></small>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" style="padding: 10px; border: solid 1px;" id="bowler-tab" data-bs-toggle="pill" data-bs-target="#bowler" type="button" role="tab" aria-controls="bowler" aria-selected="false">
            <b>Upcoming</b></small>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" style="padding: 10px; border: solid 1px;" id="allrounder-tab" data-bs-toggle="pill" data-bs-target="#allrounder" type="button" role="tab" aria-controls="allrounder" aria-selected="false">
            <b>Completed</b></small>
            </button>
        </li>
    </ul><hr>
    
    <!-- Tab Content -->
    <div class="tab-content" style="margin-bottom: 60px;" id="categoryTabsContent">
        <!-- Live Tab -->
        <div class="tab-pane fade show active" id="batsman" role="tabpanel" aria-labelledby="batsman-tab">
          <?php foreach($matches as $live_match): if($live_match['status'] == 'Live') { 
                
                $team1_id = $live_match['team1_id'];
                $team2_id = $live_match['team2_id'];

                $sql1 = "SELECT * FROM teams where id = :team1_id ";
                $stmt1 = $pdo->prepare($sql1); $stmt1->execute(['team1_id' => $team1_id]);
                $team1 = $stmt1->fetchAll(PDO::FETCH_ASSOC);

                $sql2 = "SELECT * FROM teams where id = :team2_id ";
                $stmt2 = $pdo->prepare($sql2); $stmt2->execute(['team2_id' => $team2_id]);
                $team2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
          ?>
            <div class="card mb-3 shadow">
              <a href="create_scorecard.php?id=<?php echo $live_match['id']; ?>" style="text-decoration: none;">
                <div class="card-body">
                  <small class="text-primary">Match 5 - SPL 2025</small>
                  <div class="d-flex" style="align-items: center;">
                    <div class="col-8">
                      <h6 class="mb-0" style="color: black;"><img src="<?php echo $base_url2.'teams/'.$team1[0]['image2']; ?>" class="rounded-circle" style="width: 35px; height: 35px;"> 
                      <?php echo $team1[0]['team_name']; ?></h6>
                    </div>
                    <div class="col-4">
                      <h6 class="mb-0" style="color: black;"><b>100 - 4 (7.5)</b></h6>
                    </div>
                  </div>
                  <div class="d-flex" style="align-items: center;">
                    <div class="col-8">
                      <h6 class="mb-0" style="color: black;"><img src="<?php echo $base_url2.'teams/'.$team2[0]['image2']; ?>" class="rounded-circle" style="width: 35px; height: 35px;"> 
                      <?php echo $team2[0]['team_name']; ?></h6>
                    </div>
                    <div class="col-4">
                      <h6 class="mb-0" style="color: black;"><b>100 - 4 (7.5)</b></h6>
                    </div>
                  </div>                
                  <small class="ml-3 text-danger">Team 1 opt to bat</small>
                </div>
              </a>
            </div>
          <?php } else { } endforeach; ?>
        </div>

        <!-- Upcoming Tab -->
        <div class="tab-pane fade" id="bowler" role="tabpanel" aria-labelledby="bowler-tab">
          <?php foreach($matches as $upcoming_match): if($upcoming_match['status'] == 'Upcoming') { 
                $team1_id = $upcoming_match['team1_id'];
                $team2_id = $upcoming_match['team2_id'];

                $sql1 = "SELECT * FROM teams where id = :team1_id ";
                $stmt1 = $pdo->prepare($sql1); $stmt1->execute(['team1_id' => $team1_id]);
                $team1 = $stmt1->fetchAll(PDO::FETCH_ASSOC);

                $sql2 = "SELECT * FROM teams where id = :team2_id ";
                $stmt2 = $pdo->prepare($sql2); $stmt2->execute(['team2_id' => $team2_id]);
                $team2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
          ?>
            <a href="create_scorecard.php?id=<?php echo $upcoming_match['id']; ?>" style="text-decoration: none;">
              <div class="card mb-3 shadow">
                <div class="card-body">
                  <small class="text-primary">Match - SPL 2025</small>
                  <div class="d-flex" style="align-items: center;">
                    <div class="col-8">
                      <h6 class="mb-0" style="color: black;"><img src="<?php echo $base_url2.'teams/'.$team1[0]['image2']; ?>" class="rounded-circle" style="width: 35px; height: 35px;"> 
                      <?php echo $team1[0]['team_name']; ?></h6>
                    </div>
                    <!-- <div class="col-4">
                      <h6 class="mb-0" style="color: black;"><b>100 - 4 (7.5)</b></h6>
                    </div> -->
                  </div>
                  <div class="d-flex" style="align-items: center;">
                    <div class="col-8">
                      <h6 class="mb-0" style="color: black;"><img src="<?php echo $base_url2.'teams/'.$team2[0]['image2']; ?>" class="rounded-circle" style="width: 35px; height: 35px;"> 
                      <?php echo $team2[0]['team_name']; ?></h6>
                    </div>
                    <!-- <div class="col-4">
                      <h6 class="mb-0" style="color: black;"><b>100 - 4 (7.5)</b></h6>
                    </div> -->
                  </div>
                </div>
              </div>
            </a>
          <?php } else { } endforeach; ?>
        </div>

        <!-- Completed Tab -->
        <div class="tab-pane fade" id="allrounder" role="tabpanel" aria-labelledby="allrounder-tab">
        
        </div>
    </div>

</div>

    <!-- Bottom Navbar -->
    <nav class="navbar bottom-navbar fixed-bottom bg-white shadow" style="width: 430px; left: auto; right: auto;">
        <div class="container-fluid d-flex justify-content-around">
            <a href="index.php" class="text-center text-decoration-none text-muted">
            <i class="fa fa-home" style="font-size: 1.5rem;"></i>
            <div style="font-size: 0.8rem;">Home</div>
            </a>
            <a href="teams.php" class="text-center text-decoration-none text-muted">
            <i class="fa fa-users" style="font-size: 1.5rem;"></i>
            <div style="font-size: 0.8rem;">Teams</div>
            </a>
            
            <a href="schedule.php" class="text-center text-decoration-none text-muted">
            <i class="fa fa-calendar" style="font-size: 1.5rem;"></i>
            <div style="font-size: 0.8rem;">Schedule</div>
            </a>
            <a href="points.php" class="text-center text-decoration-none text-muted">
            <i class="fa-solid fa-list-ol" style="font-size: 1.5rem;"></i>
            <div style="font-size: 0.8rem;">Points Table</div>
            </a>
        </div>
    </nav>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Include DataTables JS -->
<script src="https://shevgaonsports.com/js/dataTables.min.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      // Fetch meta tag content
      const title = document.querySelector('meta[property="og:title"]').getAttribute("content");
      const description = document.querySelector('meta[property="og:description"]').getAttribute("content");
      const url = document.querySelector('meta[property="og:url"]').getAttribute("content");
      const image = document.querySelector('meta[property="og:image"]').getAttribute("content");

      // Encode data for URL
      const whatsappMessage = encodeURIComponent(
        `${title}\n\n${description}\n\n${url}`
      );

      // Update the WhatsApp share link (image handled via meta tags)
      const whatsappShareLink = `https://wa.me/?text=${whatsappMessage}`;
      document.getElementById("whatsapp-share").setAttribute("href", whatsappShareLink);
    });
  </script>
  <script>
  document.addEventListener("DOMContentLoaded", function () {
    // Select all images with class lazy-image
    const images = document.querySelectorAll(".lazy-image");

    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                const src = img.getAttribute("data-src"); // Get the image source

                // Set the actual image source and load it
                if (src) {
                    img.src = src;
                    img.onload = () => {
                        img.classList.add("visible"); // Fade in the image after it loads
                    };
                    observer.unobserve(img); // Stop observing after the image is loaded
                }
            }
        });
    });

    // Observe each lazy-loaded image
    images.forEach(image => {
        imageObserver.observe(image);
    });
});
</script>
<script>
    const menu = document.getElementById("menuDiv");
    const barsButton = document.getElementById("barsButton");

    // Toggle menu on button click
    barsButton.addEventListener("click", function(event) {
        menu.style.display = menu.style.display === "block" ? "none" : "block";
        event.stopPropagation(); // Prevents event from reaching document
    });

    // Hide menu when clicking outside
    document.addEventListener("click", function(event) {
        if (!menu.contains(event.target) && event.target !== barsButton) {
            menu.style.display = "none";
        }
    });
</script>
</body>
</html>
