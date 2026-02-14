<?php
require("core.php");
head();

if (isset($_GET['default-id'])) {
    $id  = (int) $_GET["default-id"];
	
    $sql = mysqli_query($mysqli, "SELECT * FROM `themes` WHERE id = '$id'");
    $row = mysqli_fetch_assoc($sql);
	
    if (empty($id) || mysqli_num_rows($sql) == 0) {
        echo '<meta http-equiv="refresh" content="0; url=themes.php">';
    }

    $query = mysqli_query($mysqli, "UPDATE `settings` SET `default_themeid`='$id'");
}
?>
<div class="content-wrapper">

			<!--CONTENT CONTAINER-->
			<!--===================================================-->
			<div id="content-container">
				
				<section class="content-header">
    			  <h1><i class="fas fa-paint-brush"></i> Themes</h1>
    			  <ol class="breadcrumb">
   			         <li><a href="dashboard.php"><i class="fas fa-home"></i> Admin Panel</a></li>
    			     <li class="active">Themes</li>
    			  </ol>
    			</section>


				<!--Page content-->
				<!--===================================================-->
				<section class="content">
                    
                <div class="row">
				<div class="col-md-12">
				
<?php
if (isset($_GET['edit-id'])) {
    $id  = (int) $_GET["edit-id"];
	
    $sql = mysqli_query($mysqli, "SELECT * FROM `themes` WHERE id = '$id'");
    $row = mysqli_fetch_assoc($sql);
	
    if (empty($id) || mysqli_num_rows($sql) == 0) {
        echo '<meta http-equiv="refresh" content="0; url=themes.php">';
    }
    
    if (isset($_POST['edit'])) {
        $navbar_cscheme = $_POST['cscheme'];

        $query = mysqli_query($mysqli, "UPDATE `themes` SET `navbar_colorscheme`='$navbar_cscheme' WHERE id='$id'");
        echo '<meta http-equiv="refresh" content="0; url=themes.php">';
        
    }
?>
<form class="form-horizontal" action="" method="post">
                     <div class="box">
						<div class="box-header">
							<h3 class="box-title">Edit Theme</h3>
						</div>
				        <div class="box-body">
							<div class="form-group">
								<label class="col-sm-2 control-label">Name: </label>
									<div class="col-sm-10">
										<input type="text" name="name" class="form-control" value="<?php
    echo $row['name'];
?>" disabled>
									</div>
							</div>
								<div class="form-group">
											<label class="col-sm-2 control-label">Navbar Color Scheme: </label>
											<div class="col-sm-10">
	<select name="cscheme" class="form-control" required>
        <option value="1" <?php
    if ($row['navbar_colorscheme'] == '1') {
        echo 'selected';
    }
?>>Dark</option>
        <option value="2" <?php
    if ($row['navbar_colorscheme'] == '2') {
        echo 'selected';
    }
?>>Primary</option>
		<option value="3" <?php
    if ($row['navbar_colorscheme'] == '3') {
        echo 'selected';
    }
?>>Light</option>
		<option value="4" <?php
    if ($row['navbar_colorscheme'] == '4') {
        echo 'selected';
    }
?>>Light 2</option>
    </select>
											</div>
								</div>
                        </div>
                        <div class="panel-footer">
							<button class="btn btn-flat btn-success" name="edit" type="submit">Save</button>
				            <button type="reset" class="btn btn-flat btn-default">Reset</button>
				        </div>
				     </div>
</form>
<?php
}
?>
				
				    <div class="box">
						<div class="box-header">
							<h3 class="box-title">Themes</h3>
						</div>
						<div class="box-body">
							<table id="dt-basic" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%">
									<thead>
										<tr>
											<th>Theme</th>
											<th>Actions</th>
										</tr>
									</thead>
									<tbody>
<?php
$querys = mysqli_query($mysqli, "SELECT * FROM `settings`");
$rows = mysqli_fetch_assoc($querys);

$query = mysqli_query($mysqli, "SELECT * FROM `themes`");
while ($row = mysqli_fetch_assoc($query)) {
    echo '
										<tr>
                                            <td>' . $row['name'] . '';
    if ($row['id'] == $rows['default_themeid']) {
        echo '&nbsp;&nbsp;&nbsp;<span class="label label-primary">Default</span>';
    }
    echo '</td>
											<td>';
    if ($row['id'] != $rows['default_themeid']) {
		echo '									<a href="?default-id=' . $row['id'] . '" class="btn btn-flat btn-flat btn-success"><i class="fas fa-check"></i> Set As Default</a>';
	}								
	echo '										<a href="?edit-id=' . $row['id'] . '" class="btn btn-flat btn-flat btn-primary"><i class="fas fa-edit"></i> Edit</a>
											</td>
										</tr>
';
}
?>
									</tbody>
								</table>
                        </div>
                     </div>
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

	$('#dt-basic').dataTable( {
		"responsive": true,
		"language": {
			"paginate": {
			  "previous": '<i class="fas fa-angle-left"></i>',
			  "next": '<i class="fas fa-angle-right"></i>'
			}
		}
	} );
} );
</script>			
<?php
footer();
?>