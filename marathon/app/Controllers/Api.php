<?php

namespace App\Controllers;
use App\Models\Race;

class Api extends BaseController
{
    public function get_races($ApiKey)
    {
        $race = new Race();
        $races = $race->get_races($ApiKey);
        if ($races) {
            return $this->response->setJSON($races);
        } else {
            return $this->response->setJSON(['error' => 'No races found']);
        }
        return view('welcome_message');
    }

    public function get_runners($ApiKey, $RaceId)
    {
        return view('welcome_message');
    }
    public function add_runners($ApiKey)
    {
        return view('welcome_message');
    }
    public function update_runners($ApiKey)
    {
        return view('welcome_message');
    }
    public function delete_runners($ApiKey)
    {
        return view('welcome_message');
    }
}