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

    // Fetch player data from the database
    $stmt = $pdo->prepare("SELECT id, skill_name, skill_rating, additional_skills FROM player_skills WHERE player_id = :player_id");
    $stmt->execute([':player_id' => $player_id]);
    $player_skills = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
        <div class="coffee-grid" style="margin: 20px;">
            <div class="coffee-card row">
                <div class="col-4">
                    <span class="badge" style="position: absolute; padding: 5px 5px; font-size: 16px; color: white; background: green; left: 15px;">
                    <?php echo htmlspecialchars($player['jersey_no']); ?></span>
                    <img src="<?php echo htmlspecialchars($base_url.$player['photo']); ?>" class="img img-rounded img-fluid lazy-image" width="100%" style="border-radius: 20px;"/>
                    <!-- <img data-src="images/profile-img2.png" class="img img-rounded img-fluid lazy-image" width="100%" /> -->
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
                
                <div class="col-12" style="margin-bottom: 60px;">
                    <h4 style="text-align: left; margin-left: 10px;"><b>Skill</b></h4><hr>
                    <div class="">
                        <form class="row" action="skill_update.php" method="POST">
                          <input type="hidden" name="player_id" value="<?php echo htmlspecialchars($player['id']); ?>">
                          <?php foreach ($player_skills as $skill): ?>
                              <div class="col-6" >
                                  <div class="rating-stars mb-2" style="border: solid 1px darkcyan; padding: 5px;">
                                      <h6><button class="btn btn-info btn-sm edit-button" 
                                              type="button" 
                                              data-skill-id="<?php echo htmlspecialchars($skill['id']); ?>"
                                              data-skill-name="<?php echo htmlspecialchars($skill['skill_name']); ?>"
                                              data-skill-rating="<?php echo htmlspecialchars($skill['skill_rating']); ?>"
                                              style="float: inline-start; color: #fff;">
                                          <span class="fa fa-pencil" aria-hidden="true"></span>
                                      </button> 
                                      <b><?php echo htmlspecialchars($skill['skill_name']);?></b> <br>( <span class="rating-value">  <small>/</small>5</span> )</h6>
                                      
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
                                      <hr>
                                      <div>
                                        <p><?php echo htmlspecialchars($skill['additional_skills']);?></p>
                                      </div>
                                  </div>
                              </div>
                          <?php endforeach; ?>
                          <div class="col-12">
                            <h5 style="text-align:left">Add New Skill Set</h5>
                            <div id="input-rows">
                              <div class="row mb-3 align-items-end input-row">
                                  <div class="col-4">
                                      <div class="form-floating">
                                          <select class="form-select skill-name-select" name="skill_name[]" id="input1" aria-label="Skill Name">
                                              <option value="" selected>Select Skill</option>
                                              <option value="Batting">Batting</option>
                                              <option value="Bowling">Bowling</option>
                                              <option value="Fielding">Fielding</option>
                                              <option value="Keeping">Keeping</option>
                                              <option value="Captaincy">Captaincy</option>
                                          </select>
                                          <label for="input1">Skill Name</label>
                                      </div>                                      
                                  </div>
                                  <div class="col-4">
                                      <div class="form-floating">
                                          <input type="text" class="form-control" name="skill_rating[]" id="input2" placeholder="Rating">
                                          <label for="input2">Rating <small style="font-size: 12px;">Out Of 5</small></label>
                                      </div>
                                  </div>
                                  <div class="col-4">
                                      <button type="button" class="btn btn-success add-row"><i class="fas fa-plus"></i></button>
                                  </div>                                  
                              </div>

                            </div>
                          </div>
                          <button type="submit" name="submit" class="btn btn-warning" style="width: auto; margin-left: 10px;">Submit </button>
                        </form>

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

<!-- Modal HTML -->
<div class="modal fade" id="editSkillModal" tabindex="-1" aria-labelledby="editSkillModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editSkillModalLabel">Edit Skill</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="skillForm" action="vj.php" method="POST">
          <input type="hidden" id="modalSkillId" name="skill_id" >
          <input type="hidden" id="modalPlayerId" name="player_id" value="<?php echo htmlspecialchars($player['id']); ?>">

          <!-- Skill Name (displayed in the modal header) -->
          <h4 id="modalSkillName"></h4>

          <!-- Floating Label Input for Skill Rating -->
          <div id="modalSkillRating"></div>

          <!-- Checkboxes (dynamic based on skill) -->
          <div id="modalSkillCheckboxes" class="checkbox-container"></div>

          
          <div class="mt-3">
            <button type="submit" class="btn btn-primary">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.15/js/bootstrap-multiselect.min.js"></script>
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
    // document.addEventListener('DOMContentLoaded', function () {
    //     // Get the edit button
    //     const editButton = document.querySelector('.edit-button');

    //     // Add click event listener to the edit button
    //     editButton.addEventListener('click', function () {
    //         // Hide all rating stars blocks
    //         const ratingStars = document.querySelectorAll('.rating-block');
    //         const skillContainer = document.querySelectorAll('.skill-container');
    //         // skillContainer.style.display = 'block';

    //         ratingStars.forEach(starsBlock => {
    //             starsBlock.style.display = 'none';
                
    //         });

    //         skillContainer.forEach(skillBlock => {
    //           skillBlock.style.display = 'block';
                
    //         });
            


    //         // Show all hidden ratings
    //         const hiddenRatings = document.querySelectorAll('.hidden-rating');
    //         hiddenRatings.forEach(hiddenRating => {
    //             hiddenRating.style.display = 'block';
    //         });

    //         // Show all hidden ratings
    //         const hiddenRatingLabels = document.querySelectorAll('.hidden-rating-label');
    //         hiddenRatingLabels.forEach(hiddenRatingLabel => {
    //           hiddenRatingLabel.style.display = 'block';
    //         });
    //     });
    // });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputRowsContainer = document.getElementById('input-rows');

        // Event listener for adding new rows
        inputRowsContainer.addEventListener('click', function (event) {
            if (event.target.classList.contains('add-row') || event.target.closest('.add-row')) {
                const newRow = document.createElement('div');
                newRow.className = 'row mb-3 align-items-end input-row';
                newRow.innerHTML = `
                      <div class="col-4">
                          <div class="form-floating">
                              <select class="form-select skill-name-select" name="skill_name[]" id="input1" aria-label="Skill Name">
                                  <option value="" selected>Select Skill</option>
                                  <option value="Batting">Batting</option>
                                  <option value="Bowling">Bowling</option>
                                  <option value="Fielding">Fielding</option>
                                  <option value="Keeping">Keeping</option>
                                  <option value="Captaincy">Captaincy</option>
                              </select>
                              <label for="input1">Skill Name</label>
                          </div>                                      
                      </div>
                      <div class="col-4">
                          <div class="form-floating">
                              <input type="text" class="form-control" name="skill_rating[]" id="input2" placeholder="Rating">
                              <label for="input2">Rating <small style="font-size: 12px;">Out Of 5</small></label>
                          </div>
                      </div>
                      <div class="col-auto">
                          <button type="button" class="btn btn-danger remove-row"><i class="fas fa-minus"></i></button>
                      </div>                     
                  `;
                  
                inputRowsContainer.appendChild(newRow);
            }

            // Event listener for removing rows
            if (event.target.classList.contains('remove-row') || event.target.closest('.remove-row')) {
                const rowToRemove = event.target.closest('.input-row');
                rowToRemove.remove();
            }
        });
    });
</script>
<script>
   // When the "Edit" button is clicked, populate the modal with data and show the modal
   const editButtons = document.querySelectorAll('.edit-button');
    
    editButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            const skillId = button.getAttribute('data-skill-id');  // Get the unique skill ID
            const skillName = button.getAttribute('data-skill-name');  // Get the skill name
            const skillRating = button.getAttribute('data-skill-rating'); // Get the skill rating
            
            // Set the skill name and id in the modal
            document.getElementById('modalSkillName').innerText = skillName;
            document.getElementById('modalSkillId').value = skillId;
            
            
            // Dynamically generate options based on the skill name
              let options = [];

              switch(skillName) {
                  case 'Batting':
                      options = ['Batting', 'Opening Batting', 'Middle-order Batting', 'Finisher', 'Defensive Batting',
                       'Aggressive Batting', 'Shot Selection', 'Batting Technique', 'Footwork', 'Batting Stance', 'Timing', 'Placement', 'Running Between the Wickets', 
                       'Shot Placement', 'Back Foot Play', 'Front Foot Play', 'Pull Shot', 'Cut Shot', 'Sweep Shot', 'Reverse Sweep', 'Hook Shot', 'Cover Drive', 'Square Cut', 'Leg Glance', 
                       'Lower-order Batting' ];
                      break;
                  case 'Bowling':
                      options = ['Bowling', 'Fast Bowling', 'Spin Bowling', 'Off-spin', 'Leg-spin', 'Seam Bowling', 'Swing Bowling', 'Pace Bowling', 'Yorkers', 'Bouncers',
                       'Reverse Swing', 'Outswing', 'Inswing', 'Cutting', 'Slow Bowling', 'Fast Yorkers', 'Full-length Bowling', 'Bounce', 'Overarm Bowling', 'Underarm Bowling', 
                        'Bowling Speed', 'Bowling Accuracy', 'Bowling Variety', 'Bowling Line and Length', 'Defensive Bowling', 'Aggressive Bowling' ];
                      break;
                  case 'Fielding':
                      options = ['Fielding', 'Catches', 'Run-outs', 'Throwing', 'Diving', 'Slips Fielding', 'Mid-off', 'Mid-on', 'Deep Fielding', 'Slip Catching', 
                      'Close-in Fielding', 'High Catching' ];
                      break;
                  case 'Keeping':
                      options = ['Wicketkeeping', 'Stumpings', 'Catches', 'Throwing', 'Diving' ];
                      break;
                  case 'Captaincy':
                      options = ['Leadership', 'Communication Skills', 'Mental Toughness', 'Pressure Handling', 'Strategy', 'Decision Making', 'Adaptability',
                       'Teamwork', 'Game Awareness', 'Match Situations', 'Field Placement', 'Match Analysis', 'Tactical Awareness', 'Self-Confidence', 'Patience', 'Professionalism' ];
                      break;
                  // Add more cases for other skills as needed
                  default:
                      options = ['']; // Fallback options
                      break;
              }

              // Populate checkboxes for the skill
              const checkboxesContainer = document.getElementById('modalSkillCheckboxes');
              checkboxesContainer.innerHTML = '';  // Clear existing checkboxes

              options.forEach(function(option, index) {
                  const checkbox = document.createElement('div');
                  checkbox.classList.add('form-check');
                  checkbox.innerHTML = `
                      <input class="form-check-input"
                            style="margin-right: 10px;" 
                            type="checkbox" 
                            name="additional_skills[${skillName}][]" 
                            value="${option}" 
                            id="modal-${skillName}-${index + 1}">
                      <label class="form-check-label" 
                            for="modal-${skillName}-${index + 1}">
                          ${option}
                      </label>
                  `;
                  checkboxesContainer.appendChild(checkbox);
              });

            // Add a floating label input for skill rating
            const skillRatingContainer = document.getElementById('modalSkillRating');
            skillRatingContainer.innerHTML = ''; // Clear existing content
            const ratingInput = document.createElement('div');
            ratingInput.classList.add('form-floating');
            ratingInput.innerHTML = `
                <input type="text" 
                      class="form-control" 
                      id="modalSkillRatingInput" 
                      name="skill_rating" 
                      value="${skillRating}" 
                      placeholder="Enter Skill Rating" 
                      min="0" max="5" step="1">
                <label for="modalSkillRatingInput">Skill Rating (0-5)</label>
            `;
            skillRatingContainer.appendChild(ratingInput);

            // Show the modal
            const modal = new bootstrap.Modal(document.getElementById('editSkillModal'));
            modal.show();
        });
    });
    // Update textarea with selected checkboxes' values
    const skillCheckboxes = document.querySelectorAll('.skill-checkbox');
    skillCheckboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const textarea = checkbox.closest('.skill-container').querySelector('.skill-notes');
            const selectedValues = [];
            
            // Collect all checked checkboxes within the same skill-container
            checkbox.closest('.skill-container').querySelectorAll('.skill-checkbox:checked').forEach(function(checkedCheckbox) {
                selectedValues.push(checkedCheckbox.nextElementSibling.textContent.trim());
            });

            // Update textarea with selected checkbox values
            textarea.value = selectedValues.join(', ');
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
