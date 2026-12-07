<?php


namespace App\Models; 

use CodeIgniter\Model;

class Race extends Model
{


    public function get_races($memberKey)
    {
        $db = db_connect();

        $sql = 'select R.raceID, raceName, raceLocation, raceDescription, raceDateTime from race R inner join member_race MR on R.raceID = MR.raceID inner join memberLogin ML on MR.memberID = ML.memberID where ML.memberKey = ? and MR.roleID = 2';
        $query = $db->query($sql, [$memberKey]);
        return $query->getResultArray();
    }

    public function hasaccess($id, $memberKey = null)
    {
        $db = db_connect();
        if ($memberKey === null) {
            $memberKey = session()->get('memberKey');
        }
        $sql = 'select MR.raceID from member_race MR inner join memberLogin ML on MR.memberID = ML.memberID where MR.raceID = ? and ML.memberKey = ? and MR.roleID = 2';
        $query = $db->query($sql, [$id, $memberKey]);
        return $query->getRow() !== null;
    }

    public function get_race($id)
    {
        if (! $this->hasaccess($id)) {
            return null;
        }

        $db = db_connect();
        $sql = 'Select * from race where raceID = ?';
        $query = $db->query($sql, [$id]);
        return $query->getRowArray();
    }

    public function add_race($name, $date, $location, $description)
    {
        try {
            $db = db_connect();
            $memberID = session()->get('memberID');


            // inserts into the race table
            $sql = 'Insert into race (raceName, raceDateTime, raceLocation, raceDescription) values (?, ?, ?, ?)';
            $query = $db->query($sql, [$name, $date, $location, $description]);



            // gets the raceid of the last inserted row
            $raceID = $db->insertID();

            // inserts into the member_race table
            $sql = 'Insert into member_race (memberID, raceID, roleID) values (?, ?, 2)';
            $query = $db->query($sql, [$memberID, $raceID]);


            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function update_race($id, $name, $date, $location, $description)
    {
        if (! $this->hasaccess($id)) {
            return false;
        }

        try {
            $db = db_connect();
            $sql = 'Update race set raceName = ?, raceDateTime = ?, raceLocation = ?, raceDescription = ? where raceID = ?';
            $db->query($sql, [$name, $date, $location, $description, $id]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function delete_race($id)
    {
        if (! $this->hasaccess($id)) {
            return false;
        }

        try {
            $db = db_connect();
            $sql = 'Delete from race where raceID = ?';
            $db->query($sql, [$id]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}