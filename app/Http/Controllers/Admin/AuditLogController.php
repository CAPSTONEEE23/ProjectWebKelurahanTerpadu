<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    /**
     * Menampilkan jejak aktivitas penting pengguna di seluruh modul sistem.
     */
    public function index(Request $request)
    {
        $modul  = $request->query('modul');
        $search = trim((string) $request->query('q', ''));

        $allowedSorts = ['created_at', 'modul', 'aktivitas'];
        $sort         = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $dir          = $request->query('dir') === 'asc' ? 'asc' : 'desc';

        $query = AuditLog::with('user.role');

        if (!empty($modul)) {
            $query->where('modul', $modul);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('aktivitas', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($sub) use ($search) {
                      $sub->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $query->orderBy($sort, $dir);

        $logs = $query->paginate(20)->withQueryString();

        $modulList = AuditLog::select('modul')->whereNotNull('modul')->distinct()->orderBy('modul')->pluck('modul');

        return view('admin.audit-log.index', compact('logs', 'modulList', 'modul', 'search', 'sort', 'dir'));
    }
}
