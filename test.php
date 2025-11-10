<?php
// Include the database configuration file
include('db_config.php');

if (isset($_GET['id'])) {
    $player_id = $_GET['id'];

    // Connect to the database
    $conn = new mysqli($host, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Fetch player data from the database
    $sql = "SELECT * FROM players WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $player_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $player = $result->fetch_assoc();
    } else {
        echo "Player not found!";
        exit();
    }

    $conn->close();
} else {
    echo "Invalid request!";
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SPL - Shevgaon Premier League</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
      padding: 10px 0;
      background: rgba(255, 255, 255, 0.5); /* Adjust for a glass-like effect */
        backdrop-filter: blur(10px); /* Creates the glass blur effect */
        padding: 10px; /* Adjust padding for spacing */
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.2); /* Optional: Adds a subtle shadow above */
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

    .box {
  background: #fff;
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
  flex-direction: column;
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4); /* Reduced shadow */
  transition: transform 0.2s;
}

.box .percent {
  width: 75px; /* Reduced by 50% */
  height: 75px; /* Reduced by 50% */
  position: relative;
}

.box .percent svg {
  width: 75px; /* Reduced by 50% */
  height: 75px; /* Reduced by 50% */
}

.box .percent svg circle {
  cx: 37.5; /* Center the circle */
  cy: 37.5; /* Center the circle */
  r: 35; /* Radius for the circle */
  fill: none;
  stroke-width: 5; /* Reduced by 50% */
  stroke-linecap: round;
}

.box .percent svg circle:nth-child(1) {
  stroke: #f3f3f3; /* Background circle color */
}

.box .percent svg circle:nth-child(2) {
  stroke: #03a9f4; /* Progress circle color */
  stroke-dasharray: 220; /* Circumference for the reduced circle size */
  stroke-dashoffset: calc(220 - (220 * 87) / 100); /* Calculate progress */
  transform: rotate(-90deg); /* Start progress from the top */
  transform-origin: center;
}

.box .percent .num {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #111;
}

.box .percent .num h2 {
  font-size: 24px; /* Reduced by 50% */
}

.box .percent .num h2 span {
  font-size: 12px; /* Reduced by 50% */
}

.box .text {
  padding: 5px 0 0; /* Adjusted for smaller size */
  color: #999;
  font-weight: 700;
  letter-spacing: 0.5px; /* Reduced by 50% */
}

  </style>
</head>
<body>
  <div class="container">
    <div style="padding: 15px; position: relative; background-image: url('images/header-back.jpg'); background-size: cover; background-position: center center;">
        <!-- Logo -->
        <div class="logo" >
            <a href="index.php"><img src="images/logo2.png" alt="Logo"></a>
        </div>

        <!-- Menu Bar -->
        <div class="menu-bar">
            <div class="menu-item ">
                <!-- <i class="fa fa-home"></i> -->
                <a href="index.php" style="color: #fff; text-decoration: none;"><div>Home</div></a>
            </div>
            <div class="menu-item">
                <!-- <i class="fa fa-coffee"></i> -->
                <a href="teams.php" style="color: #fff; text-decoration: none;"><div>Teams</div></a>
            </div>
            <div class="menu-item">
                <!-- <i class="fa fa-shopping-cart"></i> -->
                <a href="player_list.php" style="color: #fff; text-decoration: none;"><div>Players</div></a>
            </div>
            <div class="menu-item">
                <!-- <i class="fa fa-user"></i> -->
                <a href="schedule.php" style="color: #fff; text-decoration: none;"><div>Schedule</div></a>
            </div>
            <div class="menu-item">
                <!-- <i class="fa fa-user"></i> -->
                <a href="points.php" style="color: #fff; text-decoration: none;"><div>Points Table</div></a>
            </div>
            <div class="menu-item">
                <!-- <i class="fa fa-user"></i> -->
                <a href="auction.php" style="color: #fff; text-decoration: none;"><div>Auction</div></a>
            </div>
        </div>
    </div>
    
    <div style="padding: 15px;">
        <!-- Promo Banner -->
        <div class="promo-banner" style="background-image: url('images/poster.png'); background-size: cover; background-position: center center;">
        <!-- <div class="promo-label"></div> -->
        <h2 style="color: transparent;">Buy one get one FREE</h2>
        </div>    
    </div>
    <h2 class="py-2 px-2 text-danger">Player Profile</h2><hr>
    <div>
        <div class="coffee-grid" style="margin-bottom: 5px;">
            <div class="coffee-card row">
                <div class="col-4">
                    <span class="badge" style="position: absolute; padding: 5px 5px; font-size: 16px; color: white; background: green; left: 0;">
                    <?php echo htmlspecialchars($player['jersey_no']); ?></span>
                    <!-- <img data-src="<?php echo htmlspecialchars($base_url.$player['photo']); ?>" class="img img-rounded img-fluid lazy-image" width="100%" /> -->
                    <img data-src="images/profile-img2.png" class="img img-rounded img-fluid lazy-image" width="100%" />
                </div>
                <div class="card-body col-8">
                    <h5 style="padding-bottom: 0px; text-align: left;">
                        <strong><?php echo htmlspecialchars($player['full_name']); ?></strong><br>
                        <small>( <?php echo htmlspecialchars($player['sub_role']); ?> )</small>
                    </h5>
                    <p style="text-align: left;">
                        <?php echo htmlspecialchars($player['village']); ?>, 
                        <?php echo htmlspecialchars($player['taluka']); ?>, 
                        <?php echo htmlspecialchars($player['district']); ?>
                    </p>
                    <p style="text-align: left; margin-bottom: 5px">
                        Mobile: <?php echo htmlspecialchars($player['mobile']); ?>
                    </p>
                    <p style="text-align: left;">
                        Birth Date: <?php echo htmlspecialchars($player['birth_date']); ?>
                    </p>
                </div>
                
                <div class="col-12" >
                    <h4 style="text-align: left; margin-left: 10px;"><b>Skill</b></h4><hr>
                    <div class="row">
                        <div class="col-6">
                            <div class="rating-block">
                                <h4>Batting ( <span id="rating-value">  <small>/</small>5</span> )</h4>
                                <!-- <h5 class="bold padding-bottom-7" >4.3 <small>/ 5</small></h5> -->
                                <input type="hidden" id="hidden-rating" value="3">

                                <button type="button" class="btn btn-warning btn-sm star" data-value="1">
                                    <span class="fa fa-star" aria-hidden="true"></span>
                                </button>
                                <button type="button" class="btn btn-warning btn-sm star" data-value="2">
                                    <span class="fa fa-star" aria-hidden="true"></span>
                                </button>
                                <button type="button" class="btn btn-warning btn-sm star" data-value="3">
                                    <span class="fa fa-star" aria-hidden="true"></span>
                                </button>
                                <button type="button" class="btn btn-warning btn-sm star" data-value="4">
                                    <span class="fa fa-star" aria-hidden="true"></span>
                                </button>
                                <button type="button" class="btn btn-warning btn-sm star" data-value="5">
                                    <span class="fa fa-star" aria-hidden="true"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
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
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Retrieve the rating value from the hidden input
    const rating = parseFloat(document.getElementById('hidden-rating').value);
    document.getElementById("rating-value").innerHTML = `${rating} <small>/ 5</small>`;

    // Get all the star buttons
    const stars = document.querySelectorAll('.star');

    // Loop through each button and hide the ones not part of the rating
    stars.forEach(star => {
        const starValue = parseFloat(star.getAttribute('data-value'));

        if (starValue <= rating) {
            star.style.display = "inline-block"; // Show filled star
            star.classList.add('btn-warning'); // Add filled color
            star.classList.remove('btn-default', 'btn-grey'); // Remove empty color
        } else {
            star.style.display = "none"; // Hide unfilled stars
        }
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
