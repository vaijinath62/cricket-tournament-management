<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
// Include the database configuration file
include('db_config.php');



// Fetch players data for the current page
$sql1 = "SELECT * FROM players WHERE role = 'Batsman' ORDER BY CASE WHEN team_id = 0 THEN 0 ELSE 1 END ASC, CAST(base_price AS DECIMAL) ASC, id ASC";
$stmt1 = $pdo->prepare($sql1); $stmt1->execute();
$batsmans = $stmt1->fetchAll(PDO::FETCH_ASSOC);

$sql2 = "SELECT * FROM players WHERE role = 'Bowler' ORDER BY CASE WHEN team_id = 0 THEN 0 ELSE 1 END ASC, CAST(base_price AS DECIMAL) ASC, id ASC";
$stmt2 = $pdo->prepare($sql2); $stmt2->execute();
$bowlers = $stmt2->fetchAll(PDO::FETCH_ASSOC);

$sql3 = "SELECT * FROM players WHERE role = 'All-Rounder' ORDER BY CASE WHEN team_id = 0 THEN 0 ELSE 1 END ASC, CAST(base_price AS DECIMAL) ASC, id ASC";
$stmt3 = $pdo->prepare($sql3); $stmt3->execute();
$all_rounders = $stmt3->fetchAll(PDO::FETCH_ASSOC);

$sql4 = "SELECT * FROM players WHERE role = 'Wicket-Keeper' ORDER BY CASE WHEN team_id = 0 THEN 0 ELSE 1 END ASC, CAST(base_price AS DECIMAL) ASC, id ASC";
$stmt4 = $pdo->prepare($sql4); $stmt4->execute();
$wicket_keepers = $stmt4->fetchAll(PDO::FETCH_ASSOC);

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
      /* border-radius: 50%; */
      object-fit: cover;
    }

    .coffee-card .card-body {
      padding: 5px;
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

    .image-container {
    position: relative;
    display: inline-block;
}

.team-image {
    width: 100%;
    height: auto;
}

.sold-stamp {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: rgba(0, 128, 0, 0.5); /* Semi-transparent green background */
    color: white;
    font-size: 16px;
    font-weight: bold;
    padding: 5px 10px;
    border-radius: 5px;
    z-index: 10;
    text-transform: uppercase;
    display: flex;
    justify-content: center;
    align-items: center;
    pointer-events: none;  /* Ensures the stamp does not interfere with other elements */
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
    <h2 style="color: darkcyan;"><b>Player List</b><small>( <?php echo $t = count($batsmans) + count($bowlers) + count($all_rounders) +count($wicket_keepers); ?> )</small></h2>
    <!-- Categories -->
     <hr>
    <!-- Tabs for Categories -->
    <ul class="nav nav-pills mb-3 justify-content-center" style="gap: 5px;" id="categoryTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" style="padding: 5px; border: solid 1px;"  id="batsman-tab" data-bs-toggle="pill" data-bs-target="#batsman" type="button" role="tab" aria-controls="batsman" aria-selected="true">
            <b>Batsman</b> <br><small>( <?php echo count($batsmans); ?> )</small>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" style="padding: 5px; border: solid 1px;" id="bowler-tab" data-bs-toggle="pill" data-bs-target="#bowler" type="button" role="tab" aria-controls="bowler" aria-selected="false">
            <b>Bowler</b> <br><small>( <?php echo count($bowlers); ?> )</small>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" style="padding: 5px; border: solid 1px;" id="allrounder-tab" data-bs-toggle="pill" data-bs-target="#allrounder" type="button" role="tab" aria-controls="allrounder" aria-selected="false">
            <b>All-Rounder</b> <br><small>( <?php echo count($all_rounders); ?> )</small>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" style="padding: 5px; border: solid 1px;" id="wicketkeeper-tab" data-bs-toggle="pill" data-bs-target="#wicketkeeper" type="button" role="tab" aria-controls="wicketkeeper" aria-selected="false">
            <b>W-Keeper</b> <br><small>( <?php echo count($wicket_keepers); ?> )</small>
            </button>
        </li>
    </ul>
    
    <!-- Tab Content -->
    <div class="tab-content" style="margin-bottom: 60px;" id="categoryTabsContent">
        <!-- Batsman Tab -->
        <div class="tab-pane fade show active" id="batsman" role="tabpanel" aria-labelledby="batsman-tab">
            <table id="example" class="table">
                <thead>
                    <tr>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($batsmans as $batsman):
                        $player_id = $batsman['id'];
                        $stmt = $pdo->prepare(" SELECT auction.team_id, auction.status, teams.team_name AS team_name, auction.bid_price, auction.created_at FROM auction 
                                                JOIN teams ON auction.team_id = teams.id WHERE auction.player_id = :player_id ORDER BY auction.created_at DESC");
                        $stmt->execute(['player_id' => $player_id]);
                        // Fetch all results
                        $auctionData = $stmt->fetchAll(PDO::FETCH_ASSOC); 
                        
                    ?>
                    <tr>
                        <td>
                            <div class="coffee-grid" style="margin-bottom: 5px;">
                                <div class="coffee-card row">
                                    <div class="col-4 image-container">
                                        <span class="badge" style="position: absolute; padding: 5px 5px; font-size: 16px; color: white; background: green; left: 0;">
                                            <?php echo htmlspecialchars($batsman['jersey_no']); ?></span>
                                        <img data-src="<?php echo htmlspecialchars($base_url.$batsman['photo']); ?>" 
                                            class="img img-rounded img-fluid lazy-image" width="100%" alt="Batsman Image"/>
                                            <?php if (!empty($auctionData)) { ?>                                                
                                                <div class="sold-stamp">
                                                    <?php echo htmlspecialchars($auctionData[0]['status']); ?>
                                                </div>
                                            <?php } ?>
                                    </div>
                                    <div class="card-body col-8">
                                            <h5 style="padding-bottom: 0px; text-align: left;">
                                                <strong><?php echo htmlspecialchars($batsman['full_name']); ?></strong><br>
                                                <small>( <?php echo htmlspecialchars($batsman['sub_role']); ?> )</small>
                                            </h5>
                                        <p class="mb-1" style="text-align: left;">
                                            <?php echo htmlspecialchars($batsman['village']); ?>, 
                                            <?php echo htmlspecialchars($batsman['taluka']); ?>, 
                                            <?php echo htmlspecialchars($batsman['district']); ?>
                                        </p>
                                        <p class="mb-1" style="text-align: left;">
                                            Birth Date : <?php $formattedDate = (new DateTime($batsman['birth_date']))->format('d M Y'); echo $formattedDate;?>
                                        </p>
                                        <p style="text-align: left;">
                                            <!-- Aadhar : <?php //$output = implode(' ', str_split($batsman['aadhar_no'], 4)); echo $output; ?> -->
                                            Mobile : <?php echo htmlspecialchars($batsman['mobile']); ?>
                                        </p>                                        
                                        <button class="btn btn-warning btn-sm" style="float: inline-start;" onclick="battoggleDiv(<?php echo htmlspecialchars($batsman['id']); ?>)">
                                            <i class="fa fa-star" aria-hidden="true"></i> 
                                            Rating & Skill <i id="batarrowIcon<?php echo htmlspecialchars($batsman['id']); ?>" class="fa fa-chevron-right"></i>
                                        </button>
                                        <a href="admin_auction_page.php?id=<?php echo $batsman['id']; ?>" class="btn btn-warning btn-sm" style="float: inline-end;">
                                            <i class="fa fa-gavel" aria-hidden="true"></i> </a>
                                    </div><hr style="margin-top: 10px; margin-bottom: 5px;">
                                    <div class="col-12 d-flex mt-1">                                        
                                        <div class="col-4"><p class="mb-0">Base Price</p><p><b><?php echo htmlspecialchars($batsman['base_price']); ?></b></p></div>
                                        <div class="col-4"><p class="mb-0">Final Price</p><p><b><?php if (!empty($auctionData)) { echo htmlspecialchars($auctionData[0]['bid_price']); } else{ echo "--"; }?></b></p></div>
                                        <div class="col-4"><p class="mb-0">Team</p><p><b><?php if (!empty($auctionData)) { echo htmlspecialchars($auctionData[0]['team_name']); } else{ echo "--"; } ?></b></p></div>
                                    </div>
                                    <div id="batcollapsibleDiv<?php echo htmlspecialchars($batsman['id']); ?>" class="col-12 collapsible" style="display: none;">
                                        <?php
                                            $player_id = $batsman['id'];
                                            $sql5 = "SELECT * FROM player_skills WHERE player_id = $player_id";
                                            $stmt5 = $pdo->prepare($sql5);
                                            $stmt5->execute();
                                            $bat_skill = $stmt5->fetchAll(PDO::FETCH_ASSOC);
                                            if ($bat_skill === null || empty($bat_skill)) {
                                                echo "<p>No skills found for this player.</p>";
                                            } else {
                                            foreach ($bat_skill as $skill):
                                        ?>
                                        <div class="rating-stars mb-2" style="border: solid 1px darkcyan; padding: 5px 10px; text-align: left;">
                                            
                                            <div class="rating-block" style="display: flex; gap: 5px;">
                                            <h6 class="mt-2"><b><?php echo htmlspecialchars($skill['skill_name']); ?></b> ( <span class="rating-value">  <small>/</small>5</span> )</h6>
                                            <input class="hidden-rating" type="hidden" value="<?php echo htmlspecialchars($skill['skill_rating']); ?>">
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="1" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="2" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="3" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="4" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="5" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                            </div>
                                            <?php if (!empty($skill['additional_skills'])) { ?>
                                            <hr style="margin: 10px;">
                                            <div>
                                                <p><?php echo htmlspecialchars($skill['additional_skills']); ?></p>
                                            </div>
                                            <?php } else {} ?>
                                        </div>
                                        <?php endforeach; } ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>                            
                </tbody>
            </table>
        </div>

        <!-- Bowler Tab -->
        <div class="tab-pane fade" id="bowler" role="tabpanel" aria-labelledby="bowler-tab">
            <table id="example2" class="table">
                <thead>
                    <tr>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bowlers as $bowler): 
                        $player_id = $bowler['id'];
                        $stmt = $pdo->prepare(" SELECT auction.team_id, auction.status, teams.team_name AS team_name, auction.bid_price, auction.created_at FROM auction 
                                                JOIN teams ON auction.team_id = teams.id WHERE auction.player_id = :player_id ORDER BY auction.created_at DESC");
                        $stmt->execute(['player_id' => $player_id]);
                        // Fetch all results
                        $auctionData2 = $stmt->fetchAll(PDO::FETCH_ASSOC); 
                        ?>
                    <tr>
                        <td>
                            <div class="coffee-grid" style="margin-bottom: 5px;">
                                <div class="coffee-card row">
                                    <div class="col-4 image-container">
                                    <span class="badge" style="position: absolute; padding: 5px 5px; font-size: 16px; color: white; background: green; left: 0;">
                                        <?php echo htmlspecialchars($bowler['jersey_no']); ?></span>
                                    <img 
                                        data-src="<?php echo htmlspecialchars($base_url.$bowler['photo']); ?>" 
                                        class="img img-rounded img-fluid lazy-image" 
                                        width="100%" 
                                        alt="Batsman Image"
                                    /><?php if (!empty($auctionData2)) { ?>                                                
                                                <div class="sold-stamp">
                                                    <?php echo htmlspecialchars($auctionData2[0]['status']); ?>
                                                </div>
                                            <?php } ?>
                                </div>
                                    <div class="card-body col-8">
                                        <h5 style="padding-bottom: 0px; text-align: left;">
                                            <strong><?php echo htmlspecialchars($bowler['full_name']); ?></strong><br>
                                            <small>( <?php echo htmlspecialchars($bowler['sub_role']); ?> )</small>
                                        </h5>
                                    <p class="mb-1" style="text-align: left;">
                                            <?php echo htmlspecialchars($bowler['village']); ?>, 
                                            <?php echo htmlspecialchars($bowler['taluka']); ?>, 
                                            <?php echo htmlspecialchars($bowler['district']); ?>
                                        </p>
                                        <p class="mb-1" style="text-align: left;">
                                            Birth Date : <?php $formattedDate = (new DateTime($bowler['birth_date']))->format('d M Y'); echo $formattedDate;?>
                                        </p>
                                        <p style="text-align: left;">
                                            Aadhar : <?php $output = implode(' ', str_split($bowler['aadhar_no'], 4)); echo $output; ?>
                                        </p>
                                        <button class="btn btn-warning btn-sm" style="float: inline-start;" onclick="battoggleDiv(<?php echo htmlspecialchars($bowler['id']); ?>)">
                                            <i class="fa fa-star" aria-hidden="true"></i> 
                                            Rating & Skill <i id="batarrowIcon<?php echo htmlspecialchars($bowler['id']); ?>" class="fa fa-chevron-right"></i>
                                        </button>
                                        <a href="admin_auction_page.php?id=<?php echo $bowler['id']; ?>" class="btn btn-warning btn-sm" style="float: inline-end;">
                                            <i class="fa fa-gavel" aria-hidden="true"></i> </a>
                                    </div><hr style="margin-top: 10px; margin-bottom: 5px;">
                                    <div class="col-12 d-flex mt-1">                                        
                                        <div class="col-4"><p class="mb-0">Base Price</p><p><b><?php echo htmlspecialchars($bowler['base_price']); ?></b></p></div>
                                        <div class="col-4"><p class="mb-0">Final Price</p><p><b><?php if (!empty($auctionData2)) { echo htmlspecialchars($auctionData2[0]['bid_price']); } else{ echo "--"; }?></b></p></div>
                                        <div class="col-4"><p class="mb-0">Team</p><p><b><?php if (!empty($auctionData2)) { echo htmlspecialchars($auctionData2[0]['team_name']); } else{ echo "--"; } ?></b></p></div>
                                    </div>
                                    <div id="batcollapsibleDiv<?php echo htmlspecialchars($bowler['id']); ?>" class="col-12 collapsible" style="display: none;">
                                        <?php
                                            $player_id = $bowler['id'];
                                            $sql5 = "SELECT * FROM player_skills WHERE player_id = $player_id";
                                            $stmt5 = $pdo->prepare($sql5);
                                            $stmt5->execute();
                                            $bat_skill = $stmt5->fetchAll(PDO::FETCH_ASSOC);
                                            if ($bat_skill === null || empty($bat_skill)) {
                                                echo "<p>No skills found for this player.</p>";
                                            } else {
                                            foreach ($bat_skill as $skill):
                                        ?>
                                        <div class="rating-stars mb-2" style="border: solid 1px darkcyan; padding: 5px 10px; text-align: left;">
                                            
                                            <div class="rating-block" style="display: flex; gap: 5px;">
                                            <h6 class="mt-2"><b><?php echo htmlspecialchars($skill['skill_name']); ?></b> ( <span class="rating-value">  <small>/</small>5</span> )</h6>
                                            <input class="hidden-rating" type="hidden" value="<?php echo htmlspecialchars($skill['skill_rating']); ?>">
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="1" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="2" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="3" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="4" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="5" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                            </div>
                                            <?php if (!empty($skill['additional_skills'])) { ?>
                                            <hr style="margin: 10px;">
                                            <div>
                                                <p><?php echo htmlspecialchars($skill['additional_skills']); ?></p>
                                            </div>
                                            <?php } else {} ?>
                                        </div>
                                        <?php endforeach; } ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>                            
                </tbody>
            </table>
        </div>

        <!-- All-Rounder Tab -->
        <div class="tab-pane fade" id="allrounder" role="tabpanel" aria-labelledby="allrounder-tab">
        <table id="example3" class="table">
                <thead>
                    <tr>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_rounders as $all_rounder): 
                        $player_id = $all_rounder['id'];
                        $stmtar = $pdo->prepare(" SELECT auction.team_id, auction.status, teams.team_name AS team_name, auction.bid_price, auction.created_at FROM auction 
                                                JOIN teams ON auction.team_id = teams.id WHERE auction.player_id = :player_id ORDER BY auction.created_at DESC");
                        $stmtar->execute(['player_id' => $player_id]);
                        // Fetch all results
                        $auctionDataar = $stmtar->fetchAll(PDO::FETCH_ASSOC);
                        ?>
                    <tr>
                        <td>
                            <div class="coffee-grid" style="margin-bottom: 5px;">
                                <div class="coffee-card row">
                                    <div class="col-4 image-container">
                                    <span class="badge" style="position: absolute; padding: 5px 5px; font-size: 16px; color: white; background: green; left: 0;">
                                        <?php echo htmlspecialchars($all_rounder['jersey_no']); ?></span>
                                    <img 
                                        data-src="<?php echo htmlspecialchars($base_url.$all_rounder['photo']); ?>" 
                                        class="img img-rounded img-fluid lazy-image" 
                                        width="100%" 
                                        alt="Batsman Image"
                                    /><?php if (!empty($auctionDataar)) { ?>                                                
                                                <div class="sold-stamp">
                                                    <?php echo htmlspecialchars($auctionDataar[0]['status']); ?>
                                                </div>
                                            <?php } ?>
                                </div>
                                    <div class="card-body col-8">
                                        <h5 style="padding-bottom: 0px; text-align: left;">
                                            <strong><?php echo htmlspecialchars($all_rounder['full_name']); ?></strong><br>
                                            <small>( <?php echo htmlspecialchars($all_rounder['sub_role']); ?> )</small>
                                        </h5>
                                        <p class="mb-1" style="text-align: left;">
                                            <?php echo htmlspecialchars($all_rounder['village']); ?>, 
                                            <?php echo htmlspecialchars($all_rounder['taluka']); ?>, 
                                            <?php echo htmlspecialchars($all_rounder['district']); ?>
                                        </p>
                                        <p class="mb-1" style="text-align: left;">
                                            Birth Date : <?php $formattedDate = (new DateTime($all_rounder['birth_date']))->format('d M Y'); echo $formattedDate;?>
                                        </p>
                                        <p style="text-align: left;">
                                            Aadhar : <?php $output = implode(' ', str_split($all_rounder['aadhar_no'], 4)); echo $output; ?>
                                        </p>
                                        <button class="btn btn-warning btn-sm" style="float: inline-start;" onclick="battoggleDiv(<?php echo htmlspecialchars($all_rounder['id']); ?>)">
                                            <i class="fa fa-star" aria-hidden="true"></i> 
                                            Rating & Skill <i id="batarrowIcon<?php echo htmlspecialchars($all_rounder['id']); ?>" class="fa fa-chevron-right"></i>
                                        </button>
                                        <a href="admin_auction_page.php?id=<?php echo $all_rounder['id']; ?>" class="btn btn-warning btn-sm" style="float: inline-end;">
                                            <i class="fa fa-gavel" aria-hidden="true"></i> </a>
                                    </div><hr style="margin-top: 10px; margin-bottom: 5px;">
                                    <div class="col-12 d-flex mt-1">                                        
                                        <div class="col-4"><p class="mb-0">Base Price</p><p><b><?php echo htmlspecialchars($all_rounder['base_price']); ?></b></p></div>
                                        <div class="col-4"><p class="mb-0">Final Price</p><p><b><?php if (!empty($auctionDataar)) { echo htmlspecialchars($auctionDataar[0]['bid_price']); } else{ echo "--"; }?></b></p></div>
                                        <div class="col-4"><p class="mb-0">Team</p><p><b><?php if (!empty($auctionDataar)) { echo htmlspecialchars($auctionDataar[0]['team_name']); } else{ echo "--"; } ?></b></p></div>
                                    </div>
                                    <div id="batcollapsibleDiv<?php echo htmlspecialchars($all_rounder['id']); ?>" class="col-12 collapsible" style="display: none;">
                                        <?php
                                            $player_id = $all_rounder['id'];
                                            $sql5 = "SELECT * FROM player_skills WHERE player_id = $player_id";
                                            $stmt5 = $pdo->prepare($sql5);
                                            $stmt5->execute();
                                            $bat_skill = $stmt5->fetchAll(PDO::FETCH_ASSOC);
                                            if ($bat_skill === null || empty($bat_skill)) {
                                                echo "<p>No skills found for this player.</p>";
                                            } else {
                                            foreach ($bat_skill as $skill):
                                        ?>
                                        <div class="rating-stars mb-2" style="border: solid 1px darkcyan; padding: 5px 10px; text-align: left;">
                                            
                                            <div class="rating-block" style="display: flex; gap: 5px;">
                                            <h6 class="mt-2"><b><?php echo htmlspecialchars($skill['skill_name']); ?></b> ( <span class="rating-value">  <small>/</small>5</span> )</h6>
                                            <input class="hidden-rating" type="hidden" value="<?php echo htmlspecialchars($skill['skill_rating']); ?>">
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="1" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="2" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="3" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="4" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="5" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                            </div>
                                            <?php if (!empty($skill['additional_skills'])) { ?>
                                            <hr style="margin: 10px;">
                                            <div>
                                                <p><?php echo htmlspecialchars($skill['additional_skills']); ?></p>
                                            </div>
                                            <?php } else {} ?>
                                        </div>
                                        <?php endforeach; } ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>                            
                </tbody>
            </table>
        </div>

        <!-- W-Keeper Tab -->
        <div class="tab-pane fade" id="wicketkeeper" role="tabpanel" aria-labelledby="wicketkeeper-tab">
        <table id="example4" class="table">
                <thead>
                    <tr>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($wicket_keepers as $wicket_keeper): 
                        $player_id = $wicket_keeper['id'];
                        $stmtwk = $pdo->prepare(" SELECT auction.team_id, auction.status, teams.team_name AS team_name, auction.bid_price, auction.created_at FROM auction 
                                                JOIN teams ON auction.team_id = teams.id WHERE auction.player_id = :player_id ORDER BY auction.created_at DESC");
                        $stmtwk->execute(['player_id' => $player_id]);
                        // Fetch all results
                        $auctionDatawk = $stmtwk->fetchAll(PDO::FETCH_ASSOC);
                        ?>
                    <tr>
                        <td>
                            <div class="coffee-grid" style="margin-bottom: 5px;">
                                <div class="coffee-card row">
                                    <div class="col-4 image-container">
                                        <span class="badge" style="position: absolute; padding: 5px 5px; font-size: 16px; color: white; background: green; left: 0;">
                                            <?php echo htmlspecialchars($wicket_keeper['jersey_no']); ?></span>
                                        <img 
                                            data-src="<?php echo htmlspecialchars($base_url.$wicket_keeper['photo']); ?>" 
                                            class="img img-rounded img-fluid lazy-image" width="100%" alt="Batsman Image"/>
                                            <?php if (!empty($auctionDatawk)) { ?>                                                
                                                <div class="sold-stamp">
                                                    <?php echo htmlspecialchars($auctionDatawk[0]['status']); ?>
                                                </div>
                                            <?php } ?>
                                    </div>
                                    <div class="card-body col-8">
                                        <h5 style="padding-bottom: 0px; text-align: left;">
                                            <strong><?php echo htmlspecialchars($wicket_keeper['full_name']); ?></strong><br>
                                            <small>( <?php echo htmlspecialchars($wicket_keeper['sub_role']); ?> )</small>
                                        </h5>
                                        <p class="mb-1" style="text-align: left;">
                                            <?php echo htmlspecialchars($wicket_keeper['village']); ?>, 
                                            <?php echo htmlspecialchars($wicket_keeper['taluka']); ?>, 
                                            <?php echo htmlspecialchars($wicket_keeper['district']); ?>
                                        </p>
                                        <p class="mb-1" style="text-align: left;">
                                            Birth Date : <?php $formattedDate = (new DateTime($wicket_keeper['birth_date']))->format('d M Y'); echo $formattedDate;?>
                                        </p>
                                        <p style="text-align: left;">
                                            Aadhar : <?php $output = implode(' ', str_split($wicket_keeper['aadhar_no'], 4)); echo $output; ?>
                                        </p>
                                        <button class="btn btn-warning btn-sm" style="float: inline-start;" onclick="battoggleDiv(<?php echo htmlspecialchars($wicket_keeper['id']); ?>)">
                                            <i class="fa fa-star" aria-hidden="true"></i> 
                                            Rating & Skill <i id="batarrowIcon<?php echo htmlspecialchars($wicket_keeper['id']); ?>" class="fa fa-chevron-right"></i>
                                        </button>
                                        <a href="admin_auction_page.php?id=<?php echo $wicket_keeper['id']; ?>" class="btn btn-warning btn-sm" style="float: inline-end;">
                                            <i class="fa fa-gavel" aria-hidden="true"></i> </a>
                                    </div><hr style="margin-top: 10px; margin-bottom: 5px;">
                                    <div class="col-12 d-flex mt-1">                                        
                                        <div class="col-4"><p class="mb-0">Base Price</p><p><b><?php echo htmlspecialchars($wicket_keeper['base_price']); ?></b></p></div>
                                        <div class="col-4"><p class="mb-0">Final Price</p><p><b><?php if (!empty($auctionDatawk)) { echo htmlspecialchars($auctionDatawk[0]['bid_price']); } else{ echo "--"; }?></b></p></div>
                                        <div class="col-4"><p class="mb-0">Team</p><p><b><?php if (!empty($auctionDatawk)) { echo htmlspecialchars($auctionDatawk[0]['team_name']); } else{ echo "--"; } ?></b></p></div>
                                    </div>
                                    <div id="batcollapsibleDiv<?php echo htmlspecialchars($wicket_keeper['id']); ?>" class="col-12 collapsible" style="display: none;">
                                        <?php
                                            $player_id = $wicket_keeper['id'];
                                            $sql5 = "SELECT * FROM player_skills WHERE player_id = $player_id";
                                            $stmt5 = $pdo->prepare($sql5);
                                            $stmt5->execute();
                                            $bat_skill = $stmt5->fetchAll(PDO::FETCH_ASSOC);
                                            if ($bat_skill === null || empty($bat_skill)) {
                                                echo "<p>No skills found for this player.</p>";
                                            } else {
                                            foreach ($bat_skill as $skill):
                                        ?>
                                        <div class="rating-stars mb-2" style="border: solid 1px darkcyan; padding: 5px 10px; text-align: left;">
                                            
                                            <div class="rating-block" style="display: flex; gap: 5px;">
                                            <h6 class="mt-2"><b><?php echo htmlspecialchars($skill['skill_name']); ?></b> ( <span class="rating-value">  <small>/</small>5</span> )</h6>
                                            <input class="hidden-rating" type="hidden" value="<?php echo htmlspecialchars($skill['skill_rating']); ?>">
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="1" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="2" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="3" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="4" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="btn btn-warning btn-sm star" data-value="5" style="padding: 4px;">
                                                    <span style="font-size: 12px;" class="fa fa-star" aria-hidden="true"></span>
                                                </button>
                                            </div>
                                            <?php if (!empty($skill['additional_skills'])) { ?>
                                            <hr style="margin: 10px;">
                                            <div>
                                                <p><?php echo htmlspecialchars($skill['additional_skills']); ?></p>
                                            </div>
                                            <?php } else {} ?>
                                        </div>
                                        <?php endforeach; } ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>                            
                </tbody>
            </table>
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
    $(document).ready(function() {
        // Initialize the DataTable
        $('#example').DataTable({
            "lengthChange": false,
            "ordering": false,      // This disables the automatic sorting by DataTables
            "pageLength": 10
        });

        // Initialize the DataTable
        $('#example2').DataTable({
            "lengthChange": false,
            "ordering": false,      // This disables the automatic sorting by DataTables
            "pageLength": 10
        });

        // Initialize the DataTable
        $('#example3').DataTable({
            "lengthChange": false,
            "ordering": false,      // This disables the automatic sorting by DataTables
            "pageLength": 10
        });
        
        // Initialize the DataTable
        $('#example4').DataTable({
            "lengthChange": false,
            "ordering": false,      // This disables the automatic sorting by DataTables
            "pageLength": 10
        });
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
function battoggleDiv(batsmanId) {
    // Get all collapsible divs and arrow icons
    const allDivs = document.querySelectorAll('.collapsible');
    const allArrowIcons = document.querySelectorAll('.arrow-icon');

    // Loop through all divs and close them
    allDivs.forEach((div, index) => {
        if (div.id !== `batcollapsibleDiv${batsmanId}`) {
            div.classList.remove('collapsible-show');
            div.style.display = 'none'; // Hide other divs
            const arrowIcon = allArrowIcons[index];
            if (arrowIcon) {
                arrowIcon.classList.remove('fa-chevron-down');
                arrowIcon.classList.add('fa-chevron-right'); // Reset arrow icon for other divs
            }
        }
    });

    // Get the selected div and toggle it
    const div = document.getElementById(`batcollapsibleDiv${batsmanId}`);
    const arrowIcon = document.getElementById(`batarrowIcon${batsmanId}`);

    // Show or hide the selected div with smooth transition
    if (div.style.display === 'none' || div.style.display === '') {
        div.style.display = 'block'; // Show the div
        div.classList.add('collapsible-show'); // Add the 'collapsible-show' class to trigger transition

        arrowIcon.classList.remove('fa-chevron-right');
        arrowIcon.classList.add('fa-chevron-down'); // Change icon to down
    } else {
        div.classList.remove('collapsible-show'); // Remove the 'collapsible-show' class to trigger collapse
        setTimeout(() => {
            div.style.display = 'none'; // Hide the div after the transition
        }, 300); // Match the transition duration

        arrowIcon.classList.remove('fa-chevron-down');
        arrowIcon.classList.add('fa-chevron-right'); // Change icon back to right
    }
}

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
