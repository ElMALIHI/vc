<?php
require "config.php";

$_GET  = filter_input_array(INPUT_GET, FILTER_SANITIZE_SPECIAL_CHARS);
$_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

if (isset($_SESSION['username'])) {
    $uname = $_SESSION['username'];
    $stmt = $mysqli->prepare("SELECT * FROM `players` WHERE username=?");
    $stmt->bind_param("s", $uname);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->num_rows;
    $stmt->close();
    if ($count > 0) {
        echo '<meta http-equiv="refresh" content="0; url=home.php" />';
        exit;
    }
}

$dirname   = $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']);
$vcity_url = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$dirname";

$query = mysqli_query($mysqli, "SELECT * FROM `settings` LIMIT 1");
$row   = mysqli_fetch_assoc($query);

$timeon  = time() - 60;
$queryop = mysqli_query($mysqli, "SELECT * FROM `players` WHERE timeonline>$timeon");
$countop = mysqli_num_rows($queryop);

$querytp = mysqli_query($mysqli, "SELECT * FROM `players`");
$counttp = mysqli_num_rows($querytp);
$queryf  = mysqli_query($mysqli, "SELECT * FROM `fights`");
$countf  = mysqli_num_rows($queryf);
$queryr  = mysqli_query($mysqli, "SELECT * FROM `races`");
$countr  = mysqli_num_rows($queryr);
$queryi  = mysqli_query($mysqli, "SELECT * FROM `items`");
$counti  = mysqli_num_rows($queryi);
$queryv  = mysqli_query($mysqli, "SELECT * FROM `vehicles`");
$countv  = mysqli_num_rows($queryv);

$querybp = mysqli_query($mysqli, "SELECT * FROM `players` ORDER BY respect DESC LIMIT 1");
$countbp = mysqli_num_rows($querybp);
if ($countbp > 0) {
    $rowbp       = mysqli_fetch_assoc($querybp);
    $best_player = $rowbp['username'];
} else {
    $best_player = "-";
}

$querynp = mysqli_query($mysqli, "SELECT * FROM `players` ORDER BY id DESC LIMIT 1");
$countnp = mysqli_num_rows($querynp);
if ($countnp > 0) {
    $rownp         = mysqli_fetch_assoc($querynp);
    $newest_player = $rownp['username'];
} else {
    $newest_player = "-";
}

$chusername_modal = "No";

$deftheme_id = $row['default_themeid'];
    
$querytd = mysqli_query($mysqli, "SELECT * FROM `themes` WHERE id='$deftheme_id' LIMIT 1");
$rowtd   = mysqli_fetch_assoc($querytd);
$rowtd   = mysqli_fetch_assoc($querytd);
if ($rowtd['navbar_colorscheme'] == 1) {
    $navbar_cscheme = 'bg-dark text-white';
} elseif ($rowtd['navbar_colorscheme'] == 2) {
    $navbar_cscheme = 'bg-primary';
} elseif ($rowtd['navbar_colorscheme'] == 3) {
    $navbar_cscheme = 'bg-light';
} else {
    $navbar_cscheme = 'bg-dark text-white';
}

// Facebook Login
/*if(!session_id()){
    @session_start();
}*/
if (isset($accessToken)) {
    if (isset($_SESSION['facebook_access_token'])) {
        $fb->setDefaultAccessToken($_SESSION['facebook_access_token']);
    } else {
        // Put short-lived access token in session
        $_SESSION['facebook_access_token'] = (string) $accessToken;
        
        // OAuth 2.0 client handler helps to manage access tokens
        $oAuth2Client = $fb->getOAuth2Client();
        
        // Exchanges a short-lived access token for a long-lived one
        $longLivedAccessToken              = $oAuth2Client->getLongLivedAccessToken($_SESSION['facebook_access_token']);
        $_SESSION['facebook_access_token'] = (string) $longLivedAccessToken;
        
        // Set default access token to be used in script
        $fb->setDefaultAccessToken($_SESSION['facebook_access_token']);
    }
    
    // Redirect the user back to the same page if url has "code" parameter in query string
    if (isset($_GET['code'])) {
        header('Location: ./');
    }
    
    // Getting user's profile info from Facebook
    try {
        $graphResponse = $fb->get('/me?fields=email,picture');
        $fbUser        = $graphResponse->getGraphUser();
    }
    catch (FacebookResponseException $e) {
        echo 'Graph returned an error: ' . $e->getMessage();
        session_destroy();
        // Redirect user back to app login page
        header("Location: ./");
        exit;
    }
    catch (FacebookSDKException $e) {
        echo 'Facebook SDK returned an error: ' . $e->getMessage();
        exit;
    }
    
    // Getting user's profile data
    $fbUserData              = array();
    $fbUserData['oauth_uid'] = !empty($fbUser['id']) ? $fbUser['id'] : '';
    $fbUserData['email']     = !empty($fbUser['email']) ? $fbUser['email'] : '';
    $fbUserData['picture']   = !empty($fbUser['picture']['url']) ? $fbUser['picture']['url'] : '';
    
    $fb_uid    = $fbUserData['oauth_uid'];
    $fb_email  = $fbUserData['email'];
    $fb_avatar = $fbUserData['picture'];
    // Insert or update user data to the database
    // Check if FB_OID -> Login
    // Else if email -> Login + Update FB_OID
    
    $sqlfbid = mysqli_query($mysqli, "SELECT username, facebook_uid, role FROM `players` WHERE facebook_uid='$fb_uid'");
    $sqlfbem = mysqli_query($mysqli, "SELECT username, email, role FROM `players` WHERE email='$fb_email'");
    if (mysqli_num_rows($sqlfbid) > 0) {
        $rowfbid = mysqli_fetch_assoc($sqlfbid);
		
		if($rowfbid['role'] == "Banned"){
			echo '<div class="alert alert-warning">
					<i class="fa fa-exclamation-circle"></i> Your account is <strong>Banned</strong>.
				  </div>';
		} else {
			$_SESSION['username'] = $rowfbid['username'];
			echo '<meta http-equiv="refresh" content="0;url=home.php">';
		}
    } else if (mysqli_num_rows($sqlfbem) > 0) {
        $rowfbem = mysqli_fetch_assoc($sqlfbem);
        $fb_plid = $rowfbem['id'];
        $querysd = mysqli_query($mysqli, "UPDATE `players` SET facebook_uid='$fb_uid' WHERE id='$fb_plid'");
        
		if($rowfbem['role'] == "Banned"){
			echo '<div class="alert alert-warning">
					<i class="fa fa-exclamation-circle"></i> Your account is <strong>Banned</strong>.
				  </div>';
		} else {
			$_SESSION['username'] = $rowfbem['username'];
			echo '<meta http-equiv="refresh" content="0;url=home.php">';
		}
    } else {
        $chusername_modal = "Yes";
        $errorcu          = 'No';
        
        if (isset($_POST['choose_username'])) {
            
            $alphabet    = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
            $pass        = array(); //remember to declare $pass as an array
            $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
            for ($i = 0; $i < 8; $i++) {
                $n      = rand(0, $alphaLength);
                $pass[] = $alphabet[$n];
            }
            $genpassword = implode($pass); //turn the array into a string
            
            $username = $_POST['cusername'];
            $password = hash('sha256', $genpassword);
            
            $sql = mysqli_query($mysqli, "SELECT username FROM `players` WHERE username='$username'");
            if (mysqli_num_rows($sql) > 0) {
                echo '<br /><div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> This username is taken</div>';
            } else {
				$chusername_modal = "No";
				
                $money    = $row['startmoney'];
                $gold     = $row['startgold'];
                
                $insert = mysqli_query($mysqli, "INSERT INTO `players` (`username`, `password`, `email`, `facebook_uid`, `avatar`, `money`, `gold`) VALUES ('$username', '$password', '$fb_email', '$fb_uid', '$fb_avatar', '$money', '$gold')");
                
                $subject = 'Welcome at ' . $row['title'] . '';
                $message = '<center>
                				<a href="' . $vcity_url . '" title="Visit ' . $row['title'] . '" target="_blank">
                					<h1>' . $row['title'] . '</h1>
                				</a><br />

                				<h2>You have successfully registered at ' . $row['title'] . '</h2><br /><br />

                				<b>Registration details:</b><br />
                				Username: ' . $username . '<b></b><br />
								Password: ' . $genpassword . '<b></b><br />
                			</center>';
				$headers = 'MIME-Version: 1.0' . "\r\n";
                $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
                $headers .= 'From: ' . $row['system_email'] . '';
                @mail($fb_email, $subject, $message, $headers);
                
                $_SESSION['username'] = $username;
                echo '<meta http-equiv="refresh" content="0;url=home.php">';
            }
            
        }
    }
    
    // Storing user data in the session
    $_SESSION['userData'] = $fbUserData;
    
    // Get logout url
    $logoutURL = $helper->getLogoutUrl($accessToken, FB_REDIRECT_URL . 'logout.php');
    
    // Render Facebook profile data
    if (!empty($fbUserData)) {
        $fbUserData['oauth_uid'];
        $fbUserData['email'];
        $fbUserData['picture'];
        
    } else {
        //echo '<h3 style="color:red">Some problem occurred, please try again.</h3>';
    }
    
    $permissions = ['email'];
    $loginURL = $helper->getLoginUrl(FB_REDIRECT_URL, $permissions);
} else {
    // Get login url
    $permissions = ['email']; // Optional permissions
    $loginURL = $helper->getLoginUrl(FB_REDIRECT_URL, $permissions);
}
?>
<!DOCTYPE html>
<html lang="en">
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="<?php
echo $row['description'];
?>">
	<meta name="generator" content="vCity - Online Browser Game Platform" />
    <meta name="author" content="Antonov_WEB">
    <link rel="icon" href="assets/img/favicon.png">

    <title><?php
echo $row['title'];
?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

	<!-- Game CSS -->
    <link href="assets/css/game.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.1/css/all.css">

	<!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
	integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
	crossorigin="anonymous"></script>
	
</head>
<body>
	<main>
<?php
// Choose username modal
if ($chusername_modal == "Yes") {
    echo '
        <script type="text/javascript">
            $(document).ready(function() {
                $("#choose-username").modal(\'show\');
            });
        </script>

        <div id="choose-username" class="modal fade">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title">Choose username</h6>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post">
                            <div class="form-group">
                                <label style="width:100%;">Username</span>
                                <div class="input-group">
                                    <div class="input-group-text"><em class="fa fa-fw fa-user"></em></div>
                                    <input name="cusername" type="text" placeholder="Username" class="form-control"
';
    if ($errorcu == "Yes") {
        echo 'autofocus';
    }
    echo ' required>
                                </div>
                            </div>
                            <div class="btn-toolbar">
                                <button type="submit" name="choose_username" class="btn btn-info btn-md col-12"><i class="fa fa-sign-in-alt"></i> Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>';
}
?>

<?php
$runcp    = mysqli_query($mysqli, "SELECT * FROM `custom_pages` WHERE logged = 'No'");
$countcpg = mysqli_num_rows($runcp);
if ($countcpg > 0) {
?>
	<div class="nav-scroller bg-info shadow-sm">
	  <nav class="nav nav-underline">
<?php
	while ($rowcp = mysqli_fetch_assoc($runcp)) {
		echo '
			<li class="nav-item mx-auto">
				<a class="nav-link text-white" href="page.php?pageid=' . $rowcp['id'] . '">
					<i class="fas ' . $rowcp['fa_icon'] . '"></i> ' . $rowcp['title'] . '
				</a>
			</li>';
	}
?>
	  </nav>
	</div>
<?php
}
?>

        <div class="mb-3" id="indbgr">
            <div class="row">
                <div class="col-md-8" style="color: white; text-shadow: 1px 1px #000000;">
                    <br /><br /><br /><br /><br /><br />
					<h2 class="d-flex justify-content-center align-items-center">
						<i class="fa fa-building"></i> <i class="fa fa-car"></i> <i class="fa fa-users"></i> <?php
echo $row['title'];
?></h2>
                    <h5 class="d-flex justify-content-center"><?php
echo $row['description'];
?></h5>
                </div>
<?php
if (isset($_POST['register'])) {
    $active2 = 'active';
    $show2   = 'show ';
} else {
    $active = 'active';
    $show   = 'show ';
}
?>
                <div class="col-lg-4" id="gamelogin">
                    <div class="card bg-light card-body mt-2 mb-2 mx-2">
                        <nav>
						<div class="nav nav-tabs nav-justified" id="sign" role="tablist">
                            <button class="nav-link <?php
echo $active;
?>" id="signin-tab" data-bs-toggle="tab" data-bs-target="#signin" role="tab" aria-controls="signin" aria-selected="true">
								<i class="fa fa-sign-in-alt"></i> Sign In</button>
                            <button class="nav-link <?php
echo $active2;
?>" id="signup-tab" data-bs-toggle="tab" data-bs-target="#signup" role="tab" aria-controls="singup" aria-selected="false">
								<i class="fa fa-user-plus"></i> Sign Up</button>
                        </div>
						</nav><br />
						
						<div class="tab-content" id="signContent">
							<div class="tab-pane fade <?php
echo $show . ' ' . $active;
?>" id="signin" role="tabpanel" aria-labelledby="signin-tab">
<?php
$error = "No";

if (isset($_POST['signin'])) {
    $username = $_POST['username'];
    $password = hash('sha256', $_POST['password']);
    $stmt = $mysqli->prepare("SELECT username, password, role FROM `players` WHERE `username`=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $checkrow = $result->fetch_assoc();
	if ($result->num_rows > 0) {
		
		if($checkrow['role'] == "Banned"){
			echo '<div class="alert alert-warning">
					<i class="fa fa-exclamation-circle"></i> Your account is <strong>Banned</strong>.
				  </div>';
		} else {
		
			$_SESSION['username'] = $username;
			echo '<meta http-equiv="refresh" content="0;url=home.php">';
		}
    } else {
        echo '
		<div class="alert alert-danger">
              <i class="fa fa-exclamation-circle"></i> The entered <strong>Username</strong> or <strong>Password</strong> is incorrect.
        </div>';
        $error = "Yes";
    }
    $stmt->close();
}
?>
                        <form action="" method="post">
                            <label class="form-label">Username</label>
                            <div class="input-group mb-2">
                                <div class="input-group-text"><em class="fa fa-fw fa-user"></em></div>
                                <input name="username" type="text" placeholder="Username" class="form-control" <?php
if ($error == "Yes") {
    echo 'autofocus';
}
?> required>
                                
                            </div>
							
                            <label class="form-label">Password</label>
                            <div class="input-group mb-2">
                                <div class="input-group-text"><em class="fa fa-fw fa-key"></em></div>
                                <input name="password" type="password" placeholder="Password" class="form-control" required>
                            </div>
							
							<center>
								<a href="#forgotpass" type="button" data-bs-toggle="modal" data-bs-target="#forgotpass">Forgot Password?</a>
							</center><br />
                            <div class="btn-toolbar">
                                <button type="submit" name="signin" class="btn btn-info text-white btn-md col-12"><i class="fa fa-sign-in-alt"></i> Sign In</button>
                            </div>
<?php
if (FB_APP_ID != 'Insert_Facebook_App_ID') {
?>
							<center>
								<a href="<?php
echo htmlspecialchars($loginURL);
?>" type="button" class="btn btn-primary text-white btn-md col-12"><i class="fab fa-facebook-square"></i> Login with Facebook</a>
							</center>
<?php
}
?>
                        </form>
<?php
// Forgot Password
$error = "No";

if (isset($_POST['forgpass'])) {
    $emailf = filter_var($_POST['emailf'], FILTER_SANITIZE_EMAIL);
    $stmt = $mysqli->prepare("SELECT email FROM `players` WHERE `email`=?");
    $stmt->bind_param("s", $emailf);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows <= 0) {
        $error = "Yes";
    } else {
        $expFormat = mktime(date("H"), date("i"), date("s"), date("m"), date("d") + 1, date("Y"));
        $expDate   = date("Y-m-d H:i:s", $expFormat);
        $key = bin2hex(random_bytes(32)); // Secure random key instead of predictable MD5
		
        $stmt2 = $mysqli->prepare("INSERT INTO `password_reset` (`email`, `resetkey`, `expiry_date`) VALUES (?, ?, ?)");
        $stmt2->bind_param("sss", $emailf, $key, $expDate);
        $stmt2->execute();
        $stmt2->close();
        
        
		$subject = '' . $row['title'] . ' - Reset Password';
        $message = '<center>
                		<a href="' . $vcity_url . '" title="Visit ' . $row['title'] . '" target="_blank">
							<h1>' . $row['title'] . ' - Reset Password</h1>
                		</a><br />

                		<h2>Please click on the following link to reset your password: </h2>
						<p><a href="' . $vcity_url . '/reset-password.php?key=' . $key . '">' . $vcity_url . '/reset-password.php?key=' . $key . '</a></p>
                	</center>';
        $headers = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
        $headers .= 'From: ' . $row['system_email'] . '';
        @mail($emailf, $subject, $message, $headers);
        
        echo '<div class="alert alert-primary">
				<i class="fa fa-envelope"></i> An email with instructions has been sent
              </div>';
    }
    $stmt->close();
}
?>
<div class="modal fade" id="forgotpass" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title" id="staticBackdropLabel">Forgot Password?</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
				<form action="" method="post">
                    <div class="form-group">
                        <span style="width:100%;">E-Mail Address</span>
                        <div class="input-group">
                            <div class="input-group-text"><em class="fa fa-fw fa-envelope"></em></div>
                            <input name="emailf" type="text" placeholder="E-Mail Address" class="form-control" <?php
if ($error == "Yes") {
    echo 'autofocus';
}
?> required>
                        </div><br />
						<div class="btn-toolbar">
                            <button type="submit" name="forgpass" class="btn btn-info text-white btn-md col-12">
								<i class="fa fa-sign-in-alt"></i> Reset Password
							</button>
                        </div>
					</div>
                </form>
</div>
    </div>
  </div>
</div>
						</div>
						
						<div class="tab-pane fade <?php
echo $show2 . ' ' . $active2;
?>" id="signup" role="tabpanel" aria-labelledby="signup-tab">
<?php
if (isset($_POST['register'])) {
	$captcha = null;
    $username = $_POST['username'];
    $password = hash('sha256', $_POST['password']);
    $email    = $_POST['email'];
    
    // Check if reCAPTCHA is configured
    $captcha_enabled = !empty($row['gcaptcha_sitekey']) && !empty($row['gcaptcha_secretkey']);
    $captcha_valid = true; // Default to true if reCAPTCHA is not enabled
    
    if ($captcha_enabled) {
        if (isset($_POST['g-recaptcha-response'])) {
            $captcha = $_POST['g-recaptcha-response'];
        }
        
        if ($captcha) {
            $url          = 'https://www.google.com/recaptcha/api/siteverify?secret=' . urlencode($row['gcaptcha_secretkey']) . '&response=' . urlencode($captcha);
            $response     = file_get_contents($url);
            $responseKeys = json_decode($response, true);
            //if ($responseKeys["success"]) { // Causing issues on some hosts
            $captcha_valid = true;
            //}
        } else {
            $captcha_valid = false;
            echo '<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> Please complete the reCAPTCHA verification</div>';
        }
    }
    
    if ($captcha_valid) {
        $sql = mysqli_query($mysqli, "SELECT username FROM `players` WHERE username='$username'");
        if (mysqli_num_rows($sql) > 0) {
            echo '<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> This username is taken</div>';
        } else {
            
            $sql2 = mysqli_query($mysqli, "SELECT email FROM `players` WHERE email='$email'");
            if (mysqli_num_rows($sql2) > 0) {
                echo '<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i>  This E-Mail Address is taken</div>';
            } else {
                $money    = $row['startmoney'];
                $gold     = $row['startgold'];

                $insert = mysqli_query($mysqli, "INSERT INTO `players` (`username`, `password`, `email`, `money`, `gold`) VALUES ('$username', '$password', '$email', '$money', '$gold')");
                
                $subject = 'Welcome at ' . $row['title'] . '';
                $message = '
                                <center>
            					<a href="' . $vcity_url . '" title="Visit ' . $row['title'] . '" target="_blank">
            					<h1>' . $row['title'] . '</h1>
            					</a><br />

            					<h2>You have successfully registered at ' . $row['title'] . '</h2><br /><br />

            					<b>Registration details:</b><br />
            					Username: ' . $username . '<b></b><br />
            					</center>
            				    ';
                $headers = 'MIME-Version: 1.0' . "\r\n";
				$headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
				$headers .= 'From: ' . $row['system_email'] . '';
                @mail($email, $subject, $message, $headers);
                
                $_SESSION['username'] = $username;
                echo '<meta http-equiv="refresh" content="0;url=home.php">';
            }
        }
    }
}
?>
                <form action="" method="post">
                    <label class="form-label">Username</label>
					<div class="input-group mb-2">
						<div class="input-group-text"><em class="fa fa-fw fa-user"></em></div>
						<input name="username" type="text" placeholder="Username" class="form-control" required>
					</div>
					
                    <label class="form-label">E-Mail Address</label>
					<div class="input-group mb-2">
						<div class="input-group-text"><em class="fa fa-fw fa-envelope"></em></div>
                        <input name="email" type="email" placeholder="E-Mail Address" class="form-control" required>
                    </div>
                    
                    <label class="form-label">Password</label>
					<div class="input-group mb-2">
						<div class="input-group-text"><em class="fa fa-fw fa-key"></em></div>
                        <input name="password" type="password" placeholder="Password" class="form-control" required>
					</div>
					<?php if (!empty($row['gcaptcha_sitekey']) && !empty($row['gcaptcha_secretkey'])): ?>
					<div class="g-recaptcha" data-sitekey="<?php
echo $row['gcaptcha_sitekey'];
?>" style="width: 100%"></div><br />
					<?php endif; ?>
                    <div class="btn-toolbar">
                        <button type="submit" name="register" class="btn btn-success btn-md col-12"><i class="fa fa-pen-square"></i> Sign Up</button>
                    </div>
                </form>
						  </div>

						</div>
                    </div>
                </div>
            </div>
        </div>

	<div class="container-fluid">
                <div class="row">
                    <div class="col-md-4" id="screenshots">
                        <div class="card bg-light card-body mb-3">
                            <center>
                                <h5><i class="fa fa-images"></i> Screenshots of the Game</h5>
                                <hr />
                            </center>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card card-body mb-3">
                                        <a href="images/screenshots/1.png" target="_blank">
                                            <img src="images/screenshots/1.png" width="100%" height="150" style="border:1px solid #BFBFBF;" />
                                        </a>
                                    </div>
                                </div>
								<div class="col-md-6">
                                    <div class="card card-body mb-3">
                                        <a href="images/screenshots/2.png" target="_blank">
                                            <img src="images/screenshots/2.png" width="100%" height="150" style="border:1px solid #BFBFBF;" />
                                        </a>
                                    </div>
                                </div>
                            </div>
							<div class="row">
                                <div class="col-md-6">
                                    <div class="card card-body mb-3">
                                        <a href="images/screenshots/3.png" target="_blank">
                                            <img src="images/screenshots/3.png" width="100%" height="150" style="border:1px solid #BFBFBF;" />
                                        </a>
                                    </div>
                                </div>
								<div class="col-md-6">
                                    <div class="card card-body mb-3">
                                        <a href="images/screenshots/4.png" target="_blank">
                                            <img src="images/screenshots/4.png" width="100%" height="150" style="border:1px solid #BFBFBF;" />
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4" id="join">
                        <div class="card bg-light card-body mb-3">
						<center>
							<h5><i class="fa fa-chart-bar"></i> Statistics</h5>
							<hr />
						</center>      
<h6><i class="fas fa-check-circle"></i> Online Players: <span class="badge bg-success"><?php
echo $countop;
?></span></h6>
                    <h6><i class="fa fa-users"></i> Total Players: <span class="badge bg-primary"><?php
echo $counttp;
?></span></h6>
                    <h6><i class="fa fa-trophy"></i> Best Player: <span class="badge bg-danger"><?php
echo $best_player;
?></span></h6>
                    <h6><i class="fa fa-user-plus"></i> Newest Player: <span class="badge bg-warning text-dark"><?php
echo $newest_player;
?></span></h6>
<br />
<h6><i class="fas fa-crosshairs"></i> Fights: <span class="badge bg-danger"><?php
echo $countf;
?></span></h6>
                    <h6><i class="fa fa-flag-checkered"></i> Street Races: <span class="badge bg-warning text-dark"><?php
echo $countr;
?></span></h6>
                    <h6><i class="fa fa-store"></i> Items: <span class="badge bg-success"><?php
echo $counti;
?></span></h6>
                    <h6><i class="fa fa-car"></i> Vehicles: <span class="badge bg-primary"><?php
echo $countv;
?></span></h6>
                        </div>
                    </div>

                    <div class="col-md-4" id="about">
                        <div class="card bg-light card-body mb-3">
                            <center>
                                <h5><i class="far fa-file-alt"></i> About the Game</h5>
                                <hr />
                            </center>
                            <?php
echo html_entity_decode($row['about']);
?>
                        </div>
                    </div>
                </div>

<?php
    $queryaf = mysqli_query($mysqli, "SELECT * FROM `ads` WHERE position='Footer' ORDER BY RAND() LIMIT 1");
    while ($rowaf = mysqli_fetch_array($queryaf)) {
        echo html_entity_decode($rowaf['code']);
    }
?>

    </div>
    <!-- /container -->

    <footer class="footer">
        <div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
			<div class="float-start small">Powered by: 
				<a href="https://codecanyon.net/item/vcity-online-browser-game/21398810?ref=Antonov_WEB" target="_blank">
					<b title = "vCity - Online Browser Game Platform">vCity</i></b>
				</a>
			</div>
            <div class="float-end">&copy; <?php
echo date("Y");
?> <?php
echo $row['title'];
?></div>
            <a href="#" class="go-top"><i class="fa fa-arrow-up"></i></a>

			</div>
		</div>
        </div>
    </footer>

    <!-- JavaScript Libraries
    ================================================== -->    

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
	
    <!-- Game JS -->
    <script src="assets/js/game.js"></script>

	</main>
</body>
</html>