<?php

require_once __DIR__ . '/../Core/BaseModel.php';

abstract class Projet extends BaseModel
{
    protected static $table = "Projets";
    protected static $pk = "id";

    protected $id = null;
    protected $Projet_name = null;
    protected $projet_type = null;
    protected $member_id = null;

    public function __construct($row = array())
    {
        if (isset($row['id'])) {
            $this->id = (int)$row['id'];
        }
        if (isset($row['Projet_name'])) {
            $this->Projet_name = $row['Projet_name'];
        }
        if (isset($row['projet_type'])) {
            $this->projet_type = $row['projet_type'];
        }
        if (isset($row['member_id'])) {
            $this->member_id = (int)$row['member_id'];
        }
    }

  
    public function getId()
    {
        return $this->id;
    }

    protected function setId($id)
    {
        $this->id = (int)$id;
    }

    protected function getData()
    {
        $data = array();
        $data['Projet_name'] = $this->Projet_name;
        $data['projet_type'] = $this->projet_type;
        $data['member_id'] = $this->member_id;
        return $data;
    }

    
    public function getProjetName()
    {
        return $this->Projet_name;
    }

    public function getProjetType()
    {
        return $this->projet_type;
    }

    public function getMemberId()
    {
        return $this->member_id;
    }

    
    public function setProjetName($name)
    {
        $name = trim((string)$name);
        if ($name === '') {
            throw new Exception("Projet_name is required");
        }
        $this->Projet_name = $name;
    }

    public function setMemberId($id)
    {
        $id = (int)$id;
        if ($id <= 0) {
            throw new Exception("member_id invalid");
        }
        $this->member_id = $id;
    }

    abstract public function getLabel();
}
