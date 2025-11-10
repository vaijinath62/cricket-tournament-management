<?php
session_start();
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
      /* --img-url: url(https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=350&h=350&fit=crop&crop=faces); */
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
    .headshot {
        flex-shrink: 0;
        margin: 20px;
        height: calc(80px + 6vw);
        width: calc(80px + 6vw);
        border: calc(0px + 0.2vw) solid transparent;
        background-origin: border-box;
        background-clip: content-box, border-box;
        background-size: cover;
        box-sizing: border-box;
        box-shadow: 0 0 5px 5px rgba(0, 0, 0, 0.5);
    }

    .headshot-1 {
        border-radius: 50% 10%;
        background-size: contain, cover; /* Specify sizes for each background */
        background-repeat: no-repeat; /* Optional: Prevent repeating of the image or gradient */
        background-position: center, center;
    }

    .headshot-2 {
        border-radius: 10% 50%;
        background-size: contain, cover; /* Specify sizes for each background */
        background-repeat: no-repeat; /* Optional: Prevent repeating of the image or gradient */
        background-position: center, center;
    }

    .hr-text {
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

    .team-option.disabled {
  opacity: 0.5;
  pointer-events: none;
  cursor: not-allowed;
}

.selected-badge {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background-color: rgba(0, 0, 0, 0.6);
  color: white;
  padding: 0.5em;
  border-radius: 10px;
  font-size: 1em;
}

.team-option {
  position: relative;
}

.team-option img {
  width: 100%;
}

.team-option p {
  text-align: center;
}

.team-option.disabled img {
  filter: grayscale(100%) opacity(0.5);
}
.player-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0px 5px;
      border-bottom: 1px solid #e5e5e5;
    }

    .player-info {
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .player-name {
      margin: 0;
      font-weight: 600;
      font-size: 14px!important;
      color: black!important;
    }

    .player-details {
      font-size: 10px!important;
      color: #666;
      margin-bottom: 0px!important;
    }

    .add-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 30px;
      height: 30px;
      background-color: #28a745;
      color: white;
      border-radius: 50%;
      font-size: 16px;
      border: none;
      cursor: pointer;
    }

    

    .player-number {
      font-size: 25px;
      font-weight: 100;
      color: darkgrey;
    }

    /* Example CSS to distinguish selected and unselected rows */
.player-row.selected {
  background-color: #d3f9d8;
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
    <hr>
    <h2 class="py-2 px-2">Schedule Match</h2><hr>

    <div class="d-flex">
        <div class="col-4">
          <div id="team-selector1" data-name="" class="team-selector headshot headshot-1" style="background-image: url('images/select-team.webp'), linear-gradient(to bottom left, #E8F9FF, #FBFBFB);"></div>
          <p id="selected-team1-name" name="team1-name" style="text-align: center;"></p>
          <input type="hidden" id="selected-team1-id" name="team1-id">
        </div>
        <div class="col-4" style="display: flex; flex-wrap: wrap; align-content: center;"><hr class="hr-text" data-content="VS"></div>
        <div class="col-4">
          <div id="team-selector2" data-name="" class="team-selector headshot headshot-2" style="float: inline-end; background-image: url('images/select-team.webp'), linear-gradient(to bottom left, #FBFBFB, #E8F9FF);"></div>
          <p id="selected-team2-name" name="team2-name" style="text-align: center;"></p>
          <input type="hidden" id="selected-team2-id" name="team2-id">
        </div>
        
    </div>
    <!-- Coffee Grid --> 
    <div style=" margin-bottom: 60px">
     
      <div class="coffee-card col-12">        
        <div class="card-body d-flex" style="padding: 0px;">
           <!-- Players Container -->
          <div class="container mt-3">
            <!-- Row for Players -->
              <div class="d-flex">
                <!-- Left Column -->
                <div id="player-container1" class="col-6" style="border-right: 1px grey dotted;">
                  
                </div>

                <!-- Right Column -->
                <div id="player-container2" class="col-6" style="border-left: 1px grey dotted;">
                  
                </div>
                
              </div>              
          </div>          
        </div>
      </div>
      <div class="coffee-card col-12 mt-3 mb-5">
        <div id="start-match-container" style="display: none; padding: 15px;">
          <button id="start-match-btn" class="btn btn-success btn-sm" >Start Match</button>
        </div>

        <div id="warning-message" style="display: none; color: red;">
          Please select 11 players for both teams.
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

<!-- Single Modal -->
<div class="modal fade" id="teamModal" tabindex="-1" aria-labelledby="teamModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="teamModalLabel">Select a Team</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row" id="modal-options">
        <?php  foreach($teams as $team) {  
            $teamId = $team['id'];
        ?> 
          <div class="col-4">
            <div class="team-option" data-id="<?php echo $team['id']; ?>" data-name="<?php echo $team['team_name']; ?>" data-image="<?php echo $base_url2.'teams/'.$team['image2']; ?>">
              <img src="<?php echo $base_url2.'teams/'.$team['image2']; ?>" alt="<?php echo $team['team_name']; ?>" class="img-fluid">
              <p><?php echo $team['team_name']; ?></p>
            </div>
          </div>
        <?php } ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal for displaying team and player details -->
<div class="modal fade" id="startMatchModal" tabindex="-1" aria-labelledby="startMatchModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="startMatchModalLabel">Match Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="create_match.php">
          <h6>Team 1: <input id="team1-id" name="team1" type="hidden"><span id="t1-name"></span></h6>
          <div id="team1-players"></div>

          <h6>Team 2: <input id="team2-id" type="hidden" name="team2"><span id="t2-name"></span></h6>
          <div id="team2-players"></div>

          <div class="d-flex" style="gap: 10px;">
            <div class="form-floating mb-1 mt-2">
              <input type="number" class="form-control" min="1" id="overs" name="overs" placeholder="Enter Overs" required />
              <label for="overs">Enter Overs</label>
            </div>
            <div class="form-floating mb-1 mt-2">
              <input type="text" class="form-control" id="bowler_quota" name="bowler_quota" placeholder="Enter Bowler Quota" required />
              <label for="bowler_quota">Enter Bowler Quota</label>
            </div>
          </div>
          <!-- Label for all dynamically generated boxes -->
          <div id="boxesLabel" class="mt-1" style="display: none;">
            <h6>Select Powerplay Overs</h6>
          </div>

          <!-- Container for dynamically added boxes -->
          <div id="boxesContainer" class="mt-1 d-flex" style="gap: 5px;"></div>
          <div>
            <input id="selectedOvers" name="powerplayOvers" type="hidden"/>
          </div>
          <div class="d-flex" style="gap: 10px;">
            <!-- Floating label input for Date -->
            <div class="form-floating mb-3" style="width: 100%">
              <input type="date" class="form-control" id="date" name="date" required />
              <label for="date">Select Date</label>
            </div>

            <!-- Floating label input for Time -->
            <div class="form-floating mb-3" style="width: 100%">
              <input type="time" class="form-control" id="time" name="time" required />
              <label for="time">Select Time</label>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
        </form>
      </div>
      
    </div>
  </div>
</div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  // document.addEventListener("DOMContentLoaded", function () {
  //   const myModal = new bootstrap.Modal(document.getElementById('startMatchModal'));
  //   myModal.show();
  // });
</script>
  <script>
  document.addEventListener("DOMContentLoaded", () => {
  const headshots = document.querySelectorAll(".team-selector");
  const teamModal = new bootstrap.Modal(document.getElementById("teamModal"));
  const teamOptions = document.querySelectorAll(".team-option");

  let activeHeadshot = null;
  let selectedTeams = [];  // Array to track the selected teams

  // Get the input fields for storing team names and IDs
  const team1NameInput = document.getElementById("selected-team1-name");
  const team1IdInput = document.getElementById("selected-team1-id");
  const team2NameInput = document.getElementById("selected-team2-name");
  const team2IdInput = document.getElementById("selected-team2-id");

  // Function to fetch and display players when team_id is set
  function fetchPlayers(teamId, containerId) {
    if (teamId && teamId !== "null") {  // Check if team ID is set and not null
      // AJAX request to fetch players by team_id
      fetch(`get_players.php?team_id=${teamId}`)
        .then(response => response.json())
        .then(data => {
          const playerContainer = document.getElementById(containerId);
          playerContainer.innerHTML = ''; // Clear existing players before appending new ones

          // Add "Playing 11" heading if players are found
          if (data.players && data.players.length > 0) {
            const heading = document.createElement("h5");
            heading.textContent = "Playing 11"; // Create the heading
            playerContainer.appendChild(heading); // Append it to the container

            // Add <hr class="m-1"> below the heading
            const hr = document.createElement("hr");
            hr.classList.add("m-1");
            playerContainer.appendChild(hr); // Append the horizontal line

            data.players.forEach((player, index) => {
              // Create the player row structure
              const playerRow = document.createElement("div");
              playerRow.classList.add("player-row");
              playerRow.setAttribute("data-player-id", player.id);
              playerRow.setAttribute("data-player-name", player.full_name);

              const playerInfo = document.createElement("div");
              playerInfo.classList.add("player-info");

              const playerNumber = document.createElement("span");
              playerNumber.classList.add("player-number");
              playerNumber.textContent = index + 1; // Numbering players

              const playerDetails = document.createElement("div");

              const playerName = document.createElement("p");
              playerName.classList.add("player-name");
              playerName.classList.add("mt-1");
              playerName.textContent = player.full_name; // Player name

              const playerDetailText = document.createElement("p");
              playerDetailText.classList.add("player-details");
              playerDetailText.textContent = `${player.role} `; 

              playerDetails.appendChild(playerName);
              playerDetails.appendChild(playerDetailText);

              playerInfo.appendChild(playerNumber);
              playerInfo.appendChild(playerDetails);

              const addButton = document.createElement("button");
              addButton.classList.add("add-btn");
              addButton.textContent = "+";

              playerRow.appendChild(playerInfo);
              playerRow.appendChild(addButton);

              playerContainer.appendChild(playerRow); // Append the player row to the container
            });
          } else {
            playerContainer.innerHTML = "<p>No players found for this team.</p>";
          }
        })
        .catch(error => {
          console.error("Error fetching players:", error);
        });
    }
  }
  // Open modal and set active headshot
  headshots.forEach((headshot) => {
    headshot.addEventListener("click", () => {
      activeHeadshot = headshot; // Keep track of the clicked selector
      teamModal.show();
      
      // Enable all options when opening modal
      teamOptions.forEach(option => {
        option.classList.remove("disabled");
        option.style.pointerEvents = "auto"; // Ensure all options are clickable
        const badge = option.querySelector(".selected-badge");
        if (badge) {
          badge.remove(); // Remove badge if any before re-enabling
        }
      });

      // Disable selected teams
      disableSelectedTeams();
    });
  });

  // Handle team selection
  teamOptions.forEach((option) => {
    option.addEventListener("click", () => {
      const teamName = option.getAttribute("data-name");
      const teamImage = option.getAttribute("data-image");
      const teamId = option.getAttribute("data-id");

      if (activeHeadshot) {
        // Update the background image and name of the active headshot
        activeHeadshot.style.backgroundImage = `url('${teamImage}'), linear-gradient(to bottom left, #fff, #fff)`;
        activeHeadshot.setAttribute("data-name", teamName);

        // Add the selected team to the selectedTeams array
        selectedTeams.push(teamName);

        // Mark the selected team with a badge
        const badge = document.createElement("span");
        badge.classList.add("badge", "selected-badge");
        badge.textContent = "Selected";

        option.appendChild(badge); // Add the badge over the team image

        // Close the modal
        teamModal.hide();

        // Set the selected team name and ID to the respective input fields
        if (activeHeadshot.id === "team-selector1") {
          team1NameInput.textContent = teamName;  // Set the team name for Team 1
          team1IdInput.value = teamId;      // Set the team ID for Team 1
          
          // Call fetchPlayers for Team 1 after selection
          fetchPlayers(teamId, "player-container1");
        } else if (activeHeadshot.id === "team-selector2") {
          team2NameInput.textContent = teamName;  // Set the team name for Team 2
          team2IdInput.value = teamId;      // Set the team ID for Team 2
          
          // Call fetchPlayers for Team 2 after selection
          fetchPlayers(teamId, "player-container2");
        }        
      }

      // Disable the selected option
      option.classList.add("disabled");
      option.style.pointerEvents = "none"; // Disable click on this option
      disableSelectedTeams();
    });
  });

  // Function to disable already selected teams in the modal
  function disableSelectedTeams() {
    teamOptions.forEach(option => {
      const teamName = option.getAttribute("data-name");
      if (selectedTeams.includes(teamName)) {
        option.classList.add("disabled");
        option.style.pointerEvents = "none"; // Disable clicking on already selected team
        const badge = option.querySelector(".selected-badge");
        if (!badge) {
          // Add the badge if it's not already there
          const badge = document.createElement("span");
          badge.classList.add("badge", "selected-badge");
          badge.textContent = "Selected";
          option.appendChild(badge);
        }
      } else {
        // Re-enable the team if it's not selected
        const badge = option.querySelector(".selected-badge");
        if (badge) {
          badge.remove(); // Remove the badge if the team is not selected anymore
        }
        option.classList.remove("disabled");
        option.style.pointerEvents = "auto"; // Re-enable clicking on unselected teams
      }
    });
  }

  // Track team changes (if a team is selected in one selector, it's free again for another)
  headshots.forEach((headshot) => {
    headshot.addEventListener("click", () => {
      // Check if a team has been selected in the active headshot
      const selectedTeam = headshot.getAttribute("data-name");
      if (selectedTeam && selectedTeams.includes(selectedTeam)) {
        // If the user changed their team, remove it from selectedTeams
        freeUpTeam(selectedTeam);
      }
    });
  });

  // Function to free up the selected team when the user changes their selection
  function freeUpTeam(teamName) {
    // Remove team from selectedTeams array
    const index = selectedTeams.indexOf(teamName);
    if (index !== -1) {
      selectedTeams.splice(index, 1);
    }

    // Re-enable the team in the modal options
    disableSelectedTeams();
  }
});

</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
  // Select the container that holds the dynamically generated player rows
  const playerContainer1 = document.getElementById("player-container1");
  const playerContainer2 = document.getElementById("player-container2");
  const startButtonContainer = document.getElementById("start-match-container"); // Container for the start button
  const warningMessageContainer = document.getElementById("warning-message"); // Container for warning message
  const startMatchBtn = document.getElementById("start-match-btn");
  let selectedPlayersTeam1 = 0; // Counter for selected players in team 1
  let selectedPlayersTeam2 = 0; // Counter for selected players in team 2
  let selectedPlayersIdsTeam1 = []; // Array to store selected player IDs for team 1
  let selectedPlayersIdsTeam2 = []; // Array to store selected player IDs for team 2
  let selectedPlayersNameTeam1 = []; // Array to store selected player IDs for team 1
  let selectedPlayersNameTeam2 = [];

  // Independent function to handle player selection
  function togglePlayerSelection(button, team) {
    const playerRow = button.closest(".player-row"); // Get the parent player row
    const isSelected = playerRow.classList.contains("selected");
    const playerId = playerRow.getAttribute("data-player-id"); // Assuming each player row has a data-player-id attribute
    const playerName = playerRow.getAttribute("data-player-name"); // Assuming each player row has a data-player-id attribute

    // Toggle the selection state
    if (isSelected) {
      // Unselect the row (change background and button text)
      playerRow.classList.remove("selected");
      playerRow.style.backgroundColor = ""; // Remove the background color
      button.textContent = "+";
      button.style.backgroundColor = "#28a745";
      button.style.fontWeight = "bold"; // Change button text to "+"
      enableOtherPlayers(team); // Enable the other players if the selected count goes below 2

      // Update the selected players count
      if (team === 1) {
        selectedPlayersTeam1--;
        selectedPlayersIdsTeam1 = selectedPlayersIdsTeam1.filter(id => id !== playerId); // Remove player ID from team 1
        selectedPlayersnameTeam1 = selectedPlayersnameTeam1.filter(id => id !== playerName);
      } else if (team === 2) {
        selectedPlayersTeam2--;
        selectedPlayersIdsTeam2 = selectedPlayersIdsTeam2.filter(id => id !== playerId); // Remove player ID from team 2
        selectedPlayersnameTeam2 = selectedPlayersnameTeam2.filter(id => id !== playerName);
      }
    } else {
      // Select the row (change background and button text)
      playerRow.classList.add("selected");
      playerRow.style.backgroundColor = "#d3f9d8"; // Change the background color (you can customize this)
      button.textContent = "-";
      button.style.backgroundColor = "#FA8072";
      button.style.fontWeight = "bold";

      // Update the selected players count
      if (team === 1) {
        selectedPlayersTeam1++;
        selectedPlayersIdsTeam1.push(playerId); // Add player ID to team 1
      } else if (team === 2) {
        selectedPlayersTeam2++;
        selectedPlayersIdsTeam2.push(playerId); // Add player ID to team 2
      }

      // Disable other players if the selected count reaches 2
      if (team === 1 && selectedPlayersTeam1 === 11) {
        disableOtherPlayers(playerContainer1, 1);
      } else if (team === 2 && selectedPlayersTeam2 === 11) {
        disableOtherPlayers(playerContainer2, 2);
      }
    }

    // Show or hide the "Start Match" button and warning message based on selected players
    toggleStartButton();
    toggleWarningMessage();
  }

  // Function to disable all other unselected players in the team
  function disableOtherPlayers(container, team) {
    const rows = container.querySelectorAll(".player-row");
    rows.forEach(row => {
      const button = row.querySelector(".add-btn");
      const isSelected = row.classList.contains("selected");
      if (!isSelected) {
        button.disabled = true; // Disable the button
        row.style.opacity = "0.5"; // Optionally, reduce opacity to show it's disabled
      }
    });
  }

  // Function to enable all other players when the selected player count drops below 2
  function enableOtherPlayers(team) {
    let container;
    if (team === 1) {
      container = playerContainer1;
    } else if (team === 2) {
      container = playerContainer2;
    }

    const rows = container.querySelectorAll(".player-row");
    rows.forEach(row => {
      const button = row.querySelector(".add-btn");
      button.disabled = false; // Enable the button
      row.style.opacity = "1"; // Reset opacity to full
    });
  }

  // Function to toggle the "Start Match" button visibility
  function toggleStartButton() {
    if (selectedPlayersTeam1 === 11 && selectedPlayersTeam2 === 11) {
      startButtonContainer.style.display = "block"; // Show the start match button
    } else {
      startButtonContainer.style.display = "none"; // Hide the start match button
    }
  }

  // Function to toggle the warning message visibility
  function toggleWarningMessage() {
    if (selectedPlayersTeam1 < 11 || selectedPlayersTeam2 < 11) {
      warningMessageContainer.style.display = "block"; // Show warning message
    } else {
      warningMessageContainer.style.display = "none"; // Hide warning message
    }
  }

  // Event delegation for Team 1 (player-container1)
  playerContainer1.addEventListener("click", function (e) {
    if (e.target && e.target.classList.contains("add-btn")) {
      togglePlayerSelection(e.target, 1); // Pass team 1 identifier
    }
  });

  // Event delegation for Team 2 (player-container2)
  playerContainer2.addEventListener("click", function (e) {
    if (e.target && e.target.classList.contains("add-btn")) {
      togglePlayerSelection(e.target, 2); // Pass team 2 identifier
    }
  });

  // Handle the "Start Match" button click
  startMatchBtn.addEventListener("click", function () {
    // Populate modal with team and player data
    document.getElementById("team1-id").value = document.getElementById("selected-team1-id").value; // Example Team 1 ID, replace with actual ID
    document.getElementById("team2-id").value = document.getElementById("selected-team2-id").value; // Example Team 2 ID, replace with actual ID

    document.getElementById("t1-name").textContent = document.getElementById("selected-team1-name").textContent;
    document.getElementById("t2-name").textContent = document.getElementById("selected-team2-name").textContent;

    // Populate selected players for Team 1
    const team1PlayersList = document.getElementById("team1-players");
    team1PlayersList.innerHTML = ''; // Clear previous list

    // Create a textarea to hold all player IDs, comma-separated
    const textArea = document.createElement("textarea");
    textArea.value = selectedPlayersIdsTeam1.join(","); // Add all player IDs as a comma-separated string
    textArea.readOnly = true;
    textArea.setAttribute("name", "team1PlayerIds");
    textArea.setAttribute("hidden", "");

    // Append the textarea to the container
    team1PlayersList.appendChild(textArea);

    // Populate selected players for Team 2
    const team2PlayersList = document.getElementById("team2-players");
    team2PlayersList.innerHTML = ''; // Clear previous list

    // Create a textarea to hold all player IDs, comma-separated
    const textArea2 = document.createElement("textarea");
    textArea2.value = selectedPlayersIdsTeam2.join(","); // Add all player IDs as a comma-separated string
    textArea2.readOnly = true;
    textArea2.setAttribute("name", "team2PlayerIds");
    textArea2.setAttribute("hidden", "");
    // Append the textarea to the container
    team2PlayersList.appendChild(textArea2);

    // Show the modal
    const modal = new bootstrap.Modal(document.getElementById("startMatchModal"));
    modal.show();
  });
});

</script>
<script>
  document.getElementById('overs').addEventListener('input', function (e) {
    const overs = parseInt(e.target.value, 10); // Get the number of overs entered
    const boxesLabel = document.getElementById('boxesLabel');
    const boxesContainer = document.getElementById('boxesContainer');
    const selectedOversInput = document.getElementById('selectedOvers');
    let selectedOvers = [];

    // Clear any existing boxes
    boxesContainer.innerHTML = '';

    if (!isNaN(overs) && overs > 0) {
      boxesLabel.style.display = 'block'; // Show the label if overs > 0

      // Generate the specified number of boxes
      for (let i = 1; i <= overs; i++) {
        // Create a new box element
        const box = document.createElement('div');
        box.className = 'box mb-2'; // Add Bootstrap margin for spacing
        box.style.border = '1px solid #ccc';
        box.style.padding = '10px';
        box.style.borderRadius = '4px';
        box.style.backgroundColor = '#f8f9fa';
        box.style.cursor = 'pointer';

        // Add label inside the box
        const label = document.createElement('span');
        label.textContent = `${i}`;
        label.style.fontWeight = 'bold';

        // Append label to the box
        box.appendChild(label);

        // Add click event to select/deselect boxes
        box.addEventListener('click', function () {
          if (box.style.backgroundColor === 'rgb(0, 123, 255)') {
            // If box is already selected, unselect it
            box.style.backgroundColor = '#f8f9fa';
            box.style.color = '#000';
            selectedOvers = selectedOvers.filter(overs => overs !== i);
          } else {
            // If box is not selected, select it
            box.style.backgroundColor = 'rgb(0, 123, 255)'; // Bootstrap primary color
            box.style.color = '#fff';
            selectedOvers.push(i);
          }
          // Update the selected overs input with selected overs in a comma-separated format
          selectedOversInput.value = selectedOvers.join(',');
        });

        // Append box to the container
        boxesContainer.appendChild(box);
      }
    } else {
      boxesLabel.style.display = 'none'; // Hide the label if input is invalid
    }
  });
</script>
<script>
  window.onload = function() {
    const currentDate = new Date();

    // Set the current date in yyyy-mm-dd format (e.g., 2025-01-28)
    const formattedDate = currentDate.toISOString().split('T')[0];
    document.getElementById('date').value = formattedDate; // Set current date

    // Set the current time in hh:mm format (e.g., 14:30)
    const currentTime = currentDate.toTimeString().split(' ')[0].substring(0, 5);
    document.getElementById('time').value = currentTime; // Set current time

    // Disable the ability to select past dates
    document.getElementById('date').setAttribute('min', formattedDate);

    // Disable the ability to select times before the current time
    const currentDateTime = currentDate.toISOString(); // Get the current date and time in ISO format
    const currentDateTimeForTimeInput = currentDateTime.split('T')[1].substring(0, 5); // Extract the time portion
    document.getElementById('time').setAttribute('min', currentDateTimeForTimeInput);
  };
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
