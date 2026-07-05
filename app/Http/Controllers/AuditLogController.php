<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $query = AuditLog::orderBy('performed_at', 'desc');

        // HEPA sees all; Warden sees own logs only
        if (Auth::user()->isWarden()) {
            $query->where('user_id', Auth::id());
        }

        // Filters
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }
        if ($request->filled('user_name')) {
            $query->where('user_name', 'like', '%' . $request->user_name . '%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('performed_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('performed_at', '<=', $request->date_to);
        }

        $logs    = $query->paginate(25)->withQueryString();
        $modules = AuditLog::select('module')->distinct()->orderBy('module')->pluck('module');

        return view('audit.index', compact('logs', 'modules'));
    }
}
