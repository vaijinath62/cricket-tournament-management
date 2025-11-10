<?php
session_start();
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
// Include the database configuration file
include('db_config.php');
if (isset($_GET['id'])) {
  $match_id = $_GET['id'];

  // Connect to the database
  $conn = new mysqli($host, $username, $password, $dbname);

  // Check connection
  if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
  }

  $sql = "SELECT * FROM matches where id = :match_id ";
  $stmt = $pdo->prepare($sql); $stmt->execute(['match_id' => $match_id]);
  $match = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // $conn->close();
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

    hr-text {
        position: relative;
        width: 3.5em; /* Narrow container for vertical line */
        height: 100%; /* Full height of the container */
        text-align: center;
        border-top: none;
        margin: auto;
        opacity:  1;
        font-size: 22px;
    }

    .hr-text::before {
        content: '';
        /* Linear gradient for the fading effect */
        background: linear-gradient(to bottom, transparent, #818078, transparent);
        position: absolute;
        top: 0;
        left: 50%;
        width: 1px; /* Thin vertical line */
        height: 100%;
        transform: translateX(-50%);
    }

    .hr-text::after {
        content: attr(data-content);
        position: absolute;
        top: 50%; /* Centered vertically */
        left: 50%; /* Centered horizontally */
        transform: translate(-50%, -50%); /* Fully center the text */
        padding: 0.2em;
        color: #818078;
        background-color: #fcfcfa; /* Match the container background color */
        white-space: nowrap; /* Prevent text wrapping */
    }

    .vs-border {
      position: relative;
      display: inline-block;
      padding-right: 0px;
      border-right: 1px solid grey;
    }

    .vs-border::after {
      content: "VS";
      position: absolute;
      right: 0px;
      top: 50%;
      transform: translateY(-50%) translateX(50%);
      background: white;
      padding: 0px 0px;
      font-weight: bold;
      color: grey;
    }

    .circle-badge {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: white;
        border: solid 1px grey;
        color: black;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: bold;
    }

    .coin_button {
      background: none;
      border: 2px solid green;
      padding: 5px 5px 5px;
      text-transform: uppercase;
      font-weight: bold;
      letter-spacing: 5px;
      position: relative;
      color: black;
      z-index: 0;
      font-size: 12px;
      outline: none;
      &:before {
        content: '';
        display: block;
        position: absolute;
        left: 0;
        bottom: 0;
        width: 100%;
        height: 0px;
        transition: .2s;
        z-index: -1;
      }
      &:hover:before {
        height: 100%;
      }
      &:hover {
        cursor: pointer;
      }
    }

.outcome {
  background-image: url('<?php echo $base_url2.'coin.jpg'; ?>');
  height: 100px;
  width: 100px;
  margin: auto;
  background: #555;
  margin-bottom: 5px;
  border-radius: 50%;
  border-style: dotted;
  border-color: grey;
  border-width: 3px;
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
  transform: rotateY(0deg) rotateX(0deg);
  transition: 1.5s;
  font-size: 20px;
  text-transform: uppercase;
  letter-spacing: 3px;
  font-weight: bold;
  line-height: .8;
  color: #fff;
  box-shadow: 0 0 30px rgba(black, 1);
  &.flip {
    transition: 1.5s;
    transform: rotateY(720deg) rotateX(720deg);
  }
  &.toss {
    animation: toss 2s forwards ease-in-out;
  }
  .outcome::before,
  .outcome::after {
    content: '';
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    height: 100px;
    width: 100px;
    display: block;
    background-size: cover;
    border-radius: 50%;
  }
}


@keyframes toss {
  0% { top: 0px;}
  50% { top: -150px;}
  100% { top: 0px;}
}

.over-container {
        display: flex;
        /* gap: 15px; */
        overflow-x: auto;
        white-space: nowrap;
        scroll-behavior: smooth;
        /* padding: 10px; */
        flex-direction: row-reverse; /* Ensures latest over appears first */
        margin-right: 25px;
    }

    .over-group {
        display: flex;
        gap: 15px;
        justify-content: space-evenly;
        margin-right: auto;
        padding-right: 20px;
        border-left: solid 2px red;
    }
    
    .circle-badge {
        padding: 10px;
        /* background-color: #ffcc00; */
        border-radius: 50%;
        text-align: center;
        font-weight: bold;
        min-width: 30px;
        min-height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Ensure smooth scrolling */
    .over-container::-webkit-scrollbar {
        height: 8px;
    }

    .over-container::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    .over-container::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    .swal-cancel-button {
      background-color: #d33 !important; /* Red background */
      color: white !important; /* White text */
    }

    .swal-confirm-button {
      background-color: #28a745 !important; /* Green for Save */
      color: white !important;
    }

    .dropdown-menu {
      transform: translateX(0%) !important; 
      top: auto !important;
    }

    #fade-number {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0);
    font-size: 120px;
    font-weight: bold;
    color: green;
    text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
    opacity: 0;
    pointer-events: none; /* Ensures it doesn't interfere with clicks */
    z-index: 9999; /* Keeps it above everything */
}

@keyframes fadeInOut {
    0% {
        opacity: 0;
        transform: translate(-50%, -50%) scale(0);
    }
    30% {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
    }
    100% {
        opacity: 0;
        transform: translate(-50%, -50%) scale(1.5);
    }
}
    .tooltip-container {
        position: relative; /* Needed for absolute positioning of the tooltip */
    }

    .custom-tooltip {
        display: none;
        position: absolute;
        left: -60px; /* Moves it over to the left */
        top: 50%;
        transform: translateY(-50%);
        background: #e5ecf5;
        border: 1px solid grey;
        /* padding: 5px 10px; */
        border-radius: 5px;
        box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.2);
        z-index: 1000;
        white-space: nowrap;
        font-size: 30px;
    }

    .custom-tooltip span {
      display: block;
      padding: 5px 20px;
      cursor: pointer;
      border: solid 1px grey;
      margin: 10px;
    }

    .custom-tooltip span:hover {
        background-color: lightgray;
    }

    /* Show tooltip on hover */
    .tooltip-container:hover .custom-tooltip {
        display: block;
    }

    .custom-tooltip-wide {
        display: none;
        position: absolute;
        left: 5%; /* Moves it over to the left */
        top: -75%;
        transform: translateY(-50%);
        background: #e5ecf5;
        border: 1px solid grey;
        /* padding: 5px 10px; */
        border-radius: 5px;
        box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.2);
        z-index: 1000;
        white-space: nowrap;
        font-size: 30px;
    }

    .custom-tooltip-wide span {
      display: block;
      padding: 0px 10px;
      cursor: pointer;
      border: solid 1px grey;
      margin: 5px;
      font-size: 24px;
    }

    .custom-tooltip-wide span:hover {
        background-color: lightgray;
    }

    /* Show tooltip on hover */
    .tooltip-container:hover .custom-tooltip-wide {
        display: flex;
    }

    .custom-tooltip-out {
        display: none;
        position: absolute;
        /* left: 5%; */
        top: -75%;
        transform: translateY(-50%);
        background: #e5ecf5;
        border: 1px solid grey;
        /* padding: 5px 10px; */
        border-radius: 5px;
        box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.2);
        z-index: 1000;
        white-space: nowrap;
        font-size: 30px;
    }

    .custom-tooltip-out span {
      /* display: block; */
      padding: 0px 10px;
      cursor: pointer;
      border: solid 1px grey;
      margin: 5px;
      font-size: 24px;
    }

    .custom-tooltip-out span:hover {
        background-color: lightgray;
    }

    /* Show tooltip on hover */
    .tooltip-container:hover .custom-tooltip-out {
        display: flex;
    }
    

.button-11 {
  touch-action: manipulation;
  position: relative;
  padding: 0;
  width: 90%;
  border: 2px solid #888888;
  outline: none;
  background-color: #f4f5f6;
  border-radius: 20px;
  box-shadow: -3px -10px 17.5px #ffffff, -3px -5px 7.5px #ffffff, -10px 0px 15px #ffffff, 3px 10px 12.5px rgba(0, 0, 0, 0.2);
  transition: 0.13s ease-in-out;
  cursor: pointer;
}
.button-11:active {
  box-shadow: none;
}
.button-11:active .button-11__content {
  box-shadow: none;
}
.button-11:active .button-11__content .button-11__text, .button-11:active .button-11__content .button-11__icon {
  transform: translate3d(0px, 0px, 0px);
}
.button-11__content {
  position: relative;
  display: grid;
  padding: 15px;  
  box-shadow: inset 0px -4px 0px #dddddd, 0px -4px 0px #f4f5f6;
  border-radius: 20px;
  transition: 0.13s ease-in-out;
  z-index: 1;
}
.button-11__icon {
  position: relative;
  display: flex;
  transform: translate3d(0px, -2px, 0px);
  grid-column: 4;
  align-self: start;
  justify-self: end;
  width: 16px;
  height: 16px;
  transition: 0.13s ease-in-out;
}
.button-11__icon svg {
  width: 16px;
  height: 16px;
  fill: #aaaaaa;
}
.button-11__text {
  position: relative;
  transform: translate3d(0px, -2px, 0px);
  margin: 0;
  align-self: end;
  grid-column: 1/5;
  grid-row: 2;
  text-align: center;
  font-size: 16px;
  background-color: #888888;
  color: transparent;
  text-shadow: 2px 2px 3px rgba(255, 255, 255, 0.5);
  -webkit-background-clip: text;
  -moz-background-clip: text;
  background-clip: text;
  transition: 0.13s ease-in-out;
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
    <h5 style="color: darkcyan;"><b>Live Scorecard Update</b></h5>
    <?php 
      $team1_id = $match[0]['team1_id'];
      $team2_id = $match[0]['team2_id'];
      $toss = $match[0]['toss'];
      $first_inning = $match[0]['first_inning_team'];
      $second_inning = $match[0]['second_inning_team'];
      $total_overs = $match[0]['overs'];
      // $total_overs = $match[0]['overs'];

      $sql1 = "SELECT * FROM teams where id = :team1_id ";
      $stmt1 = $pdo->prepare($sql1); $stmt1->execute(['team1_id' => $team1_id]);
      $team1 = $stmt1->fetchAll(PDO::FETCH_ASSOC);

      $sql2 = "SELECT * FROM teams where id = :team2_id ";
      $stmt2 = $pdo->prepare($sql2); $stmt2->execute(['team2_id' => $team2_id]);
      $team2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);      

      if($toss == 0){ echo "Match Not Started Yet..!";
    ?>
    
    <?php } else { 
      $sql3 = "SELECT * FROM teams where id = :toss ";
      $stmt3 = $pdo->prepare($sql3); $stmt3->execute(['toss' => $toss]);
      $toss_w = $stmt3->fetchAll(PDO::FETCH_ASSOC);

      $stmt_run1 = $pdo->prepare("SELECT SUM(run) AS total_runs FROM balls WHERE match_id = ? AND team_id = ?");  $stmt_run1->execute([$match_id, $team1[0]['id']]);
      $result_run1 = $stmt_run1->fetch(PDO::FETCH_ASSOC);  $total_runs1 = $result_run1['total_runs'] ?? 0;

      $stmt_run2 = $pdo->prepare("SELECT SUM(run) AS total_runs FROM balls WHERE match_id = ? AND team_id = ?");  $stmt_run2->execute([$match_id, $team2[0]['id']]);
      $result_run2 = $stmt_run2->fetch(PDO::FETCH_ASSOC);  $total_runs2 = $result_run2['total_runs'] ?? 0;

      $stmt_w1 = $pdo->prepare("SELECT COUNT(*) AS total_wickets FROM balls WHERE match_id = ? AND team_id = ? AND wicket = 'Yes'"); $stmt_w1->execute([$match_id, $team1[0]['id']]);
      $result_w1 = $stmt_w1->fetch(PDO::FETCH_ASSOC);  $total_wickets1 = $result_w1['total_wickets'] ?? 0;
      
      $stmt_wd1 = $pdo->prepare("SELECT COUNT(*) AS total_wide FROM balls WHERE match_id = ? AND team_id = ? AND wide = 'Yes'"); $stmt_wd1->execute([$match_id, $team1[0]['id']]);
      $result_wd1 = $stmt_wd1->fetch(PDO::FETCH_ASSOC);  $total_wd1 = $result_wd1['total_wide'] ?? 0;
      
      $stmt_wd = $pdo->prepare("SELECT COUNT(*) AS total_wide FROM balls WHERE match_id = ? AND team_id = ? AND wide = 'Yes'"); $stmt_wd->execute([$match_id, $team2[0]['id']]);
      $result_wd = $stmt_wd->fetch(PDO::FETCH_ASSOC);  $total_wd2 = $result_wd['total_wide'] ?? 0;

      $stmt_w2 = $pdo->prepare("SELECT COUNT(*) AS total_wickets FROM balls WHERE match_id = ? AND team_id = ? AND wicket = 'Yes'"); $stmt_w2->execute([$match_id, $team2[0]['id']]);
      $result_w2 = $stmt_w2->fetch(PDO::FETCH_ASSOC);  $total_wickets2 = $result_w2['total_wickets'] ?? 0;

      $stmt_last_ball1 = $pdo->prepare("SELECT * FROM balls WHERE match_id = ? AND team_id = ? AND legel = 'Yes' ORDER BY id DESC LIMIT 1"); $stmt_last_ball1->execute([$match_id, $team1[0]['id']]);
      $result_last_ball1 = $stmt_last_ball1->fetch(PDO::FETCH_ASSOC);

      if($result_last_ball1){
        $last_ball_no1 = $result_last_ball1['ball_no']; $last_ball_over_no1 = $result_last_ball1['over_no'];
        $ball1 = "";
        if ($total_overs >= $last_ball_over_no1) {
          $over_no1 = $last_ball_over_no1;
          $ball_no1 = $last_ball_no1; 
      
          // Case: Ball Number is 1 to 5 → Print (Over-1).Ball
          if (in_array($ball_no1, [1,2,3,4,5])) { $ball1 = ($over_no1 - 1) . '.' . $ball_no1;  } elseif ($ball_no1 == 6) {
              if ($over_no1 <= $total_overs) { $over_no1++; $ball_no1 = 1; $ball1 = $over_no1 - 1; 
              } else {
                  $ball1 = "Match Completed"; // If overs exceed limit
              }
          } else {
              $ball1 = "Invalid Ball No";
          }
        }    
      } else { $ball1 = '0.0'; }

      $stmt_last_ball2 = $pdo->prepare("SELECT * FROM balls WHERE match_id = ? AND team_id = ? AND legel = 'Yes' ORDER BY id DESC LIMIT 1"); $stmt_last_ball2->execute([$match_id, $team2[0]['id']]);
      $result_last_ball2 = $stmt_last_ball2->fetch(PDO::FETCH_ASSOC);

      if($result_last_ball2){
        $last_ball_no2 = $result_last_ball2['ball_no']; $last_ball_over_no2 = $result_last_ball2['over_no'];
        $ball2 = "";
        if ($total_overs >= $last_ball_over_no2) {
          $over_no2 = $last_ball_over_no2;
          $ball_no2 = $last_ball_no2; 
      
          // Case: Ball Number is 1 to 5 → Print (Over-1).Ball
          if (in_array($ball_no2, [1,2,3,4,5])) { $ball2 = ($over_no2 - 1) . '.' . $ball_no2;  } elseif ($ball_no2 == 6) {
              if ($over_no2 <= $total_overs) { $over_no2++; $ball_no2 = 1; $ball2 = $over_no2 - 1; 
              } else {
                  $ball2 = "Match Completed"; // If overs exceed limit
              }
          } else {
              $ball2 = "Invalid Ball No";
          }
        }    
      } else { $ball2 = '0.0'; }

      // Fetch last ball record
      $stmt_last_ball = $pdo->prepare("SELECT * FROM balls WHERE match_id = ? ORDER BY id DESC LIMIT 1");
      $stmt_last_ball->execute([$match_id]);
      $result_last_ball = $stmt_last_ball->fetch(PDO::FETCH_ASSOC);

      // Determine current batting team
      if ($result_last_ball) {
        $query = "SELECT COUNT(*) AS completed_count FROM balls WHERE match_id = ? AND team_id = ? AND inning_status = 'Completed'";

          $stmt = $pdo->prepare($query);
          $stmt->execute([$match_id, $first_inning]);
          $result = $stmt->fetch(PDO::FETCH_ASSOC);

          $is_completed = ($result['completed_count'] > 0) ? true : false;

        if ($is_completed) {
            $current_batting_team = $second_inning;
            $current_bowling_team = $first_inning;
        } else {
            $current_batting_team = $first_inning;
            $current_bowling_team = $second_inning;
        }
      } else {
          // If no last ball exists, set the first batting team
          $current_batting_team = $first_inning;
          $current_bowling_team = $second_inning;
          $strike_color = "<style='background-color: wheat;' ";
      }

      // Fetch batting team name
      $stmt_bat_first = $pdo->prepare("SELECT team_name FROM teams WHERE id = ?");
      $stmt_bat_first->execute([$current_batting_team]);
      $result_bat_first = $stmt_bat_first->fetch(PDO::FETCH_ASSOC);

      // Fetch batting team name
      $stmt_bowl_first = $pdo->prepare("SELECT team_name FROM teams WHERE id = ?");
      $stmt_bowl_first->execute([$current_bowling_team]);
      $result_bowl_first = $stmt_bowl_first->fetch(PDO::FETCH_ASSOC);

      if($match[0]['strike_player'] != 0){
        $stmt_strike_player = $pdo->prepare("SELECT id, full_name FROM players WHERE id = ?");
        $stmt_strike_player->execute([$match[0]['strike_player']]);
        $result_strike_player = $stmt_strike_player->fetch(PDO::FETCH_ASSOC);

        $strike_player = $result_strike_player['full_name'];
        $strike_player_id = $result_strike_player['id'];
      } else { $strike_player = 'Player Updating...'; $strike_player_id = '0';}

      if($match[0]['non_strike_player'] != 0){
        $stmt_non_strike_player = $pdo->prepare("SELECT id, full_name FROM players WHERE id = ?");
        $stmt_non_strike_player->execute([$match[0]['non_strike_player']]);
        $result_non_strike_player = $stmt_non_strike_player->fetch(PDO::FETCH_ASSOC);

        $non_strike_player = $result_non_strike_player['full_name'];
        $non_strike_player_id = $result_non_strike_player['id'];
      } else { $non_strike_player = 'Player Updating...'; $non_strike_player_id = '0';}
    
    ?>
    <div class="row">
      <div class="col-6 vs-border">
        <h6 class="mb-0" style="color: black; padding-right: 20px; height: 60px;"><img src="<?php echo $base_url2.'teams/'.$team1[0]['image2']; ?>" class="rounded-circle" style="width: 35px; height: 35px;"> 
        <?php echo $team1[0]['team_name']; ?></h6>
        <h5 class="mt-2" style="text-align: center;"><b><?php echo $total_runs1 + $total_wd1; ?> - <?php echo $total_wickets1; ?> ( <?php echo $ball1; ?> )</b></h5>
      </div>      
      <div class="col-6 d-flex flex-column">
        <div class="col-12"><h6 class="mb-0" style="color: black; float: inline-end; padding-left: 20px; height: 60px;"><img src="<?php echo $base_url2.'teams/'.$team2[0]['image2']; ?>" class="rounded-circle" style="width: 35px; height: 35px;"> 
        <?php echo $team2[0]['team_name']; ?></h6></div>
        <div class="col-12"><h5 class="mt-2" style="text-align: center;"><b><?php echo $total_runs2 + $total_wd2; ?> - <?php echo $total_wickets2; ?> ( <?php echo $ball2; ?> )</b></h5></div>
      </div>
      <div class="col-12 mt-2">
        <h6 style="color: red;"><?php echo $toss_w[0]['team_name'];?> Choose To <?php echo $match[0]['team_chooses']; ?></h6>
      </div>
    </div>
    <!-- Categories -->
     <?php 
      if ($result_last_ball) {
          if ($result_last_ball['inning_status'] != 'Completed') {
              if ($result_last_ball['legel'] == 'Yes') {
                  if ($result_last_ball['ball_no'] == '6') {
                      $l_ball = 1;
                      $over = $result_last_ball['over_no'] + 1;
                      // Swap strike if runs are odd
                      $st_player = ($result_last_ball['run'] % 2 == 0) 
                          ? $result_last_ball['non_strike_player'] 
                          : $result_last_ball['strike_player'];
                      $n_st_player = ($result_last_ball['run'] % 2 == 0) 
                          ? $result_last_ball['strike_player'] 
                          : $result_last_ball['non_strike_player'];
                  } else {
                      $l_ball = $result_last_ball['ball_no'] + 1;
                      $over = $result_last_ball['over_no'];
                      if(($result_last_ball['wicket'] == 'Yes') && (in_array($result_last_ball['wicket_type'], ['Bowled', 'Caught', 'Stumping', 'LBW']))){ 
                        $st_player = $strike_player_id;
                        $n_st_player = $result_last_ball['non_strike_player'];
                      } else {
                        $st_player = ($result_last_ball['run'] % 2 == 0) 
                            ? $result_last_ball['strike_player'] 
                            : $result_last_ball['non_strike_player'];
                        $n_st_player = ($result_last_ball['run'] % 2 == 0) 
                            ? $result_last_ball['non_strike_player'] 
                            : $result_last_ball['strike_player'];
                      }
                  }
              } else { // If ball is not legal, keep the same ball number and over
                  $l_ball = $result_last_ball['ball_no'];
                  $over = $result_last_ball['over_no'];      
                  
                  $st_player = ($result_last_ball['run'] % 2 == 0) 
                      ? $result_last_ball['strike_player'] 
                      : $result_last_ball['non_strike_player'];
                  $n_st_player = ($result_last_ball['run'] % 2 == 0) 
                      ? $result_last_ball['non_strike_player'] 
                      : $result_last_ball['strike_player'];
              }
          } else { // If inning is completed, reset everything
              $l_ball = 1;
              $over = 1;
              $st_player = $strike_player_id;
              $n_st_player = $non_strike_player_id;
          }
      } else { // If no previous ball exists, start fresh
          $l_ball = 1;
          $over = 1;

          $st_player = $strike_player_id;
          $n_st_player = $non_strike_player_id;
      }
     ?>
    <hr class="mt-0">
    <h6 style="color: blue;"><b>Batting : <?php echo $result_bat_first['team_name']; ?></b></h6>
    <div class="d-flex">
      <div class="col-6 border p-2" <?php if ($st_player === $strike_player_id) { echo 'style="background-color: wheat; border-radius: 15px;"'; } else { echo 'style="background-color: none; border-radius: 15px;"'; } ?>>
        <h6 class="mb-0"><input type="hidden" id="s_player_id" value="<?= $strike_player_id; ?>"><b class="strike-player-name"><?= $strike_player; ?></b></h6>
        <div class="d-flex mt-1" style="justify-content: space-between; text-align: center;">
          <?php
            // Prepare SQL query to sum total runs for the strike player
            $query = "SELECT SUM(run) AS total_runs, COUNT(*) AS total_balls, COUNT(CASE WHEN four = 'Yes' THEN 1 END) AS total_fours,
                      COUNT(CASE WHEN six = 'Yes' THEN 1 END) AS total_sixes FROM balls WHERE strike_player = ? AND legel = 'Yes'";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$strike_player_id]);

            // Fetch both total runs and total balls in an associative array
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            $total_runs = $result['total_runs'] ?? 0;  // Default to 0 if NULL
            $total_balls = $result['total_balls'] ?? 0;  // Default to 0 if NULL
            $total_fours = $result['total_fours'] ?? 0;
            $total_sixes = $result['total_sixes'] ?? 0;

          ?>
          <small>R <br> <?= $total_runs; ?></small>
          <small>B <br> <?= $total_balls; ?></small>
          <small>4s <br> <?= $total_fours; ?></small>
          <small>6s <br> <?= $total_sixes; ?></small>
          <small>SR <br> <?php if($total_balls != 0) { echo number_format(($total_runs / $total_balls) * 100, 2);} else { echo '0';} ?></small>
        </div>
        </h6>
      </div>

      <div class="col-6 border p-2" <?php if ($st_player === $non_strike_player_id) { echo 'style="background-color: wheat; border-radius: 15px;"'; } else { echo 'style="background-color: none; border-radius: 15px;"'; } ?>>
        <h6 class="mb-0"><input type="hidden" id="ns_player_id" value="<?= $non_strike_player_id; ?>"><b class="non-strike-player-name"><?= $non_strike_player; ?></b></h6>
        <div class="d-flex mt-1" style="justify-content: space-between; text-align: center;">
        <?php
            // Prepare SQL query to sum total runs for the strike player
            $query = "SELECT SUM(run) AS total_runs, COUNT(*) AS total_balls, COUNT(CASE WHEN four = 'Yes' THEN 1 END) AS total_fours,
                      COUNT(CASE WHEN six = 'Yes' THEN 1 END) AS total_sixes FROM balls WHERE strike_player = ? AND legel = 'Yes'";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$non_strike_player_id]);

            // Fetch both total runs and total balls in an associative array
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            $total_runs = $result['total_runs'] ?? 0;  // Default to 0 if NULL
            $total_balls = $result['total_balls'] ?? 0;  // Default to 0 if NULL
            $total_fours = $result['total_fours'] ?? 0;
            $total_sixes = $result['total_sixes'] ?? 0;

          ?>
          <small>R <br> <?= $total_runs; ?></small>
          <small>B <br> <?= $total_balls; ?></small>
          <small>4s <br> <?= $total_fours; ?></small>
          <small>6s <br> <?= $total_sixes; ?></small>
          <small>SR <br> <?php if($total_balls != 0) { echo number_format(($total_runs / $total_balls) * 100, 2);} else { echo '0';} ?></small>
        </div>
      </div>      
    </div>
    <?php 
      if($match[0]['strike_bowler'] != 0){
        $stmt_strike_bowler = $pdo->prepare("SELECT id, full_name FROM players WHERE id = ?");
        $stmt_strike_bowler->execute([$match[0]['strike_bowler']]);
        $result_strike_bowler = $stmt_strike_bowler->fetch(PDO::FETCH_ASSOC);

        $strike_bowler = $result_strike_bowler['full_name'];
        $strike_bowler_id = $result_strike_bowler['id'];

        $querym = "SELECT over_no, 
                 SUM(CASE WHEN legbye = 'No' THEN run ELSE 0 END) AS runs_conceded,
                 COUNT(CASE WHEN legel = 'Yes' THEN 1 END) AS legal_balls
          FROM balls 
          WHERE bowler = ? 
          GROUP BY over_no
          HAVING runs_conceded = 0 AND legal_balls = 6"; // Only overs where 6 legal balls were bowled and no runs conceded

        $stmtm = $pdo->prepare($querym);
        $stmtm->execute([$strike_bowler_id]);
        $maiden_overs = $stmtm->rowCount();
        $maiden_overs = ($maiden_overs > 0) ? $maiden_overs : 0;

        $query = "SELECT 
            SUM(CASE WHEN legbye = 'No' THEN run ELSE 0 END) AS total_runs,
            COUNT(*) AS total_balls,
            COUNT(CASE WHEN legel = 'Yes' THEN 1 END) AS legal_balls,
            COUNT(CASE WHEN wide = 'Yes' THEN 1 END) AS total_wides,
            COUNT(CASE WHEN legbye = 'Yes' THEN 1 END) AS total_legbyes,
            COUNT(CASE WHEN noball = 'Yes' THEN 1 END) AS total_noballs,
            COUNT(CASE WHEN wicket = 'Yes' THEN 1 END) AS total_wickets
          FROM balls 
          WHERE bowler = ?";

        $stmt = $pdo->prepare($query);
        $stmt->execute([$strike_bowler_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $total_runs = $result['total_runs'] ?? 0;
        $total_balls = $result['total_balls'] ?? 0;
        $legal_balls = $result['legal_balls'] ?? 0;
        $total_wides = $result['total_wides'] ?? 0;
        $total_legbyes = $result['total_legbyes'] ?? 0;
        $total_noballs = $result['total_noballs'] ?? 0;
        $total_wickets = $result['total_wickets'] ?? 0;
        $total_runs_conceded = $total_runs + $total_wides + $total_noballs;
        $overs_bowled = intval($legal_balls / 6) + ($legal_balls % 6) / 10;
        $economy_rate = ($overs_bowled > 0) ? number_format($total_runs_conceded / $overs_bowled, 2) : '0.00';

        if($result_last_ball){
          if (($result_last_ball['ball_no'] == 6) && ($result_last_ball['legel'] == 'Yes') && ($result_last_ball['bowler'] == $strike_bowler_id)) {
            $strike_bowler = 'Select Bowler'; $strike_bowler_id = '0'; $overs_bowled = 0; $maiden_overs = 0; $total_runs = 0; $economy_rate = '0.00';
          } else {  } 
        }
      } else { $strike_bowler = 'Select Bowler'; $strike_bowler_id = '0'; }
    ?>
    <h6 class="mt-3" style="color: red;"><b>Bowling: <?php echo $result_bowl_first['team_name']; ?></b></h6>
    <div class="d-flex">
      <div class="col-6 border p-2">
        <h6 class=""><input type="hidden" id="s_bowler_id" value="<?= $strike_bowler_id; ?>"><b class="strike-bowler-name"><?= $strike_bowler; ?></b></h6>        
      </div>
      <div class="col-6 border p-2 text-end">
        <div class="d-flex mt-1" style="justify-content: space-between; text-align: center;">
          <small>O <br> <?= $overs_bowled; ?></small>
          <small>M <br> <?= $maiden_overs; ?></small>
          <small>R <br> <?= $total_runs; ?></small>
          <small>W <br> <?= $total_wickets; ?></small>
          <small>ECO <br> <?= $economy_rate; ?></small>
        </div>
      </div>
    </div>
    <?php
// Fetch balls only for the current team's inning
$stmt_balls = $pdo->prepare("SELECT * FROM balls WHERE match_id = ? AND team_id = ? ORDER BY over_no DESC, ball_no ASC");
$stmt_balls->execute([$match_id, $current_batting_team]);
$balls = $stmt_balls->fetchAll(PDO::FETCH_ASSOC);

// Group balls by over (latest over first)
$groupedBalls = [];
foreach ($balls as $ball) {
    $groupedBalls[$ball['over_no']][] = $ball;
}

// Get latest over number
$last_over_number = !empty($balls) ? $balls[0]['over_no'] : null;

// Check inning_status of the last ball
$last_inning_status = !empty($balls) ? $balls[0]['inning_status'] : null;

// Handle cases where last_inning_status is null or 'Completed'
if (is_null($last_inning_status) || $last_inning_status === 'Completed') {
    $last_over_number = 1;
    $inn = 'Completed';
} else {
    $inn = 'OnGoing';
}
?>

<div class="col-12 mt-2">
    <b><h6>Over - <?= $last_over_number; ?>/<?= $total_overs; ?></h6></b>
</div>

<div class="d-flex over-container" id="ballScrollContainer">
    <?php if ($inn != 'Completed'): ?>
        <?php foreach ($groupedBalls as $over_number => $over_balls): ?>
            <div class="over-group">
                <?php foreach ($over_balls as $ball): ?>
                    <div class="col-1">
                        <?php
                        // Determine ball status and styling
                        if ($ball['wide'] == 'Yes') {
                            $ball_status = $ball['run'] . 'Wd';
                            $style = '';
                        } elseif ($ball['legbye'] == 'Yes') {
                            $ball_status = $ball['run'] . 'Lb';
                            $style = '';
                        } elseif ($ball['noball'] == 'Yes') {
                            $ball_status = $ball['run'] . 'Nb';
                            $style = '';
                        } elseif ($ball['bye'] == 'Yes') {
                            $ball_status = $ball['run'] . 'B';
                            $style = '';
                        } elseif ($ball['wicket'] == 'Yes') {
                            $ball_status = 'W';
                            $style = 'style="background-color: red; color: white;"';
                        } elseif ($ball['four'] == 'Yes') {
                            $ball_status = '4';
                            $style = 'style="background-color: green; color: white;"';
                        } elseif ($ball['six'] == 'Yes') {
                            $ball_status = '6';
                            $style = 'style="background-color: blue; color: white;"';
                        } else {
                            $ball_status = $ball['run'];
                            $style = '';
                        }
                        ?>
                        <div class="circle-badge" <?= $style; ?>><?= $ball_status; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
    
  <?php } ?>

</div>

    <!-- Bottom Navbar -->
    <!-- <nav class="navbar bottom-navbar fixed-bottom bg-white shadow" style="width: 430px; left: auto; right: auto;">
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
            <a href="auction.php" class="text-center text-decoration-none text-muted">
              <i class="fa fa-gavel" style="font-size: 1.5rem;"></i>
              <div style="font-size: 0.8rem;">Auction</div>
            </a>
            
        </div>
    </nav> -->
</div>

<div id="fade-number"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Include DataTables JS -->
<script src="https://shevgaonsports.com/js/dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
function showFadingNumber(number) {
    let fadeNumberDiv = document.getElementById("fade-number");

    // Set the number and reset styles
    fadeNumberDiv.innerText = number;
    fadeNumberDiv.style.animation = "none"; // Reset animation
    void fadeNumberDiv.offsetWidth; // Trick to restart animation
    fadeNumberDiv.style.animation = "fadeInOut 2s ease-out"; // Apply animation

    // Remove number after animation completes
    setTimeout(() => {
        fadeNumberDiv.innerText = "";
    }, 2000);
}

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
