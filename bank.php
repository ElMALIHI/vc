<?php
require "core.php";
head();

$player_id = $rowu['id'];

if ($rowu['level'] <= 10) {
    $depositcapacity = 50000;
} elseif ($rowu['level'] <= 17) {
    $depositcapacity = 100000;
} else {
    $depositcapacity = 150000;
}


if (isset($_POST['deposit'])) {
    $dmoney = $_POST['dmoney'];
    if (!ctype_digit($dmoney)) {
        echo '
        <script type="text/javascript">
            $(document).ready(function() {
                $("#deposit-problem").modal(\'show\');
            });
        </script>

        <div id="deposit-problem" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Depositing Money</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-danger">Invalid amount of money</span></h4><br />
                            <button type="button" class="btn btn-primary btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fa fa-times-circle"></i> Close</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
    } elseif ($dmoney > $rowu['money']) {
        echo '
        <script type="text/javascript">
            $(document).ready(function() {
                $("#deposit-problem").modal(\'show\');
            });
        </script>

        <div id="deposit-problem" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Depositing Money</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-danger">You do not have such amount of money</span></h4><br />
                            <button type="button" class="btn btn-primary btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fa fa-times-circle"></i> Close</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
    } elseif ($dmoney < 99) {
        echo '
		<script type="text/javascript">
            $(document).ready(function() {
                $("#deposit-problem").modal(\'show\');
            });
        </script>

        <div id="deposit-problem" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Depositing Money</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-info">The minimum allowed amount is $100</span></h4><br />
                            <button type="button" class="btn btn-primary btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fa fa-times-circle"></i> Close</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
    } elseif ($rowu['bank'] >= $depositcapacity) {
        echo '
		<script type="text/javascript">
            $(document).ready(function() {
                $("#deposit-problem").modal(\'show\');
            });
        </script>

        <div id="deposit-problem" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Depositing Money</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-warning">The deposit box is full</span></h4><br />
                            <button type="button" class="btn btn-primary btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fa fa-times-circle"></i> Close</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
    } else {
        if (($dmoney + $rowu['bank']) > $depositcapacity) {
			// Money Deposit = Bank Capacity - Money in the Bank
            $moneyd      = $depositcapacity - $rowu['bank'];
            //$moneyreturn = $dmoney - $moneyd;
            
            $stmt = $mysqli->prepare("UPDATE players SET money=money-?, bank=bank+? WHERE id=?");
            $stmt->bind_param("iii", $moneyd, $moneyd, $player_id);
            $stmt->execute();
            $stmt->close();
        } else {
            $stmt = $mysqli->prepare("UPDATE players SET money=money-?, bank=bank+? WHERE id=?");
            $stmt->bind_param("iii", $dmoney, $dmoney, $player_id);
            $stmt->execute();
            $stmt->close();
        }
        
        echo '
		<script type="text/javascript">
            $(document).ready(function() {
                $("#deposit-success").modal(\'show\');
            });
        </script>

        <div id="deposit-success" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Depositing Money</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-success">Successfully deposited $' . $dmoney . '</span></h4><br />
							<img src="images/icons/money.png" width="20%" height="auto" /><br />
                            <button type="button" class="btn btn-success btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fa fa-times-circle"></i> Close</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
    }
}

if (isset($_POST['withdraw'])) {
    $wmoney = $_POST['wmoney'];
    if ($wmoney > $rowu['bank']) {
        echo '
		<script type="text/javascript">
            $(document).ready(function() {
                $("#withdraw-problem").modal(\'show\');
            });
        </script>

        <div id="withdraw-problem" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Withdrawing Money</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-danger">Insufficient Availability</span></h4><br />
                            <button type="button" class="btn btn-primary btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fa fa-times-circle"></i> Close</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
    } elseif ($wmoney < 50) {
        echo '
		<script type="text/javascript">
            $(document).ready(function() {
                $("#withdraw-problem").modal(\'show\');
            });
        </script>

        <div id="withdraw-problem" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Withdrawing Money</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-info">The minimum allowed amount is $100</span></h4><br />
                            <button type="button" class="btn btn-primary btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fa fa-times-circle"></i> Close</button>
                        </center>
                    </div>
                </div>
            </div>
        </div>';
    } else {
        $stmt = $mysqli->prepare("UPDATE players SET money=money+?, bank=bank-? WHERE id=?");
        $stmt->bind_param("iii", $wmoney, $wmoney, $player_id);
        $stmt->execute();
        $stmt->close();
        echo '
		<script type="text/javascript">
            $(document).ready(function() {
                $("#withdraw-success").modal(\'show\');
            });
        </script>

        <div id="withdraw-success" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Withdrawing Money</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <h4><span class="badge bg-success">Successfully withdrawn $' . $wmoney . '</span></h4><br />
							<img src="images/icons/money.png" width="20%" height="auto" /><br />
                            <button type="button" class="btn btn-success btn-md col-12" data-bs-dismiss="modal" aria-hidden="true"><i class="fa fa-times-circle"></i> Close</button>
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

		<center><h4><i class="fa fa-university"></i> Bank</h4><br />
	
		<div class="row">
<?php
$stmt = $mysqli->prepare("SELECT bank FROM `players` WHERE username=? LIMIT 1");
$stmt->bind_param("s", $uname);
$stmt->execute();
$userb = $stmt->get_result();
$stmt->close();
$rowub = mysqli_fetch_assoc($userb);
?>
			<div class="col-md-1"></div>
			<div class="col-md-10">
				<h6><i class="fa fa-lock"></i> Deposited Money [$ <?php
echo $rowub['bank'];
?> / $ <?php
echo $depositcapacity;
?>]</h6>
				<div class="progress">
					<div class="progress-bar progress-bar-striped progress-bar-animated bg-info" style="width: <?php
echo percent($rowub['bank'], $depositcapacity);
?>%;">
                    $ <?php
echo $rowub['bank'];
?> / $ <?php
echo $depositcapacity;
?>
					</div>
				</div>
			</div>
			<div class="col-md-1"></div>
		</div>
	       
		<br /><br /><br />
		   
		<div class="row">
			<div class="col-md-6">
				<div class="card">
					<div class="card-header">
						<i class="fa fa-upload"></i> Deposit Money
					</div>
			        <div class="card-body">
						<form method="post" action="">
							<input name="dmoney" class="form-control" type="number" value="100" min="100" max="<?php
echo $depositcapacity;
?>" required>
							<input value="Deposit" class="btn btn-primary col-12" name="deposit" type="submit">
						</form>
					</div>
				</div>
			</div>
	
			<div class="col-md-6">
				<div class="card">
					<div class="card-header">
						<i class="fa fa-download"></i> Withdraw Money
					</div>
					<div class="card-body">
						<form method="post">
							<input name="wmoney" class="form-control" type="number" value="<?php
echo $rowub['bank'];
?>" min="100" max="<?php
echo $rowub['bank'];
?>" required>
							<input value="Withdraw" class="btn btn-primary col-12" name="withdraw" type="submit">
						</form>
					</div>
				</div>
			</div>
		</div>
	
	</center>
	</div>
</div>
<?php
footer();
?>