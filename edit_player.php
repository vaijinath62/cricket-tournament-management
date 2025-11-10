<?php
// Check if the registration was successful
if (isset($_GET['success']) && $_GET['success'] == 'true') {
    $successMessage = "Player registered successfully!";
}
// Include the database configuration file
include('db_config.php');
// Check if the 'id' is passed in the URL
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
    }

    .menu-item {
      /* text-align: center; */
      font-size: 0.8rem;
      color: #fff;
      border-radius: 10px;
      padding: 5px 5px;
      background: grey;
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

    /* Header Section */
    .location {
      font-size: 0.9rem;
      color: #555;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .search-bar {
      position: relative;
      margin-top: 15px;
    }

    .search-bar input {
      width: 100%;
      padding: 12px 45px 12px 15px;
      border: none;
      border-radius: 10px;
      background: linear-gradient(to bottom, #f5f5f5, #e8e8e8);
      box-shadow: inset 0 3px 6px rgba(0, 0, 0, 0.1);
      font-size: 0.9rem;
    }

    .search-bar .fa-magnifying-glass {
      position: absolute;
      top: 50%;
      right: 15px;
      transform: translateY(-50%);
      font-size: 1.2rem;
      color: #1877f2;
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
        </div>

        <!-- Menu Bar -->
        <div class="menu-bar">
            <div class="menu-item">
                <!-- <i class="fa fa-home"></i> -->
                <a href="index.php" style="color: #fff; text-decoration: none;"><div>Home</div></a>
            </div>
            <div class="menu-item">
                <!-- <i class="fa fa-coffee"></i> -->
                <a href="teams.php" style="color: #fff; text-decoration: none;"><div>Teams</div></a>
            </div>
            <div class="menu-item active">
                <!-- <i class="fa fa-shopping-cart"></i> -->
                <a href="player_list.php" style="color: #fff; text-decoration: none;"><div>Players</div></a>
            </div>
            <div class="menu-item">
                <!-- <i class="fa fa-user"></i> -->
                <a href="points.php" style="color: #fff; text-decoration: none;"><div>Points Table</div></a>
            </div>
            <div class="menu-item">
                <!-- <i class="fa fa-user"></i> -->
                <a href="schedule.php" style="color: #fff; text-decoration: none;"><div>Schedule</div></a>
            </div>
            <div class="menu-item">
                <!-- <i class="fa fa-user"></i> -->
                <a href="results.php" style="color: #fff; text-decoration: none;"><div>Results</div></a>
            </div>
        </div>
    </div>
    <div style="padding: 15px;">
    <!-- Promo Banner -->
    <div class="promo-banner" style="background-image: url('images/poster.png'); background-size: cover; background-position: center center;">
      <!-- <div class="promo-label"></div> -->
      <h2 style="color: transparent;">Buy one get one FREE</h2>
      <!-- <img src="images/poster.png" alt="Coffee"> -->
    </div><hr>
    <h2 style="color: darkcyan;"><b>Edit Player Information</b></small></h2>
    <!-- Categories -->
     <hr>
    
<form action="register_player.php" method="POST" enctype="multipart/form-data" style="margin-bottom: 70px;">
  <!-- Aadhar Number -->
  <div class="form-floating mb-3">
    <input 
      type="text" class="form-control" id="aadharNo" name="aadharNo" placeholder="Enter Aadhar Number" required minlength="12" maxlength="12" 
      pattern="\d+" title="Only numbers are allowed" value="<?php echo $player['aadhar_no']; ?>" onkeyup="checkAadhar(this.value)">
    <label for="aadharNo">Aadhar Number</label>
    <small id="aadharFeedback" class="text-danger" style="display: none;">Aadhar number already exists!</small>
  </div>

  <!-- Full Name -->
  <div class="form-floating mb-3">
    <input hidden name="player_id" value="<?php echo $player['id']; ?>">
    <input 
      type="text" class="form-control" id="fullName" name="fullName" placeholder="Enter Full Name" 
      value="<?php echo $player['full_name']; ?>" required>
    <label for="fullName">Full Name</label>
  </div>

  <!-- Jersey Number -->
  <div class="form-floating mb-3">
    <input 
      type="number" class="form-control" id="jerseyNo" name="jersey_no" placeholder="Enter Jersey Number" 
      value="<?php echo $player['jersey_no']; ?>" required>
    <label for="jerseyNo">Jersey Number</label>
  </div>

  <div class="form-floating mb-3">
      <input type="number" class="form-control" id="base_price" name="base_price" placeholder="Enter Base Price" value="<?php echo $player['base_price']; ?>" required>
      <label for="base_price">Base Price</label>
  </div>

  <!-- Mobile -->
  <div class="form-floating mb-3">
    <input 
      type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile Number" required minlength="10" maxlength="10" pattern="\d+" title="Only numbers are allowed" 
      value="<?php echo $player['mobile']; ?>" onkeyup="checkMobile(this.value)">
    <label for="mobile">Mobile</label>
    <small id="mobileFeedback" class="text-danger" style="display: none;">Mobile number already exists!</small>
  </div>

  <!-- Village -->
  <div class="form-floating mb-3">
    <input 
      type="text" class="form-control" id="village" name="village" placeholder="Enter Village Name" 
      value="<?php echo $player['village']; ?>" required>
    <label for="village">Village</label>
  </div>

  <!-- Taluka -->
  <div class="form-floating mb-3">
    <input 
      type="text" class="form-control" id="taluka" name="taluka" placeholder="Enter Taluka Name" 
      value="<?php echo $player['taluka']; ?>" required>
    <label for="taluka">Taluka</label>
  </div>

  <!-- District -->
  <div class="form-floating mb-3">
    <input 
      type="text" class="form-control" id="district" name="district" placeholder="Enter District Name" 
      value="<?php echo $player['district']; ?>" required>
    <label for="district">District</label>
  </div>

  <!-- Role -->
<div class="form-floating mb-3">
  <select class="form-select" id="role" name="role" required onchange="showSubRoleOptions(this.value)">
    <option value="" disabled selected>Select Role</option>
    <option value="Batsman" <?php echo ($player['role'] == 'Batsman') ? 'selected' : ''; ?>>Batsman</option>
    <option value="Bowler" <?php echo ($player['role'] == 'Bowler') ? 'selected' : ''; ?>>Bowler</option>
    <option value="All-Rounder" <?php echo ($player['role'] == 'All-Rounder') ? 'selected' : ''; ?>>All-Rounder</option>
    <option value="Wicket-Keeper" <?php echo ($player['role'] == 'Wicket-Keeper') ? 'selected' : ''; ?>>Wicket Keeper</option>
  </select>
  <label for="role">Role</label>
</div>

<!-- Sub-Role -->
<div id="sub-role-container" class="form-floating mb-3" style="display: <?php echo ($player['role']) ? 'block' : 'none'; ?>;">
  <select class="form-select" id="sub-role" name="sub_role" required>
    <!-- Sub-role options will be dynamically added here based on role -->
    <?php 
      if ($player['role'] == 'Batsman') {
        echo '<option value="Right-Hand-Batsman" ' . ($player['sub_role'] == 'Right-Hand-Batsman' ? 'selected' : '') . '>Right-Hand-Batsman</option>';
        echo '<option value="Left-Hand-Batsman" ' . ($player['sub_role'] == 'Left-Hand-Batsman' ? 'selected' : '') . '>Left-Hand-Batsman</option>';
      } elseif ($player['role'] == 'Bowler') {
        echo '<option value="Fast-Bowler" ' . ($player['sub_role'] == 'Fast-Bowler' ? 'selected' : '') . '>Fast</option>';
        echo '<option value="Medium-Pacer" ' . ($player['sub_role'] == 'Medium-Pacer' ? 'selected' : '') . '>Medium-Pacer</option>';
        echo '<option value="Off-Spinner" ' . ($player['sub_role'] == 'Off-Spinner' ? 'selected' : '') . '>Off-Spinner</option>';
        echo '<option value="Leg-Spinner" ' . ($player['sub_role'] == 'Leg-Spinner' ? 'selected' : '') . '>Leg-Spinner</option>';
      } elseif ($player['role'] == 'All-Rounder') {
        echo '<option value="Batting All-Rounder" ' . ($player['sub_role'] == 'Batting All-Rounder' ? 'selected' : '') . '>Batting All-Rounder</option>';
        echo '<option value="Bowling All-Rounder" ' . ($player['sub_role'] == 'Bowling All-Rounder' ? 'selected' : '') . '>Bowling All-Rounder</option>';
      } elseif ($player['role'] == 'Wicket-Keeper') {
        echo '<option value="Primary Wicket Keeper" ' . ($player['sub_role'] == 'Primary Wicket Keeper' ? 'selected' : '') . '>Primary Wicket Keeper</option>';
        echo '<option value="Backup Wicket Keeper" ' . ($player['sub_role'] == 'Backup Wicket Keeper' ? 'selected' : '') . '>Backup Wicket Keeper</option>';
      }
    ?>
  </select>
  <label for="sub-role">Sub-Role</label>
</div>


  <!-- Birth Date -->
  <div class="form-floating mb-3">
    <input 
      type="date" class="form-control" id="birthDate" name="birthDate" placeholder="Enter Birth Date" 
      value="<?php echo $player['birth_date']; ?>" required>
    <label for="birthDate">Birth Date</label>
  </div>

  <!-- Upload Photo -->
  <div class="form-floating mb-3">
    <input 
      type="file" class="form-control" id="photo" name="photo" accept="image/*">
    <label for="photo">Upload Photo</label>
  </div>

  <!-- Upload Aadhar Copy -->
  <div class="form-floating mb-3">
    <input 
      type="file" class="form-control" id="aadharCopy" name="aadharCopy" accept="application/pdf,image/*">
    <label for="aadharCopy">Upload Aadhar Copy</label>
  </div>

  <!-- Submit Button -->
  <button 
    type="submit" id="registerButton" name="update" class="btn btn-primary">
    Update Player
  </button>
</form>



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
         function checkAadhar(aadharNo) {
            if (aadharNo.length > 0) {
               const xhr = new XMLHttpRequest();
               xhr.open("POST", "validate_input.php", true);
               xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
               xhr.onreadystatechange = function () {
               if (xhr.readyState === 4 && xhr.status === 200) { console.log(xhr.responseText);
                  const response = JSON.parse(xhr.responseText);
                  const feedback = document.getElementById("aadharFeedback");
                  const registerButton = document.getElementById("registerButton");
                  if (response.exists) {
                     feedback.style.display = "block";
                     registerButton.style.display = "none";
                  } else {
                     feedback.style.display = "none";
                     registerButton.style.display = "block";
                  }
               }
               };
               xhr.send("type=aadhar&aadharNo=" + aadharNo);
            }
         }

         function checkMobile(mobile) {
            if (mobile.length > 0) {
               const xhr = new XMLHttpRequest();
               xhr.open("POST", "validate_input.php", true);
               xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
               xhr.onreadystatechange = function () {
               if (xhr.readyState === 4 && xhr.status === 200) { 
                  const response = JSON.parse(xhr.responseText);
                  const feedback = document.getElementById("mobileFeedback");
                  const registerButton = document.getElementById("registerButton");
                  if (response.exists) {
                     feedback.style.display = "block";
                     registerButton.style.display = "none";
                  } else {
                     feedback.style.display = "none";
                     registerButton.style.display = "block";
                  }
               }
               };
               xhr.send("type=mobile&mobile=" + mobile);
            }
         }
         </script>
<script>
function showSubRoleOptions(role) {
    const subRoleContainer = document.getElementById("sub-role-container");
    const subRoleSelect = document.getElementById("sub-role");

    // Clear previous options
    subRoleSelect.innerHTML = "";

    if (role === "Batsman") {
        subRoleSelect.innerHTML = `
            <option value="" disabled selected>Select Sub-Role</option>
            <option value="Right-Hand-Batsman">Right-Hand-Batsman</option>
            <option value="Left-Hand-Batsman">Left-Hand-Batsman</option>
        `;
    } else if (role === "Bowler") {
        subRoleSelect.innerHTML = `
            <option value="" disabled selected>Select Sub-Role</option>
            <option value="Fast-Bowler">Fast</option>
            <option value="Medium-Pacer">Medium-Pacer</option>
            <option value="Off-Spinner">Off-Spinner</option>
            <option value="Leg-Spinner">Leg-Spinner</option>
        `;
    } else if (role === "All-Rounder") {
        subRoleSelect.innerHTML = `
            <option value="" disabled selected>Select Sub-Role</option>
            <option value="Batting All-Rounder">Batting All-Rounder</option>
            <option value="Bowling All-Rounder">Bowling All-Rounder</option>
        `;
    } else if (role === "Wicket-Keeper") {
        subRoleSelect.innerHTML = `
            <option value="" disabled selected>Select Sub-Role</option>
            <option value="Primary Wicket Keeper">Primary Wicket Keeper</option>
            <option value="Backup Wicket Keeper">Backup Wicket Keeper</option>
        `;
    }

    // Show or hide the sub-role select box based on the role selected
    if (role) {
        subRoleContainer.style.display = "block";
    } else {
        subRoleContainer.style.display = "none";
    }
}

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
