
<div class="menu-bar">
                    <div class="menu-item">
                        <a href="index.php" style="color: #fff; text-decoration: none;"><div>Home</div></a>
                    </div>
                    <div class="menu-item">
                        <a href="teams.php" style="color: #fff; text-decoration: none;"><div>Teams</div></a>
                    </div>
                    <div class="menu-item">
                        <a href="player_list.php" style="color: #fff; text-decoration: none;"><div>Players</div></a>
                    </div>
                    <div class="menu-item">
                        <a href="schedule.php" style="color: #fff; text-decoration: none;"><div>Schedule</div></a>
                    </div>
                    <div class="menu-item">
                        <a href="public_auction_page.php" style="color: #fff; text-decoration: none;"><div>Auction</div></a>
                    </div>
                    <!--<div class="menu-item">-->
                    <!--    <a href="points.php" style="color: #fff; text-decoration: none;"><div>Points Table</div></a>-->
                    <!--</div>-->
                    <?php if(!($isLoggedIn)){ ?>
                    <div class="menu-item">
                        <a href="login_frontend.php" style="color: #fff; text-decoration: none;"><div>Login</div></a>
                    </div>
                    <?php } else { ?>
                    <div class="menu-item">
                        <a href="logout.php" style="color: #fff; text-decoration: none;"><div>Logout</div></a>
                    </div>
                    <?php } ?>
                </div>
                <?php if($isLoggedIn){ ?>
                <div class="menu-bar">
                    <div class="menu-item">
                        <a href="owner_auction_page.php" style="color: #fff; text-decoration: none;"><div>Owner Auction</div></a>
                    </div>
                    <?php if($_SESSION['role'] == 'Admin') {?>
                      <div class="menu-item">
                        <a href="start_match.php" style="color: #fff; text-decoration: none;"><div>Start Match</div></a>
                    </div>
                    <div class="menu-item">
                        <a href="profile.php" style="color: #fff; text-decoration: none;"><div>Admin Auction</div></a>
                    </div>                    
                    <div class="menu-item">
                        <a href="update_player.php" style="color: #fff; text-decoration: none;"><div>Update Player</div></a>
                    </div>
                    <?php } ?>                    
                </div>
                <?php } ?>