<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    private $apiURL = 'http://127.0.0.1:8000/api/books';

    public function getAllBooks()
    {
        try {
            $client = \Config\Services::curlrequest();
            $response = $client->get($this->apiURL, [
                'http_errors' => false,
                'timeout' => 5
            ]);
            
            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error connecting to API: ' . $e->getMessage(),
                'data' => []
            ];
        }
    }

    public function getBook($id)
    {
        try {
            $client = \Config\Services::curlrequest();
            $response = $client->get($this->apiURL . '/' . $id, [
                'http_errors' => false
            ]);
            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function createBook($data)
    {
        try {
            $client = \Config\Services::curlrequest();
            $response = $client->post($this->apiURL, [
                'headers' => ['Content-Type' => 'application/json'],
                'json' => $data,
                'http_errors' => false
            ]);
            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function updateBook($id, $data)
    {
        try {
            $client = \Config\Services::curlrequest();
            $response = $client->put($this->apiURL . '/' . $id, [
                'headers' => ['Content-Type' => 'application/json'],
                'json' => $data,
                'http_errors' => false
            ]);
            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function deleteBook($id)
    {
        try {
            $client = \Config\Services::curlrequest();
            $response = $client->delete($this->apiURL . '/' . $id, [
                'http_errors' => false
            ]);
            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}