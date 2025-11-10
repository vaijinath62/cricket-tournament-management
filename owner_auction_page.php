<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
// Include the database configuration file
include('db_config.php');


    // Connect to the database
    $conn = new mysqli($host, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt1 = $pdo->prepare(" SELECT p.* FROM players p INNER JOIN (SELECT player_id FROM auction WHERE status = 'OnGoing' ORDER BY created_at DESC LIMIT 1) a ON p.id = a.player_id; ");
    $stmt1->execute();
    // $stmt1->execute();
    $players = $stmt1->fetchAll(PDO::FETCH_ASSOC);

    if($players){ $a_status = 'Live'; $player_id_none = $players[0]['id']; } else { $a_status = 'Stop'; $player_id_none =0; }
    
    if($a_status == 'Live') {
      $player_id = $players[0]['id'];
      // Fetch player data from the database
      $stmt = $pdo->prepare("SELECT id, skill_name, skill_rating, additional_skills FROM player_skills WHERE player_id = :player_id");
      $stmt->execute([':player_id' => $player_id]);
      $player_skills = $stmt->fetchAll(PDO::FETCH_ASSOC);

      // Fetch player data from the database
      $stmt = $pdo->prepare("SELECT * FROM teams ");
      $stmt->execute();
      $teams = $stmt->fetchAll(PDO::FETCH_ASSOC);
      } else {}
    $conn->close();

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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css" />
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

/* Flex container to display checkboxes inline */
.checkbox-container {
    display: flex;
    flex-wrap: wrap; /* Allows checkboxes to wrap when they reach the edge */
    gap: 10px; /* Space between checkboxes */
    margin-bottom: 10px;
}

/* Style each checkbox item */
.checkbox-container .form-check {
    display: flex;
    align-items: center;
    flex: 1 0 150px; /* Flexbox property to allow items to grow and shrink */
}

/* Add margin to the buttons below */
.mt-3 {
    margin-top: 20px;
}

.glass-effect {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        background: rgba(255, 255, 255, 0.5); /* Adjust for a glass-like effect */
        backdrop-filter: blur(10px); /* Creates the glass blur effect */
        padding: 10px; /* Adjust padding for spacing */
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.2); /* Optional: Adds a subtle shadow above */
    }

    .table-container {
      width: 100%;
      max-height: 300px; /* Set maximum height for the table */
      overflow-y: auto; /* Enable vertical scrolling */
    }

    /* Blinking effect */
@keyframes blink {
  0% { opacity: 1; }
  50% { opacity: 0; }
  100% { opacity: 1; }
}

.blinking-badge {
  animation: blink 1.5s infinite; /* 1s interval for blinking effect */
  padding: 5px 10px;
  font-size: 1rem;
  float: inline-end;
}

/* Blinking green border animation */
@keyframes blinkBorder {
    0% {
        border-color: green;
    }
    50% {
        border-color: transparent;
    }
    100% {
        border-color: green;
    }
}

.blinking-border {
    animation: blinkBorder 1.5s infinite; /* Infinite blinking every 1 second */
    border-width: 4px!important;
    border-style: solid;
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
    </div>
    <h2 class="py-2 px-2 text-danger">Player Auction <span id="auctionStatus"></span></h2>
    <hr>
    <?php if($a_status == 'Live') { 
        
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
    <div>        
        <div class="coffee-grid" style="margin: 20px;">
            <div class="coffee-card row">
                <div class="col-4">
                    <span class="badge" style="position: absolute; padding: 5px 5px; font-size: 16px; color: white; background: green; left: 15px;">
                    <?php echo htmlspecialchars($players[0]['jersey_no']); ?></span>
                    <img src="<?php echo htmlspecialchars($base_url.$players[0]['photo']); ?>" class="img img-rounded img-fluid lazy-image" width="100%" style="border-radius: 20px;"/>
                    <!-- <img data-src="images/profile-img2.png" class="img img-rounded img-fluid lazy-image" width="100%" /> -->
                </div>
                <div class="card-body col-8">
                    <h5 style="padding-bottom: 0px; text-align: left;">
                        <strong><?php echo htmlspecialchars($players[0]['full_name']); ?></strong><br>
                        <small>( <?php echo htmlspecialchars($players[0]['sub_role']); ?> )</small>
                        <input id="player_id" type="hidden" value="<?php echo htmlspecialchars($players[0]['id']); ?>">
                    </h5>
                    <p style="text-align: left;">
                        <?php echo htmlspecialchars($players[0]['village']); ?>, 
                        <?php echo htmlspecialchars($players[0]['taluka']); ?>, 
                        <?php echo htmlspecialchars($players[0]['district']); ?>
                    </p>
                    <p style="text-align: left; margin-bottom: 5px">
                        Mobile: <?php echo htmlspecialchars($players[0]['mobile']); ?>
                    </p>
                    <p style="text-align: left;">
                        Birth Date: <?php echo htmlspecialchars($players[0]['birth_date']); ?>
                    </p>
                </div>
                    <div class="col-12 d-flex mt-1">
                        <div class="col-4"><p class="mb-0">Base Price</p><p style="font-weight: 700;"><?php echo vj($players[0]['base_price']); //echo htmlspecialchars($players[0]['base_price']); ?></p></div>
                        <div class="col-4"><p class="mb-0">Final Price</p><p id="maxBidPrice" style="font-weight: 700;">--</p></div>
                        <div class="col-4"><p class="mb-0">Team</p><p id="finalTeam" style="font-weight: 700;">--</p></div>
                    </div>
                <div class="col-12" id="teamDiv">
                    <div class="card">
                        <div class="card-header" style="text-align: left;">
                            <a class="btn" data-bs-toggle="collapse" href="#collapse3">
                            <h5 class="col-12 mb-2" style="text-align: left;">Bidding Team's <i class="fa fa-arrow-right toggle-icon"></i></h5>
                            </a>
                            <p class="btn btn-success btn-sm mb-0 view-wallet-link" style="float: inline-end; color: #fff;">
                                <i class="fa-solid fa-wallet"></i> View Wallets</p>
                        </div>
                        <div class="card-body collapse row" style="padding: 10px;" id="collapse3" data-bs-parent="#accordion">                    
                            <?php foreach ($teams as $team): ?>
                            <div class="col-3">
                                <div class="promo-banner bid-now" id="team-<?= $team['id']; ?>" data-team-id="<?= $team['id']; ?>" data-player-id="<?= $players[0]['id']; ?>" data-basePrice-id="<?= $players[0]['base_price']; ?>"
                                    style="border: solid 3px transparent; background-image: url('<?php echo $base_url2.'teams/'.$team['image']; ?>'); background-size: cover; background-position: center center; min-height: 100px; height: 100px;">

                                    <div class="glass-effect text-center" style="align-items: center; padding: 0px;">
                                        <h6 style="color: red; margin-bottom: 5px; margin-top: 5px; font-size: 13px;"><b><?php echo $team['team_name']?></b></h6>
                                    </div>
                                </div> 
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="col-12 mt-3">
                    <div class="card">
                        <div class="card-header" style="text-align: left;">
                            <a class="btn" data-bs-toggle="collapse" href="#collapseOne">
                            <h5>Auction Trail <i class="fa fa-arrow-right toggle-icon"></i></h5>
                            </a>
                        </div>
                        <div class="card-body" style="padding: 0px;">
                            <div class="table-container collapse" id="collapseOne" data-bs-parent="#accordion">
                                <table class="table">
                                    <thead>  <tr>  <th></th> <th></th> </tr>
                                    </thead>                            
                                    <tbody id="auctionDataBody">
                                        <!-- Data will be inserted here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 mt-3" style="margin-bottom: 60px;">
                <div class="card">
                        <div class="card-header" style="text-align: left;">
                            <a class="btn" data-bs-toggle="collapse" href="#collapse2">
                            <h5 style="text-align: left; margin-left: 10px;"><b>Skill  <i class="fa fa-arrow-right toggle-icon"></i></b></h5>
                            </a>
                        </div>
                        <div class="card-body collapse" style="padding: 0px;" id="collapse2" data-bs-parent="#accordion">
                        <div class="row">
                          <?php foreach ($player_skills as $skill): ?>
                              <div class="col-6" >
                                  <div class="rating-stars mb-2" style="border: solid 1px darkcyan; padding: 5px;">
                                      <h6><b><?php echo htmlspecialchars($skill['skill_name']);?></b> ( <span class="rating-value"><small>/</small>5</span> )</h6>
                                      
                                      <div class="form-floating">
                                          <input class="hidden-rating form-control" type="number" placeholder="Change Rating" value="<?php echo htmlspecialchars($skill['skill_rating']);?>" 
                                                name="skill_rating[]" style="display: none; width: 75%; margin: auto;">
                                          <label class="hidden-rating-label" style="display: none; left: 20px;">Change Rating</label>
                                      </div>
                                      <input value="<?php echo htmlspecialchars($skill['skill_name']);?>" name="skill_name[]" style="display: none;">
                                      <div class="rating-block">
                                          <button type="button" class="btn btn-warning btn-sm star" data-value="1" style="padding: 2px;"> <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span> </button>
                                          <button type="button" class="btn btn-warning btn-sm star" data-value="2" style="padding: 2px;"> <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span> </button>
                                          <button type="button" class="btn btn-warning btn-sm star" data-value="3" style="padding: 2px;"> <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span> </button>
                                          <button type="button" class="btn btn-warning btn-sm star" data-value="4" style="padding: 2px;"> <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span> </button>
                                          <button type="button" class="btn btn-warning btn-sm star" data-value="5" style="padding: 2px;"> <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span> </button>
                                      </div>

                                      <?php if(!empty($skill['additional_skills'])) {?>
                                      <hr>
                                      <div>
                                        <p class="mb-0"><?php echo htmlspecialchars($skill['additional_skills']);?></p>
                                      </div>
                                      <?php } ?>
                                  </div>
                              </div>
                          <?php endforeach; ?>
                    </div>
                        </div>
                    </div>                    
                </div>
            </div>
        </div>
        <?php } else { ?> <h3 style="margin: 20px 15px;">Auction Stopped..!</h3><?php }?>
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

<div class="modal fade" id="teamWalletModal" tabindex="-1" aria-labelledby="teamWalletModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="teamWalletModalLabel">Teams Wallet</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Content will be populated dynamically -->
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Team Name</th>
                            <th>Total Wallet</th>
                            <th>Used Wallet</th>
                            <th>Remaining Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($teams as $t):
                            try {
                                // Get the team_id from the AJAX request
                                $team_id = $t['id'];

                                if ($team_id > 0) {
                                    $stmtAuction = $pdo->prepare("SELECT SUM(bid_price) as total_bid_price FROM auction WHERE team_id = :team_id and status = 'Sold' ");
                                    $stmtAuction->execute(['team_id' => $team_id]);
                                    $auctionData = $stmtAuction->fetch(PDO::FETCH_ASSOC);

                                    // Extract the total_bid_price value
                                    $totalBidPrice = $auctionData['total_bid_price'] ?? 0;
                                } else {
                                    echo json_encode(['success' => false, 'message' => 'Invalid team ID.']);
                                }
                            } catch (Exception $e) {
                                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
                            } ?>

                        <tr>
                            <td><?php echo $t['team_name']; ?></td>
                            <td><p class="format-number"><?php echo $t['wallet']; ?></p></td>
                            <td><p class="format-number"><?php echo $totalBidPrice; ?></p></td>
                            <td><p class="format-number"><?php $rem = $t['wallet'] - $totalBidPrice; echo $rem; ?></p></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.15/js/bootstrap-multiselect.min.js"></script>
  <script>
    // Automatically format numbers inside the modal
function observeModalNumbers(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;

    const observer = new MutationObserver(() => {
        document.querySelectorAll(`#${modalId} .format-number`).forEach(el => {
            let num = el.textContent; // ✅ Use parseFloat instead of parseInt
            // console.log("Extracted Number:", num); // Debugging log
            if (!isNaN(num)) {
                el.textContent = formatNumber(num);
            }
        });
    });

    observer.observe(modal, { childList: true, subtree: true });

    modal.addEventListener('shown.bs.modal', () => {
        document.querySelectorAll(`#${modalId} .format-number`).forEach(el => {
            let num = el.textContent; // ✅ Use parseFloat
            // console.log("Extracted Number (modal shown):", num); // Debugging log
            if (!isNaN(num)) {
                el.textContent = formatNumber(num);
            }
        });
    });
}

// ✅ Fixed formatNumber function
function formatNumber(num) {
    if (typeof num !== "number") num = parseFloat(num); // Convert string to number
    if (isNaN(num)) return "Invalid"; // Handle invalid inputs

    if (num >= 10000000) {
        return (num / 10000000).toFixed(1).replace(/\.0$/, "") + " Cr"; // 1Cr, 2.5Cr, etc.
    } else if (num >= 100000) {
        return (num / 100000).toFixed(1).replace(/\.0$/, "") + " L"; // 1L, 10L, etc.
    } else if (num >= 1000) {
        return (num / 1000).toFixed(1).replace(/\.0$/, "") + " K"; // 1K, 10K, etc.
    } else {
        return num.toString(); // Keep original if less than 1000
    }
}

// ✅ Call the function for your modal
observeModalNumbers('teamWalletModal');

  </script>
  <script>
    // Add click event listener to the "View Wallet" link
    document.querySelectorAll('.view-wallet-link').forEach(link => {
        link.addEventListener('click', function () {
            // Open the modal
            const modal = new bootstrap.Modal(document.getElementById('teamWalletModal'));
            modal.show();
        });
    });
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
    // Retrieve all hidden rating inputs
    const hiddenRatingInputs = document.querySelectorAll('.hidden-rating');

    // Loop through each hidden rating input
    hiddenRatingInputs.forEach((hiddenRatingInput) => {
        const rating = parseFloat(hiddenRatingInput.value);

        // Find the closest rating-stars container
        const ratingStarsContainer = hiddenRatingInput.closest('.rating-stars');

        // Update the corresponding rating value display
        const ratingValueDisplay = ratingStarsContainer.querySelector('.rating-value');
        ratingValueDisplay.innerHTML = `${rating} <small>/ 5</small>`;

        // Get all the stars within this rating block
        const stars = ratingStarsContainer.querySelectorAll('.star');

        // Loop through each star button and update its visibility and styles
        stars.forEach(star => {
            const starValue = parseFloat(star.getAttribute('data-value'));

            if (starValue <= rating) {
                star.style.display = "inline-block"; // Show filled star
                star.classList.add('btn-warning'); // Add filled color
                star.classList.remove('btn-secondary'); // Remove unfilled color
            } else {
                star.style.display = "inline-block"; // Ensure unfilled stars are visible
                star.classList.add('btn-secondary'); // Add unfilled color
                star.classList.remove('btn-warning'); // Remove filled color
            }
        });
    });
});
</script>
<script>

// Function to fetch and display auction data
function fetchAndDisplayAuctionData(playerId) {
    fetch('fetch_auction_data.php?id=' + playerId, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const tableBody = document.getElementById('auctionDataBody');
            tableBody.innerHTML = ''; // Clear existing rows

            let maxBidPrice = 0; // Variable to store the maximum bid price
            let maxBidTeamName = '';
            let maxBidTeamId = ''; // Variable to store the team ID with the max bid price
            let auctionFinalStatus = "OnGoing"; // Default auction status

            // Loop through the auction data
            data.auctionData.forEach(row => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td style="text-align: left; height: 50px; padding: 0px;">
                        <img src="images/cricket.png" style="width: 50px; height: 50px; margin-right: 10px;">${row.team_name}</td>
                    <td style="height: 50px; vertical-align: middle; padding: 0px;">${row.bid_price}</td>
                `;
                tableBody.appendChild(tr);

                // Check if this bid is the highest so far
                if (row.bid_price > maxBidPrice) {
                    maxBidPrice = row.bid_price;
                    maxBidTeamName = row.team_name;
                    maxBidTeamId = row.team_id;
                }

                // Update auction status based on row status
                const auctionStatus = document.getElementById('auctionStatus');
                auctionFinalStatus = row.status; // Keep the final status updated

                if (row.status === "OnGoing") {
                    auctionStatus.classList.add('badge', 'badge-danger', 'blinking-badge');
                    auctionStatus.style.color = 'red';
                    auctionStatus.textContent = 'OnGoing';
                } else if (row.status === "Sold") {
                    auctionStatus.classList.add('badge', 'badge-success');
                    auctionStatus.style.color = 'green';
                    auctionStatus.textContent = 'Sold';
                } else if (row.status === "UnSold") {
                    auctionStatus.classList.add('badge', 'badge-warning');
                    auctionStatus.style.color = 'gold';
                    auctionStatus.textContent = 'UnSold';
                }
            });
            // Reverse the rows after they are added to the table
            const rows = Array.from(tableBody.getElementsByTagName('tr'));  // Get all rows
            rows.reverse(); // Reverse the order of the rows

            // Re-append rows in the reversed order
            rows.forEach(row => {
                tableBody.appendChild(row);
            });

            // Display the maximum bid price and the corresponding team name
            const maxBidPriceElement = document.getElementById('maxBidPrice');
            const finalTeam = document.getElementById('finalTeam');
            if (maxBidPriceElement && finalTeam) {
                maxBidPriceElement.textContent = formatNumber(maxBidPrice);
                finalTeam.textContent = maxBidTeamName;

                // Highlight the team container with the maximum bid
                const maxBidTeamElement = document.querySelector(`[data-team-id="${maxBidTeamId}"]`);
                if (maxBidTeamElement) {
                    // Reset any previous highlights
                    document.querySelectorAll('.promo-banner').forEach(element => {
                        element.classList.remove('blinking-border');
                    });

                    // Apply highlight to the maximum bid team
                    maxBidTeamElement.classList.add('blinking-border');
                }
            }
          // check there is new entry of ongoing

          if (Array.isArray(data.auctionData) && data.auctionData.length > 0) {
              const lastEntry = data.auctionData[data.auctionData.length - 1];
              
              if (lastEntry.status === 'Sold') {
                  // Make an AJAX call to fetch data from the server
                  fetch(`check_new_auction.php?id=${lastEntry.id}`)
                      .then(response => response.json())
                      .then(result => {
                          if (result.success) {
                            location.reload();
                          } else {
                              
                          }
                      })
                      .catch(error => {
                        //   console.error("Error while fetching data:", error);
                      });
              } else {
                //   console.log("Last entry is not 'Sold', no SQL query needed.");
              }
          }

        } else {
        }
    })
    .catch(error => {
        console.error('Error:', error);
        // alert('An error occurred while fetching auction data.');
    });
}
</script>

<script>
window.addEventListener('load', function() {
    
    const player_id_none = <?php echo $player_id_none; ?>;

    // Function to check auction data when there is no playerId
    function checkAuctionData() {
    
}
    if (player_id_none > 0) {
        // If player_id_none is greater than 0, check for playerId and display auction data
        setInterval(function() {
            const finalTeam = document.getElementById('player_id');
            const playerId = finalTeam.value;

            if (playerId) {
                // If playerId exists, call your existing function to fetch and display auction data for the specific player
                fetchAndDisplayAuctionData(playerId);
                // console.log('Function called for playerId:', playerId);
            } else {
                // If playerId does not exist, call the checkAuctionData function to check for new auctions
                checkAuctionData();
            }
        }, 300);  // Run the check every 300ms
    } else {
      setInterval(function() { 
        fetch('auction_data_check.php')  // Adjust this URL to your actual backend
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // console.log('New auction found. Page will reload.');
                location.reload();  // Reload the page if new auction data is found
            } else {
                // console.log('No new auction found. Retrying...');
                // You don't need to call checkAuctionData() recursively, just keep the interval running
            }
        })
        .catch(error => {
            console.error('Error while checking new auction:', error);
        });
      }, 300);
    }
});


</script>
<script>
document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(function(button) {
    button.addEventListener('click', function() {
        let icon = this.querySelector('.toggle-icon');
        setTimeout(() => {
            if (this.getAttribute('aria-expanded') === 'true') {
                icon.classList.remove('fa-arrow-right');
                icon.classList.add('fa-arrow-down');
            } else {
                icon.classList.remove('fa-arrow-down');
                icon.classList.add('fa-arrow-right');
            }
        }, 300);
    });
});
</script>
<?php echo $ad1; ?>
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
