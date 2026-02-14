<?php
require "core.php";
head();

$uname = $_SESSION['username'];
$stmt = $mysqli->prepare("SELECT * FROM `players` WHERE username=? LIMIT 1");
$stmt->bind_param("s", $uname);
$stmt->execute();
$rowu = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (isset($_GET['buy-id'])) {
    
    $vehicle_id = (int) $_GET['buy-id'];
    $player_id  = $rowu['id'];
    
    $stmt = $mysqli->prepare("SELECT * FROM `vehicles` INNER JOIN `vehicle_categories` ON vehicles.category_id=vehicle_categories.id WHERE vehicles.id = ? LIMIT 1");
    $stmt->bind_param("i", $vehicle_id);
    $stmt->execute();
    $queryvs = $stmt->get_result();
    $stmt->close();
    $countvs = mysqli_num_rows($queryvs);
    if ($countvs > 0) {
        $rowvs = mysqli_fetch_assoc($queryvs);
        
        $money        = $rowvs['money'];
        $gold         = $rowvs['gold'];
        $respect      = $rowvs['respect'];
        $speed        = $rowvs['speed'];
        $acceleration = $rowvs['acceleration'];
        $stability    = $rowvs['stability'];
		$vip          = $rowvs['vip'];
		
		if ($vip == "Yes" && $rowu['role'] != "VIP") {
			$vippr = "Yes";
		} else {
			$vippr = "No";
		}
        
        $owned = 'No';
        if ($rowvs['type'] == 'Garage') {
            $garage_id = $rowu['garage_id'];
            
            $stmt = $mysqli->prepare("SELECT * FROM `garages` WHERE id=? LIMIT 1");
            $stmt->bind_param("i", $garage_id);
            $stmt->execute();
            $queryfs = $stmt->get_result();
            $stmt->close();
            $rowfs   = mysqli_fetch_assoc($queryfs);
            
            $pvehicles = 0;
            $stmt = $mysqli->prepare("SELECT * FROM `player_vehicles` WHERE player_id = ?");
            $stmt->bind_param("i", $player_id);
            $stmt->execute();
            $querypv = $stmt->get_result();
            $stmt->close();
            while ($rowpv = $querypv->fetch_assoc()) {
                $vh_id    = $rowpv['vehicle_id'];
                $stmt = $mysqli->prepare("SELECT category_id, type FROM `vehicles` INNER JOIN `vehicle_categories` ON vehicles.category_id=vehicle_categories.id WHERE vehicles.id=? LIMIT 1");
                $stmt->bind_param("i", $vh_id);
                $stmt->execute();
                $queryvcc = $stmt->get_result();
                $rowvcc   = $queryvcc->fetch_assoc();
                $stmt->close();
                if ($rowvcc['type'] == 'Garage') {
                    $pvehicles = $pvehicles + 1;
                }
                
                if ($vehicle_id == $vh_id) {
                    $owned = 'Yes';
                }
            }
            
        }
        if ($rowvs['type'] == 'Hangar') {
            $hangar_id = $rowu['hangar_id'];
            
            $queryfs = mysqli_query($mysqli, "SELECT * FROM `hangars` WHERE id='$hangar_id' LIMIT 1");
            $rowfs   = mysqli_fetch_assoc($queryfs);
            
            $pvehicles = 0;
            $querypv   = mysqli_query($mysqli, "SELECT * FROM `player_vehicles` WHERE player_id = '$player_id'");
            while ($rowpv = mysqli_fetch_assoc($querypv)) {
                $vh_id    = $rowpv['vehicle_id'];
                $queryvcc = mysqli_query($mysqli, "SELECT category_id, type FROM `vehicles` INNER JOIN `vehicle_categories` ON vehicles.category_id=vehicle_categories.id WHERE vehicles.id='$vh_id' LIMIT 1");
                $rowvcc   = mysqli_fetch_assoc($queryvcc);
                if ($rowvcc['type'] == 'Hangar') {
                    $pvehicles = $pvehicles + 1;
                }
                
                if ($vehicle_id == $vh_id) {
                    $owned = 'Yes';
                }
            }
        }
        if ($rowvs['type'] == 'Quay') {
            $quay_id = $rowu['quay_id'];
            
            $queryfs = mysqli_query($mysqli, "SELECT * FROM `quays` WHERE id='$quay_id' LIMIT 1");
            $rowfs   = mysqli_fetch_assoc($queryfs);
            
            $pvehicles = 0;
            $querypv   = mysqli_query($mysqli, "SELECT * FROM `player_vehicles` WHERE player_id = '$player_id'");
            while ($rowpv = mysqli_fetch_assoc($querypv)) {
                $vh_id    = $rowpv['vehicle_id'];
                $queryvcc = mysqli_query($mysqli, "SELECT category_id, type FROM `vehicles` INNER JOIN `vehicle_categories` ON vehicles.category_id=vehicle_categories.id WHERE vehicles.id='$vh_id' LIMIT 1");
                $rowvcc   = mysqli_fetch_assoc($queryvcc);
                if ($rowvcc['type'] == 'Quay') {
                    $pvehicles = $pvehicles + 1;
                }
                
                if ($vehicle_id == $vh_id) {
                    $owned = 'Yes';
                }
            }
        }
        
        $max_vehicles = $rowfs['max_vehicles'];
        $free_slots   = $max_vehicles - $pvehicles;
        
        if ($free_slots == 0) {
            echo '
        <script type="text/javascript">
            $(document).ready(function() {
                $("#no-space").modal(\'show\');
            });
        </script>

        <div id="no-space" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Vehicle Showroom</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h5><span class="badge bg-danger">You don\'t have enough free slots to buy this vehicle</span></h5>
                            <img src="' . $rowvs['image'] . '" width="80%"><br />
                            <br /><br />
                            <button type="button" class="btn btn-primary btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fab fa-get-pocket"></i> Okay</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
        }
        
        if ($rowu['money'] >= $rowvs['money'] && $rowu['gold'] >= $rowvs['gold'] && $rowu['level'] >= $rowvs['min_level'] && $free_slots > 0 && $owned == 'No' && $vippr == 'No') {
            
            $stmt = $mysqli->prepare("UPDATE `players` SET money=money-?, gold=gold-?, respect=respect+? WHERE id=?");
            $stmt->bind_param("iiii", $money, $gold, $respect, $player_id);
            $vehicle_pay = $stmt->execute();
            $stmt->close();
            
            $stmt = $mysqli->prepare("INSERT INTO `player_vehicles` (player_id, vehicle_id, speed, acceleration, stability) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iiiii", $player_id, $vehicle_id, $speed, $acceleration, $stability);
            $vehicle_buy = $stmt->execute();
            $stmt->close();
            
            echo '
        <script type="text/javascript">
            $(document).ready(function() {
                $("#buy-vehicle").modal(\'show\');
            });
        </script>

        <div id="buy-vehicle" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Vehicle Showroom</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h5><span class="badge bg-info">You successfully purchased this vehicle</span></h5>
                            <img src="' . $rowvs['image'] . '" width="80%"><br />
                            <br /><br />
                            <div class="row">
                                <div class="col-md-4">
                                    <img src="images/icons/money.png" width="25%"><br />
                                    <h5>Money: <br /><hr /><span class="badge bg-secondary">- ' . $money . '</span></h5>
                                </div>
                                <div class="col-md-4">
                                    <img src="images/icons/gold1.png" width="25%"><br />
                                    <h5>Gold: <br /><hr /><span class="badge bg-secondary">- ' . $gold . '</span></h5>
                                </div>
                                <div class="col-md-4">
                                    <img src="images/icons/respect.png" width="25%"><br />
                                    <h5>Respect: <br /><hr /><span class="badge bg-secondary">+ ' . $respect . '</span></h5>
                                </div>
                            </div><br /><br />
                            <button type="button" class="btn btn-success btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fab fa-get-pocket"></i> Okay</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
            
        }
        
    }
}
?>
<div class="card">
    <div class="card-header bg-default">
        <div class="row">
            <div class="col-md-2">
                <h5 class="card-title"><i class="fa fa-car"></i> Vehicles</h5>
            </div>
            <div class="col-md-10">
                <span class="float-end">
                    <ul class="nav nav-tabs card-header-tabs">
<?php
$first    = true;
$queryvct = mysqli_query($mysqli, "SELECT * FROM `vehicle_categories`");
while ($rowvct = mysqli_fetch_assoc($queryvct)) {
?>
                        <li class="nav-item <?php
    if ($first) {
        echo 'active';
    }
?>"><a href="#tab<?php
    echo $rowvct['id'];
?>" class="nav-link <?php
    if ($first) {
        echo 'active';
        $first = false;
    }
?>" data-bs-toggle="tab"><i class="fa <?php
    echo $rowvct['fa_icon'];
?>"></i> <?php
    echo $rowvct['category'];
?></a></li>
<?php
}
?>
                    </ul>
                </span>
            </div>
        </div>
    </div>

    <div class="tab-content">
<?php
$firstc  = true;
$queryvc = mysqli_query($mysqli, "SELECT * FROM `vehicle_categories`");
while ($rowvc = mysqli_fetch_assoc($queryvc)) {
    $category_id = $rowvc['id'];
?>
        <div id="tab<?php
    echo $rowvc['id'];
?>" class="tab-pane fade show <?php
    if ($firstc) {
        echo 'active';
        $firstc = false;
    }
?>">
            
    <div id="category<?php
    echo $rowvc['id'];
?>" class="carousel slide" data-interval="false" data-wrap="false" data-bs-ride="carousel">
        <div class="carousel-inner" role="listbox">

<?php
    $firstv = true;
    $stmt = $mysqli->prepare("SELECT * FROM `vehicles` WHERE category_id=? AND active='Yes' ORDER BY min_level ASC, money ASC");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $queryv = $stmt->get_result();
    $stmt->close();
    $countv = mysqli_num_rows($queryv);
    if ($countv > 0) {
        while ($rowv = mysqli_fetch_assoc($queryv)) {
?>
            <div class="carousel-item <?php
            if ($firstv) {
                echo 'active';
                $firstv = false;
            }
?>">
                <div class="card-body" style="background-image: url(images/backgrounds/showroom/1.jpg); background-size: 100% 100%; background-repeat: no-repeat; height: auto;">
                    <center>
                        <img src="<?php
            echo $rowv['image'];
?>" <?php
            if ($rowv['category_id'] != 4 AND $rowv['category_id'] != 5) {
                echo 'width="45%"';
            } else {
                echo 'width="60%"';
            }
?>>
                    </center>
                </div>

                <div class="card-footer">
                    <div class="row">
                        <div class="col-md-4">
                            Speed: <span class="badge bg-primary"><?php
            echo $rowv['speed'];
?></span>&nbsp;&nbsp;&nbsp; Acceleration: <span class="badge bg-danger"><?php
            echo $rowv['acceleration'];
?></span>&nbsp;&nbsp;&nbsp; Stability: <span class="badge bg-warning"><?php
            echo $rowv['stability'];
?></span>
                        </div>
                        <div class="col-md-4">
                            <center>
<?php
            $vehicle_id = $rowv['id'];
            $player_id  = $rowu['id'];
            $stmt = $mysqli->prepare("SELECT * FROM `player_vehicles` WHERE vehicle_id=? AND player_id=? LIMIT 1");
            $stmt->bind_param("ii", $vehicle_id, $player_id);
            $stmt->execute();
            $querypvc = $stmt->get_result();
            $stmt->close();
            $countpvc   = mysqli_num_rows($querypvc);
            if ($countpvc > 0) {
                echo '<button class="btn btn-success btn-md col-12" disabled><em class="fa fa-fw fa-check"></em> Owned</button>';
            } else if ($rowu['money'] < $rowv['money'] || $rowu['gold'] < $rowv['gold'] || $rowu['level'] < $rowv['min_level'] || $rowv['vip'] == 'Yes' && $rowu['role'] != 'VIP') {
                echo '<button class="btn btn-danger btn-md col-12" disabled><em class="fa fa-fw fa-dollar-sign"></em>Buy</button>';
            } else {
                echo '<a href="?buy-id=' . $rowv['id'] . '" class="btn btn-success btn-md col-12"><em class="fa fa-fw fa-dollar-sign"></em>Buy</a>';
            }
?>
                            </center>
                        </div>
                        <div class="col-md-4">
                            <div class="float-end"><i class="far fa-money-bill-alt"></i> Money <span class="badge bg-success"><?php
            echo $rowv['money'];
?></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <i class="fa fa-inbox"></i> Gold: <span class="badge bg-warning"><?php
            echo $rowv['gold'];
?></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <i class="fa fa-server"></i> Required Level: <span class="badge bg-danger"><?php
            echo $rowv['min_level'];
?></span><?php
            if ($rowv['vip'] == 'Yes') {
                echo '&nbsp;&nbsp;&nbsp; <span class="badge bg-primary"><i class="fa fa-star"></i> VIP Only</span>';
            }
?></div>
                        </div>

                    </div>
                </div>
            </div>
<?php
        }
    } else {
        echo '<div class="card-body">
        <center><div class="alert alert-info alert-dismissable"><strong><i class="fa fa-info-circle"></i> There are no vehicles in this category</strong></div></center>
      </div>';
    }
?>
            
            <a class="left carousel-control-prev" href="#category<?php
    echo $rowvc['id'];
?>" role="button" data-bs-slide="prev" style="height: 90%;">
                <i class="fas fa-chevron-left"></i>
            </a>
            <a class="right carousel-control-next" href="#category<?php
    echo $rowvc['id'];
?>" role="button" data-bs-slide="next" style="height: 90%;">
                <i class="fas fa-chevron-right"></i>
            </a>

        </div>
    </div>
            
    </div>
<?php
}
?>
</div>

</div>
<?php
footer();
?>