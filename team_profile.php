<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);

if (isset($_GET['id'])) {  $team_id = $_GET['id']; } else {
    echo "Invalid request!";
    exit();
}
// Include the database configuration file
include('db_config.php');
$conn = new mysqli($host, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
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

    /* Coffee Grid */
    .coffee-grid {
      display: flex;
      /* grid-template-columns: repeat(2, 1fr); */
      /* gap: 15px; */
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
    hr.style14 { 
        border: 0; 
        height: 3px; 
        background-image: -webkit-linear-gradient(left, #f0f0f0, #8c8b8b, #f0f0f0);
        background-image: -moz-linear-gradient(left, #f0f0f0, #8c8b8b, #f0f0f0);
        background-image: -ms-linear-gradient(left, #f0f0f0, #8c8b8b, #f0f0f0);
        background-image: -o-linear-gradient(left, #f0f0f0, #8c8b8b, #f0f0f0); 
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
      <?php echo $ad2; ?>
    </div>
    <hr>
    <h2 class="py-2 px-2">Team Profile</h2><hr>
    <!-- Coffee Grid --> 
    <div class="coffee-gricd" style=" margin-bottom: 60px">
    <?php
        $sql = "SELECT * FROM teams WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $team_id);
        $stmt->execute();
        $result = $stmt->get_result();
    
        if ($result->num_rows > 0) {
            $team = $result->fetch_assoc();
        } else {
            echo "Team not found!";
            exit();
        }

        // Fetch players data for the current page
        $sql1 = "SELECT * FROM players where team_id = :team_id AND role = 'Batsman' ORDER BY id ASC";
        $stmt1 = $pdo->prepare($sql1); $stmt1->execute(['team_id' => $team_id]);
        $batsmans = $stmt1->fetchAll(PDO::FETCH_ASSOC);

        $sql2 = "SELECT * FROM players where team_id = :team_id AND role = 'Bowler' ORDER BY id ASC";
        $stmt2 = $pdo->prepare($sql2); $stmt2->execute(['team_id' => $team_id]);
        $bowlers = $stmt2->fetchAll(PDO::FETCH_ASSOC);

        $sql3 = "SELECT * FROM players where team_id = :team_id AND role = 'All-Rounder' ORDER BY id ASC";
        $stmt3 = $pdo->prepare($sql3); $stmt3->execute(['team_id' => $team_id]);
        $all_rounders = $stmt3->fetchAll(PDO::FETCH_ASSOC);

        $sql4 = "SELECT * FROM players where team_id = :team_id AND role = 'Wicket-Keeper' ORDER BY id ASC";
        $stmt4 = $pdo->prepare($sql4); $stmt4->execute(['team_id' => $team_id]);
        $wicket_keepers = $stmt4->fetchAll(PDO::FETCH_ASSOC);

        $sql5 = "SELECT * FROM players where team_id = :team_id ";
        $stmt5 = $pdo->prepare($sql5); $stmt5->execute(['team_id' => $team_id]);
        $team_players = $stmt5->fetchAll(PDO::FETCH_ASSOC);

        if ($team_id > 0) {
          $stmtAuction = $pdo->prepare("SELECT SUM(bid_price) as total_bid_price FROM auction WHERE team_id = :team_id and status = 'Sold'");
          $stmtAuction->execute(['team_id' => $team_id]);
          $auctionData = $stmtAuction->fetch(PDO::FETCH_ASSOC);

          // Extract the total_bid_price value
          $totalBidPrice = $auctionData['total_bid_price'] ?? 0;
      } else {
          //echo json_encode(['success' => false, 'message' => 'Invalid team ID.']);
      }
      
      function vj($num) {
            if (is_numeric($num)) {
                if ($num >= 10000000) {
                    return (floor($num / 10000000)) . " Cr"; // 1 Cr, 10 Cr, etc.
                } else if ($num >= 100000) {
                    return (floor($num / 100000)) . " L"; // 1 L, 10 L, etc.
                } else if ($num >= 1000) {
                    return (floor($num / 1000)) . " K"; // 1 K, 10 K, etc.
                } else {
                    return $num; // Return the number as is if less than 1000
                }
            } else {
                return "Invalid"; // Handle invalid inputs
            }
        }
    ?>  
      <div class="col-12 coffee-card d-flex mb-2">
        <div class="col-4 p-2">
            <img src="<?php echo $base_url2.'teams/'.$team['image2']; ?>" alt="Team Logo" style="overflow: visible;">
            <i class="fa fa-wallet mt-2"></i><small style="font-size: 10px;"> <?php $rem = $team['wallet'] - $totalBidPrice; echo vj($rem); ?> / <?php echo vj($team['wallet']); ?></small>
        </div>
        
        <div class="card-body col-8" style="text-align: start;">
          <h4><b><?php echo $team['team_name']; ?></b></h4>
          <h5>( <?php echo $team['owner_name']; ?> )</h5><hr class="style14">
          <h5 style="justify-content: space-between; display: flex;">
            <span><img src="images/icon/bat.png" style="width: 25px; height: 25px;"> <?php echo count($batsmans); ?></span>
            <span><img src="images/icon/ball.png" style="width: 25px; height: 25px;"> <?php echo count($bowlers); ?></span>
            <span><img src="images/icon/all-rounder.png" style="width: 25px; height: 25px;"> <?php echo count($all_rounders); ?></span>
            <span><img src="images/icon/keeper.png" style="width: 25px; height: 25px;"> <?php echo count($wicket_keepers); ?></span>
            </h5><hr class="style14">
            <div class="d-flex" style="justify-content: space-between;">
                <h5>M: 00<span style="color: red; margin: 5px "><b>|</b></span></h5>
                <h5>Won: 00<span style="color: red; margin: 5px "><b>|</b></span></h5>
                <h5>Lost: 00</h5>
            </div>
              
        </div>
      </div>
      <h3 class="mt-3">Players</h3>
      <div class="row">
        <?php foreach($team_players as $team_player): ?>
        <div class="col-6 mt-4">
            <div class="coffee-card">
                <div class="" style="position: relative;">
                <span class="badge" style="position: absolute; padding: 7px 7px; font-size: 16px; color: white; background: green; left: 5px; top: 5px;">
                <?php echo htmlspecialchars($team_player['jersey_no']); ?></span>
                    <img src="<?php echo $base_url.$team_player['photo'];?>">
                </div>
                <div class="p-2">
                    <h6 style="overflow: hidden;  white-space: nowrap; text-overflow: ellipsis; font-weight: 500;"><?php echo $team_player['full_name']; ?></h6>
                    <p class="mb-0">( <?php echo $team_player['sub_role']; ?> )</p>
                    <small style="overflow: hidden;  white-space: nowrap; text-overflow: ellipsis;"><?php echo $team_player['village']; ?>, <?php echo $team_player['taluka']; ?></small>
                </div> 
                <div class="px-2">
                    <!-- <a class="btn btn-default btn-sm" style="border: solid 1px grey; float: inline-start;">Captain</a> -->
                    <a class="btn btn-warning btn-sm mb-2" style="float: inline-end;">Profile</a>
                </div>
            </div>        
        </div>
        <?php endforeach; ?>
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
  <?php echo $ad3; ?>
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
