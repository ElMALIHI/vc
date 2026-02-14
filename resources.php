<?php
require "core.php";
head();

$player_id = $rowu['id'];

$query = mysqli_query($mysqli, "SELECT * FROM `settings` WHERE id='1' LIMIT 1");
$row   = mysqli_fetch_assoc($query);

$dirname   = $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']);
$vcity_url = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$dirname";

if (isset($_GET['pserv-id'])) {
    
    $resource_id = (int) $_GET['pserv-id'];
    
    $queryps = mysqli_query($mysqli, "SELECT * FROM `paid_services` WHERE id = '$resource_id' LIMIT 1");
    $countps = mysqli_num_rows($queryps);
    if ($countps > 0) {
        $rowps = mysqli_fetch_assoc($queryps);
        
        $query                  = array();
        $query['notify_url']    = $vcity_url . '/paypal-ipn.php';
        $query['cmd']           = '_xclick';
        $query['business']      = $row['paypal_email'];
        //$query['email']         = $row['paypal_email']; // Autofilling customer's email
        $query['item_name']     = $rowps['service'] . ' - ' . $rowu['username'];
        $query['currency_code'] = $rowps['currency'];
        $query['amount']        = $rowps['cost'];
        
        $query_string = http_build_query($query);
        
        echo '<meta http-equiv="refresh" content="0; url=https://www.paypal.com/cgi-bin/webscr?' . $query_string . '" />';
        
    }
}
?>
<div class="container-fluid">
	<div class="col-md-12 card bg-light card-body">

		<center><h4><i class="fa fa-dollar-sign"></i> Resources</h4></center>

		<a href="donate-resources.php" class="btn btn-success col-12 mt-2">
			<i class="fas fa-donate"></i> Donate Money or Gold to other player
		</a>

		<div class="row">
<?php
$query = mysqli_query($mysqli, "SELECT * FROM `paid_services`");
while ($row = mysqli_fetch_assoc($query)) {
?>
			<div class="col-md-6 mt-4">
				<div class="card">
					<div class="card-header">
						<i class="fa fa-server"></i> <?php
    echo $row['service'];
?>
					</div>
					<div class="card-body row">
						<div class="col-md-7">
							<center><img src="<?php
    echo $row['image'];
?>" width="40%"></center>
						</div>
						<div class="col-md-5">
							<ul class="list-group">
								<li class="list-group-item active">
									<center>Resource Details</center>
								</li>
								<li class="list-group-item"><i class="fa fa-star"></i> Type<span class="badge bg-info float-end"><?php
    if ($row['type'] == 'getmoney') {
        echo 'Money';
    } elseif ($row['type'] == 'getgold') {
        echo 'Gold';
    } elseif ($row['type'] == 'energyrefill') {
        echo 'Energy Refill';
    } elseif ($row['type'] == 'vip') {
        echo 'VIP Status';
    }
?></span></li>
								<li class="list-group-item"><i class="fa fa-inbox"></i> Amount<span class="badge bg-danger float-end"><?php
    echo $row['amount'];
?></span></li>
								<li class="list-group-item"><i class="fa fa-dollar-sign"></i> Price<span class="badge bg-success float-end"><?php
    echo $row['cost'];
?> <?php
    echo $row['currency'];
?></span></li>
							</ul>
						</div>
					</div>

					<a href="?pserv-id=<?php
    echo $row['id'];
?>" class="btn col-12 btn-success"><i class="far fa-money-bill-alt"></i> Purchase</a>
				</div>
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