<?php

namespace App\Controllers;

use App\Models\Race;
use App\Models\Runner;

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
        $runner = new Runner();
        $runners = $runner->get_runners($ApiKey, $RaceId);
        if ($runners) {
            return $this->response->setJSON($runners);
        }
        return $this->response->setJSON(['error' => 'No runners found']);
    }

    public function add_runners($ApiKey)
    {
        $body = $this->body();
        $runner = new Runner();
        $runnerID = $runner->add_runner(
            $ApiKey,
            $body['raceID'] ?? null,
            $body['runnerName'] ?? '',
            $body['runnerPlacement'] ?? '',
            $body['runnerTime'] ?? ''
        );
        if ($runnerID) {
            return $this->response->setJSON(['runnerID' => $runnerID]);
        }
        return $this->response->setJSON(['error' => 'Could not add runner']);
    }

    public function update_runners($ApiKey)
    {
        $body = $this->body();
        $runner = new Runner();
        $updated = $runner->update_runner(
            $ApiKey,
            $body['runnerID'] ?? null,
            $body['runnerName'] ?? '',
            $body['runnerPlacement'] ?? '',
            $body['runnerTime'] ?? ''
        );
        if ($updated) {
            return $this->response->setJSON(['success' => true]);
        }
        return $this->response->setJSON(['error' => 'Could not update runner']);
    }

    public function delete_runners($ApiKey)
    {
        $body = $this->body();
        $runner = new Runner();
        $deleted = $runner->delete_runner($ApiKey, $body['runnerID'] ?? null);
        if ($deleted) {
            return $this->response->setJSON(['success' => true]);
        }
        return $this->response->setJSON(['error' => 'Could not delete runner']);
    }

    private function body(): array
    {
        $json = $this->request->getJSON(true);
        if (is_array($json) && $json !== []) {
            return $json;
        }

        $post = $this->request->getPost();
        if (is_array($post) && $post !== []) {
            return $post;
        }

        $raw = $this->request->getRawInput();
        if (is_array($raw) && $raw !== []) {
            return $raw;
        }

        return [];
    }
}
