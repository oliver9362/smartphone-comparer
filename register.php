<?php
// ----INCLUDE APIS------------------------------------
// Include our Website API
include ("api/api.inc.php");

//-----FORM VALIDATION---------------------------------

function processForm(array $pformdata): array
{
    foreach ($pformdata as $tfield => $tvalue)
    {
        $pformdata[$tfield] = appFormProcessData($tvalue);
    }
    $tvalid = true;
    if ($tvalid && empty($pformdata["firstName"]))
    {
        $tvalid = false;
        $pformdata["err-firstName"] = "<p id=\"help-firstName\" class=\"help-block\">First Name Required</p>";
    }
	if ($tvalid && empty($pformdata["lastName"]))
    {
        $tvalid = false;
        $pformdata["err-lastName"] = "<p id=\"help-lastName\" class=\"help-block\">Last Name Required</p>";
	}
	if ($tvalid && empty($pformdata["inputUsername"]))
    {
        $tvalid = false;
		$pformdata["err-userName"] = "<p id=\"help-userName\" class=\"help-block\">Username Required</p>";
	}
	if ($tvalid && empty($pformdata["inputEmail"]))
    {
        $tvalid = false;
		$pformdata["err-inputEmail"] = "<p id=\"help-inputEmail\" class=\"help-block\">Email Required</p>";
	}
    if ($tvalid && empty($pformdata["inputPassword"]))
    {
        $tvalid = false;
		$pformdata["err-passWord"] = "<p id=\"help-passWord\" class=\"help-block\">Password Required</p>";
    }
    if ($tvalid && empty($pformdata["confirmPassword"]))
    {
        $tvalid = false;
		$pformdata["err-confirmPassWord"] = "<p id=\"help-confirmPassWord\" class=\"help-block\">Confirm Password Required</p>";
    }
    if ($tvalid && $pformdata["confirmPassword"] != $pformdata["inputPassword"])
    {
        $tvalid = false;
		$pformdata["err-confirmPassWord"] = "<p id=\"help-confirmPassWord\" class=\"help-block\">Password's do not match</p>";
    }
    if ($tvalid)
    {
        appFormSetValid($pformdata);
    }
    return $pformdata;
}

// ----PAGE GENERATION LOGIC---------------------------
function createPage($pmethod, $paction, array $pform)
{
	appFormNullAsEmpty($pform, "inputUsername");
    appFormNullAsEmpty($pform, "inputEmail");
    appFormNullAsEmpty($pform, "inputPassword");
    appFormNullAsEmpty($pform, "confirmPassword");
    appFormNullAsEmpty($pform, "firstName");
    appFormNullAsEmpty($pform, "lastName");
    appFormNullAsEmpty($pform, "err-firstName");
	appFormNullAsEmpty($pform, "err-lastName");
	appFormNullAsEmpty($pform, "err-userName");
	appFormNullAsEmpty($pform, "err-inputEmail");
	appFormNullAsEmpty($pform, "err-passWord");
	appFormNullAsEmpty($pform, "err-confirmPassWord");
	appFormNullAsEmpty($pform, "favouritePhone");

	$smartphones = jsonLoadAllSmartphone();

	$favouriteOptions="";

	foreach($smartphones as $phone) {
		$favouriteOptions .= "<option value=\"{$phone->id}\">{$phone->model}</option>";
	}

    $tcontent = <<<PAGE
<form class="form-horizontal" method="{$pmethod}" action="{$paction}">
			<div class="form-group">
		        <label for="inputUsername" class="control-label col-xs-3">Username</label>
		        <div class="col-xs-9">
		            <input type="text" class="form-control" id="inputUsername" 
                     name="inputUsername" placeholder="Username" value="{$pform["inputUsername"]}">
					 {$pform["err-userName"]}
		        </div>
		    </div>
		    <div class="form-group">
		        <label for="inputEmail" class="control-label col-xs-3">Email</label>
		        <div class="col-xs-9">
		            <input type="email" class="form-control" id="inputEmail" name="inputEmail" 
                      placeholder="Email" value="{$pform["inputEmail"]}">
					  {$pform["err-inputEmail"]}
		        </div>
		    </div>
		    <div class="form-group">
		        <label for="inputPassword" class="control-label col-xs-3">Password</label>
		        <div class="col-xs-9">
		            <input type="password" class="form-control" id="inputPassword" 
                     name="inputPassword" placeholder="Password" value="{$pform["inputPassword"]}">
					 {$pform["err-passWord"]}
		        </div>
		    </div>
            <div class="form-group">
		        <label class="control-label col-xs-3" for="confirmPassword">Confirm Password:</label>
		        <div class="col-xs-9">
		            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" 
                       placeholder="Confirm Password" value="{$pform["confirmPassword"]}">
					   {$pform["err-confirmPassWord"]}
		        </div>
		    </div>
            <div class="form-group">
                <label class="control-label col-xs-3" for="firstName">First Name:</label>
                <div class="col-xs-9">
                    <input type="text" class="form-control" id="firstName" name="firstName"
                    placeholder="First Name" value="{$pform["firstName"]}">
                    {$pform["err-firstName"]}
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-xs-3" for="lastName">Last Name:</label>
                <div class="col-xs-9">
                    <input type="text" class="form-control" id="lastName" 
                    name="lastName" placeholder="Last Name" value="{$pform["lastName"]}">
					{$pform["err-lastName"]}
                </div>
            </div>
            <div class="form-group">
	           <label class="control-label col-xs-3">Favourite Phone:</label>
	           <div class="col-xs-3">
		            <select class="form-control" name="favouritePhone">
		                {$favouriteOptions}
		            </select>
		       </div>
            </div>
            <div class="form-group">
		        <div class="col-xs-offset-3 col-xs-9">
		            <input type="submit" class="btn btn-primary" value="Submit">
		            <input type="reset" class="btn btn-default" value="Reset">
		        </div>
		    </div>
		</form>
PAGE;
    return $tcontent;
}

function createResponse(array $pformdata)
{
    $tresponse = <<<RESPONSE
		<section class="panel panel-primary" id="Form Response">
				<div class="jumbotron">
					<h1>Thank You {$pformdata["inputUsername"]}</h1>
					<p class="lead">Your account has been created. 
                    Thank you for making an account with Phone Comparer!</p>
				</div>
		</section>
RESPONSE;
    return $tresponse;
}

// ----BUSINESS LOGIC---------------------------------
session_start();

$taction = appFormActionSelf();
$tmethod = appFormMethod();
$tformdata = processForm($_REQUEST) ?? array();

if (appFormCheckValid($tformdata))
{
    $tpagecontent = createResponse($tformdata);
	// Save user data to JSON file

	$userdata = [ 
		"username" => $tformdata["inputUsername"],
		"password" => password_hash($_POST["inputPassword"], PASSWORD_DEFAULT),
		"email" => $tformdata["inputEmail"],
		"firstname" => $tformdata["firstName"],
		"lastname" => $tformdata["lastName"],
		"favouritePhone" => $tformdata["favouritePhone"]
	];

	$filePath = "data/json/users.json";

	if(file_exists($filePath))
	{
		$userfile = file_get_contents($filePath);
		$userarray = json_decode($userfile, true);
	} else {
		$userarray=[];
	}

	$userarray[] = $userdata;

	file_put_contents($filePath, json_encode($userarray));

	$_SESSION["myuser"] = $tformdata["inputUsername"];

}
else
{
    $tpagecontent = createPage($tmethod, $taction, $tformdata);
}

// ----BUILD OUR HTML PAGE----------------------------
// Create an instance of our Page class
$tindexpage = new MasterPage("Signup");
$tindexpage->setDynamic2($tpagecontent);
$tindexpage->renderPage();

?>