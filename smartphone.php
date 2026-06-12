<?php
// ----INCLUDE APIS------------------------------------
include ("api/api.inc.php");

// ----PAGE GENERATION LOGIC---------------------------
function createPage($tsmartphones)
{
    $tsmartphoneprofile = "";
    foreach($tsmartphones as $ts)
    {
        $tsmartphoneprofile .= renderSmartphoneDetails($ts);
    }

    $reviews = loadReviews($tsmartphones[0]->id);
    $reviewshtml = "";

    if(!empty($reviews)) {
        foreach ($reviews as $review) {
            $reviewshtml .= htmlspecialchars($review["username"]) . " " . "<strong>" . htmlspecialchars($review["rating"]) . "</strong>";
            $reviewshtml .= "<p>" . htmlspecialchars($review["comments"]) . "</p>";
        }
    } else {
        $reviewshtml .= "<p>There are no reviews for this smartphone yet. Feel free to leave your own.</p>";
    }

    $reviewform = "";
    if(isset($_SESSION["myuser"])) {
        $reviewform = <<<REVIEW
        <h3>Review</h3>
        <form method="POST" action="" class="form-horizontal">
            <div>
                <label for="rating">Rating(1-10)</label>
                <select id="rating" name="rating" required>
                    <option>1</option>
                    <option>2</option>
                    <option>3</option>
                    <option>4</option>
                    <option>5</option>
                    <option>6</option>
                    <option>7</option>
                    <option>8</option>
                    <option>9</option>
                    <option>10</option>
                </select>
            </div>
            <div>
                <label for="comments">Comments</label>
                <input type="text" id="comments" name="comments" required>
            </div>
            <button type="submit">Submit</button>
        </form>
        
    
REVIEW;
}

$tcontent = <<<PAGE
<div class = "panel panel-default">
    <div class="panel-heading">
        <h3 class="panel-title">Smartphone Details</h3>
    </div>
    <div class="panel-body">
        {$tsmartphoneprofile}
    </div>
</div>
{$reviewform}
{$reviewshtml}
PAGE;

    return $tcontent;
}

// ----BUSINESS LOGIC---------------------------------
// Start up a PHP Session for this user.
session_start();

$tsmartphones = [];
$tmodel = $_REQUEST["model"] ?? "";
$tid = $_REQUEST["id"] ?? -1;

//Handle our Requests and Search for Smartphones using different methods
if (is_numeric($tid) && $tid > 0) 
{
    $tsmartphone = jsonLoadOneSmartphone($tid);
    if($tsmartphone == null) {
        appGoToError();
    }
    $tsmartphones[] = $tsmartphone;
} 
else if (!empty($tmodel)) 
{
    //Filter the model
    $tmodel = appFormProcessData($tmodel);
    $tsmartphonelist = jsonLoadAllSmartphone();
    foreach ($tsmartphonelist as $ts)
    {
        if (strtolower($ts->model) === strtolower($tmodel)) 
        {
            $tsmartphones[] = $ts;
        }
    }
}

 $reviewFile = "data/json/reviews.json";

if (isset($_POST["rating"]) && isset($_POST["comments"])) {
    $review = [
        "username" => $_SESSION["myuser"],
        "id" => $tid,
        "rating" => intval($_POST["rating"]),
        "comments" => trim($_POST["comments"])
    ];

    $json = file_get_contents($reviewFile);
    $allReviews = json_decode($json, true);

    $allReviews[] = $review;

    file_put_contents($reviewFile, json_encode($allReviews));

    header("Location: smartphone.php?id=" . $tid);
    exit();
}

//Page Decision Logic - Have we found a smartphone?
//Doesn't matter the route of finding it
if (count($tsmartphones)===0) 
{
    appGoToError();
} 
else
{
    //We've found our smartphone
    $tpagecontent = createPage($tsmartphones);
    $tpagetitle = "{$tsmartphone->model}";

    // ----BUILD OUR HTML PAGE----------------------------
    // Create an instance of our Page class
    $tpage = new MasterPage($tpagetitle);
    $tpage->setDynamic2($tpagecontent);
    $tpage->renderPage();
}
?>