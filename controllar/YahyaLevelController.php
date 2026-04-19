<?php


class LevelController
{
    private $model;
    public $msg = ""; 

    public function __construct($connection)
    {
 
        if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
            header("Location: ../view/Login.php");
            exit();
        }

        $this->model = new LevelModel($connection);
    }

  public function ShowPage()
{
    
    if (isset($_POST['add'])) {

        $levelId   = $_POST['level_id'];  
        $levelName = $_POST['level_name'];

        $result = $this->model->AddLevel($levelId, $levelName);

        if ($result === true) {
            $this->msg = " Level added successfully!";
        } elseif ($result === "exists") {
            $this->msg = "❌ This Level ID already exists!";
        } else {
            $this->msg = "❌ Error: Could not add level";
        }

    } 
    
    elseif (isset($_GET['delete'])) {

        $id = $_GET['delete'];

        if ($this->model->DeleteLevel($id)) {
            $this->msg = "✅ Level deleted!";
        } else {
            $this->msg = "❌ Error: Could not delete level";
        }
    }


    $data = $this->model->GetAllLevels();
    $msg = $this->msg;

    require_once '../view/YahyaLevelView.php';
}
}
?>