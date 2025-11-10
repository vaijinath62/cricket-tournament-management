<?php session_start();
$isLoggedIn = isset($_SESSION['user_id']); ?>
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
    h6 {
      font-size: 12px;
    }
    .shadow-14 { 
      box-shadow: rgba(50, 50, 93, 0.25) 0px 50px 100px -20px, rgba(0, 0, 0, 0.3) 0px 30px 60px -30px, rgba(10, 37, 64, 0.35) 0px -2px 6px 0px inset;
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
    <h2 class="py-2 px-2 text-dark mb-1"><b>SPL 2025 : Schedule</b></h2>
    <!-- <div style="padding: 15px;">
        <div class="promo-banner" style="background-image: url(''); background-size: cover; background-position: center center;">
        <h2 style="color: transparent;">Buy one get one FREE</h2>
        </div>    
    </div> -->
    <div style="display: flex; justify-content: space-around;">
        <button class="btn btn-default btn-sm tab-btn active" style="border: solid 1px violet;" data-bs-target="#day1">Day 1</button>
        <button class="btn btn-default btn-sm tab-btn" style="border: solid 1px violet;" data-bs-target="#day2">Day 2</button>
        <button class="btn btn-default btn-sm tab-btn" style="border: solid 1px violet;" data-bs-target="#day3">Day 3</button>
        <button class="btn btn-default btn-sm tab-btn" style="border: solid 1px violet;" data-bs-target="#day4">Day 4</button>
        <button class="btn btn-default btn-sm tab-btn" style="border: solid 1px violet;" data-bs-target="#day5">Day 5</button>
        <button class="btn btn-default btn-sm tab-btn" style="border: solid 1px violet;" data-bs-target="#day6">Day 6</button>
    </div>

    <!-- Tab Content -->
    <div class="tab-content mt-3" style="margin-bottom: 70px;">
        <div class="tab-pane fade show active" id="day1">
        <div class="row" style="margin: 5px;">
          <div class="col-12 text-center mb-0 mt-1"><h4 style="color: #8F00FF"><b>Day 1: 14 Feb 2025</b></h4></div><hr class="mt-1 mb-1">
            <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
              <div class="col-4"><img src="images/teams/aj-dynamites__1_-removebg-preview.png" style="width: 85%;"></div>
              <div class="col-4 text-center" style="align-content: center;">
                <h6><b>Match 1</b></h6> 
                <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                </h1>
                
                 <!--<h6><a href="view_scorecard.php?id=1" style="text-decoration: none;"><b>Scorecard</b></a></h6> -->
              </div>
              <div class="col-4"><img src="images/teams/sai_sports_maliwada__1_-removebg-preview.png" style="width: 85%;"></div>
              <div class="col-12 text-center text-dark"><h6><b>AJ Dynamites won by 10 wickets</b></h6></div>
            </div>
            <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
              <div class="col-4"><img src="images/teams/mackk__1_-removebg-preview.png" style="width: 85%;"></div>
              <div class="col-4 text-center" style="align-content: center;">
                <h6><b>Match 2</b></h6> 
                <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                
                <!-- <h6><a href="view_scorecard.php?id=2" style="text-decoration: none;"><b>Scorecard</b></a></h6> -->
              </div>
              <div class="col-4"><img src="images/teams/lucky_super_strikers__1_-removebg-preview.png" style="width: 85%;"></div>
              <div class="col-12 text-center text-dark"></h1><h6><b>Mackk N Cheese giants won by 10 wickets</b></h6></div>
            </div>
            <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
              <div class="col-4"><img src="images/teams/sai_sports_maliwada__1_-removebg-preview.png" style="width: 85%;"></div>
              <div class="col-4 text-center" style="align-content: center;">
                <h6><b>Match 3</b></h6> 
                <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                
                <!-- <h6><a href="view_scorecard.php?id=3" style="text-decoration: none;"><b>Scorecard</b></a></h6> -->
              </div>
              <div class="col-4"><img src="images/teams/mackk__1_-removebg-preview.png" style="width: 85%;"></div>
              <div class="col-12 text-center text-dark"></h1><h6><b>Match Tied ( Mackk N Cheese Giants won the super over)</b></h6></div>
            </div>
            <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
              <div class="col-4"><img src="images/teams/aj-dynamites__1_-removebg-preview.png" style="width: 85%;"></div>
              <div class="col-4 text-center" style="align-content: center;">
                <h6><b>Match 4</b></h6> 
                <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                
                <!-- <h6><a href="view_scorecard.php?id=4" style="text-decoration: none;"><b>Scorecard</b></a></h6> -->
              </div>
              <div class="col-4"><img src="images/teams/lucky_super_strikers__1_-removebg-preview.png" style="width: 85%;"></div>
              <div class="col-12 text-center text-dark"></h1><h6><b>AJ Dynamites won by 3 runs</b></h6></div>
            </div>
            <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
              <div class="col-4"><img src="images/teams/lucky_super_strikers__1_-removebg-preview.png" style="width: 85%;"></div>
              <div class="col-4 text-center" style="align-content: center;">
                <h6><b>Match 5</b></h6> 
                <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                
                <!-- <h6><a href="view_scorecard.php?id=5" style="text-decoration: none;"><b>Scorecard</b></a></h6> -->
              </div>
              <div class="col-4"><img src="images/teams/sai_sports_maliwada__1_-removebg-preview.png" style="width: 85%;"></div>
              <div class="col-12 text-center text-dark"></h1><h6><b>Lucky Super Strikers won by 38 runs</b></h6></div>
            </div>
            <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
              <div class="col-4"><img src="images/teams/mackk__1_-removebg-preview.png" style="width: 85%;"></div>
              <div class="col-4 text-center" style="align-content: center;">
                <h6><b>Match 6</b></h6> 
                <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                
                <!-- <h6><a href="view_scorecard.php?id=6" style="text-decoration: none;"><b>Scorecard</b></a></h6> -->
              </div>
              <div class="col-4"><img src="images/teams/aj-dynamites__1_-removebg-preview.png" style="width: 85%;"></div>
              <div class="col-12 text-center text-dark"></h1><h6><b>Mackk N Cheese Giants won by 9 wickets</b></h6></div>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="day2">
          <div class="row" style="margin: 5px;">
            <div class="col-12 text-center mb-0 mt-1"><h4 style="color: #8F00FF"><b>Day 2: 15 Feb 2025</b></h4></div><hr class="mt-1 mb-1">
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/aman_riders__1_-removebg-preview-Photoroom.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 7</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>09:30 AM</b></h6>
                  <!-- <h6><a href="view_scorecard.php?id=7" style="text-decoration: none;"><b>Scorecard</b></a></h6> -->
                </div>
                <div class="col-4"><img src="images/teams/shevgaon_champions__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/fitline_stars__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 8</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>11:00 AM</b></h6>
                  <!-- <h6><a href="view_scorecard.php?id=8" style="text-decoration: none;"><b>Scorecard</b></a></h6> -->
                </div>
                <div class="col-4"><img src="images/teams/new_tara__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/new_tara__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 9</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>12:30 PM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/aman_riders__1_-removebg-preview-Photoroom.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/shevgaon_champions__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 10</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>02:00 PM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/fitline_stars__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/shevgaon_champions__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 11</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>03:30 PM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/new_tara__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/fitline_stars__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 12</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>05:00 PM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/aman_riders__1_-removebg-preview-Photoroom.png" style="width: 85%;"></div>
              </div>
          </div>
        </div>
        <div class="tab-pane fade" id="day3">
          <div class="row" style="margin: 5px;">
            <div class="col-12 text-center mb-0 mt-1"><h4 style="color: #8F00FF"><b>Day 3: 16 Feb 2025</b></h4></div><hr class="mt-1 mb-1">
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/sai_sports_maliwada__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 13</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>09:30 AM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/shevgaon_champions__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/aj-dynamites__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 14</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>11:00 AM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/aman_riders__1_-removebg-preview-Photoroom.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/mackk__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 15</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>12:30 PM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/fitline_stars__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/lucky_super_strikers__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 16</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>02:00 PM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/new_tara__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/aman_riders__1_-removebg-preview-Photoroom.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 17</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>03:30 PM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/sai_sports_maliwada__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/aj-dynamites__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 18</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>05:00 PM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/shevgaon_champions__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
          </div>
        </div>
        <div class="tab-pane fade" id="day4">
          <div class="row" style="margin: 5px;">
            <div class="col-12 text-center mb-0 mt-1"><h4 style="color: #8F00FF"><b>Day 4: 17 Feb 2025</b></h4></div><hr class="mt-1 mb-1">
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/mackk__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 19</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>09:30 AM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/new_tara__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/lucky_super_strikers__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 20</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>11:00 AM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/fitline_stars__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/new_tara__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 21</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>12:30 PM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/aj-dynamites__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/fitline_stars__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 22</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>02:00 PM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/sai_sports_maliwada__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/aman_riders__1_-removebg-preview-Photoroom.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 23</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>03:30 PM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/mackk__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/shevgaon_champions__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 24</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>05:00 PM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/lucky_super_strikers__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
          </div>
        </div>
        <div class="tab-pane fade" id="day5">
        <div class="row" style="margin: 5px;">
            <div class="col-12 text-center mb-0 mt-1"><h4 style="color: #8F00FF"><b>Day 5: 18 Feb 2025</b></h4></div><hr class="mt-1 mb-1">
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/sai_sports_maliwada__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 25</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>09:30 AM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/new_tara__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/aj-dynamites__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 26</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>11:00 AM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/fitline_stars__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/mackk__1_-removebg-preview.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 27</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>12:30 PM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/shevgaon_champions__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
              <div class="row col-12 mb-2 shadow-14" style="border: solid 1px violet; margin: auto;">
                <div class="col-4"><img src="images/teams/aman_riders__1_-removebg-preview-Photoroom.png" style="width: 85%;"></div>
                <div class="col-4 text-center" style="align-content: center;">
                  <h6><b>Match 28</b></h6> 
                  <h1 style="color: red; font-style: italic; text-shadow: 2px 2px grey;"><b>VS</b>
                  </h1><h6><b>02:00 PM</b></h6>
                </div>
                <div class="col-4"><img src="images/teams/lucky_super_strikers__1_-removebg-preview.png" style="width: 85%;"></div>
              </div>
          </div>
        </div>
        <div class="tab-pane fade" id="day6">
          <img src="images/day6.jpeg" style="width: 100%;">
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

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const tabButtons = document.querySelectorAll(".tab-btn");
        const tabContents = document.querySelectorAll(".tab-pane");

        tabButtons.forEach(button => {
            button.addEventListener("click", function () {
                // Remove active class from all buttons
                tabButtons.forEach(btn => btn.classList.remove("active"));
                
                // Hide all tab content
                tabContents.forEach(content => content.classList.remove("show", "active"));

                // Add active class to clicked button
                this.classList.add("active");

                // Show the selected tab content
                const targetTab = document.querySelector(this.getAttribute("data-bs-target"));
                targetTab.classList.add("show", "active");
            });
        });
    });
</script>
</body>
</html>
