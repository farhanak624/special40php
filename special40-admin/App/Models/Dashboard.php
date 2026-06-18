<?php

namespace App\Models;

use App\Models\Leads\View;
use Core\Model;

class Dashboard extends Model
{

    public static function getDashboardData()
    {
        $cacheDir = realpath(dirname($_SERVER['DOCUMENT_ROOT']).'/Cache');
        $cacheFile = $cacheDir . '/dashboard_cache.json';
        $cacheTime = 300;

        if (!is_dir($cacheDir)) {
            mkdir($cacheDir, 0755, true);
        }

        if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < $cacheTime)) {
            $cachedJson = file_get_contents($cacheFile);
            $cachedData = json_decode($cachedJson, true);
            if (is_array($cachedData)) {
                $cachedData['lead_conversion_report'] = (new Leads\View())->leadConversionReport();
                return $cachedData;
            }
        }

        $data = [
            'leads' => (new Leads\View())->getCountsByStatus(),
            'quiz_leads' => (new QuizLeads\View())->getCountsByStatus(),
            'candidates' => (new Candidates\View())->getCountsByStatus(),
            'test_results' => (new TestResults\View())->getCountsByStatus(),
            'students' => (new Students\View())->getCountsByStatus(),
            'batch' => (new Batch\View())->getCountsByStatus(),
            'users' => (new Users\View())->getCountsByStatus(),
        ];

        file_put_contents($cacheFile, json_encode($data), LOCK_EX);
        chmod($cacheFile, 0644); // file only needs to be writable by the web server
        $data['lead_conversion_report'] = (new Leads\View())->leadConversionReport();
        return $data;
    }





}