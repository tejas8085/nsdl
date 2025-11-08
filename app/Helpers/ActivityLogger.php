<?php
namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    public static function log($action, $model = null, $model_id = null)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model' => $model,
            'model_id' => $model_id,
            'url' => Request::fullUrl(),
            'ip' => Request::ip(),
            'user_agent' => Request::header('User-Agent'),
        ]);
    }
}
