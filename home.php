<?php
require "core.php";
head();

$uname = $_SESSION['username'];
$suser = mysqli_query($mysqli, "SELECT * FROM `players` WHERE username='$uname' LIMIT 1");
$rowu  = mysqli_fetch_assoc($suser);
$uid   = $rowu['id'];

if (isset($_GET['sell-id'])) {
    $player_id    = $rowu['id'];
    $vehiclefs_id = (int) $_GET["sell-id"];
    
    $querysvv = mysqli_query($mysqli, "SELECT * FROM `player_vehicles` WHERE vehicle_id='$vehiclefs_id' and player_id='$uid' LIMIT 1");
    $countsvv = mysqli_num_rows($querysvv);
    
    if ($countsvv > 0) {
        
        $queryvfsc = mysqli_query($mysqli, "SELECT * FROM `vehicles` WHERE id='$vehiclefs_id' LIMIT 1");
        $rowvfsc   = mysqli_fetch_assoc($queryvfsc);
        
        $money_back   = $rowvfsc['money'] / 2;
        $gold_back    = $rowvfsc['gold'] / 2;
        $respect_back = $rowvfsc['respect'] / 2;
        
        $sell_vehicle = mysqli_query($mysqli, "DELETE FROM `player_vehicles` WHERE vehicle_id='$vehiclefs_id' AND player_id='$player_id'");
        
        $values_back = mysqli_query($mysqli, "UPDATE `players` SET money=money+'$money_back', gold=gold+'$gold_back', respect=respect-'$respect_back' WHERE id='$player_id'");
        
        echo '
        <script type="text/javascript">
            $(document).ready(function() {
                $("#sell-vehicle").modal(\'show\');
            });
        </script>

        <div id="sell-vehicle" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title">Selling Vehicle</h6> 
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h5><span class="badge bg-info">You successfully sold this vehicle</span></h5>
                            <img src="' . $rowvfsc['image'] . '" width="75%"><br /><br />
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="images/icons/money.png" width="25%"><br />
                                    <h5>Money: <br /><hr /><span class="badge bg-secondary">+ ' . $money_back . '</span></h5>
                                </div>
                                <div class="col-md-6">
                                    <img src="images/icons/gold1.png" width="25%"><br />
                                    <h5>Gold: <br /><hr /><span class="badge bg-secondary">+ ' . $gold_back . '</span></h5>
                                </div>
                            </div>
                            <button type="button" class="btn btn-success btn-md col-12 mt-3" data-bs-dismiss="modal" aria-hidden="true"><i class="fab fa-get-pocket"></i> Okay</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
        
    }
}

if (isset($_GET['delcomment_id'])) {
    $player_id = $rowu['id'];
    $id        = (int) $_GET["delcomment_id"];
    $query     = mysqli_query($mysqli, "DELETE FROM `player_comments` WHERE id='$id' AND player_id='$player_id'");
}

if (isset($_POST['postcomment'])) {
    $comment   = $_POST['comment'];
    $player_id = $rowu['id'];
    $author_id = $rowu['id'];
    $date      = date('d F Y');
    $time      = date('H:i');
    
    $querycpc = mysqli_query($mysqli, "SELECT * FROM `player_comments` WHERE author_id='$author_id' AND player_id='$player_id' AND comment='$comment' AND date='$date' LIMIT 1");
    $countcpc = mysqli_num_rows($querycpc);
    if ($countcpc == 0) {
        $post_comment = mysqli_query($mysqli, "INSERT INTO `player_comments` (player_id, author_id, comment, date, time) VALUES ('$player_id', '$author_id', '$comment', '$date', '$time')");
    }
}
?>
<div class="container-fluid">
        <div class="col-md-12 card bg-light card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card">
					    <div class="card-header text-white bg-primary">
                            <i class="fa fa-chart-bar"></i> Your Statistics
                        </div>
                        <div class="card-body">
                            <b><i class="fa fa-star"></i> Level:</b> <?php
echo $rowu['level'];
?>
<?php
$level   = $rowu['level'];
$querycl = mysqli_query($mysqli, "SELECT min_respect, description FROM `levels` WHERE level='$level'");
$rowcl   = mysqli_fetch_assoc($querycl);
$querynl = mysqli_query($mysqli, "SELECT min_respect FROM `levels` WHERE level='$level'+1");
$rownl   = mysqli_fetch_assoc($querynl);

$levelpercent = (($rowu['respect'] - $rowcl['min_respect']) / ($rownl['min_respect'] - $rowcl['min_respect'])) * 100;
?>
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" style="width: <?php
echo '' . round($levelpercent) . '';
?>%"></div>
                            </div>
<p class="text-muted"><em><?php
echo $rowcl['description'];
?></em></p>
                            <hr><center>
<?php
$querypfw = mysqli_query($mysqli, "SELECT * FROM `fights` WHERE winner_id='$uid'");
$countpfw = mysqli_num_rows($querypfw);
$queryprw = mysqli_query($mysqli, "SELECT * FROM `races` WHERE winner_id='$uid'");
$countprw = mysqli_num_rows($queryprw);
$queryppt = mysqli_query($mysqli, "SELECT * FROM `player_properties` WHERE player_id='$uid'");
$countppt = mysqli_num_rows($queryppt);
$income   = 0;
while ($rowppt = mysqli_fetch_assoc($queryppt)) {
    $property_id = $rowppt['property_id'];
    $queryppi    = mysqli_query($mysqli, "SELECT * FROM `properties` WHERE id='$property_id'");
    $rowppi      = mysqli_fetch_assoc($queryppi);
    $income      = $income + $rowppi['income'];
}
?>
                            <div class="row">
                                <div class="col-md-3"><b><i class="fa fa-bolt"></i> <?php
echo $countpfw;
?></b>
                                    <br/><small>Fight Wins</small>
                                </div>
                                <div class="col-md-3"><b><i class="fa fa-flag-checkered"></i> <?php
echo $countprw;
?></b>
                                    <br/><small>Race Wins</small>
                                </div>
                                <div class="col-md-3"><b><i class="fa fa-building"></i> <?php
echo $countppt;
?></b>
                                    <br/><small>Properties</small>
                                </div>
                                <div class="col-md-3"><b><i class="fa fa-dollar-sign"></i> <?php
echo $income;
?></b>
                                    <br/><small>Income</small>
                                </div>
                            </div>
							</center>
                        </div>
                    </div><br />

                    <div class="card">
						<div class="card-header text-white bg-primary">
                            <i class="far fa-hand-paper"></i> Your Items
                        </div>
                        <div class="card-body">
						<div class="row">
<?php
$player_id = $rowu['id'];
$querypi   = mysqli_query($mysqli, "SELECT * FROM `player_items` WHERE player_id='$player_id' LIMIT 12");
$querypin  = mysqli_query($mysqli, "SELECT * FROM `player_items` WHERE player_id='$player_id'");
$countpi   = mysqli_num_rows($querypi);

if ($countpi > 0) {
    while ($rowpi = mysqli_fetch_assoc($querypi)) {
        
        $item_id = $rowpi['item_id'];
        $queryi  = mysqli_query($mysqli, "SELECT * FROM `items` WHERE id='$item_id'");
        $rowi    = mysqli_fetch_assoc($queryi);
?>
                            <div class="col-md-3 mb-2">
                                <center>
                                    <img src="<?php
        echo $rowi['image'];
?>" class="item-border" width="75" data-bs-toggle="tooltip" data-placement="top" title="<?php
        echo $rowi['item'];
?>" />
                                </center>
                            </div>
<?php
    }
    echo '
<div id="myitems" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <div class="modal-content">
      <div class="modal-header">
	    <h5 class="modal-title"><i class="fa fa-archive"></i> Your Items</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
		<div class="row">
';
    while ($rowpin = mysqli_fetch_assoc($querypin)) {
        
        $itemn_id = $rowpin['item_id'];
        $queryin  = mysqli_query($mysqli, "SELECT * FROM `items` WHERE id='$itemn_id'");
        $rowin    = mysqli_fetch_assoc($queryin);
        echo '
            <div class="col-md-3">
                <center>
                    <img src="' . $rowin['image'] . '" class="item-border" width="100%" data-bs-toggle="tooltip" data-placement="top" title="' . $rowin['item'] . '" />
                    <span class="badge bg-primary">+ ' . $rowin['bonusvalue'] . ' ' . $rowin['bonustype'] . '</span>
                    <hr />
				</center>
            </div>
';
    }
    echo '
      </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-info text-white col-12" data-bs-dismiss="modal"><i class="fa fa-times-circle"></i> Close</button>
      </div>
    </div>

  </div>
</div>
	';
    echo '<br /><a href="#" class="btn btn-secondary mx-auto" data-bs-toggle="modal" data-bs-target="#myitems">
					<i class="fa fa-search"></i> View All
				</a>';
} else {
    echo '<div class="alert alert-info mx-auto">
			 <i class="fa fa-info-circle"></i> You have no items in your inventory
		  </div>
          <div class="alert alert-success mx-auto">
			 <a href="shop.php" class="btn btn-success btn-md col-12"><i class="fa fa-cart-plus"></i>&nbsp;&nbsp;Buy Items</a>
		  </div>';
}
?>
                        </div></div>
                    </div><br />
                    
                    <div class="card">
						<div class="card-header text-white bg-primary">
                            <i class="fa fa-comments"></i> Comments
                        </div>
                        <div class="card-body">
							<form action="" method="post">
								<textarea placeholder="Write a comment" name="comment" class="form-control" required></textarea>
								<button type="submit" name="postcomment" class="btn btn-success col-12"><i class="fa fa-share"></i> Comment</button>
				            </form>
<?php
$tday   = date("d");
$tmonth = date("n");
$tyear  = date("Y");

$thour   = date("H");
$tminute = date("i");

$querycp = mysqli_query($mysqli, "SELECT * FROM `player_comments` WHERE player_id='$player_id' ORDER BY id DESC LIMIT 6");
$countcp = mysqli_num_rows($querycp);
if ($countcp > 0) {
    while ($rowcp = mysqli_fetch_assoc($querycp)) {
        $author_id = $rowcp['author_id'];
        $querycpd  = mysqli_query($mysqli, "SELECT * FROM `players` WHERE id='$author_id' LIMIT 1");
        $rowcpd    = mysqli_fetch_assoc($querycpd);
?>
                            <div class="card mt-3">
                                <div class="card-header">
                                    <img src="<?php
        echo $rowcpd['avatar'];
?>" width="8%">&nbsp;&nbsp;<strong><a href="player.php?id=<?php
        echo $author_id;
?>"><?php
        echo $rowcpd['username'];
?></a></strong>
                                    <a href="?delcomment_id=<?php
        echo $rowcp['id'];
?>" class="btn btn-danger btn-sm float-end" title="Delete comment"><i class="fa fa-trash"></i></a>
                                </div>
                                <div class="card-body comment-emoticons">
                                    <?php
        echo emoticons($rowcp['comment']);
?>
                                </div>
                                <div class="card-footer">
                                    <i><i class="fas fa-clock"></i> 
<?php
        $getdate = date_parse_from_format("d F Y", $rowcp['date']);
        $gettime = date_parse_from_format("H:i", $rowcp['time']);
        $day     = $getdate["day"];
        $month   = $getdate["month"];
        $year    = $getdate["year"];
        $hour    = $gettime["hour"];
        $minute  = $gettime["minute"];
        
        if ($year != $tyear) {
            $c_year = $tyear - $year;
            if ($c_year == 1) {
                $ssymbol = '';
            } else {
                $ssymbol = 's';
            }
            echo '' . $c_year . ' year' . $ssymbol . ' ago';
        } else {
            if ($month != $tmonth) {
                $c_month = $tmonth - $month;
                if ($c_month == 1) {
                    $ssymbol = '';
                } else {
                    $ssymbol = 's';
                }
                echo '' . $c_month . ' month' . $ssymbol . ' ago';
            } else {
                if ($day != $tday) {
                    $c_day = $tday - $day;
                    if ($c_day == 1) {
                        $ssymbol = '';
                    } else {
                        $ssymbol = 's';
                    }
                    echo '' . $c_day . ' day' . $ssymbol . ' ago';
                } else {
                    if ($hour != $thour) {
                        $c_hour = $thour - $hour;
                        if ($c_hour == 1) {
                            $ssymbol = '';
                        } else {
                            $ssymbol = 's';
                        }
                        echo '' . $c_hour . ' hour' . $ssymbol . ' ago';
                    } else {
                        if ($minute != $tminute) {
                            $c_minute = $tminute - $minute;
                            if ($c_minute == 1) {
                                $ssymbol = '';
                            } else {
                                $ssymbol = 's';
                            }
                            echo '' . $c_minute . ' minute' . $ssymbol . ' ago';
                        } else {
                            echo 'Just Now';
                        }
                    }
                }
            }
        }
        
?></i>
                                </div>
                            </div>
<?php
    }
} else {
    echo '<div class="alert alert-info mt-3"><i class="fa fa-info-circle"></i> There are currently no comments</div>';
}
?>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card">
						<div class="card-header text-white bg-primary">
                            <div class="btn-group btn-group-xs float-end">
                                <a href="home-upgrades.php" class="btn btn-sm btn-success"><em class="fa fa-fw fa-arrow-circle-up"></em><span class="hidden-xs">Home Upgrades</span></a>
                            </div>
                            <i class="fa fa-home"></i> Your Home
                        </div>
<?php
$home_id = $rowu['home_id'];
$queryh  = mysqli_query($mysqli, "SELECT * FROM `homes` WHERE id='$home_id' LIMIT 1");
$counth  = mysqli_num_rows($queryh);
$rowh    = mysqli_fetch_assoc($queryh);
if ($counth > 0) {
    echo '<div class="card-body" style="background-image: url(' . $rowh['image'] . ');  background-size: 100% 100%; background-repeat: no-repeat; height: auto;">';
} else {
    echo '<div class="card-body">
             <div class="alert alert-info"><strong><i class="fa fa-info-circle"></i> You have no home in which to live your character</strong></div>
             <div class="alert alert-success"><center><a href="home-upgrades.php" class="btn btn-success btn-md"><i class="fa fa-home"></i>&nbsp;&nbsp;Buy Home</a></center></div>';
}
?>
                            <center>
<?php
if ($counth > 0) {
    $character_id = $rowu['character_id'];
    $queryc       = mysqli_query($mysqli, "SELECT * FROM `characters` WHERE id='$character_id' LIMIT 1");
    $countc       = mysqli_num_rows($queryc);
    $rowc         = mysqli_fetch_assoc($queryc);
    if ($countc > 0) {
        echo '<img src="' . $rowc['image'] . '" width="32%" />';
    }
    
    $querypp = mysqli_query($mysqli, "SELECT pet_id FROM `player_pets` WHERE player_id='$uid'");
    while ($rowpp = mysqli_fetch_assoc($querypp)) {
        $pet_id  = $rowpp['pet_id'];
        $querypt = mysqli_query($mysqli, "SELECT * FROM `pets` WHERE id='$pet_id' LIMIT 1");
        $countpt = mysqli_num_rows($querypt);
        if ($countpt > 0) {
            $rowpt = mysqli_fetch_assoc($querypt);
            echo '<img src="' . $rowpt['image'] . '" width="20%" style="padding-top: 28%;" />';
        }
    }
}
?>
                            </center>
                        </div>
                    </div><br />

<?php
$garage_id = $rowu['garage_id'];
$queryg    = mysqli_query($mysqli, "SELECT * FROM `garages` WHERE id='$garage_id' LIMIT 1");
$countg    = mysqli_num_rows($queryg);
$rowg      = mysqli_fetch_assoc($queryg);
if ($countg > 0) {
?>
                    <div class="card">
						<div class="card-header text-white bg-primary">
                            <div class="btn-group btn-group-xs float-end">
                                <a href="garage-upgrades.php" class="btn btn-sm btn-success"><em class="fa fa-fw fa-arrow-circle-up"></em><span class="hidden-xs">Garage Upgrades</span></a>
                            </div>
                            <i class="fa fa-car"></i> Your Garage
                        </div>
<?php
    $countergv = 0;
    $querypv   = mysqli_query($mysqli, "SELECT * FROM `player_vehicles` WHERE player_id='$player_id'");
    while ($rowpv = mysqli_fetch_assoc($querypv)) {
        
        $vehicle_id = $rowpv['vehicle_id'];
        $querygv    = mysqli_query($mysqli, "SELECT * FROM `vehicles` INNER JOIN `vehicle_categories` ON vehicles.category_id=vehicle_categories.id WHERE vehicles.id='$vehicle_id' AND vehicle_categories.type = 'Garage' LIMIT 1");
        $countgv    = mysqli_num_rows($querygv);
        
        if ($countgv > 0) {
            $countergv = $countergv + 1;
        }
        
    }
?>
                        <div id="cars" class="carousel slide" data-bs-ride="carousel" data-ride="carousel">
                            <div class="carousel-inner" role="listbox">
<?php
    $firstv   = true;
    $querypgv = mysqli_query($mysqli, "SELECT * FROM `player_vehicles` WHERE player_id='$player_id' ORDER BY speed DESC");
    while ($rowpgv = mysqli_fetch_assoc($querypgv)) {
        
        $gvehicle_id = $rowpgv['vehicle_id'];
        $querygvc    = mysqli_query($mysqli, "SELECT * FROM `vehicles` INNER JOIN `vehicle_categories` ON vehicles.category_id=vehicle_categories.id WHERE vehicles.id='$gvehicle_id' AND vehicle_categories.type = 'Garage'");
        $rowgvc      = mysqli_fetch_assoc($querygvc);
        
        if ($rowgvc['type'] == 'Garage') {
?>
                                <div class="carousel-item <?php
            if ($firstv) {
                $firstv = false;
                echo 'active';
            }
?>">
                                    <div class="card-body" style="background-image: url(<?php
            echo $rowg['image'];
?>); background-size: 100% 100%; background-repeat: no-repeat; height: 500px;">
                                        <center><img src="<?php
            echo $rowgvc['image'];
?>" width="60%" style="position: absolute; left: 19%; bottom: 22%;" /></center>
                                    </div>
                                    <div class="card-footer">
                                        <a href="vehicle-upgrades.php#<?php
            echo $rowpgv['id'];
?>" class="btn btn-success"><em class="fa fa-fw fa-arrow-circle-up"></em><span class="hidden-xs">Upgrade</span></a>&nbsp;&nbsp;&nbsp; Speed: <span class="badge bg-primary"><?php
            echo $rowpgv['speed'];
?></span>&nbsp;&nbsp;&nbsp; Acceleration: <span class="badge bg-danger"><?php
            echo $rowpgv['acceleration'];
?></span>&nbsp;&nbsp;&nbsp; Stability: <span class="badge bg-warning"><?php
            echo $rowpgv['stability'];
?></span> 

                                        <a href="?sell-id=<?php
            echo $rowpgv['vehicle_id'];
?>" class="btn btn-danger float-end"><em class="fa fa-fw fa-dollar-sign"></em><span class="hidden-xs">Sell</span></a>
                                    </div>
                                </div>
<?php
        }
    }
?>

                            </div>

                            <a class="left carousel-control-prev" href="#cars" role="button" data-bs-slide="prev" style="height: 90%;">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <a class="right carousel-control-next" href="#cars" role="button" data-bs-slide="next" style="height: 90%;">
                                <i class="fas fa-chevron-right"></i>
                            </a>
<?php
    if ($countergv == 0) {
?>
    <div class="card-body" style="background-image: url(<?php
        echo $rowg['image'];
?>); background-size: 100% 100%; background-repeat: no-repeat; height: 500px;">
        <div class="alert alert-info"><strong><i class="fa fa-info-circle"></i> You have no vehicles in the garage</strong></div>
        <br /><br /><br /><br /><br /><br /><center><a href="vehicles.php" class="btn btn-primary btn-md"><i class="fa fa-car"></i>&nbsp;&nbsp;Buy Vehicle</a></center>
    </div>
<?php
    }
?>
                        </div>
                    </div><br />
<?php
} else {
    echo '<div class="alert alert-success"><center><a href="garage-upgrades.php" class="btn btn-success btn-md col-12" style="text-decoration: none;"><i class="fa fa-car"></i>&nbsp;&nbsp;Buy Garage</a></center></div><br />';
}
?>
                
<?php
$hangar_id = $rowu['hangar_id'];
$queryh    = mysqli_query($mysqli, "SELECT * FROM `hangars` WHERE id='$hangar_id' LIMIT 1");
$counth    = mysqli_num_rows($queryh);
$rowh      = mysqli_fetch_assoc($queryh);
if ($counth > 0) {
?>
                    <div class="card">
						<div class="card-header text-white bg-primary">
                            <div class="btn-group btn-group-xs float-end">
                                <a href="hangar-upgrades.php" class="btn btn-sm btn-success"><em class="fa fa-fw fa-arrow-circle-up"></em><span class="hidden-xs">Hangar Upgrades</span></a>
                            </div>
                            <i class="fa fa-plane"></i> Your Hangar
                        </div>
<?php
    $counterhv = 0;
    $querypvh  = mysqli_query($mysqli, "SELECT * FROM `player_vehicles` WHERE player_id='$player_id'");
    while ($rowpvh = mysqli_fetch_assoc($querypvh)) {
        
        $vehicle_id = $rowpvh['vehicle_id'];
        $queryhv    = mysqli_query($mysqli, "SELECT * FROM `vehicles` INNER JOIN `vehicle_categories` ON vehicles.category_id=vehicle_categories.id WHERE vehicles.id='$vehicle_id' AND vehicle_categories.type = 'Hangar' LIMIT 1");
        $counthv    = mysqli_num_rows($queryhv);
        
        if ($counthv > 0) {
            $counterhv = $counterhv + 1;
        }
        
    }
?>
                        <div id="planes" class="carousel slide" data-bs-ride="carousel" data-ride="carousel">
                            <div class="carousel-inner" role="listbox">
<?php
    $firstp   = true;
    $queryphv = mysqli_query($mysqli, "SELECT * FROM `player_vehicles` WHERE player_id='$player_id' ORDER BY speed DESC");
    while ($rowphv = mysqli_fetch_assoc($queryphv)) {
        
        $hvehicle_id = $rowphv['vehicle_id'];
        $queryhvc    = mysqli_query($mysqli, "SELECT * FROM `vehicles` INNER JOIN `vehicle_categories` ON vehicles.category_id=vehicle_categories.id WHERE vehicles.id='$hvehicle_id' AND vehicle_categories.type = 'Hangar'");
        $rowhvc      = mysqli_fetch_assoc($queryhvc);
        
        if ($rowhvc['type'] == 'Hangar') {
?>
                                <div class="carousel-item <?php
            if ($firstp) {
                $firstp = false;
                echo 'active';
            }
?>">
                                    <div class="card-body" style="background-image: url(<?php
            echo $rowh['image'];
?>); background-size: 100% 100%; background-repeat: no-repeat; height: 500px;">
                                        <center><img src="<?php
            echo $rowhvc['image'];
?>" width="90%" style="position: absolute; left: 7%; bottom: 18%;" /></center>
                                    </div>
                                    <div class="card-footer">
                                        <a href="vehicle-upgrades.php#<?php
            echo $rowphv['id'];
?>" class="btn btn-success"><em class="fa fa-fw fa-arrow-circle-up"></em><span class="hidden-xs">Upgrade</span></a>&nbsp;&nbsp;&nbsp; Speed: <span class="badge bg-primary"><?php
            echo $rowphv['speed'];
?></span>&nbsp;&nbsp;&nbsp; Acceleration: <span class="badge bg-danger"><?php
            echo $rowphv['acceleration'];
?></span>&nbsp;&nbsp;&nbsp; Stability: <span class="badge bg-warning"><?php
            echo $rowphv['stability'];
?></span> 

                                        <a href="?sell-id=<?php
            echo $rowphv['vehicle_id'];
?>" class="btn btn-danger float-end"><em class="fa fa-fw fa-dollar-sign"></em><span class="hidden-xs">Sell</span></a>
                                    </div>
                                </div>
<?php
        }
    }
?>

                            </div>

                            <a class="left carousel-control-prev" href="#planes" role="button" data-bs-slide="prev" style="height: 90%;">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <a class="right carousel-control-next" href="#planes" role="button" data-bs-slide="next" style="height: 90%;">
                                <i class="fas fa-chevron-right"></i>
                            </a>
<?php
    if ($counterhv == 0) {
?>
    <div class="card-body" style="background-image: url(<?php
        echo $rowh['image'];
?>); background-size: 100% 100%; background-repeat: no-repeat; height: 500px;">
        <div class="alert alert-info"><strong><i class="fa fa-info-circle"></i> You have no planes in the hangar</strong></div>
        <br /><br /><br /><br /><br /><br /><center><a href="vehicles.php" class="btn btn-primary btn-md"><i class="fa fa-plane"></i>&nbsp;&nbsp;Buy Plane</a></center>
    </div>
<?php
    }
?>
                        </div>
                    </div><br />
<?php
} else {
    echo '<div class="alert alert-info"><center><a href="hangar-upgrades.php" class="btn btn-info col-12" style="text-decoration: none;"><i class="fa fa-plane"></i>&nbsp;&nbsp;Buy Hangar</a></center></div><br />';
}
?>

<?php
$quay_id = $rowu['quay_id'];
$queryq  = mysqli_query($mysqli, "SELECT * FROM `quays` WHERE id='$quay_id' LIMIT 1");
$countq  = mysqli_num_rows($queryq);
$rowq    = mysqli_fetch_assoc($queryq);
if ($countq > 0) {
?>
                    <div class="card">
						<div class="card-header text-white bg-primary">
                            <div class="btn-group btn-group-xs float-end">
                                <a href="quay-upgrades.php" class="btn btn-sm btn-success"><em class="fa fa-fw fa-arrow-circle-up"></em><span class="hidden-xs">Quay Upgrades</span></a>
                            </div>
                            <i class="fa fa-ship"></i> Your Quay
                        </div>
<?php
    $counterqv = 0;
    $querypvq  = mysqli_query($mysqli, "SELECT * FROM `player_vehicles` WHERE player_id='$player_id'");
    while ($rowpvq = mysqli_fetch_assoc($querypvq)) {
        
        $vehicle_id = $rowpvq['vehicle_id'];
        $queryqv    = mysqli_query($mysqli, "SELECT * FROM `vehicles` INNER JOIN `vehicle_categories` ON vehicles.category_id=vehicle_categories.id WHERE vehicles.id='$vehicle_id' AND vehicle_categories.type = 'Quay' LIMIT 1");
        $countqv    = mysqli_num_rows($queryqv);
        
        if ($countqv > 0) {
            $counterqv = $counterqv + 1;
        }
        
    }
?>
                        <div id="boats" class="carousel slide" data-bs-ride="carousel" data-ride="carousel">
                            <div class="carousel-inner" role="listbox">
<?php
    $firstq   = true;
    $querypqv = mysqli_query($mysqli, "SELECT * FROM `player_vehicles` WHERE player_id='$player_id' ORDER BY speed DESC");
    while ($rowpqv = mysqli_fetch_assoc($querypqv)) {
        
        $qvehicle_id = $rowpqv['vehicle_id'];
        $queryqvc    = mysqli_query($mysqli, "SELECT * FROM `vehicles` INNER JOIN `vehicle_categories` ON vehicles.category_id=vehicle_categories.id WHERE vehicles.id='$qvehicle_id' AND vehicle_categories.type = 'Quay'");
        $rowqvc      = mysqli_fetch_assoc($queryqvc);
        
        if ($rowqvc['type'] == 'Quay') {
?>
                                <div class="carousel-item <?php
            if ($firstq) {
                $firstq = false;
                echo 'active';
            }
?>">
                                    <div class="card-body" style="background-image: url(<?php
            echo $rowq['image'];
?>); background-size: 100% 100%; background-repeat: no-repeat; height: 500px;">
                                        <center><img src="<?php
            echo $rowqvc['image'];
?>" width="70%" style="position: absolute; left: 15%; bottom: 22%;" /></center>
                                    </div>
                                    <div class="card-footer">
                                        <a href="vehicle-upgrades.php#<?php
            echo $rowpqv['id'];
?>" class="btn btn-success"><em class="fa fa-fw fa-arrow-circle-up"></em><span class="hidden-xs">Upgrade</span></a>&nbsp;&nbsp;&nbsp; Speed: <span class="badge bg-primary"><?php
            echo $rowpqv['speed'];
?></span>&nbsp;&nbsp;&nbsp; Acceleration: <span class="badge bg-danger"><?php
            echo $rowpqv['acceleration'];
?></span>&nbsp;&nbsp;&nbsp; Stability: <span class="badge bg-warning"><?php
            echo $rowpqv['stability'];
?></span> 

                                        <a href="?sell-id=<?php
            echo $rowpqv['vehicle_id'];
?>" class="btn btn-danger float-end"><em class="fa fa-fw fa-dollar-sign"></em><span class="hidden-xs">Sell</span></a>
                                    </div>
                                </div>
<?php
        }
    }
?>

                            </div>

                            <a class="left carousel-control-prev" href="#boats" role="button" data-bs-slide="prev" style="height: 90%;">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <a class="right carousel-control-next" href="#boats" role="button" data-bs-slide="next" style="height: 90%;">
                                <i class="fas fa-chevron-right"></i>
                            </a>
<?php
    if ($counterqv == 0) {
?>
    <div class="card-body" style="background-image: url(<?php
        echo $rowq['image'];
?>); background-size: 100% 100%; background-repeat: no-repeat; height: 500px;">
        <div class="alert alert-info"><strong><i class="fa fa-info-circle"></i> You have no boats at the quay</strong></div>
        <br /><br /><br /><br /><br /><br /><center><a href="vehicles.php" class="btn btn-primary btn-md"><i class="fa fa-ship"></i>&nbsp;&nbsp;Buy Boat</a></center>
    </div>
<?php
    }
?>
                        </div>
                    </div>
<?php
} else {
    echo '<div class="alert alert-warning"><center><a href="quay-upgrades.php" class="btn btn-warning btn-md col-12" style="text-decoration: none;"><i class="fa fa-ship"></i>&nbsp;&nbsp;Buy Quay</a></center></div>';
}
?>

                </div>
            </div>

        </div>
</div>
<?php
footer();
?>