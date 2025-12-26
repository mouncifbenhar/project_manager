<?php

require_once __DIR__ . '/../Core/BaseModel.php';

class Membre extends BaseModel
{
    protected static $table = "members";
    protected static $pk = "id";

    private $id = null;
    private $full_name = null;
    private $email = null;

    private $error = null;

    public function __construct($row = array())
    {
        if (isset($row['id'])) {
            $this->id = (int)$row['id'];
        }

        if (isset($row['full_name'])) {
            $this->full_name = $row['full_name'];
        }

        if (isset($row['email'])) {
            $this->email = $row['email'];
        }
    }

    public function getError()
    {
        return $this->error;
    }

    private function setError($msg)
    {
        $this->error = $msg;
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
        $data['full_name'] = $this->full_name;
        $data['email'] = $this->email;
        return $data;
    }

    public function getFullName()
    {
        return $this->full_name;
    }

    public function getEmail()
    {
        return $this->email;
    }


    public function setFullName($name)
    {
        $this->setError(null);

        $name = (string)$name;
        $name = trim($name);

        if ($name === '') {
            $this->setError("full_name is required");
            return false;
        }

        $this->full_name = $name;
        return true;
    }

    public function setEmail($email)
    {
        $this->setError(null);

        $email = (string)$email;
        $email = trim($email);

        $isValid = filter_var($email, FILTER_VALIDATE_EMAIL);

        if ($isValid === false) {
            $this->setError("invalid email");
            return false;
        }

        $this->email = $email;
        return true;
    }

    
    public function emailIsUnique()
    {
        $this->setError(null);

        if ($this->email === null) {
            $this->setError("email is required");
            return false;
        }

        $pdo = Database::getInstance()->getConn();

        $sql = "SELECT id FROM members WHERE email = :email";
        $params = array();
        $params['email'] = $this->email;

        if ($this->id !== null) {
            $sql = $sql . " AND id != :id";
            $params['id'] = $this->id;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row !== false) {
            $this->setError("email already exists");
            return false;
        }

        return true;
    }

   
    public function create()
    {
        $this->setError(null);

        if ($this->full_name === null || $this->email === null) {
            $this->setError("full_name and email are required");
            return false;
        }

        if ($this->emailIsUnique() === false) {
           
            return false;
        }

        $result = parent::save();
        if ($result === false) {
            $this->setError("database error on insert");
            return false;
        }

        return true;
    }

    
    public static function all()
    {
        $pdo = Database::getInstance()->getConn();

        $sql = "SELECT * FROM members ORDER BY id DESC";
        $stmt = $pdo->query($sql);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $list = array();

        foreach ($rows as $row) {
            $membre = new Membre($row);
            $list[] = $membre;
        }

        return $list;
    }

    
    public function update()
    {
        $this->setError(null);

        if ($this->id === null) {
            $this->setError("id is required for update");
            return false;
        }

        if ($this->full_name === null || $this->email === null) {
            $this->setError("full_name and email are required");
            return false;
        }

        if ($this->emailIsUnique() === false) {
            return false;
        }

        $result = parent::save();
        if ($result === false) {
            $this->setError("database error on update");
            return false;
        }

        return true;
    }

   
    public function canDelete()
    {
        $this->setError(null);

        if ($this->id === null) {
            $this->setError("id is required");
            return false;
        }

        $pdo = Database::getInstance()->getConn();

        $sql = "SELECT COUNT(*) AS c FROM Projets WHERE member_id = :id";
        $stmt = $pdo->prepare($sql);

        $params = array();
        $params['id'] = $this->id;

        $stmt->execute($params);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $count = (int)$row['c'];

        if ($count === 0) {
            return true;
        }

        $this->setError("cannot delete member: has projets");
        return false;
    }

   
    public function remove()
    {
        $this->setError(null);

        if ($this->id === null) {
            $this->setError("id is required for delete");
            return false;
        }

        if ($this->canDelete() === false) {
            return false;
        }

        $result = parent::delete();
        if ($result === false) {
            $this->setError("database error on delete");
            return false;
        }

        return true;
    }
}
