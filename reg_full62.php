<?php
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
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shevgaon Sports</title>
    <link rel="icon" type="image/x-icon" href="images/favicon/favicon.ico">
    <!-- Open Graph Meta Tags -->
  <meta property="og:title" content="Shevgaon Cricket League 2025 (Season 1)">
  <meta property="og:description" content="Auction registrations started now..">
  <meta property="og:image" content="https://shevgaonsports.com/images/poster.png">
  <meta property="og:url" content="https://shevgaonsports.com/">
  <meta property="og:type" content="website">
  
  <!-- Fallback for other platforms -->
  <meta name="description" content="Shevgaon Cricket League 2025 (Season 1), Auction registrations started now..">
  
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/custom.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-8RD6GF3L70"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-8RD6GF3L70');
    </script>
    <style>
/* Default layout: flex to make items inline */
.navbar-nav {
  display: flex;           /* Align items inline */
  flex-wrap: wrap;         /* Allow items to wrap when necessary */
  margin: 0;
  padding: 0;
  justify-content: flex-start; /* Align to left */
}

/* Space between items */
.navbar-nav > li {
  list-style: none;
  margin-right: 15px;      /* Horizontal space between items */
}

/* On small screens (max-width: 768px), wrap items in a line without column view */
@media (max-width: 768px) {
  .navbar-nav {
    flex-wrap: wrap;        /* Allow items to wrap to next line */
    justify-content: flex-start; /* Align to left on small screens */
  }

  .navbar-nav > li {
    margin-right: 10px;     /* Horizontal space between items */
    width: auto;            /* Allow items to take their natural width */
    flex: 0 0 33%;          /* Force items to stay inline and wrap, with equal width */
  }
}
    .navbar-toggle .fa {
      font-size: 24px;
      color: white;
    }
        /* Custom highlight for active tab */
    .nav-tabs > li.active > a, 
    .nav-tabs > li.active > a:focus, 
    .nav-tabs > li.active > a:hover {
      background-color: darkcyan !important; /* Blue background */
      color: #fff !important;              /* White text */
      border: 1px solid #ddd;              /* Border for consistency */
    }

    .nav-tabs > li > a {
      color: darkcyan; /* Default tab color */
      /* border: 1px solid transparent; */
      border-radius: 4px 4px 0 0;
      padding: 5px 5px;
      /* margin-right: 10px;
      border-right: 1px solid;
      border-left: 1px solid;
      border-top: 1px solid; */
    }

    .nav-tabs > li > a:hover {
      background-color: #e6f7ff; /* Light blue on hover */
      color: #0056b3;            /* Darker blue text */
    }
    
    /* Circular WhatsApp Share Button */
    .whatsapp-share {
      position: fixed;
      left: 10px; /* Distance from the left edge */
      top: 90%; /* Center vertically */
      transform: translateY(-50%); /* Adjust for perfect centering */
      background-color: #25D366; /* WhatsApp green */
      color: white;
      width: 50px; /* Circle diameter */
      height: 50px; /* Circle diameter */
      border-radius: 50%; /* Make it circular */
      display: flex;
      justify-content: center;
      align-items: center;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
      text-decoration: none;
      font-size: 30px;
      z-index: 1000; /* Ensure it stays above other elements */
    }

    .whatsapp-share:hover {
      background-color: #1EBE5B; /* Darker WhatsApp green on hover */
    }

    /* FontAwesome Icon */
    .whatsapp-share i {
      margin: 0;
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

.mb-3 {
   margin-bottom: 20px;
}
    </style>
</head>
<body class="game_info" data-spy="scroll" data-target=".header">
    <!-- WhatsApp Share Button -->
  <a 
    id="whatsapp-share" 
    class="whatsapp-share" 
    target="_blank" 
    aria-label="Share on WhatsApp"
  >
    <i class="fa fa-whatsapp" style="color:white"></i>
  </a>
  
    <!-- Start of your header content -->
    <header style="position: relative; background-image: url('images/header-back.jpg'); background-size: cover; background-position: center center;">
        <div class="container">
            <div class="header-top">
                <div class="row desktop-nav">
                    <div class="col-md-3">
                        <div class="full">
                            <div class="logo">
                                <a href="index.php"><img src="images/logo2.png" alt="#" width="50%"/></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="full">
                            <div class="main-menu-section">
                                <div class="menu">
                                    <nav class="navbar navbar-inverse">
                                        <div class="navbar-header">
                                          <button 
                                            class="navbar-toggle collapsed" 
                                            type="button" 
                                            data-toggle="collapse" 
                                            data-target=".js-navbar-collapse" 
                                            aria-expanded="false"
                                            style="border: none; padding: 5px 5px; background-color: transparent;"
                                          >
                                            <span class="sr-only">Toggle navigation</span>
                                            <!-- Hamburger icon (three lines) -->
                                            <i class="fa fa-bars"></i>
                                            <!-- Cross icon (X) initially hidden -->
                                            <i class="fa fa-times" style="display: none;"></i>
                                          </button>
                                          <a class="navbar-brand" href="#" style="color: #fff;">Shevgaon Premier League</a>
                                        </div>
                                        <div class="collapse navbar-collapse js-navbar-collapse">
                                          <ul class="nav navbar-nav" style="margin-bottom: 25px;">
                                            <li class="active"><a href="index.php">Home</a></li>
                                            <li><a href="#">About</a></li>
                                            <li><a href="teams.php">Teams</a></li>
                                            <li><a href="player_list.php">Player List</a></li>
                                            <li><a href="index.php#schedule">Schedule</a></li>
                                            <li><a href="index.php#schedule">Points Table</a></li>
                                            <li><a href="#">Contact</a></li>
                                          </ul>
                                        </div>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- End of your header content -->
    <section style="margin-bottom: 60px;">
        <div class="container mt-5">
            <!-- Success Message -->
            <?php if (isset($successMessage)): ?>
            <div class="alert alert-success" id="successMessage">
                <?php echo $successMessage; ?>
            </div>
            <script>
                // Hide success message after 3 seconds
                setTimeout(function() {
                    $('#successMessage').fadeOut('slow');
                }, 3000);
            </script>
            <?php endif; ?>

            <h2 style="margin: 5px 0px 0px 0px; color: darkcyan;"><b>New Player Registration</b></h2>
            <!-- Your player list content here -->
            
            <form action="register_player.php" method="POST" enctype="multipart/form-data">
             <div class="">
               
                 <!-- Aadhar No -->
                 <div class="mb-3">
                  <span class="has-float-label">
                     <input type="text" class="form-control" id="aadharNo" name="aadharNo" placeholder="Enter Aadhar Number" required 
                     minlength="12" maxlength="12" pattern="\d+" title="Only numbers are allowed" onkeyup="checkAadhar(this.value)">
                     <label for="aadharNo">Aadhar Number</label>
                  </span>
                  <small id="aadharFeedback" style="color: red; display: none;">Aadhar number already exists!</small>
                  </div>
       
                 <!-- Full Name -->
                 <div class="mb-3">
                   <span class="has-float-label">
                     <input type="text" class="form-control" id="fullName" name="fullName" placeholder="Enter Full Name" required>
                     <label for="fullName">Full Name</label>
                   </span>
                 </div>

                 <!-- Full Name -->
                 <div class="mb-3">
                   <span class="has-float-label">
                     <input type="number" class="form-control" id="jerseyNo" name="jersey_no" placeholder="Enter Jersey Number" required>
                     <label for="jerseyNo">Jersey Number</label>
                   </span>
                 </div>

                 <!-- Full Name -->
                 <div class="mb-3">
                   <span class="has-float-label">
                     <input type="number" class="form-control" id="base_price" name="base_price" placeholder="Enter Base Price" required>
                     <label for="base_price">Base Price</label>
                   </span>
                 </div>
       
                 <!-- Mobile -->
                 <div class="mb-3">
                  <span class="has-float-label">
                     <input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile Number" required 
                     minlength="10" maxlength="10" pattern="\d+" title="Only numbers are allowed" onkeyup="checkMobile(this.value)">
                     <label for="mobile">Mobile</label>
                  </span>
                  <small id="mobileFeedback" style="color: red; display: none;">Mobile number already exists!</small>
                  </div>
       
                 <!-- Village -->
                 <div class="mb-3">
                   <span class="has-float-label">
                     <input type="text" class="form-control" id="village" name="village" placeholder="Enter Village Name" required>
                     <label for="village">Village</label>
                   </span>
                 </div>
       
                 <!-- Taluka -->
                 <div class="mb-3">
                   <span class="has-float-label">
                     <input type="text" class="form-control" id="taluka" name="taluka" placeholder="Enter Taluka Name" required>
                     <label for="taluka">Taluka</label>
                   </span>
                 </div>
       
                 <!-- District -->
                 <div class="mb-3">
                   <span class="has-float-label">
                     <input type="text" class="form-control" id="district" name="district" placeholder="Enter District Name" required>
                     <label for="district">District</label>
                   </span>
                 </div>
       
                 <!-- Role -->
                  <div class="mb-3">
                     <span class="has-float-label">
                        <select class="form-control" id="role" name="role" required onchange="showSubRoleOptions(this.value)">
                           <option value="" disabled selected>Select Role</option>
                           <option value="Batsman">Batsman</option>
                           <option value="Bowler">Bowler</option>
                           <option value="All-Rounder">All-Rounder</option>
                           <option value="Wicket-Keeper">Wicket Keeper</option>
                        </select>
                        <label for="role">Role</label>
                     </span>
                  </div>

                  <div id="sub-role-container" class="mb-3" style="display: none;">
                     <span class="has-float-label">
                        <select class="form-control" id="sub-role" name="sub_role" required>
                           <!-- Sub-role options will be dynamically added here -->
                        </select>
                        <label for="sub-role">Sub-Role</label>
                     </span>
                  </div>
       
                 <!-- Birth Date -->
                 <div class="mb-3">
                   <span class="has-float-label">
                     <input type="date" class="form-control" id="birthDate" name="birthDate" required>
                     <label for="birthDate">Birth Date</label>
                   </span>
                 </div>
       
                 <!-- Upload Photo -->
                 <div class="mb-3">
                   <span class="has-float-label">
                     <input type="file" class="form-control" id="photo" name="photo" accept="image/*" required>
                     <label for="photo">Upload Photo</label>
                   </span>
                 </div>
       
                 <!-- Upload Aadhar Copy -->
                 <div class="mb-3">
                   <span class="has-float-label">
                     <input type="file" class="form-control" id="aadharCopy" name="aadharCopy" accept="application/pdf,image/*" required>
                     <label for="aadharCopy">Upload Aadhar Copy</label>
                   </span>
                 </div>
       
               
             </div>
             <div class="">
               <button type="submit" id="registerButton" name="submit" style="display: block;     float: inline-end;" class="btn btn-primary">Register</button>
             </div>
             </form>
            

            


        </div>
    </section>
    <footer id="footer" class="footer">
        <div class="footer-bottom">
            <div class="container">
                <p>Copyright © 2025 by <a href="https://flairbyte.in/" target="_blank" style="color: skyblue">FlairByte Technologies</a></p>
            </div>
        </div>
    </footer>
 <!-- Include jQuery (required by DataTables) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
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

               // Show or hide the sub-role select box
               if (role) {
                  subRoleContainer.style.display = "block";
               } else {
                  subRoleContainer.style.display = "none";
               }
            }
         </script>
<!-- JavaScript to Dynamically Fetch Meta Tags and Update Link -->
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
    // jQuery to toggle icons
    $(document).ready(function () {
      $('.navbar-toggle').on('click', function () {
        // Toggle between the hamburger and cross icons
        $(this).find('.fa-bars').toggle();
        $(this).find('.fa-times').toggle();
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
    