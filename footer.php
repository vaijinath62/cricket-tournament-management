<style>
    .overlay-menu {
            display: none;
            position: fixed;
            bottom: 70px; /* Adjusted to appear just above the main navbar */
            width: 430px;
            left: auto;
            right: auto;
            background: white;
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.2);
            z-index: 1050;
        }
        .overlay-menu a {
            padding: 10px;
            display: block;
            text-align: center;
            text-decoration: none;
            color: #6c757d;
            font-size: 1rem;
        }
        .overlay-menu a:hover {
            background: #f8f9fa;
        }
</style>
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
        <a href="results.php" class="text-center text-decoration-none text-muted">
            <i class="fa fa-trophy" style="font-size: 1.5rem;"></i>
            <div style="font-size: 0.8rem;">Results</div>
        </a>
        <a href="schedule.php" class="text-center text-decoration-none text-muted">
            <i class="fa fa-calendar" style="font-size: 1.5rem;"></i>
            <div style="font-size: 0.8rem;">Schedule</div>
        </a>
        <?php if ($isLoggedIn): ?>
        <a href="#" id="menu-btn" class="text-center text-decoration-none text-muted">
            <i class="fa fa-bars" style="font-size: 1.5rem;"></i>
            <div style="font-size: 0.8rem;">Menu</div>
        </a>
        <?php else: ?>
        <a href="login_frontend.php" id="menu-btn" class="text-center text-decoration-none text-muted">
            <i class="fa fa-sign-in" style="font-size: 1.5rem;"></i>
            <div style="font-size: 0.8rem;">Log In</div>
        </a>
        <?php endif; ?>
    </div>
</nav>
<div id="overlay-menu" class="overlay-menu">
    <nav class="navbar bottom-navbar bg-white" style="width: 430px; left: auto; right: auto;">
        <div class="container-fluid d-flex justify-content-around">
            <a href="profile.php" class="text-center text-decoration-none text-muted">
                <i class="fa-solid fa-user-secret" style="font-size: 1.5rem;"></i>
                <div style="font-size: 0.8rem;">Admin Auction</div>
            </a>
            <a href="owner_auction_page.php" class="text-center text-decoration-none text-muted">
                <i class="fa-solid fa-user-tie" style="font-size: 1.5rem;"></i>
                <div style="font-size: 0.8rem;">Owner Auction</div>
            </a>
            <a href="start_match.php" class="text-center text-decoration-none text-muted">
                <i class="fa-solid fa-baseball-bat-ball" style="font-size: 1.5rem;"></i>
                <div style="font-size: 0.8rem;">Start Match</div>
            </a>
            <a href="update_player.php" class="text-center text-decoration-none text-muted">
                <i class="fa-solid fa-user-pen" style="font-size: 1.5rem;"></i>
                <div style="font-size: 0.8rem;">Update Player</div>
            </a>
        </div>
    </nav>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const menuBtn = document.getElementById("menu-btn");
        const overlayMenu = document.getElementById("overlay-menu");

        menuBtn.addEventListener("click", function (event) {
            event.stopPropagation(); // Prevent click from reaching document
            overlayMenu.style.display = (overlayMenu.style.display === "block") ? "none" : "block";
        });

        document.addEventListener("click", function () {
            overlayMenu.style.display = "none";
        });

        overlayMenu.addEventListener("click", function (event) {
            event.stopPropagation(); // Prevent menu clicks from closing it
        });
    });
</script>