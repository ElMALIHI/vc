<?php
require("core.php");
head();

if (isset($_POST['save'])) {
    
    $title                 = addslashes(strip_tags($_POST['title']));
    $description           = addslashes(strip_tags($_POST['description']));
    $start_money           = addslashes(strip_tags($_POST['start-money']));
    $start_gold            = addslashes(strip_tags($_POST['start-gold']));
	$fight_race_win_money  = addslashes(strip_tags($_POST['win-money']));
	$fight_race_win_gold   = addslashes(strip_tags($_POST['win-gold']));
	$fight_race_lose_money = addslashes(strip_tags($_POST['lose-money']));
	$max_power             = addslashes(strip_tags($_POST['max-power']));
	$max_agility           = addslashes(strip_tags($_POST['max-agility']));
	$max_endurance         = addslashes(strip_tags($_POST['max-endurance']));
	$max_intelligence      = addslashes(strip_tags($_POST['max-intelligence']));
	$dailybonus_money      = addslashes(strip_tags($_POST['dailybonus-money']));
	$dailybonus_gold       = addslashes(strip_tags($_POST['dailybonus-gold']));
    $paypal_email          = addslashes(strip_tags($_POST['paypal-email']));
	$system_email          = addslashes(strip_tags($_POST['system-email']));
    $gcaptcha_sitekey      = addslashes(strip_tags($_POST['gcaptcha-sitekey']));
    $gcaptcha_secretkey    = addslashes(strip_tags($_POST['gcaptcha-secretkey']));
    $tips_effect           = addslashes(strip_tags($_POST['tips-effect']));
    
    $content = addslashes(htmlentities($_POST['content']));
    
    $query = mysqli_query($mysqli, "UPDATE `settings` SET 
		title='$title', 
		description='$description', 
		startmoney='$start_money', 
		startgold='$start_gold', 
		fight_race_win_money='$fight_race_win_money', 
		fight_race_win_gold='$fight_race_win_gold', 
		fight_race_lose_money='$fight_race_lose_money', 
		max_power='$max_power', 
		max_agility='$max_agility', 
		max_endurance='$max_endurance', 
		max_intelligence='$max_intelligence', 
		dailybonus_money='$dailybonus_money', 
		dailybonus_gold='$dailybonus_gold', 
		paypal_email='$paypal_email', 
		system_email='$system_email',
		gcaptcha_sitekey='$gcaptcha_sitekey', 
		gcaptcha_secretkey='$gcaptcha_secretkey', 
		tips_effect='$tips_effect', 
		about='$content' 
	WHERE id=1");
    
    echo '<meta http-equiv="refresh" content="0; url=game-settings.php" />';
    
}
?>
<div class="content-wrapper">

			<!--CONTENT CONTAINER-->
			<!--===================================================-->
			<div id="content-container">
				
				<section class="content-header">
    			  <h1><i class="fas fa-cogs"></i> Game Settings</h1>
    			  <ol class="breadcrumb">
   			         <li><a href="dashboard.php"><i class="fas fa-home"></i> Admin Panel</a></li>
    			     <li class="active">Game Settings</li>
    			  </ol>
    			</section>


				<!--Page content-->
				<!--===================================================-->
				<section class="content">

                <div class="row">
                    
				<div class="col-md-12">
<form class="form-horizontal" method="post">
				    <div class="box">
						<div class="box-header">
							<h3 class="box-title"><i class="fas fa-cog"></i> Game Settings</h3>
						</div>
						<div class="box-body">
<?php
$query = mysqli_query($mysqli, "SELECT * FROM `settings`");
$row   = mysqli_fetch_array($query);
?>
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Title:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fas fa-font"></i></span>
													<input type="text" class="form-control" name="title" value="<?php
echo $row['title'];
?>" required>
                                                    </div>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Description:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fas fa-align-justify"></i></span>
													<input type="text" class="form-control" name="description" value="<?php
echo $row['description'];
?>">
                                                    </div>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Start Money:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fas fa-dollar-sign"></i></span>
													<input type="number" class="form-control" name="start-money" value="<?php
echo $row['startmoney'];
?>" min="0" required>
                                                    </div>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Start Gold:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fas fa-inbox"></i></span>
													<input type="number" class="form-control" name="start-gold" value="<?php
echo $row['startgold'];
?>" min="0" required>
                                                    </div>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Fight/Race Won money prize:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="far fa-money-bill-alt"></i></span>
													<input type="number" class="form-control" name="win-money" value="<?php
echo $row['fight_race_win_money'];
?>" min="0" required>
                                                    </div>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Fight/Race Won gold prize:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fas fa-inbox"></i></span>
													<input type="number" class="form-control" name="win-gold" value="<?php
echo $row['fight_race_win_gold'];
?>" min="0" required>
                                                    </div>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Fight/Race Loss money:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="far fa-money-bill-alt"></i></span>
													<input type="number" class="form-control" name="lose-money" value="<?php
echo $row['fight_race_lose_money'];
?>" min="0" required>
                                                    </div>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Maximum Power:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fas fa-child"></i></span>
													<input type="number" class="form-control" name="max-power" value="<?php
echo $row['max_power'];
?>" min="0" required>
                                                    </div>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Maximum Agility:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fas fa-retweet"></i></span>
													<input type="number" class="form-control" name="max-agility" value="<?php
echo $row['max_agility'];
?>" min="0" required>
                                                    </div>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Maximum Endurance:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fas fa-heartbeat"></i></span>
													<input type="number" class="form-control" name="max-endurance" value="<?php
echo $row['max_endurance'];
?>" min="0" required>
                                                    </div>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Maximum Intelligence:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fab fa-usb"></i></span>
													<input type="number" class="form-control" name="max-intelligence" value="<?php
echo $row['max_intelligence'];
?>" min="0" required>
                                                    </div>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Daily Bonus - Money:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="far fa-money-bill-alt"></i></span>
													<input type="number" class="form-control" name="dailybonus-money" value="<?php
echo $row['dailybonus_money'];
?>" min="0" required>
                                                    </div>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Daily Bonus - Gold:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fas fa-inbox"></i></span>
													<input type="number" class="form-control" name="dailybonus-gold" value="<?php
echo $row['dailybonus_gold'];
?>" min="0" required>
                                                    </div>
												</div>
											</div>
											
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">PayPal:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fab fa-paypal"></i></span>
													<input type="email" class="form-control" name="paypal-email" value="<?php
echo $row['paypal_email'];
?>">
                                                    </div>
												</div>
											</div>
											
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">System E-Mail:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fas fa-envelope"></i></span>
													<input type="email" class="form-control" name="system-email" value="<?php
echo $row['system_email'];
?>">
                                                    </div>
												</div>
											</div>
											
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">reCAPTCHA v2 Site Key:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fas fa-key"></i></span>
													<input type="text" class="form-control" name="gcaptcha-sitekey" value="<?php
echo $row['gcaptcha_sitekey'];
?>" required>
                                                    </div>
												</div>
											</div>
											
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">reCAPTCHA v2 Secret Key:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fas fa-key"></i></span>
													<input type="text" class="form-control" name="gcaptcha-secretkey" value="<?php
echo $row['gcaptcha_secretkey'];
?>" required>
                                                    </div>
												</div>
											</div>
											
											<div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Tips Effect:</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="fas fa-magic"></i></span>
													<select name="tips-effect" class="form-control" required>
        <option value="1" <?php
if ($row['tips_effect'] == '1') {
    echo 'selected';
}
?>>Marquee</option>
        <option value="2" <?php
if ($row['tips_effect'] == '2') {
    echo 'selected';
}
?>>Fade In / Out</option>
    </select>
                                                    </div>
												</div>
											</div>
											
											<br /><h4 class="box-title"><i class="far fa-file-alt"></i> About The Game</h4>
											
										    <div class="form-group">
												<label class="col-md-3 control-label" for="inputDefault">Content (HTML Supported):</label>
												<div class="col-md-8">
                                                    <div class="input-group">
                                                    <span class="input-group-addon"><i class="far fa-file-alt"></i></span>
													<textarea class="form-control" id="summernote" name="content" rows="20"><?php
echo $row['about'];
?></textarea>
                                                    </div>
												</div>
											</div>
											
                        </div>
                        <div class="panel-footer text-left">
							<button class="btn btn-flat btn-primary" name="save" type="submit">Save</button>
				            <button type="reset" class="btn btn-flat btn-default">Reset</button>
				        </div>
                     </div>
</form>
                </div>
				</div>
                    
				</div>
				<!--===================================================-->
				<!--End page content-->


			</div>
			<!--===================================================-->
			<!--END CONTENT CONTAINER-->
<script>
$(document).ready(function() {
	
	$('#summernote').summernote({
        height: 400
    });
	
} );
</script>
<?php
footer();
?>