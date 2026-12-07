<?php

namespace App\Models;

use CodeIgniter\Model;

class Runner extends Model
{
    public function get_runners($apiKey, $raceID)
    {
        $db = db_connect();
        $sql = 'select ML.memberName, ML.memberEmail, ML.memberID, MR.roleID from member_race MR inner join memberLogin ML on MR.memberID = ML.memberID where ML.memberKey = ? and MR.raceID = ? and MR.roleID = 3';
        $query = $db->query($sql, [$apiKey, $raceID]);
        return $query->getResultArray();
    }

    public function add_runner($apiKey, $raceID, $memberID)
    {
        if ($raceID === null || $raceID === '') {
            return 'Missing raceID';
        }
        if ($memberID === null || $memberID === '') {
            return 'Missing memberID';
        }

        $race = new Race();
        if (! $race->hasaccess($raceID, $apiKey)) {
            return 'This API key does not own race ' . $raceID;
        }

        try {
            $db = db_connect();
            $sql = 'insert into member_race (raceID, memberID, roleID) values (?, ?, ?)';
            $db->query($sql, [$raceID, $memberID, 3]);
            return true;
        } catch (\Throwable $e) {
            return $e->getMessage();
        }
    }

    

    public function delete_runner($apiKey, $raceID, $memberID)
    {
        if ($raceID === null || $raceID === '') {
            return 'Missing raceID';
        }
        if ($memberID === null || $memberID === '') {
            return 'Missing memberID';
        }

        $race = new Race();
        if (! $race->hasaccess($raceID, $apiKey)) {
            return 'This API key does not own race ' . $raceID;
        }

        try {
            $db = db_connect();
            $sql = "delete from member_race where memberID = ? and raceID = ? and roleID = '3'";
            $db->query($sql, [$memberID, $raceID]);
            if ($db->affectedRows() < 1) {
                return 'No runner found for that member and race';
            }
            return true;
        } catch (\Throwable $e) {
            return $e->getMessage();
        }
    }
}
