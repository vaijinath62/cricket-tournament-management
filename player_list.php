<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
// Check if the registration was successful
if (isset($_GET['success']) && $_GET['success'] == 'true') {
    $successMessage = "Player registered successfully!";
}
// Include the database configuration file
include('db_config.php');



// Fetch players data for the current page
$sql1 = "SELECT * FROM players where role = 'Batsman' ORDER BY id ASC";
$stmt1 = $pdo->prepare($sql1); $stmt1->execute();
$batsmans = $stmt1->fetchAll(PDO::FETCH_ASSOC);

$sql2 = "SELECT * FROM players where role = 'Bowler' ORDER BY id ASC";
$stmt2 = $pdo->prepare($sql2); $stmt2->execute();
$bowlers = $stmt2->fetchAll(PDO::FETCH_ASSOC);

$sql3 = "SELECT * FROM players where role = 'All-Rounder' ORDER BY id ASC";
$stmt3 = $pdo->prepare($sql3); $stmt3->execute();
$all_rounders = $stmt3->fetchAll(PDO::FETCH_ASSOC);

$sql4 = "SELECT * FROM players where role = 'Wicket-Keeper' ORDER BY id ASC";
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
        <?php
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
    </div>
    <div style="padding: 15px;">
    <!-- Promo Banner -->
    <div class="promo-banner" style="background-image: url('images/poster.png'); background-size: cover; background-position: center center;">
      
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
                    $sql_sold = "SELECT players.*, auction.status , auction.bid_price, auction.team_id,
                    CASE 
                        WHEN auction.team_id = 0 THEN 'UnSold' 
                        ELSE teams.team_name 
                    END AS team_name, teams.image2                   
                    FROM players 
                    INNER JOIN auction ON players.id = auction.player_id
                    INNER JOIN teams ON auction.team_id = teams.id
                    WHERE auction.status = 'sold' 
                    AND players.id = :player_id
                    ORDER BY players.id ASC";

                    $stmt_sold = $pdo->prepare($sql_sold);
                    $stmt_sold->bindParam(':player_id', $player_id, PDO::PARAM_INT);
                    $stmt_sold->execute();
                    $batsman_sold = $stmt_sold->fetch(PDO::FETCH_ASSOC);

                    if(!empty($batsman_sold)) {
                        $f_p = $batsman_sold['bid_price'];
                        if($batsman_sold['team_id'] == '0') { $t_n = 'UnSold'; } else {
                        $t_n = $batsman_sold['team_name']; }
                    } else {
                        $f_p = 0;
                        $t_n = '';
                    }
                    ?>
                    <tr>
                        <td>
                            <div class="coffee-grid" style="margin-bottom: 5px;">
                                <div class="coffee-card row">
                                    <div class="col-4">
                                    <span class="badge" style="position: absolute; padding: 5px 5px; font-size: 16px; color: white; background: green; left: 0;">
                                        <?php echo htmlspecialchars($batsman['jersey_no']); ?></span>
                                    <img 
                                        data-src="<?php echo htmlspecialchars($base_url.$batsman['photo']); ?>" 
                                        class="img img-rounded img-fluid lazy-image" 
                                        width="100%" 
                                        alt="Batsman Image"
                                    /></div>
                                    <div class="card-body col-8">
                                        <h5 style="padding-bottom: 0px; text-align: left;">
                                            <strong><?php echo htmlspecialchars($batsman['full_name']); ?></strong><br>
                                            <small>( <?php echo htmlspecialchars($batsman['sub_role']); ?> )</small>
                                        </h5>
                                    <p style="text-align: left; margin-bottom: 0px;">
                                        <?php echo htmlspecialchars($batsman['village']); ?>, 
                                        <?php echo htmlspecialchars($batsman['taluka']); ?>, 
                                        <?php echo htmlspecialchars($batsman['district']); ?>
                                    </p>
                                    <div class="price-rating">
                                        <div><?php if($batsman_sold) { ?><img src="<?php echo $base_url2.'teams/'.$batsman_sold['image2']; ?>" style="width: 60px; height: 60px;"> <?php echo $t_n; } else { echo "UnSold"; }?></div>
                                    </div>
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
                        $sql_sold = "SELECT players.*, auction.status , auction.bid_price, auction.team_id,
                        CASE 
                            WHEN auction.team_id = 0 THEN 'UnSold' 
                            ELSE teams.team_name 
                        END AS team_name, teams.image2                   
                        FROM players 
                        INNER JOIN auction ON players.id = auction.player_id
                        INNER JOIN teams ON auction.team_id = teams.id
                        WHERE auction.status = 'sold' 
                        AND players.id = :player_id
                        ORDER BY players.id ASC";
    
                        $stmt_sold = $pdo->prepare($sql_sold);
                        $stmt_sold->bindParam(':player_id', $player_id, PDO::PARAM_INT);
                        $stmt_sold->execute();
                        $batsman_sold = $stmt_sold->fetch(PDO::FETCH_ASSOC);
    
                        if(!empty($batsman_sold)) {
                            $f_p = $batsman_sold['bid_price'];
                            if($batsman_sold['team_id'] == '0') { $t_n = 'UnSold'; } else {
                            $t_n = $batsman_sold['team_name']; }
                        } else {
                            $f_p = 0;
                            $t_n = '';
                        }
                        ?>
                    <tr>
                        <td>
                            <div class="coffee-grid" style="margin-bottom: 5px;">
                                <div class="coffee-card row">
                                    <div class="col-4">
                                    <span class="badge" style="position: absolute; padding: 5px 5px; font-size: 16px; color: white; background: green; left: 0;">
                                        <?php echo htmlspecialchars($bowler['jersey_no']); ?></span>
                                    <img 
                                        data-src="<?php echo htmlspecialchars($base_url.$bowler['photo']); ?>" 
                                        class="img img-rounded img-fluid lazy-image" 
                                        width="100%" 
                                        alt="Batsman Image"
                                    /></div>
                                    <div class="card-body col-8">
                                        <h5 style="padding-bottom: 0px; text-align: left;">
                                            <strong><?php echo htmlspecialchars($bowler['full_name']); ?></strong><br>
                                            <small>( <?php echo htmlspecialchars($bowler['sub_role']); ?> )</small>
                                        </h5>
                                    <p style="text-align: left;">
                                        <?php echo htmlspecialchars($bowler['village']); ?>, 
                                        <?php echo htmlspecialchars($bowler['taluka']); ?>, 
                                        <?php echo htmlspecialchars($bowler['district']); ?>
                                    </p>
                                    <div class="price-rating">
                                        <div><?php if($batsman_sold) { ?><img src="<?php echo $base_url2.'teams/'.$batsman_sold['image2']; ?>" style="width: 60px; height: 60px;"> <?php echo $t_n; } else { echo "UnSold"; }?></div>
                                    </div>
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
                        $sql_sold = "SELECT players.*, auction.status , auction.bid_price, auction.team_id,
                        CASE 
                            WHEN auction.team_id = 0 THEN 'UnSold' 
                            ELSE teams.team_name 
                        END AS team_name, teams.image2                   
                        FROM players 
                        INNER JOIN auction ON players.id = auction.player_id
                        INNER JOIN teams ON auction.team_id = teams.id
                        WHERE auction.status = 'sold' 
                        AND players.id = :player_id
                        ORDER BY players.id ASC";
    
                        $stmt_sold = $pdo->prepare($sql_sold);
                        $stmt_sold->bindParam(':player_id', $player_id, PDO::PARAM_INT);
                        $stmt_sold->execute();
                        $batsman_sold = $stmt_sold->fetch(PDO::FETCH_ASSOC);
    
                        if(!empty($batsman_sold)) {
                            $f_p = $batsman_sold['bid_price'];
                            if($batsman_sold['team_id'] == '0') { $t_n = 'UnSold'; } else {
                            $t_n = $batsman_sold['team_name']; }
                        } else {
                            $f_p = 0;
                            $t_n = '';
                        }
                        ?>
                    <tr>
                        <td>
                            <div class="coffee-grid" style="margin-bottom: 5px;">
                                <div class="coffee-card row">
                                    <div class="col-4">
                                    <span class="badge" style="position: absolute; padding: 5px 5px; font-size: 16px; color: white; background: green; left: 0;">
                                        <?php echo htmlspecialchars($all_rounder['jersey_no']); ?></span>
                                    <img 
                                        data-src="<?php echo htmlspecialchars($base_url.$all_rounder['photo']); ?>" 
                                        class="img img-rounded img-fluid lazy-image" 
                                        width="100%" 
                                        alt="Batsman Image"
                                    /></div>
                                    <div class="card-body col-8">
                                        <h5 style="padding-bottom: 0px; text-align: left;">
                                            <strong><?php echo htmlspecialchars($all_rounder['full_name']); ?></strong><br>
                                            <small>( <?php echo htmlspecialchars($all_rounder['sub_role']); ?> )</small>
                                        </h5>
                                    <p style="text-align: left;">
                                        <?php echo htmlspecialchars($all_rounder['village']); ?>, 
                                        <?php echo htmlspecialchars($all_rounder['taluka']); ?>, 
                                        <?php echo htmlspecialchars($all_rounder['district']); ?>
                                    </p>
                                    <div class="price-rating">
                                        <div><?php if($batsman_sold) { ?><img src="<?php echo $base_url2.'teams/'.$batsman_sold['image2']; ?>" style="width: 60px; height: 60px;"> <?php echo $t_n; } else { echo "UnSold"; }?></div>
                                    </div>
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
                        $sql_sold = "SELECT players.*, auction.status , auction.bid_price, auction.team_id,
                        CASE 
                            WHEN auction.team_id = 0 THEN 'UnSold' 
                            ELSE teams.team_name 
                        END AS team_name, teams.image2                   
                        FROM players 
                        INNER JOIN auction ON players.id = auction.player_id
                        INNER JOIN teams ON auction.team_id = teams.id
                        WHERE auction.status = 'sold' 
                        AND players.id = :player_id
                        ORDER BY players.id ASC";
    
                        $stmt_sold = $pdo->prepare($sql_sold);
                        $stmt_sold->bindParam(':player_id', $player_id, PDO::PARAM_INT);
                        $stmt_sold->execute();
                        $batsman_sold = $stmt_sold->fetch(PDO::FETCH_ASSOC);
    
                        if(!empty($batsman_sold)) {
                            $f_p = $batsman_sold['bid_price'];
                            if($batsman_sold['team_id'] == '0') { $t_n = 'UnSold'; } else {
                            $t_n = $batsman_sold['team_name']; }
                        } else {
                            $f_p = 0;
                            $t_n = '';
                        }
                    ?>
                    <tr>
                        <td>
                            <div class="coffee-grid" style="margin-bottom: 5px;">
                                <div class="coffee-card row">
                                    <div class="col-4">
                                    <span class="badge" style="position: absolute; padding: 5px 5px; font-size: 16px; color: white; background: green; left: 0;">
                                        <?php echo htmlspecialchars($wicket_keeper['jersey_no']); ?></span>
                                    <img 
                                        data-src="<?php echo htmlspecialchars($base_url.$wicket_keeper['photo']); ?>" 
                                        class="img img-rounded img-fluid lazy-image" 
                                        width="100%" 
                                        alt="Batsman Image"
                                    /></div>
                                    <div class="card-body col-8">
                                        <h5 style="padding-bottom: 0px; text-align: left;">
                                            <strong><?php echo htmlspecialchars($wicket_keeper['full_name']); ?></strong><br>
                                            <small>( <?php echo htmlspecialchars($wicket_keeper['sub_role']); ?> )</small>
                                        </h5>
                                    <p style="text-align: left;">
                                        <?php echo htmlspecialchars($wicket_keeper['village']); ?>, 
                                        <?php echo htmlspecialchars($wicket_keeper['taluka']); ?>, 
                                        <?php echo htmlspecialchars($wicket_keeper['district']); ?>
                                    </p>
                                    <div class="price-rating">
                                        <div><?php if($batsman_sold) { ?><img src="<?php echo $base_url2.'teams/'.$batsman_sold['image2']; ?>" style="width: 60px; height: 60px;"> <?php echo $t_n; } else { echo "UnSold"; }?></div>
                                    </div>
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
