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

    public function update_runner($apiKey, $runnerID, $name, $placement, $time)
    {
        $runner = $this->owned_runner($apiKey, $runnerID);
        if (! $runner) {
            return false;
        }

        try {
            $db = db_connect();
            $sql = 'update runner set runnerName = ?, runnerPlacement = ?, runnerTime = ? where runnerID = ?';
            $db->query($sql, [$name, $placement, $time, $runnerID]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function delete_runner($apiKey, $runnerID)
    {
        $runner = $this->owned_runner($apiKey, $runnerID);
        if (! $runner) {
            return false;
        }

        try {
            $db = db_connect();
            $sql = 'delete from runner where runnerID = ?';
            $db->query($sql, [$runnerID]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function owned_runner($apiKey, $runnerID)
    {
        if (! $runnerID) {
            return null;
        }

        $db = db_connect();
        $sql = 'select runnerID, raceID from runner where runnerID = ?';
        $query = $db->query($sql, [$runnerID]);
        $runner = $query->getRowArray();
        if (! $runner) {
            return null;
        }

        $race = new Race();
        if (! $race->hasaccess($runner['raceID'], $apiKey)) {
            return null;
        }

        return $runner;
    }
}
