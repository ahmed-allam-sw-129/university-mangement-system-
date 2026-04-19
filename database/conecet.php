<?php
class conecet{
   private $host='localhost';
private $user='root';
private $pass= '';
private $bd = 'fms_db';
private $con;
public function __construct() {
    $this-> con = mysqli_connect($this-> host,$this-> user,$this-> pass,$this->bd);
    if(mysqli_connect_errno()){
        die("failed to connect to database try later" . mysqli_connect_errno());
    }
}
public function query($sql){ 
    $res = mysqli_query($this->con, $sql);
  if (!$res) {
            echo "Error: " ;
             mysqli_error($this->con);
            return false;
        }

        //  to selecte operation  
        if (is_object($res)) {
            return $res;
        }
        return true; //other operations
}


}
?>