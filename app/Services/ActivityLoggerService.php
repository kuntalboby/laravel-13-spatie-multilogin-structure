<?php

namespace App\Services;

use App\Models\ActivitiesLogger;

class ActivityLoggerService
{

    public function insertLogg(array $data):bool{
        // /** user_id id mandatoy**
        ActivitiesLogger::create([
            'user_id'=>$data['user_id'],
            'action_type'=>$data['action_type'],
            'message'=>$data['message']
        ]);
        return true;

    }
}
