<?php
require_once __DIR__ . '/../Database/Database.php';



abstract class BaseModel
{
    protected static $table;
    protected static $pk = "id";

  
    abstract public function getId();
    abstract protected function setId($id);
    abstract protected function getData(); 

    protected function pdo()
    {
        return Database::getInstance()->getConn();
    }

  
    public function save()
    {
        $pdo = $this->pdo();
        $data = $this->getData();

       
        if ($this->getId()) {

            $set = [];
            foreach ($data as $col => $val) {
                $set[] = $col . " = :" . $col;
            }

        
            $data[self::$pk] = $this->getId();

            $sql = "UPDATE " . self::$table .
                   " SET " . implode(", ", $set) .
                   " WHERE " . self::$pk . " = :" . self::$pk;

            $stmt = $pdo->prepare($sql);
            return $stmt->execute($data);
        }

        $cols = [];
        $vals = [];

        foreach ($data as $col => $val) {
            $cols[] = $col;
            $vals[] = ":" . $col;
        }

        $sql = "INSERT INTO " . self::$table .
               " (" . implode(", ", $cols) . ")
                 VALUES (" . implode(", ", $vals) . ")";

        $stmt = $pdo->prepare($sql);

        if ($stmt->execute($data)) {
            $this->setId($pdo->lastInsertId());
            return true;
        }

        return false;
    }

    
    public function delete()
    {
        if (!$this->getId()) {
            return false;
        }

        $pdo = $this->pdo();

        $sql = "DELETE FROM " . self::$table .
               " WHERE " . self::$pk . " = :id";

        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            'id' => $this->getId()
        ]);
    }


    public static function findById($id)
    {
        $pdo = Database::getInstance()->getConn();

        $sql = "SELECT * FROM " . self::$table .
               " WHERE " . self::$pk . " = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return new static($row);
    }
}



























































