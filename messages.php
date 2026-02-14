<?php
require "core.php";
head();

$player_id = $rowu['id'];

if (isset($_GET['delete'])) {
    
    $delete_id = (int) $_GET["delete"];
    
    $stmt = $mysqli->prepare("DELETE FROM `messages` WHERE id=? AND toid=? LIMIT 1");
    $stmt->bind_param("ii", $delete_id, $player_id);
    $delete_pm = $stmt->execute();
    $stmt->close();
}

if (isset($_GET['view'])) {
    $message_id = (int) $_GET["view"];
    
    $stmt = $mysqli->prepare("SELECT * FROM messages WHERE id=? AND toid=? LIMIT 1");
    $stmt->bind_param("ii", $message_id, $player_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $rowvpm = $result->fetch_assoc();
    $countvpm = $result->num_rows;
    $stmt->close();
    
    if ($countvpm > 0) {
        
        $stmt = $mysqli->prepare("UPDATE `messages` SET viewed='Yes' WHERE id=?");
        $stmt->bind_param("i", $message_id);
        $querympmr = $stmt->execute();
        $stmt->close();
        
        $from_id = $rowvpm['fromid'];
        $stmt = $mysqli->prepare("SELECT * FROM players WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $from_id);
        $stmt->execute();
        $queryvs = $stmt->get_result();
        $stmt->close();
        $rowvs   = mysqli_fetch_assoc($queryvs);
        
        echo '
        <script type="text/javascript">
            $(document).ready(function() {
                $("#view").modal(\'show\');
            });
        </script>

        <div id="view" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-envelope"></i> Message</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
							<form>
 							    <label for="rg-from" style="width: 100%"><i class="fa fa-user"></i> Sender: </span>&nbsp;
  							    <div class="form-group">
 							        <input type="text" id="rg-from" name="rg-from" value="' . $rowvs['username'] . '" class="form-control" disabled>
 							    </div>
								<br />
								<label for="rg-fromd" style="width: 100%"><i class="far fa-calendar-alt"></i> Date: </span>&nbsp;
  							    <div class="form-group">
 							        <input type="text" id="rg-fromd" name="rg-from" value="' . $rowvpm['date'] . ' at ' . $rowvpm['time'] . '" class="form-control" disabled>
 							    </div>
								<br />
								<label style="width: 100%"><i class="far fa-file-alt"></i> Message: </span><br />
 							    <textarea class="form-control" id="content" name="content" rows="6" style="min-width: 100%" disabled>' . $rowvpm['content'] . '</textarea>
						    </form>
                            <button type="button" class="btn btn-primary btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fa fa-times-circle"></i> Close</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
    }
}

if (isset($_POST['sendm'])) {
    $toid    = $_POST['toid'];
    $fromid  = $player_id;
    $content = $_POST['content'];
    $date    = date('d F Y');
    $time    = date('H:i');
    
    $stmt = $mysqli->prepare("INSERT INTO `messages` (toid, fromid, content, date, time) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $toid, $fromid, $content, $date, $time);
    $send_message = $stmt->execute();
    $stmt->close();
    
    echo '
        <script type="text/javascript">
            $(document).ready(function() {
                $("#sent").modal(\'show\');
            });
        </script>

        <div id="sent" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-envelope"></i> Sending a Message</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-success">
								<i class="far fa-paper-plane"></i>&nbsp; Your message was successfully sent
							</span></h5><br />
                            <button type="button" class="btn btn-primary btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fab fa-get-pocket"></i> Okay</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
}
?>
<div class="container-fluid">
	<div class="col-md-12 card bg-light card-body">

		<center><h4><i class="fa fa-envelope"></i> Messages</h4></center><br />

		<div class="row justify-content-center">
    
		<div class="col-md-12">
				<ul class="nav nav-tabs nav-justified">
					<li class="nav-item active"><a class="nav-link active" data-bs-toggle="tab" href="#home"><i class="far fa-envelope"></i>&nbsp; Inbox</a></li>
					<li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#menu1"><i class="far fa-paper-plane"></i>&nbsp; Send Message</a></li>
				</ul>

				<div class="tab-content">
					<div id="home" class="tab-pane fade show active">
            
						<br />
			
						<table id="dt-basic" class="table table-striped table-bordered" cellspacing="0" width="100%">
							<thead>
								<tr>
									<th><i class="fa fa-user"></i> Sender</th>
									<th><i class="far fa-calendar-alt"></i> Date</th>
									<th><i class="fa fa-cog"></i> Actions</th>
								</tr>
							</thead>
							<tbody>
<?php
$querypm = mysqli_query($mysqli, "SELECT * FROM messages WHERE toid='$player_id' ORDER BY date, time DESC");
while ($rowpm = mysqli_fetch_assoc($querypm)) {
    $from_id  = $rowpm['fromid'];
    $querypms = mysqli_query($mysqli, "SELECT * FROM players WHERE id='$from_id' LIMIT 1");
    $rowpms   = mysqli_fetch_assoc($querypms);
?>
								<tr>
									<td><a href="player.php?id=<?php
    echo $rowpm['fromid'];
?>" style="text-decoration: none;"><img src="<?php
    echo $rowpms['avatar'];
?>" width="10%" />&nbsp; <?php
    echo $rowpms['username'];
?></a>&nbsp;
<?php
    $timeonline = time() - 60;
    if ($rowpms['timeonline'] > $timeonline) {
        echo '<span class="badge bg-success" title="Online"><i class="fa fa-circle"></i></span>';
    }
    echo '&nbsp;';
    if ($rowpms['role'] == "Admin") {
        echo '<span class="badge bg-danger"><i class="fa fa-bookmark"></i> ' . $rowpms['role'] . '</span> ';
    }
    if ($rowpms['role'] == "VIP") {
        echo '<span class="badge bg-warning"><i class="fa fa-star"></i> ' . $rowpms['role'] . '</span> ';
    }
	if ($rowpms['role'] == "Banned") {
        echo '<span class="badge bg-secondary"><i class="fa fa-ban"></i> ' . $rowpms['role'] . '</span> ';
    }
?>
</td>
									<td><i class="fa fa-calendar"></i> <b><?php
    echo $rowpm['date'];
?></b> at <i class="fas fa-clock"></i> <b><?php
    echo $rowpm['time'];
?></b></td>
									<td>
<?php
    if ($rowpm['viewed'] == "Yes") {
        echo '<a href="?view=' . $rowpm['id'] . '" class="btn btn-flat btn-primary"><i class="fa fa-envelope-open"></i>&nbsp; View</a>';
    } else {
        echo '<a href="?view=' . $rowpm['id'] . '" class="btn btn-flat btn-success"><i class="fa fa-envelope"></i>&nbsp; View</a>';
    }
?>
										<a href="?delete=<?php
    echo $rowpm['id'];
?>" class="btn btn-flat btn-danger"><i class="fa fa-trash"></i> Delete</a>
									</td>
								</tr>
<?php
}
?>
							</tbody>
						</table>

					</div>
					<div id="menu1" class="tab-pane fade">
            
						<br />
			
						<form action="" method="post">
							<div class="form-group">
								<label for="toid" style="width: 100%;">
									<i class="fa fa-user"></i> Recipient
								</label>
								<select class="form-control select2" name="toid" id="toid" required>
<?php
$stmt = $mysqli->prepare("SELECT * FROM players WHERE id!=? ORDER BY username");
$stmt->bind_param("i", $player_id);
$stmt->execute();
$queryap = $stmt->get_result();
$stmt->close();
while ($rowap = mysqli_fetch_assoc($queryap)) {
?>
									<option value="<?php
    echo $rowap['id'];
?>"><?php
    echo $rowap['username'];
?></option>
<?php
}
?>
								</select>
							</div>
							
							<div class="form-group mt-3">
								<label for="content" style="width: 100%;">
									<i class="far fa-file-alt"></i> Message
								</label>
								<textarea class="form-control" id="content" name="content" rows="4" required></textarea>
							</div>
							<button type="submit" name="sendm" class="btn btn-primary col-12"><i class="fa fa-paper-plane"></i> Send</button>
						</form>
			
					</div>
				</div>
		</div>

		</div>
	</div>
</div>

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
	
    $(".select2").select2({width: '100%', theme: 'bootstrap-5'});

} );
</script>   

<?php
footer();
?>