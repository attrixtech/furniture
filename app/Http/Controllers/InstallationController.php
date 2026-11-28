<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Installation;
use App\Models\Sale;
use Illuminate\Http\Request;

class InstallationController extends Controller
{
    public function index(Request $request)
    {
        $query = Installation::with(['customer', 'sale', 'delivery']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('installation_number', 'like', "%{$search}%")
                  ->orWhere('technician_name', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $installations = $query->latest('id')->paginate(15)->withQueryString();

        $pendingCount = Installation::where('status', 'pending')->count();
        $inProgressCount = Installation::where('status', 'in_progress')->count();
        $completedCount = Installation::where('status', 'completed')->count();

        return view('installations.index', compact('installations', 'pendingCount', 'inProgressCount', 'completedCount'));
    }

    public function updateStatus(Request $request, Installation $installation)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,scheduled,in_progress,completed,cancelled',
            'technician_name' => 'nullable|string',
            'technician_phone' => 'nullable|string',
            'installation_date' => 'nullable|date',
            'technician_notes' => 'nullable|string',
            'customer_confirmation_notes' => 'nullable|string',
        ]);

        if ($validated['status'] === 'completed' && !$installation->completed_at) {
            $validated['completed_at'] = now();
        }

        $installation->update($validated);

        if ($installation->sale_id) {
            Sale::where('id', $installation->sale_id)->update(['installation_status' => $validated['status']]);
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'installation_status_updated',
            'model_type' => 'Installation',
            'model_id' => $installation->id,
            'details' => ['status' => $validated['status']],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Installation record updated.');
    }
}
