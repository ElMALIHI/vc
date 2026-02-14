<?php
require "core.php";
head();

$uname     = $_SESSION['username'];
$suser     = mysqli_query($mysqli, "SELECT * FROM `players` WHERE username='$uname' LIMIT 1");
$rowu      = mysqli_fetch_assoc($suser);
$player_id = $rowu['id'];

if (isset($_GET["tab"]) == 'onlineplayers') {
    $tabonline = 'Yes';
} else {
    $tabonline = 'No';
}
?>
<div class="container-fluid">
	<div class="col-md-12 card bg-light card-body">

		<center><h4><i class="fa fa-trophy"></i> Leaderboard</h4></center><br />

		<ul class="nav nav-tabs nav-justified">
			<li class="nav-item <?php
if ($tabonline == 'No')
    echo 'active';
?>"><a data-bs-toggle="tab" class="nav-link <?php
if ($tabonline == 'No')
    echo 'active';
?>" href="#all_players"><i class="fa fa-users"></i>&nbsp; All Players</a></li>
			<li class="nav-item <?php
if ($tabonline == 'Yes')
    echo 'active';
?>"><a data-bs-toggle="tab" class="nav-link <?php
if ($tabonline == 'Yes')
    echo 'active';
?>" href="#online_players"><i class="far fa-dot-circle"></i>&nbsp; Online Players</a></li>
		</ul><br />
	
	<div class="tab-content">
	
        <div id="all_players" class="tab-pane fade <?php
if ($tabonline == 'No')
    echo 'show active';
?>">
            
			<table id="dt-basic" class="table table-hover table-bordered table-sm" width="100%">
				<thead class="table-secondary">
					<tr>
						<th><i class="fa fa-list-ol"></i></th>
						<th><i class="fa fa-user"></i> Player</th>
						<th><i class="fa fa-star"></i> Respect</th>
						<th><i class="far fa-money-bill-alt"></i> Money</th>
						<th><i class="fa fa-inbox"></i> Gold</th>
						<th><i class="fa fa-server"></i> Level</th>
						<th><i class="fa fa-cog"></i> Actions</th>
					</tr>
				</thead>
				<tbody>
<?php
$querygp = mysqli_query($mysqli, "SELECT * FROM players ORDER BY respect DESC");
$i       = 1;
while ($rowgp = mysqli_fetch_assoc($querygp)) {
?>
                    <tr>
                        <td><?php
    if ($i == '1') {
        echo '<i class="fa fa-trophy" style="color: #C98910; font-size: 20px;"></i> ';
    }
    if ($i == '2') {
        echo '<i class="fa fa-trophy" style="color: #A8A8A8; font-size: 20px;"></i> ';
    }
    if ($i == '3') {
        echo '<i class="fa fa-trophy" style="color: #965A38; font-size: 20px;"></i> ';
    }
    echo $i++;
?>
						</td>
						<td><a href="travelling.php?player_id=<?php
    echo $rowgp['id'];
?>#focus" style="text-decoration: none;"><img src="<?php
    echo $rowgp['avatar'];
?>" width="10%" />&nbsp; <?php
    echo $rowgp['username'];
?></a>&nbsp;
<?php
    $timeonline = time() - 60;
    if ($rowgp['timeonline'] > $timeonline) {
        echo '<span class="badge bg-success" title="Online"><i class="fa fa-circle"></i></span>';
    }
    echo '&nbsp;';
    if ($rowgp['role'] == "Admin") {
        echo '<span class="badge bg-danger"><i class="fa fa-bookmark"></i> ' . $rowgp['role'] . '</span> ';
    }
    if ($rowgp['role'] == "VIP") {
        echo '<span class="badge bg-warning"><i class="fa fa-star"></i> ' . $rowgp['role'] . '</span> ';
    }
	if ($rowgp['role'] == "Banned") {
        echo '<span class="badge bg-secondary"><i class="fa fa-ban"></i> ' . $rowgp['role'] . '</span> ';
    }
?>
</td>
						<td><?php
    echo $rowgp['respect'];
?></td>
						<td><?php
    echo $rowgp['money'];
?></td>
						<td><?php
    echo $rowgp['gold'];
?></td>
						<td><?php
    echo $rowgp['level'];
?></td>
						<td>
                            <a href="travelling.php?player_id=<?php
    echo $rowgp['id'];
?>#focus" class="btn col-12 btn-sm btn-success"><i class="fa fa-map-marker"></i> Visit</a>
						</td>
					</tr>
<?php
}
?>
				</tbody>
			</table>
        </div>
  
        <div id="online_players" class="tab-pane fade <?php
if ($tabonline == 'Yes')
    echo 'show active';
?>">
			
			<table id="dt-basic2" class="table table-hover table-bordered table-sm" width="100%">
				<thead class="table-secondary">
					<tr>
						<th><i class="fa fa-user"></i> Player</th>
						<th><i class="fa fa-star"></i> Respect</th>
						<th><i class="far fa-money-bill-alt"></i> Money</th>
						<th><i class="fa fa-inbox"></i> Gold</th>
						<th><i class="fa fa-server"></i> Level</th>
						<th><i class="fa fa-cog"></i> Actions</th>
					</tr>
				</thead>
				<tbody>
<?php
$querygpo = mysqli_query($mysqli, "SELECT * FROM players WHERE timeonline>$timeonline ORDER BY respect DESC");
$e        = 1;
while ($rowgpo = mysqli_fetch_assoc($querygpo)) {
?>
                    <tr>
						<td><a href="travelling.php?player_id=<?php
    echo $rowgpo['id'];
?>#focus" style="text-decoration: none;"><img src="<?php
    echo $rowgpo['avatar'];
?>" width="10%" />&nbsp; <?php
    echo $rowgpo['username'];
?></a>&nbsp;
<?php
    if ($rowgpo['timeonline'] > $timeonline) {
        echo '<span class="badge bg-success" title="Online"><i class="fa fa-circle"></i></span>';
    }
    echo '&nbsp;';
    if ($rowgpo['role'] == "Admin") {
        echo '<span class="badge bg-danger"><i class="fa fa-bookmark"></i> ' . $rowgpo['role'] . '</span> ';
    }
    if ($rowgpo['role'] == "VIP") {
        echo '<span class="badge bg-warning"><i class="fa fa-star"></i> ' . $rowgpo['role'] . '</span> ';
    }
	if ($rowgp['role'] == "Banned") {
        echo '<span class="badge bg-secondary"><i class="fa fa-ban"></i> ' . $rowgp['role'] . '</span> ';
    }
?>
</td>
					    <td><?php
    echo $rowgpo['respect'];
?></td>
						<td><?php
    echo $rowgpo['money'];
?></td>
						<td><?php
    echo $rowgpo['gold'];
?></td>
						<td><?php
    echo $rowgpo['level'];
?></td>
						<td>
                            <a href="travelling.php?player_id=<?php
    echo $rowgpo['id'];
?>#focus" class="btn col-12 btn-sm btn-success"><i class="fa fa-map-marker"></i> Visit</a>
						</td>
					</tr>
<?php
}
?>
				</tbody>
			</table>
        </div>

	</div>

</div>
<div>

<script>
$(document).ready(function() {

	$('#dt-basic').dataTable( {
		"responsive": true,
        "order": [[ 0, "asc" ]],
		"language": {
			"paginate": {
			  "previous": '<i class="fa fa-angle-left"></i>',
			  "next": '<i class="fa fa-angle-right"></i>'
			}
		}
	} );
	
	$('#dt-basic2').dataTable( {
		"responsive": true,
        "order": [[ 0, "asc" ]],
		"language": {
			"paginate": {
			  "previous": '<i class="fa fa-angle-left"></i>',
			  "next": '<i class="fa fa-angle-right"></i>'
			}
		}
	} );
} );
</script>   
<?php
footer();
?>