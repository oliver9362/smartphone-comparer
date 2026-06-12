<?php
//Include the Other Layers Class Definitions
require_once("oo_bll.inc.php");
require_once("oo_pl.inc.php");


//---------JSON HELPER FUNCTIONS-------------------------------------------------------

function jsonOne($pfile,$pid)
{
    $tsplfile = new SplFileObject($pfile);
    $tsplfile->seek($pid-1);
    $tdata = json_decode($tsplfile->current());
    return $tdata;
}

function jsonAll($pfile)
{
    $tentries = file($pfile);
    $tarray = [];
    foreach($tentries as $tentry)
    {
        $tarray[] = json_decode($tentry);
    }
    return $tarray;
}

function jsonNextID($pfile)
{
    $tsplfile = new SplFileObject($pfile);
    $tsplfile->seek(PHP_INT_MAX);
    return $tsplfile->key() + 1;
}


//---------JSON-DRIVEN OBJECT CREATION FUNCTIONS-----------------------------------------

function jsonLoadOneSmartphone($pid) : ?BLLSmartphone
{
    $smartphone = new BLLSmartphone();
    $smartphone->fromArray(jsonOne("data/json/smartphone.json",$pid));
    if(!empty($smartphone->desc_href))
    {
        $smartphone->desc = file_get_contents("data/html/{$smartphone->desc_href}");
    }
    return $smartphone;
}

//--------------MANY OBJECT IMPLEMENTATION--------------------------------------------------------
function loadReviews($tid)
{
    $reviewFile = "data/json/reviews.json";

    $json = file_get_contents($reviewFile);
    $allReviews = json_decode($json, true);

    $reviewsforid =[];
    foreach($allReviews as $review) {
        if ($review["id"] == $tid) {
            $reviewsforid[] = $review;
        }
    }
    return $reviewsforid;
}

function jsonLoadAllSmartphone() : array
{
    $tarray = jsonAll("data/json/smartphone.json");
    return array_map(function($a){ 
        $tc = new BLLSmartphone();
         $tc->fromArray($a);
         if(!empty($tc->desc_href))
         {
             $tc->desc = file_get_contents("data/html/{$tc->desc_href}");
         }
          return $tc; },$tarray);
}

//---------XML HELPER FUNCTIONS--------------------------------------------------------

function xmlLoadAll($pxmlfile,$pclassname,$parrayname)
{
    $txmldata = simplexml_load_file($pxmlfile,$pclassname);
    $tarray = [];
    foreach($txmldata->{$parrayname} as $telement)
    {
        $tarray[] = $telement;
    }
    return $tarray;
}

function xmlLoadOne($pxmlfile,$pclassname)
{
    $txmldata = simplexml_load_file($pxmlfile,$pclassname);
    return $txmldata;
}

?>