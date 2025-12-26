<?php

require_once __DIR__ . '/Projet.php';

class ProjetLong extends Projet
{
    public function __construct($row = array())
    {
        parent::__construct($row);
        $this->projet_type = "long_projet";
    }

    public function getLabel()
    {
        return "PROJET LONG";
    }
}
