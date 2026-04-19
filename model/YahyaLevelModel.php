<?php
class LevelModel
{
    private $connection;

    public function __construct($connection)
    {
        $this->connection = $connection;
    }
    public function GetAllLevels()
    {
        $LevelQuery = "SELECT * FROM level";
        $LevelRows = $this->connection->query($LevelQuery);

        $levels = array();
        if ($LevelRows->num_rows > 0) {
            while ($row = $LevelRows->fetch_assoc()) {
                $levels[] = $row;
            }
        }
        return $levels;
    }
public function AddLevel($levelId, $levelName)
{
    if (empty($levelId) || empty($levelName)) {
        return false;
    }

    
    $checkQuery = "SELECT level_id FROM level WHERE level_id = '$levelId'";
    $checkResult = $this->connection->query($checkQuery);

    if ($checkResult->num_rows > 0) {
        return "exists"; 
    }

    $insertLevelQuery = "INSERT INTO level (level_id, level_no) 
                         VALUES ('$levelId', '$levelName')";

    if ($this->connection->query($insertLevelQuery)) {
        return true;
    } else {
        return false;
  }
}
    // public function AddLevel($levelName)
    // {

    //     if (empty($levelName)) {
    //         return false;
    //     }

    //     $insertLevelQuery = "INSERT INTO level (level_no) VALUES ('$levelName')";
    //     if ($this->connection->query($insertLevelQuery)) {
    //         return true;
    //     } else {
    //         return false;
    //     }
    // }
    public function DeleteLevel($id)
    {
        $id = (int)$id;
        $deleteLevelQuery = "DELETE FROM level WHERE level_id = $id";
        if ($this->connection->query($deleteLevelQuery)) {
            return true;
        } else {
            return false;
        }
    }
}
?>