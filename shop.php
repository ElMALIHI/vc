<?php
require "core.php";
head();

$player_id = $rowu['id'];

if (isset($_GET['buy-id'])) {
    
    $item_id = (int) $_GET['buy-id'];
    
    $stmt = $mysqli->prepare("SELECT * FROM `items` WHERE id = ? AND active='Yes' LIMIT 1");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $countis = $result->num_rows;
    if ($countis > 0) {
        $rowis = $result->fetch_assoc();
        $stmt->close();
        
        $stmt = $mysqli->prepare("SELECT * FROM `player_items` WHERE item_id = ? AND player_id=? LIMIT 1");
        $stmt->bind_param("ii", $item_id, $player_id);
        $stmt->execute();
        $countpicc = $stmt->get_result()->num_rows;
        $stmt->close();
        if ($countpicc > 0) {
            $owned = 'Yes';
        } else {
            $owned = 'No';
        }
        
        $money      = $rowis['money'];
        $gold       = $rowis['gold'];
        $respect    = $rowis['respect'];
        $bonustype  = $rowis['bonustype'];
        $bonusvalue = $rowis['bonusvalue'];
		$vip        = $rowis['vip'];
		
		if ($vip == "Yes" && $rowu['role'] != "VIP") {
			$vippr = "Yes";
		} else {
			$vippr = "No";
		}
        
        if ($rowu['money'] >= $rowis['money'] && $rowu['gold'] >= $rowis['gold'] && $rowu['level'] >= $rowis['min_level'] && $owned == 'No' && $vippr == 'No') {
            
            if ($bonustype == 'power') {
                $stmt = $mysqli->prepare("UPDATE `players` SET money=money-?, gold=gold-?, respect=respect+?, power=power+? WHERE id=?");
                $stmt->bind_param("iiiii", $money, $gold, $respect, $bonusvalue, $player_id);
                $item_pay = $stmt->execute();
                $stmt->close();
            }
            if ($bonustype == 'agility') {
                $stmt = $mysqli->prepare("UPDATE `players` SET money=money-?, gold=gold-?, respect=respect+?, agility=agility+? WHERE id=?");
                $stmt->bind_param("iiiii", $money, $gold, $respect, $bonusvalue, $player_id);
                $item_pay = $stmt->execute();
                $stmt->close();
            }
            if ($bonustype == 'endurance') {
                $stmt = $mysqli->prepare("UPDATE `players` SET money=money-?, gold=gold-?, respect=respect+?, endurance=endurance+? WHERE id=?");
                $stmt->bind_param("iiiii", $money, $gold, $respect, $bonusvalue, $player_id);
                $item_pay = $stmt->execute();
                $stmt->close();
            }
            if ($bonustype == 'intelligence') {
                $stmt = $mysqli->prepare("UPDATE `players` SET money=money-?, gold=gold-?, respect=respect+?, intelligence=intelligence+? WHERE id=?");
                $stmt->bind_param("iiiii", $money, $gold, $respect, $bonusvalue, $player_id);
                $item_pay = $stmt->execute();
                $stmt->close();
            }
            if ($bonustype == 'energy') {
                $stmt = $mysqli->prepare("UPDATE `players` SET money=money-?, gold=gold-?, respect=respect+?, energy=energy+? WHERE id=?");
                $stmt->bind_param("iiiii", $money, $gold, $respect, $bonusvalue, $player_id);
                $item_pay = $stmt->execute();
                $stmt->close();
            }
            if ($bonustype == 'health') {
                $stmt = $mysqli->prepare("UPDATE `players` SET money=money-?, gold=gold-?, respect=respect+?, health=health+? WHERE id=?");
                $stmt->bind_param("iiiii", $money, $gold, $respect, $bonusvalue, $player_id);
                $item_pay = $stmt->execute();
                $stmt->close();
            }
            
            if ($bonustype != 'energy' && $bonustype != 'health') {
                $stmt = $mysqli->prepare("INSERT INTO `player_items` (player_id, item_id) VALUES (?, ?)");
                $stmt->bind_param("ii", $player_id, $item_id);
                $item_buy = $stmt->execute();
                $stmt->close();
            }
            
            echo '
        <script type="text/javascript">
            $(document).ready(function() {
                $("#buy-item").modal(\'show\');
            });
        </script>

        <div id="buy-item" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">' . $rowis['item'] . '</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-info">You successfully purchased this item</span></h4><br />
                            <div class="row">
                                <div class="col-md-2"></div>
                                <div class="col-md-8">
                                    <img src="' . $rowis['image'] . '" width="45%"><br />
                                    <h5>' . ucfirst($bonustype) . ': <br /><hr /><span class="badge bg-secondary">+ ' . $bonusvalue . '</span></h5>
                                </div>                               
                                <div class="col-md-2"></div>
                            </div><br /><br />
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

if (isset($_GET['sell-id'])) {
    $itemfs_id = (int) $_GET["sell-id"];
    
    $stmt = $mysqli->prepare("SELECT * FROM `player_items` WHERE item_id=? and player_id=? LIMIT 1");
    $stmt->bind_param("ii", $itemfs_id, $player_id);
    $stmt->execute();
    $countspi = $stmt->get_result()->num_rows;
    $stmt->close();
    
    if ($countspi > 0) {
        
        $stmt = $mysqli->prepare("SELECT * FROM `items` WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $itemfs_id);
        $stmt->execute();
        $rowifsc = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        $money_back   = $rowifsc['money'] / 2;
        $gold_back    = $rowifsc['gold'] / 2;
        $respect_back = $rowifsc['respect'] / 2;
        $bonustypeg   = $rowifsc['bonustype'];
        $bonusvalueg  = $rowifsc['bonusvalue'];
        
        $stmt = $mysqli->prepare("DELETE FROM `player_items` WHERE item_id=? AND player_id=?");
        $stmt->bind_param("ii", $itemfs_id, $player_id);
        $sell_item = $stmt->execute();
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
        if ($bonustypeg == 'energy') {
            $stmt = $mysqli->prepare("UPDATE `players` SET money=money+?, gold=gold+?, respect=respect-?, energy=energy-? WHERE id=?");
            $stmt->bind_param("iiiii", $money_back, $gold_back, $respect_back, $bonusvalueg, $player_id);
            $values_back = $stmt->execute();
            $stmt->close();
        }
        if ($bonustypeg == 'health') {
            $stmt = $mysqli->prepare("UPDATE `players` SET money=money+?, gold=gold+?, respect=respect-?, health=health-? WHERE id=?");
            $stmt->bind_param("iiiii", $money_back, $gold_back, $respect_back, $bonusvalueg, $player_id);
            $values_back = $stmt->execute();
            $stmt->close();
        }
        
        echo '
        <script type="text/javascript">
            $(document).ready(function() {
                $("#sell-item").modal(\'show\');
            });
        </script>

        <div id="sell-item" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">' . $rowifsc['item'] . '</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-info">You successfully sold this item</span></h4><br />
                            <div class="row">
                                <div class="col-md-2"></div>
                                <div class="col-md-8">
                                    <img src="' . $rowifsc['image'] . '" width="45%"><br />
                                    <h5>' . ucfirst($bonustypeg) . ': <br /><hr /><span class="badge bg-secondary">- ' . $bonusvalueg . '</span></h5>
                                </div>                               
                                <div class="col-md-2"></div>
                            </div><br /><br />
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="images/icons/money.png" width="20%"><br />
                                    <h5>Money: <br /><hr /><span class="badge bg-secondary">+ ' . $money_back . '</span></h5>
                                </div>
                                <div class="col-md-6">
                                    <img src="images/icons/gold1.png" width="20%"><br />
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
            
            <center><h4><i class="fa fa-shopping-cart"></i> Shop</h4></center><br />
            
            <ul class="nav nav-tabs nav-justified">
<?php
$first   = true;
$queryic = mysqli_query($mysqli, "SELECT * FROM `item_categories`");
while ($rowic = mysqli_fetch_assoc($queryic)) {
?>
                    <li class="nav-item <?php
    if ($first) {
        echo 'active';
    }
?>"><a class="nav-link <?php
    if ($first) {
        echo 'active';
        $first = false;
    }
?>" data-bs-toggle="tab" href="#id<?php
    echo $rowic['id'];
?>"><i class="fa <?php
    echo $rowic['fa_icon'];
?>"></i> <?php
    echo $rowic['category'];
?></a></li>
<?php
}
?>
            </ul>

            <div class="tab-content">
<?php
$firsta   = true;
$queryicc = mysqli_query($mysqli, "SELECT * FROM `item_categories`");
while ($rowicc = mysqli_fetch_assoc($queryicc)) {
    $category_id = $rowicc['id'];
?>
                <div id="id<?php
    echo $category_id;
?>" class="tab-pane fade show <?php
    if ($firsta) {
        echo 'active';
        $firsta = false;
    }
?>">
<?php
    $i      = 0;
    $queryi = mysqli_query($mysqli, "SELECT * FROM `items` WHERE category_id = '$category_id' AND active='Yes' ORDER BY min_level ASC, money ASC");
    $counti = mysqli_num_rows($queryi);
    while ($rowi = mysqli_fetch_assoc($queryi)) {
        
        $item_id  = $rowi['id'];
        $querypic = mysqli_query($mysqli, "SELECT * FROM `player_items` WHERE item_id='$item_id' AND player_id='$player_id' LIMIT 1");
        $rowpic   = mysqli_fetch_assoc($querypic);
        $countpic = mysqli_num_rows($querypic);
        
        ++$i;
        if ($i == 1) {
            echo '<div class="row">';
        }
?>
        <div class="col-md-4 mt-4">
            <div class="card">
                <div class="card-header">
					<h6><?php
        echo $rowi['item'];

        if ($rowi['bonustype'] == 'health' || $rowi['bonustype'] == 'energy') {
            echo ' <span class="badge bg-primary">Single Use</span>';
        }

        if ($rowi['vip'] == 'Yes') {
            echo ' <span class="badge bg-warning">VIP Only</span>';
        }
?></h6>
				</div>
            
				<div class="card-body row">
					<div class="col-md-7">
						<center><img src="<?php
        echo $rowi['image'];
?>" width="85%"></center>
					</div>
					<div class="col-md-5">
						<ul class="list-group">
							<li class="list-group-item active">
								<center>Item Details</center>
							</li>
							<li class="list-group-item"><i class="far fa-money-bill-alt"></i> Money<span class="badge bg-success float-end"><?php
        echo $rowi['money'];
?></span></li>
							<li class="list-group-item"><i class="fa fa-inbox"></i> Gold<span class="badge bg-warning float-end"><?php
        echo $rowi['gold'];
?></span></li>
							<li class="list-group-item"><i class="fa fa-server"></i> Required Level<span class="badge bg-info float-end"><?php
        echo $rowi['min_level'];
?></span></li>
							<li class="list-group-item"><?php
        echo ucfirst($rowi['bonustype']);
?><span class="badge bg-danger float-end">+ <?php
        echo $rowi['bonusvalue'];
?></span></li>
						</ul>
<?php
        if ($countpic > 0) {
            echo '<a href="?sell-id=' . $rowi['id'] . '"class="btn btn-danger btn-md col-12"><em class="fa fa-fw fa-dollar-sign"></em> Sell</a>';
        } else if ($rowu['money'] < $rowi['money'] || $rowu['gold'] < $rowi['gold'] || $rowu['level'] < $rowi['min_level'] || $rowi['vip'] == 'Yes' && $rowu['role'] != 'VIP') {
            if ($rowi['bonustype'] == 'health' || $rowi['bonustype'] == 'energy') {
                echo '<button class="btn btn-warning btn-md col-12" disabled><em class="fa fa-fw fa-cart-arrow-down"></em>Buy & Use</button>';
            } else {
                echo '<button class="btn btn-warning btn-md col-12" disabled><em class="fa fa-fw fa-cart-arrow-down"></em>Buy</button>';
            }
        } else {
            if ($rowi['bonustype'] == 'health' || $rowi['bonustype'] == 'energy') {
                echo '<a href="?buy-id=' . $rowi['id'] . '" class="btn btn-success btn-md col-12"><i class="fa fa-cart-arrow-down"></i> Buy & Use</a>';
            } else {
                echo '<a href="?buy-id=' . $rowi['id'] . '" class="btn btn-success btn-md col-12"><i class="fa fa-cart-arrow-down"></i> Buy</a>';
            }
        }
?>
					</div>
				</div>
            </div>
        </div>
<?php
        if ($i == $counti) {
            echo '</div>';
        } else if (($i % 3) == 0) {
            echo '</div><div class="row">';
        }
    }
?>      
                        </div>
<?php
}
?>
                </div>
        </div>
</div>
<?php
footer();
?>