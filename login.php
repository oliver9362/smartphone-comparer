<?php
// ----INCLUDE APIS------------------------------------
include ("api/api.inc.php");

// ----PAGE GENERATION LOGIC---------------------------
function createPage(array $pform, $user = null) 
{
    $error = $user ? $user->error : "";
    $success = $user ? $user->success : "";

    $username = htmlspecialchars($pform["username"] ?? "");

    $tcontent = <<<PAGE
    <form class="form-horizontal" method="POST" action="app_entry.php">
			<div class="form-group">
		        <label for="username" class="control-label col-xs-3">Username</label>
		        <div class="col-xs-9">
		            <input type="text" class="form-control" id="username" 
                     name="username" placeholder="Username" value="$username">
		        </div>
		    </div>
		    <div class="form-group">
		        <label for="password" class="control-label col-xs-3">Password</label>
		        <div class="col-xs-9">
		            <input type="password" class="form-control" id="password" name="password" 
                      placeholder="password">
		        </div>
		    </div>
        <div>
            <div class="col-xs-offset-3 col-xs-9">
                <button type="submit" class="btn btn-primary" name="submit">Login</button>
            </div>
        </div>
        </form>
PAGE;
    return $tcontent;
}

// ----BUSINESS LOGIC---------------------------------
// Start up a PHP Session for this user.
session_start();

$user = null;


//Build up our Dynamic Content Items. 
$tpagetitle = "Login";
$tpagelead  = "";
$tpagecontent = createPage($_POST, $user);
$tpagefooter = "";

// ----BUILD OUR HTML PAGE----------------------------
// Create an instance of our Page class
$tpage = new MasterPage($tpagetitle);
$tpage->setDynamic2($tpagecontent);
$tpage->renderPage();
    
?>