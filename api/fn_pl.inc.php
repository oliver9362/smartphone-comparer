<?php
require_once ("oo_bll.inc.php");
require_once ("oo_pl.inc.php");

//===========RENDER BUSINESS LOGIC OBJECTS=======================================================================
function renderSmartphoneSummary(BLLSmartphone $ps)
{
    $smartphoneimage = "img/smartphones/{$ps->id}.png";

   $tshtml = <<<OVERVIEW
   <div style = "display: flex; align-items: flex-start; gap: 20px;">
    <a href="smartphone.php?id={$ps->id}"><img src="{$smartphoneimage}" alt="{$ps->model}" style="width:200px; float:left; margin-right:15px;"/></a>
        <div>
            <ul class="list-group">
                <li class="list-group-item">
                    <a href="smartphone.php?id={$ps->id}">Smartphone Model: <strong>{$ps->model}</strong></a>
                </li>
                <li class="list-group-item">
                    Manufacturer: <strong>{$ps->manufacturer}</strong>
                </li>
                <li class="list-group-item">
                    Description: <strong>{$ps->desc}</strong>
                </li>
            </ul>
        </div>
    </div>
OVERVIEW;
   return $tshtml;
}

function renderSmartphoneDetails(BLLSmartphone $ps)
{
    $smartphoneimage = "img/smartphones/{$ps->id}.png";

   $tshtml = <<<OVERVIEW
  <div>
    <img src="{$smartphoneimage}" alt="{$ps->model}" class="img-responsive center-block" style="width:350px;" />

    <h2>{$ps->model}</h2>

    <p>{$ps->desc}</p>

    <div role="region" tabindex="0" style="display: flex; justify-content: center;">
    <table style="font-size: 20px; width: 100%">
        <tbody>
            <tr>
                <td style="border:1px solid; padding: 10px">Manufacturer</td>
                <td style="border:1px solid; padding: 10px">{$ps->manufacturer}</td>
            </tr>
            <tr>
                <td style="border:1px solid; padding: 10px">Screen Size</td>
                <td style="border:1px solid; padding: 10px">{$ps->screensize}</td>
            </tr>
            <tr>
                <td style="border:1px solid; padding: 10px">Dimensions</td>
                <td style="border:1px solid; padding: 10px">{$ps->dimensions}</td>
            </tr>
            <tr>
                <td style="border:1px solid; padding: 10px">Weight</td>
                <td style="border:1px solid; padding: 10px">{$ps->weight}</td>
            </tr>
            <tr>
                <td style="border:1px solid; padding: 10px">Year Released</td>
                <td style="border:1px solid; padding: 10px">{$ps->year}</td>
            </tr>
            <tr>
                <td style="border:1px solid; padding: 10px">Operating System</td>
                <td style="border:1px solid; padding: 10px">{$ps->os}</td>
            </tr>
            <tr>
                <td style="border:1px solid; padding: 10px">My Ranking Score</td>
                <td style="border:1px solid; padding: 10px">{$ps->score}</td>
            </tr>
        </tbody>
    </table>
    </div>

OVERVIEW;
   return $tshtml;
}

function renderSmartphoneRanking(BLLSmartphone $ps)
{
    $tshtml = <<<OVERVIEW

    <div role="region" tabindex="0" style="display: flex; justify-content: center;">
    <table style="font-size: 20px; width: 100%; margin-bottom:20px;">
        <tbody>
            <tr>
                <td style=" width: 50%; border:1px solid; padding: 10px">Model</td>
                <td style="border:1px solid; padding: 10px"><a href="smartphone.php?id={$ps->id}">{$ps->model}</a></td>
            </tr>
            <tr>
                <td style="border:1px solid; padding: 10px">Manufacturer</td>
                <td style="border:1px solid; padding: 10px">{$ps->manufacturer}</td>
            </tr>
            <tr>
                <td style="border:1px solid; padding: 10px">Screen Size</td>
                <td style="border:1px solid; padding: 10px">{$ps->screensize}</td>
            </tr>
            <tr>
                <td style="border:1px solid; padding: 10px">Year Released</td>
                <td style="border:1px solid; padding: 10px">{$ps->year}</td>
            </tr>
                <tr>
                <td style="border:1px solid; padding: 10px">My Recommendation Score</td>
                <td style="border:1px solid; padding: 10px">{$ps->score}</td>
            </tr>
        </tbody>
    </table>
    </div>

OVERVIEW;
   return $tshtml;

}

//=============RENDER PRESENTATION LOGIC OBJECTS==================================================================
function renderUICarousel(array $pimgs, $pimgdir,$pid = "mycarousel")
{
    $tci = "";
    $count = 0;
    
    // -------Build the Images---------------------------------------------------------
    foreach ($pimgs as $titem) {
        $tactive = $count === 0 ? " active" : "";
        $thtml = <<<ITEM
        <div class="item{$tactive}">
            <img class="img-responsive" src="{$pimgdir}/{$titem->img_href}">
            <div class="container">
                <div class="carousel-caption">
                    <h1>{$titem->title}</h1>
                    <p class="lead">{$titem->lead}</p>
		        </div>
			</div>
	    </div>
ITEM;
        $tci .= $thtml;
        $count ++;
    }
    
    // --Build Navigation-------------------------
    $tdot = "";
    $tdotset = "";
    $tarrows = "";
    
    if ($count > 1) {
        for ($i = 0; $i < count($pimgs); $i ++) {
            if ($i === 0)
                $tdot .= "<li data-target=\"#{$pid}\" data-slide-to=\"$i\" class=\"active\"></li>";
            else
                $tdot .= "<li data-target=\"#{$pid}\" data-slide-to=\"$i\"></li>";
        }
        $tdotset = <<<INDICATOR
        <ol class="carousel-indicators">
        {$tdot}
        </ol>
INDICATOR;
    }
    if ($count > 1) {
        $tarrows = <<<ARROWS
		<a class="left carousel-control" href="#{$pid}" data-slide="prev"><span class="glyphicon glyphicon-chevron-left"></span></a>
		<a class="right carousel-control" href="#{$pid}" data-slide="next"> <span class="glyphicon glyphicon-chevron-right"></span></a>
ARROWS;
    }
    
    $tcarousel = <<<CAROUSEL
    <div class="carousel slide" id="{$pid}">
            {$tdotset}
			<div class="carousel-inner">
				{$tci}
			</div>
		    {$tarrows}
    </div>
CAROUSEL;
    return $tcarousel;
}

function renderUITabs(array $ptabs, $ptabid)
{
    $count = 0;
    $ttabnav = "";
    $ttabcontent = "";
    
    foreach ($ptabs as $ttab) {
        $tnavactive = "";
        $ttabactive = "";
        if ($count === 0) {
            $tnavactive = " class=\"active\"";
            $ttabactive = " active in";
        }
        $ttabnav .= "<li{$tnavactive}><a href=\"#{$ttab->tabid}\" data-toggle=\"tab\">{$ttab->tabname}</a></li>";
        $ttabcontent .= "<article class=\"tab-pane fade{$ttabactive}\" id=\"{$ttab->tabid}\">{$ttab->content}</article>";
        $count ++;
    }
    
    $ttabhtml = <<<HTML
        <ul class="nav nav-tabs">
        {$ttabnav}
        </ul>
    	<div class="tab-content" id="{$ptabid}">
			  {$ttabcontent}
		</div>
HTML;
    return $ttabhtml;
}

function renderPagination($ppage,$pno,$pcurr)
{
    if($pno <= 1)
        return "";
        
        $titems = "";
        $tld= $pcurr == 1 ? " class=\"disabled\"" : "";
        $trd = $pcurr == $pno ? " class=\"disabled\"" : "";
        
        $tprev = $pcurr - 1;
        $tnext = $pcurr + 1;
        
        $titems .= "<li$tld><a href=\"{$ppage}?page={$tprev}\">&laquo;</a></li>";
        for($i = 1; $i <=$pno; $i++)
        {
            $ta = $pcurr == $i? " class=\"active\"" : "";
            $titems .= "<li$ta><a href=\"{$ppage}?page={$i}\">{$i}</a></li>";
        }
        $titems .= "<li$trd><a href=\"{$ppage}?page={$tnext}\">&raquo;</a></li>";
        
        $tmarkup = <<<NAV
    <ul class="pagination pagination-sm">
        {$titems}
    </ul>
NAV;
        return $tmarkup;
}

?>