<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        try {
            $db = \Config\Database::connect();
            $db->initialize();

            if ($db->connID) {
                echo "Successfully connected to the database! 🎉<br>";
                
                // Optional: query the database version
                $query = $db->query('SELECT VERSION() as version;');
                $row = $query->getRow();
                echo "MySQL Version: " . htmlspecialchars($row->version);
            } else {
                echo "Failed to connect to the database (connection ID is empty).";
            }
        } catch (\Throwable $e) {
            echo "Failed to connect to the database.<br>";
            echo "Error: " . htmlspecialchars($e->getMessage());
        }
    }
}
