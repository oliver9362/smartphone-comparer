<?php

class BLLSmartphone
{
    //-------CLASS FIELDS------------------
    public $id = null;
    public $model;
    public $manufacturer;
    public $screensize;
    public $dimensions;
    public $weight;
    public $year;
    public $os;
    public $score;
    public $desc_href;    
    public $desc;
    
    
    public function fromArray(stdClass $passoc)
    {
        foreach($passoc as $tkey => $tvalue)
        {
            $this->{$tkey} = $tvalue;
        }
    }
}

?>