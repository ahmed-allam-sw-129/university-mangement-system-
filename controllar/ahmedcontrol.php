<?php

  session_start();
if ( $_SESSION['user_type'] !== 'admin') {
            header("Location: ../view/Login.php");
            exit();
        }


require_once '../database/conecet.php';
require_once '../model/ahmedmodel.php';

class inti{
      public $id;
    public $fname;
     public $lname;
    public $address;
    public $phone;
    public $degree;
    public $gender;
    public $national_id;
    public $department;
    public $date_of_birth;
    public $username;
    public $password;
      public function inti_form($post){
if(isset($_POST['number'])){
   $this->id = $post['number'];
}
if(isset($_POST['fname'])){
    $this->fname = $post['fname'];
}
if(isset($_POST['lname'])){
    $this->lname = $post['lname'];
}
if(isset($_POST['address'])){
    $this->address = $post['address'];
}
if(isset($_POST['phone'])){
    $this->phone = $post['phone'];
}
if(isset($_POST['degree'])){
   $this->degree= $post['degree'];
}
if(isset($_POST['gender'])){
   $this->gender  = $post['gender'];
}
if(isset($_POST['national'])){
   $this->national_id = $post['national'];
}
if(isset($_POST['department'])){
   $this->department  = $post['department'];
}
if(isset($_POST['date'])){
    $this->date_of_birth = $post['date'];
}
if(isset($_POST['username'])){
    $this->username = $post['username'];
}
if(isset($_POST['password'])){
    $this->password = $post['password'];
}}
}
?>