<?php

if (!function_exists('catat_log')) {
    function catat_log($action, $description = '')
    {
        $logModel = new \App\Models\ActivityLogModel();
        
        // Ambil ID user dari session (jika ada)
        $userId = session()->get('id') ?? null;
        
        // Ambil IP Address user
        $ip = \Config\Services::request()->getIPAddress();

        $logModel->save([
            'user_id'     => $userId,
            'action'      => $action,
            'description' => $description,
            'ip_address'  => $ip
        ]);
    }
}