<?php session_start();
$isLoggedIn = isset($_SESSION['user_id']);
// Include the database configuration file
include('db_config.php');



// Fetch players data for the current page
$sql = "SELECT * FROM teams";
$stmt = $pdo->prepare($sql); $stmt->execute();
$teams = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 15px;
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
    <h2 class="py-2 px-2">Teams</h2><hr>
    <!-- Coffee Grid --> 
    <div class="coffee-grid" style=" margin-bottom: 60px">
    <?php  foreach($teams as $team) {  
          $team_id = $team['id'];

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
          
          
    ?>  
      <a href="team_profile.php?id=<?php echo $team_id; ?>" style="text-decoration: none;">
        <div class="coffee-card">
          
          <img src="<?php echo $base_url2.'teams/'.$team['image2'];?>" alt="Team Logo">
          <div class="card-body" style="padding: 5px;">
            <h5 style="color: black;"><?php echo $team['team_name'];?></h5>
            <p>( <?php echo $team['owner_name'];?> )</p>
            <h6 style="justify-content: space-between; display: flex;">
              <span><img src="images/icon/bat.png" style="width: 15px; height: 15px;"> <?php echo count($batsmans); ?></span>
              <span><img src="images/icon/ball.png" style="width: 15px; height: 15px;"> <?php echo count($bowlers); ?></span>
              <span><img src="images/icon/all-rounder.png" style="width: 15px; height: 15px;"> <?php echo count($all_rounders); ?></span>
              <span><img src="images/icon/keeper.png" style="width: 15px; height: 15px;"> <?php echo count($wicket_keepers); ?></span>
            </h6>
            <div class="price-rating" >
              <!-- <a class="btn btn-default btn-sm" style="color: #000; border: solid 1px grey;"><i class="fa fa-users"></i> <?php echo $playerCount; ?></a>
              <a class="btn btn-default btn-sm" href="view_team.php?id=<?php echo $teamId; ?>" style="color: #000; border: solid 1px grey;"><i class="fa fa-eye"></i> View</a> -->
            </div>
          </div>
          
        </div>
      </a>
      <?php } ?>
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
<?php echo $ad3; ?>

</body>
</html>
