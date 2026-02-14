<?php
require "core.php";
head();

$uname     = $_SESSION['username'];
$stmt = $mysqli->prepare("SELECT * FROM `players` WHERE username=? LIMIT 1");
$stmt->bind_param("s", $uname);
$stmt->execute();
$rowu = $stmt->get_result()->fetch_assoc();
$stmt->close();
$player_id = $rowu['id'];

if (isset($_GET['adopt-id'])) {
    $pet_id = (int) $_GET['adopt-id'];
    
    $stmt = $mysqli->prepare("SELECT * FROM `pets` WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();
    $queryps = $stmt->get_result();
    $stmt->close();
    $countps = mysqli_num_rows($queryps);
    if ($countps > 0) {
        $rowps = mysqli_fetch_assoc($queryps);
        
        $money      = $rowps['money'];
        $gold       = $rowps['gold'];
        $respect    = $rowps['respect'];
        $bonustype  = $rowps['bonustype'];
        $bonusvalue = $rowps['bonusvalue'];
        $vip        = $rowps['vip'];
		
		if ($vip == "Yes" && $rowu['role'] != "VIP") {
			$vippr = "Yes";
		} else {
			$vippr = "No";
		}
		
        $home_id = $rowu['home_id'];
        
        $stmt = $mysqli->prepare("SELECT * FROM `homes` WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $home_id);
        $stmt->execute();
        $queryfs = $stmt->get_result();
        $stmt->close();
        $rowfs   = mysqli_fetch_assoc($queryfs);
        
        $ppets    = 0;
        $adopted  = 'No';
        $stmt = $mysqli->prepare("SELECT * FROM `player_pets` WHERE player_id = ?");
        $stmt->bind_param("i", $player_id);
        $stmt->execute();
        $queryppp = $stmt->get_result();
        $stmt->close();
        while ($rowppp = mysqli_fetch_assoc($queryppp)) {
            $ppets = $ppets + 1;
            
            if ($pet_id == $rowppp['pet_id']) {
                $adopted = 'Yes';
            }
        }
        
        $max_pets   = $rowfs['max_pets'];
        $free_slots = $max_pets - $ppets;
        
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
                        <h5 class="modal-title">Adoption of a Pet</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-danger">You don\'t have enough free space to adopt this pet</span></h4><br /><br />
                            <div class="row">
                                <div class="col-md-2"></div>
                                <div class="col-md-8">
                                    <img src="' . $rowps['image'] . '" width="30%"><br />
                                </div>                               
                                <div class="col-md-2"></div>
                            </div><br />
                            <button type="button" class="btn btn-primary btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fab fa-get-pocket"></i> Okay</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
            
        }
        
        if ($rowu['money'] >= $rowps['money'] && $rowu['gold'] >= $rowps['gold'] && $rowu['level'] >= $rowps['min_level'] && $free_slots > 0 && $adopted == 'No' && $vippr == 'No') {
            
            if ($bonustype == 'power') {
                $pet_pay = mysqli_query($mysqli, "UPDATE `players` SET money=money-'$money', gold=gold-'$gold', respect=respect+'$respect', power=power+'$bonusvalue' WHERE id='$player_id'");
            }
            if ($bonustype == 'agility') {
                $pet_pay = mysqli_query($mysqli, "UPDATE `players` SET money=money-'$money', gold=gold-'$gold', respect=respect+'$respect', agility=agility+'$bonusvalue' WHERE id='$player_id'");
            }
            if ($bonustype == 'endurance') {
                $pet_pay = mysqli_query($mysqli, "UPDATE `players` SET money=money-'$money', gold=gold-'$gold', respect=respect+'$respect', endurance=endurance+'$bonusvalue' WHERE id='$player_id'");
            }
            if ($bonustype == 'intelligence') {
                $pet_pay = mysqli_query($mysqli, "UPDATE `players` SET money=money-'$money', gold=gold-'$gold', respect=respect+'$respect', intelligence=intelligence+'$bonusvalue' WHERE id='$player_id'");
            }
            
            $pet_adopt = mysqli_query($mysqli, "INSERT INTO `player_pets` (player_id, pet_id)
VALUES ('$player_id', '$pet_id')");
            
            echo '
        <script type="text/javascript">
            $(document).ready(function() {
                $("#adopt-pet").modal(\'show\');
            });
        </script>

        <div id="adopt-pet" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Adoption of a Pet</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-info">You successfully adopted this pet</span></h4><br /><br />
                            <div class="row">
                                <div class="col-md-2"></div>
                                <div class="col-md-8">
                                    <img src="' . $rowps['image'] . '" width="45%"><br />
                                    <h5>' . ucfirst($bonustype) . ': <br /><hr /><span class="badge bg-secondary">+ ' . $bonusvalue . '</span></h5>
                                </div>                               
                                <div class="col-md-2"></div>
                            </div><br /><br />
                            <div class="row">
                                <div class="col-md-4">
                                    <img src="images/icons/money.png" width="30%"><br />
                                    <h5>Money: <br /><hr /><span class="badge bg-secondary">- ' . $money . '</span></h5>
                                </div>
                                <div class="col-md-4">
                                    <img src="images/icons/gold1.png" width="30%"><br />
                                    <h5>Gold: <br /><hr /><span class="badge bg-secondary">- ' . $gold . '</span></h5>
                                </div>
                                <div class="col-md-4">
                                    <img src="images/icons/respect.png" width="30%"><br />
                                    <h5>Respect: <br /><hr /><span class="badge bg-secondary">+ ' . $respect . '</span></h5>
                                </div>
                            </div><br />
                            <button type="button" class="btn btn-success btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fab fa-get-pocket"></i> Okay</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
            
        }
        
    }
}

if (isset($_GET['return-id'])) {
    $petfr_id = (int) $_GET["return-id"];
    
    $stmt = $mysqli->prepare("SELECT * FROM `player_pets` WHERE pet_id=? and player_id=? LIMIT 1");
    $stmt->bind_param("ii", $petfr_id, $player_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $countspp = $result->num_rows;
    $stmt->close();
    
    if ($countspp > 0) {
        
        $stmt = $mysqli->prepare("SELECT * FROM `pets` WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $petfr_id);
        $stmt->execute();
        $querypfrc = $stmt->get_result();
        $stmt->close();
        $rowpfrc   = mysqli_fetch_assoc($querypfrc);
        
        $money_back   = $rowpfrc['money'] / 2;
        $gold_back    = $rowpfrc['gold'] / 2;
        $respect_back = $rowpfrc['respect'] / 2;
        $bonustypeg   = $rowpfrc['bonustype'];
        $bonusvalueg  = $rowpfrc['bonusvalue'];
        
        $stmt = $mysqli->prepare("DELETE FROM `player_pets` WHERE pet_id=? AND player_id=?");
        $stmt->bind_param("ii", $petfr_id, $player_id);
        $return_pet = $stmt->execute();
        $stmt->close();
        
        if ($bonustypeg == 'power') {
            $stmt = $mysqli->prepare("UPDATE `players` SET money=money+?, gold=gold+?, respect=respect-?, power=power-? WHERE id=?");
            $stmt->bind_param("iiiii", $money_back, $gold_back, $respect_back, $bonusvalueg, $player_id);
            $values_back = $stmt->execute();
            $stmt->close();
        }
        if ($bonustypeg == 'agility') {
            $stmt = $mysqli->prepare("UPDATE `players` SET money=money+?, gold=gold+?, respect=respect-?, agility=agility-? WHERE id=?");
            $stmt->bind_param("iiiii", $money_back, $gold_back, $respect_back, $bonusvalueg, $player_id);
            $values_back = $stmt->execute();
            $stmt->close();
        }
        if ($bonustypeg == 'endurance') {
            $stmt = $mysqli->prepare("UPDATE `players` SET money=money+?, gold=gold+?, respect=respect-?, endurance=endurance-? WHERE id=?");
            $stmt->bind_param("iiiii", $money_back, $gold_back, $respect_back, $bonusvalueg, $player_id);
            $values_back = $stmt->execute();
            $stmt->close();
        }
        if ($bonustypeg == 'intelligence') {
            $stmt = $mysqli->prepare("UPDATE `players` SET money=money+?, gold=gold+?, respect=respect-?, intelligence=intelligence-? WHERE id=?");
            $stmt->bind_param("iiiii", $money_back, $gold_back, $respect_back, $bonusvalueg, $player_id);
            $values_back = $stmt->execute();
            $stmt->close();
        }
        
        echo '
        <script type="text/javascript">
            $(document).ready(function() {
                $("#pet-return").modal(\'show\');
            });
        </script>

        <div id="pet-return" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Adoption of a Pet</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-info">You successfully returned this pet</span></h4><br /><br />
                            <div class="row">
                                <div class="col-md-2"></div>
                                <div class="col-md-8">
                                    <img src="' . $rowpfrc['image'] . '" width="45%"><br />
                                    <h5>' . ucfirst($bonustypeg) . ': <br /><hr /><span class="badge bg-secondary">- ' . $bonusvalueg . '</span></h5>
                                </div>                               
                                <div class="col-md-2"></div>
                            </div><br /><br />
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="images/icons/money.png" width="25%"><br />
                                    <h5>Money: <br /><hr /><span class="badge bg-secondary">+ ' . $money_back . '</span></h5>
                                </div>
                                <div class="col-md-6">
                                    <img src="images/icons/gold1.png" width="25%"><br />
                                    <h5>Gold: <br /><hr /><span class="badge bg-secondary">+ ' . $gold_back . '</span></h5>
                                </div>
                            </div><br />
                            <button type="button" class="btn btn-success btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fab fa-get-pocket"></i> Okay</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
        
    }
}
?>
<div class="container-fluid">
        <div class="col-md-12 card bg-light card-body">
            
            <center><h4><i class="fa fa-paw"></i> Pets Shop</h4></center>

<?php
$i       = 0;
$querypp = mysqli_query($mysqli, "SELECT * FROM `pets` ORDER BY min_level ASC");
$countpp = mysqli_num_rows($querypp);
while ($rowpp = mysqli_fetch_assoc($querypp)) {
    
    $pet_id   = $rowpp['id'];
    $stmt = $mysqli->prepare("SELECT * FROM `player_pets` WHERE pet_id=? AND player_id=? LIMIT 1");
    $stmt->bind_param("ii", $pet_id, $player_id);
    $stmt->execute();
    $queryppc = $stmt->get_result();
    $stmt->close();
    $rowppc   = mysqli_fetch_assoc($queryppc);
    $countppc = mysqli_num_rows($queryppc);
    
    ++$i;
    if ($i == 1) {
        echo '<div class="row">';
    }
?>
        <div class="col-md-4 mt-4">
            <div class="card">
                <div class="card-header">
					<h5><?php
    echo $rowpp['name'];
?> <?php
    if ($rowpp['vip'] == 'Yes') {
        echo '<span class="badge bg-warning">VIP Only</span>';
    }
?></h5>
				</div>
				<div class="card-body row">
					<div class="col-md-7">
						<center><img src="<?php
    echo $rowpp['image'];
?>" width="90%"></center>
					</div>
					<div class="col-md-5">
						<ul class="list-group">
							<li class="list-group-item active">
								<center>Pet Details</center>
							</li>
							<li class="list-group-item"><i class="far fa-money-bill-alt"></i> Money<span class="badge bg-success float-end"><?php
    echo $rowpp['money'];
?></span></li>
							<li class="list-group-item"><i class="fa fa-inbox"></i> Gold<span class="badge bg-warning float-end"><?php
    echo $rowpp['gold'];
?></span></li>
							<li class="list-group-item"><i class="fa fa-server"></i> Required Level<span class="badge bg-info float-end"><?php
    echo $rowpp['min_level'];
?></span></li>
							<li class="list-group-item"><i class="fa fa-life-ring"></i> Bonus<span class="badge bg-danger float-end">+ <?php
    echo '' . $rowpp['bonusvalue'] . ' ' . ucfirst($rowpp['bonustype']) . '';
?></span></li>
						</ul>
<?php
    if ($countppc > 0) {
        echo '<a href="?return-id=' . $rowpp['id'] . '" class="btn btn-danger btn-md col-12"><i class="fa fa-reply"></i> Return Back</a>';
    } else if ($rowu['money'] < $rowpp['money'] || $rowu['gold'] < $rowpp['gold'] || $rowu['level'] < $rowpp['min_level'] || $rowpp['vip'] == 'Yes' && $rowu['role'] != 'VIP') {
        echo '<button class="btn btn-warning btn-md col-12" disabled><em class="fa fa-fw fa-paw"></em>Adopt</button>';
    } else {
        echo '<a href="?adopt-id=' . $rowpp['id'] . '" class="btn btn-success btn-md col-12"><i class="fa fa-paw"></i> Adopt</a>';
    }
?>
					</div>
				</div>
			</div>
        </div>
<?php
    if ($i == $countpp) {
        echo '</div>';
    } else if (($i % 3) == 0) {
        echo '</div><div class="row">';
    }
}
?>
        </div>
</div>
<?php
footer();
?>