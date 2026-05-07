<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Spatie\Activitylog\Models\Activity;

class AuditTrailController extends Controller
{
    public function index()
    {
        $logs = Activity::with(['causer.roles'])
                        ->select(['id', 'event', 'log_name' , 'description', 'created_at', 'causer_id', 'causer_type'])
                        ->where('created_at', '>=', now()->subDays(30))
                        ->orderByDesc('created_at')
                        ->paginate(10);

        return response()->json([
            'success' => true,
            'auditLogs' => $logs
        ]);
    }
}
