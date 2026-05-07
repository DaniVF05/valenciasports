<?php
use GuzzleHttp\Client;

class SupabaseClient {
    private $client;
    private $url;
    private $key;

    public function __construct($url, $key) {
        $this->url = $url;
        $this->key = $key;
        $this->client = new Client([
            'base_uri' => $url,
            'headers' => [
                'apikey' => $key,
                'Authorization' => 'Bearer ' . $key,
                'Content-Type' => 'application/json',
                'Prefer' => 'return=representation'
            ]
        ]);
    }

    public function get($table, $params = []) {
        $query = http_build_query($params);
        $res = $this->client->get("/rest/v1/{$table}?{$query}");
        return json_decode($res->getBody(), true);
    }

    public function post($table, $data) {
        $res = $this->client->post("/rest/v1/{$table}", ['json' => $data]);
        return json_decode($res->getBody(), true);
    }

    public function patch($table, $id, $data) {
        $res = $this->client->patch("/rest/v1/{$table}?id=eq.{$id}", ['json' => $data]);
        return json_decode($res->getBody(), true);
    }

    public function delete($table, $id) {
        $res = $this->client->delete("/rest/v1/{$table}?id=eq.{$id}");
        return $res->getStatusCode() === 204;
    }

    public function rpc($function, $params = []) {
        $res = $this->client->post("/rest/v1/rpc/{$function}", ['json' => $params]);
        return json_decode($res->getBody(), true);
    }
}