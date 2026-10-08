<?php
require 'vendor/autoload.php';
$app = require 'system/bootstrap.php';
$db = \Config\Database::connect();
$tahuns = $db->table('tb_tahun_ajaran')->get()->getResultArray();
$rapors = $db->table('tb_rapor_digital')->get()->getResultArray();
echo "TAHUN AJARAN:\n";
print_r($tahuns);
echo "\nRAPOR DIGITAL:\n";
print_r($rapors);
