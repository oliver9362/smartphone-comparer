<?php 
//----INCLUDE APIS------------------------------------
include("api/api.inc.php");

//----PAGE GENERATION LOGIC---------------------------
function createPage()
{

 $username = htmlspecialchars($_SESSION['myuser']);
 $usersFile = "data/json/users.json";

 $userArray = json_decode(file_get_contents($usersFile), true);

 $userData = null;

 foreach ($userArray as $user) {
	if ($user["username"] === $username ) {
		$userData = $user;
		break;
	}
 }
 $smartphones = jsonLoadAllSmartphone();
 $favouriteOptions="";

 foreach($smartphones as $phone) {
	 $favouriteOptions .= "<option value=\"{$phone->id}\">" . htmlspecialchars($phone->model). "</option>";
 }
 
 $favouritePhoneId = $userData['favouritePhone'];
 
 foreach($smartphones as $phone) {
	if($phone->id == $favouritePhoneId) {
		$favouriteSmartphone = $phone;
		break;
	}
 }

 $smartphonehtml = renderSmartphoneSummary($favouriteSmartphone);

 $profilePage = <<<PAGE
 <h2>Favourite Phone</h2>
 {$smartphonehtml}
 <a class="btn btn-info" href="app_exit.php?action=exit">Log Out</a>
 <h2>Change Personal Details</h2>
 <form class="form-horizontal" method="POST" action="">
 	<h3>Username</h3>
 	<input type="text" class="form-control" id="inputUsername" name="inputUsername" placeholder="Username" value="{$username}">
    <h3>Email</h3>
 	<input type="email" class="form-control" id="inputEmail" name="inputEmail" placeholder="Email" value="{$userData['email']}">
    <h3>Password</h3>
    <input type="password" class="form-control" id="inputPassword" name="inputPassword" placeholder="Leave blank to keep current password">
    <h3>First Name</h3>
    <input type="text" class="form-control" id="firstName" name="firstName" placeholder="Firstname" value="{$userData['firstname']}">
    <h3>Last Name</h3>
    <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Lastname" value="{$userData['lastname']}">
    <h3>Favourite Phone</h3>
    <select class="form-control" name="favouritePhone">
        $favouriteOptions
    </select>
    <input type="submit" class="btn btn-primary" value="Save Changes">
 </form>
 PAGE;

 return $profilePage;

}

//----BUSINESS LOGIC---------------------------------
//Start up a PHP Session for this user.
session_start();

if (!appSessionLoginExists()) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST"){

	$filePath = "data/json/users.json";
	$userfile = file_exists($filePath) ? file_get_contents($filePath) : "[]";
	$userarray = json_decode($userfile, true);

	$existingPassword = "";
	foreach ($userarray as $u) {
		if ($u["username"] === $_SESSION["myuser"]) {
			$existingPassword = $u["password"];
			break;
		}
	}

	$newPassword = !empty($_POST["inputPassword"]) ? password_hash($_POST["inputPassword"], PASSWORD_DEFAULT) : $existingPassword;

	$userdata = [
		"username" => $_POST["inputUsername"],
		"password" => $newPassword,
		"email" => $_POST["inputEmail"],
		"firstname" => $_POST["firstName"],
		"lastname" => $_POST["lastName"],
		"favouritePhone" => $_POST["favouritePhone"]
	];

    $oldusername = $_SESSION["myuser"];
	foreach ($userarray as &$user) {
        if($user["username"] === $oldusername) {
        $user = $userdata;
        break;
        }
    }

    file_put_contents($filePath, json_encode($userarray));

    $_SESSION["myuser"] = $_POST["inputUsername"];
}


//Build up our Dynamic Content Items. 
$tpagetitle = "User Profile";
$tpagelead  = "";
$tpagecontent = createPage();
$tpagefooter = "";

//----BUILD OUR HTML PAGE----------------------------
//Create an instance of our Page class
$tpage = new MasterPage($tpagetitle);
//Set the Three Dynamic Areas (1 and 3 have defaults)
if(!empty($tpagelead))
	$tpage->setDynamic1($tpagelead);
$tpage->setDynamic2($tpagecontent);
if(!empty($tpagefooter))
	$tpage->setDynamic3($tpagefooter);
//Return the Dynamic Page to the user.    
$tpage->renderPage();
?>