<?php 
//----INCLUDE APIS------------------------------------
include("api/api.inc.php");

//----PAGE GENERATION LOGIC---------------------------
function createPage()
{
    //Page-Specific Static Content
    $twelcome = file_get_contents("data/static/index_welcome.part.html");

    //Get the Data we need for this page
    $smartphones = jsonLoadAllSmartphone();

    //Build the UI Components
    $smartphonehtml = "";
    foreach($smartphones as $smartphone) {
        $smartphonehtml  .= renderSmartphoneSummary($smartphone);
    }
    
$tcontent = <<<PAGE
        <div class="row">
            {$twelcome}
		</div>
        <hr>
        <div class="row">
            {$smartphonehtml}
        </div>

PAGE;
return $tcontent;
}

//----BUSINESS LOGIC---------------------------------
//Start up a PHP Session for this user.
session_start();

//Build up our Dynamic Content Items. 
$tpagetitle = "Home Page";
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