<?php
require "core.php";
head();

$player_id = $rowu['id'];

if (isset($_POST['save'])) {
    $email       = $_POST['email'];
    $avatar      = $_POST['avatar'];
    $password    = $_POST['password'];
    $description = $_POST['description'];
    
    $emused = 'No';
    
    $stmt = $mysqli->prepare("SELECT * FROM `players` WHERE email=? AND id != ? LIMIT 1");
    $stmt->bind_param("si", $email, $player_id);
    $stmt->execute();
    $countue = $stmt->get_result()->num_rows;
    $stmt->close();
    if ($countue > 0) {
        $emused = 'Yes';
    }
    
    if ($_FILES['avafile']['name'] != '') {
        $target_dir    = "images/avatars/";
        $target_file   = $target_dir . basename($_FILES["avafile"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $filename      = $uname . '.' . $imageFileType;
        
        $uploadOk = 1;
        
        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["avafile"]["tmp_name"]);
        if ($check !== false) {
            $uploadOk = 1;
        } else {
            echo "The file is not an image.";
            $uploadOk = 0;
        }
        
        // Check file size
        if ($_FILES["avafile"]["size"] > 5000000) {
            echo "Sorry, your file is too large (> 5 MB).";
            $uploadOk = 0;
        }
        
        if ($uploadOk == 1) {
            move_uploaded_file($_FILES["avafile"]["tmp_name"], "images/avatars/" . $filename);
            $avatar = "images/avatars/" . $filename;
        }
    }
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL) && $emused == 'No') {
        
        if ($password != null) {
            $password = hash('sha256', $_POST['password']);
            $stmt = $mysqli->prepare("UPDATE `players` SET email=?, avatar=?, description=?, password=? WHERE id=?");
            $stmt->bind_param("ssssi", $email, $avatar, $description, $password, $player_id);
            $stmt->execute();
            $stmt->close();
        } else {
            $stmt = $mysqli->prepare("UPDATE `players` SET email=?, avatar=?, description=? WHERE id=?");
            $stmt->bind_param("sssi", $email, $avatar, $description, $player_id);
            $stmt->execute();
            $stmt->close();
        }
        
    }
    
    echo '<meta http-equiv="refresh" content="0;url=settings.php">';
}
?>
<div class="container-fluid">
	<div class="col-md-12 card bg-light card-body">

		<center><h4><i class="fa fa-cog"></i> Account Settings</h4><br /></center>

		<div class="row justify-content-center">
		    
			<form action="" method="post" style="width: 60%;" enctype="multipart/form-data">
			    <div class="form-group">
					<label for="email" style="width: 100%;">
						<i class="fa fa-envelope"></i> E-Mail Address
					</label>
					<input type="email" class="form-control" id="email" name="email" value="<?php
echo $rowu['email'];
?>" required>
 			    </div>
				
				<div class="form-group mt-3">
					<label for="description" style="width: 100%;">
						<i class="fas fa-align-justify"></i> Description
					</label>
					<input type="text" class="form-control" id="description" name="description" value="<?php
echo $rowu['description'];
?>">
 			    </div>
				
				<div class="form-group mt-3">
					<label for="avatar" style="width: 100%;">
						<i class="fa fa-user"></i> Avatar
					</label>

					<input type="file" class="form-control" name="avafile" accept="image/*" id="avatarfile">

					<div style="width: 10%;"><img src="<?php
echo $rowu['avatar'];
?>" width="100%"></div><br />
 			    </div>
				
				<div class="form-group">
					<label for="password" style="width: 100%;"><i class="fa fa-key"></i> New Password</span>
					<input type="password" class="form-control" id="password" name="password" value="">
					<i>Fill this field only if you want to change your password.</i><br />
 			    </div><br />
				
 			    <button type="submit" name="save" class="btn btn-primary col-12"><i class="fas fa-save"></i> Save</button>
			</form>

		</div>
	</div>
</div>
<?php
footer();
?>