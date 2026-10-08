<?php
namespace App\Controllers;
class SchemaCheck extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $tables = $db->listTables();
        $missing = [];
        $has_year = [];

        foreach($tables as $table) {
            if(!$db->fieldExists('id_tahun_ajaran', $table)) {
                $missing[] = $table;
            } else {
                $has_year[] = $table;
            }
        }
        return $this->response->setJSON(['has_year' => $has_year, 'missing_year' => $missing]);
    }
}
