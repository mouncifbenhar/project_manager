<?php

require_once __DIR__ . '/Projet.php';

class ProjetCourt extends Projet
{
    public function __construct($row = array())
    {
        parent::__construct($row);
        $this->projet_type = "short_projet";
    }
    public function getLabel()
    {
        return "PROJET COURT";
    }
}
