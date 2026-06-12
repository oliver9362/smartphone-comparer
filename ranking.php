<?php 
//----INCLUDE APIS------------------------------------
include("api/api.inc.php");

//----PAGE GENERATION LOGIC---------------------------
function createPage()
{
    //Page-Specific Static Content
    $tranking = file_get_contents("data/static/ranking.part.html");

    //Get the Data we need for this page
    $smartphones  = jsonLoadAllSmartphone();

    function customPhonesSort(BLLSmartphone $p1, BLLSmartphone $p2) {
    return $p2->score <=> $p1->score;
    }
    usort($smartphones, "customPhonesSort");
    
    //Build the UI Components
    $smartphonehtml = "";
    foreach($smartphones as $smartphone) {
        $smartphonehtml  .= "<div>" . renderSmartphoneRanking($smartphone) . "</div>";
    }

$tcontent = <<<PAGE
        <div class="row">
		</div>
            {$tranking}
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
$tpagetitle = "Ranking Page";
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