<?php
require "config.php";

if (basename($_SERVER['SCRIPT_NAME']) != 'paypal-ipn.php') {
  $_GET  = filter_input_array(INPUT_GET, FILTER_SANITIZE_SPECIAL_CHARS);
  $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
}

function percent($num_amount, $num_total)
{
    @$count1 = $num_amount / $num_total;
    $count2  = $count1 * 100;
    $count3  = number_format($count2, 0);
    return $count3;
}

if (isset($_SESSION['username'])) {
    
    $uname = $_SESSION['username'];
    
    // ✅ FIXED: Using prepared statement
    $stmt = $mysqli->prepare("SELECT * FROM `players` WHERE username=?");
    $stmt->bind_param("s", $uname);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->num_rows;
    
    if ($count <= 0) {
        echo '<meta http-equiv="refresh" content="0; url=index.php" />';
        exit;
    }
    
    $rowu = $result->fetch_assoc();
    $stmt->close();
    
    $query = mysqli_query($mysqli, "SELECT * FROM `settings` WHERE id='1' LIMIT 1");
    $row   = mysqli_fetch_assoc($query);
?>

<div id="stats">
	<h6><i class="far fa-money-bill-alt"></i> Money: <span class="badge bg-success"><?php
    echo htmlspecialchars($rowu['money']);
?></span></h6>
    <h6><i class="fa fa-inbox"></i> Gold: <span class="badge bg-warning text-dark"><?php
    echo htmlspecialchars($rowu['gold']);
?></span></h6>
    <h6><i class="fa fa-server"></i> Level: <span class="badge bg-secondary"><?php
    echo htmlspecialchars($rowu['level']);
?></span></h6>
    <h6><i class="fa fa-star"></i> Respect: <span class="badge bg-primary"><?php
    echo htmlspecialchars($rowu['respect']);
?></span></h6>
</div>

<div id="stats2">
	<div class="row">
        <div class="col-lg-6">
            <h6><i class="fa fa-heart"></i> Health</h6>
            <div class="progress">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" style="width: <?php
    echo percent($rowu['health'], 100);
?>%;">
					<?php
    echo htmlspecialchars($rowu['health']);
?> / 100
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <h6><i class="fa fa-bolt"></i> Energy</h6>
            <div class="progress mb-3">
                <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: <?php
    echo percent($rowu['energy'], 100);
?>%;">
                    <?php
    echo htmlspecialchars($rowu['energy']);
?> / 100
                </div>
            </div>
        </div>
	</div>
</div>

<div id="skills">
	<div class="row">
        <div class="col-lg-6">
            <h6><i class="fa fa-user-shield"></i> Power</h6>
            <div class="progress">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" style="width: <?php
    echo percent($rowu['power'], 100);
?>%;">
					<?php
    echo htmlspecialchars($rowu['power']);
?> / 100
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <h6><i class="fa fa-running"></i> Agility</h6>
            <div class="progress mb-3">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-info" style="width: <?php
    echo percent($rowu['agility'], 100);
?>%;">
                    <?php
    echo htmlspecialchars($rowu['agility']);
?> / 100
                </div>
            </div>
        </div>
	</div>
</div>

<div id="skills2">
	<div class="row">
        <div class="col-lg-6">
            <h6><i class="fa fa-dumbbell"></i> Endurance</h6>
            <div class="progress">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" style="width: <?php
    echo percent($rowu['endurance'], 100);
?>%;">
					<?php
    echo htmlspecialchars($rowu['endurance']);
?> / 100
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <h6><i class="fa fa-brain"></i> Intelligence</h6>
            <div class="progress mb-3">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: <?php
    echo percent($rowu['intelligence'], 100);
?>%;">
                    <?php
    echo htmlspecialchars($rowu['intelligence']);
?> / 100
                </div>
            </div>
        </div>
	</div>
</div>

<div id="globalchat">
	<div class="card">
		<div class="card-header bg-success text-white">
			<i class="fa fa-comments"></i> Global Chat
		</div>
		<div class="card-body" style="max-height: 300px; overflow-y: scroll;">
<?php
    $querygc = mysqli_query($mysqli, "SELECT * FROM `global_chat` ORDER BY id DESC LIMIT 15");
    while ($rowgc = mysqli_fetch_assoc($querygc)) {
        $author_id = $rowgc['player_id'];
        
        // ✅ FIXED: Using prepared statement
        $stmt = $mysqli->prepare("SELECT * FROM `players` WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $author_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $rowgcp = $result->fetch_assoc();
        $stmt->close();
?>
			<div class="row">
				<div class="col-3 col-md-2">
					<img src="<?php
        echo htmlspecialchars($rowgcp['avatar']);
?>" width="100%">
				</div>
				<div class="col-9 col-md-10">
					<a href="player.php?id=<?php
        echo htmlspecialchars($author_id);
?>"><b><?php
        echo htmlspecialchars($rowgcp['username']);
?></b></a><br />
					<span class="text-muted"><?php
        echo htmlspecialchars($rowgc['message']);
?></span>
				</div>
			</div>
			<span class="text-muted float-end small"><i><?php
        echo htmlspecialchars($rowgc['time']);
?></i></span><hr />
<?php
    }
?>
		</div>
		<div class="card-footer">
			<form action="" method="post">
				<div class="input-group">
					<input type="text" class="form-control" name="chatmessage" placeholder="Type a message..." maxlength="255" required>
					<button type="submit" class="btn btn-success"><i class="fa fa-paper-plane"></i></button>
				</div>
			</form>
		</div>
	</div>
</div>

<?php
    $timeon  = time() - 60;
    $queryop = mysqli_query($mysqli, "SELECT * FROM `players` WHERE timeonline > $timeon");
    $countop = mysqli_num_rows($queryop);
?>
        <div id="online">
            <a href="leaderboard.php?tab=onlineplayers" class="btn btn-sm btn-success col-12 float-end">
				<i class="fa fa-users"></i> Online <span class="badge bg-info"><?php
    echo $countop;
?></span>
			</a>
        </div>

<?php
    // ============================================================================
    // GLOBAL CHAT - MESSAGE INSERT - CRITICAL FIX
    // ============================================================================
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $chat_message = $_POST['chatmessage'];
        $player_id    = $rowu['id'];
        $date         = date('d F Y');
        $time         = date('H:i');

        // ✅ FIXED: Using prepared statement to prevent SQL injection
        $stmt = $mysqli->prepare("SELECT * FROM `global_chat` WHERE player_id=? AND message=? AND date=? LIMIT 1");
        $stmt->bind_param("iss", $player_id, $chat_message, $date);
        $stmt->execute();
        $result = $stmt->get_result();
        $countgcm = $result->num_rows;
        $stmt->close();
        
        if ($countgcm == 0 && $chat_message != "") {
            // ✅ FIXED: Using prepared statement for INSERT
            $stmt = $mysqli->prepare("INSERT INTO `global_chat` (player_id, message, date, time) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $player_id, $chat_message, $date, $time);
            $stmt->execute();
            $stmt->close();
        }
    }

}
?>
