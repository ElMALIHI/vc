<?php
require "core.php";
head();

$player_id = $rowu['id'];

if (isset($_GET['buyhome-id'])) {
    
    $buyhome_id = (int) $_GET['buyhome-id'];
    
    $queryhc = mysqli_query($mysqli, "SELECT * FROM `homes` WHERE id = '$buyhome_id' LIMIT 1");
    $counthc = mysqli_num_rows($queryhc);
    if ($counthc > 0) {
        $rowhc = mysqli_fetch_assoc($queryhc);
        
        if ($rowu['home_id'] == $buyhome_id) {
            $owned = 'Yes';
        } else {
            $owned = 'No';
        }
        
        $money   = $rowhc['money'];
        $gold    = $rowhc['gold'];
        $respect = $rowhc['respect'];
        $vip     = $rowhc['vip'];
		
		if ($vip == "Yes" && $rowu['role'] != "VIP") {
			$vippr = "Yes";
		} else {
			$vippr = "No";
		}
		
        if ($rowu['money'] >= $rowhc['money'] && $rowu['gold'] >= $rowhc['gold'] && $rowu['level'] >= $rowhc['min_level'] && $owned == 'No' && $vippr == 'No') {
            
            $home_upgrade = mysqli_query($mysqli, "UPDATE `players` SET money=money-'$money', gold=gold-'$gold', respect=respect+'$respect', home_id = $buyhome_id WHERE id='$player_id'");
            
            echo '
        <script type="text/javascript">
            $(document).ready(function() {
                $("#home-upgrade").modal(\'show\');
            });
        </script>

        <div id="home-upgrade" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Home Upgrade</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-info">You successfully upgraded your home</span></h4><br />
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
?>
<div class="container-fluid">
<div class="col-md-12 card bg-light card-body">

    <center><h4><i class="fa fa-arrow-circle-up"></i> Home Upgrades</h4></center><br />

<?php
$character_id = $rowu['character_id'];
$queryc       = mysqli_query($mysqli, "SELECT * FROM `characters` WHERE id='$character_id' LIMIT 1");
$rowc         = mysqli_fetch_assoc($queryc);

$queryhu = mysqli_query($mysqli, "SELECT * FROM homes ORDER BY money ASC");
while ($rowhu = mysqli_fetch_assoc($queryhu)) {
?>
    <div class="row">
        <div class="col-md-4">
		    <div class="card">
                <div class="card-header text-white bg-primary">
                    <i class="fa fa-home"></i> Home #<?php
    echo $rowhu['id'];
?> <?php
    if ($rowhu['vip'] == 'Yes') {
        echo '<span class="badge bg-warning float-end"><i class="fa fa-star" aria-hidden="true"></i> VIP Only</span>';
    }
?>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item">
                            <i class="fa fa-dollar-sign"></i> Gold<span class="badge bg-primary float-end">- <?php
    echo $rowhu['money'];
?></span>
                        </li>
                        <li class="list-group-item">
                            <i class="fa fa-inbox"></i> Gold<span class="badge bg-warning float-end">- <?php
    echo $rowhu['gold'];
?></span>
                        </li>
                        <li class="list-group-item">
                            <i class="fa fa-server"></i> Minimum Level<span class="badge bg-info float-end"><?php
    echo $rowhu['min_level'];
?></span>
                        </li>
						<li class="list-group-item">
                            <i class="fa fa-star"></i> Respect<span class="badge bg-success float-end">+ <?php
    echo $rowhu['respect'];
?></span>
                        </li>
						<li class="list-group-item">
                            <i class="fa fa-paw"></i> Maximum Pets<span class="badge bg-danger float-end"><?php
    echo $rowhu['max_pets'];
?></span>
                        </li>
                    </ul>
<?php
    if ($rowu['home_id'] == $rowhu['id']) {
        echo '<button class="btn btn-primary btn-md col-12" disabled>
		          <em class="fa fa-fw fa-check"></em> Owned
		      </button>';
    } else if ($rowu['money'] < $rowhu['money'] || $rowu['gold'] < $rowhu['gold'] || $rowu['level'] < $rowhu['min_level'] || $rowhu['vip'] == 'Yes' && $rowu['role'] != 'VIP') {
        echo '<button class="btn btn-danger btn-md col-12" disabled>
		          <em class="fa fa-fw fa-dollar-sign"></em> Buy
		      </button>';
    } else {
        echo '<a href="?buyhome-id=' . $rowhu['id'] . '" class="btn btn-success btn-md col-12">
		          <i class="fa fa-dollar-sign"></i> Buy
			  </a>';
    }
?>
					
                </div>
            </div>
		</div>
		
		<div class="col-md-8">
		    <div class="card text-white bg-primary">
                <div class="card-header">
                    <i class="fa fa-eye"></i> Preview
                </div>
<div class="card-body" style="background-image: url(<?php
    echo $rowhu['image'];
?>);  background-size: 100% 100%; background-repeat: no-repeat; height: auto;">
                <center><img src="<?php
    echo $rowc['image'];
?>" width="32%"></center>
                </div>
            </div><br />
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