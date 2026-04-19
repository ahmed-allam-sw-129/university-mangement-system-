<?php
require_once '../database/conecet.php';
require_once '../controllar/ahmedcontrol.php';

class profobject extends inti{ 
  
    private $db;
    public function __construct($database_obj)
    {
      $this->db = $database_obj;
    }
   
   
public function add(){
if(!($this->id)){
return false;
}
$sql = "INSERT INTO professor(professor_id, fname,lname, address, phone, degree, gender, national_id, department, date_of_birth ,username,`password`) 
                VALUES ('$this->id', '$this->fname','$this->lname' ,'$this->address', '$this->phone', '$this->degree',  
                        '$this->gender', '$this->national_id', '$this->department', '$this->date_of_birth','$this->username','$this->password')";
                        return $this->db->query($sql);
}
public function delete() {
        if (!$this->id) {
            return false;
        }
        $sql = "DELETE FROM professor WHERE professor_id='$this->id'";
        return $this->db->query($sql);
    }
public function find_all() {
        $sql = "SELECT * FROM professor";
        return $this->db->query($sql);
    }
}
?>