<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Complaint;
use App\Models\ComplaintHistory;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ComplaintController extends Controller
{
    use AuthorizesRequests;
    /**
     * Show admin dashboard with statistics
     */
    public function dashboard()
    {
        $stats = [
            'total_complaints' => Complaint::count(),
            'pending_complaints' => Complaint::where('status', 'pending')->count(),
            'processing_complaints' => Complaint::where('status', 'processing')->count(),
            'resolved_complaints' => Complaint::where('status', 'resolved')->count(),
            'rejected_complaints' => Complaint::where('status', 'rejected')->count(),
            'total_citizens' => User::where('role', 'citizen')->count(),
            'total_admins' => User::whereIn('role', ['admin', 'superadmin'])->count(),
        ];

        // Get complaints by category
        $complaintsByCategory = Category::withCount('complaints')
            ->orderBy('complaints_count', 'desc')
            ->limit(5)
            ->get();

        // Get status trend (last 7 days)
        $statusTrend = Complaint::select(DB::raw('DATE(created_at) as date'), 'status', DB::raw('count(*) as count'))
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date', 'status')
            ->orderBy('date')
            ->get();

        // Get recent complaints
        $recentComplaints = Complaint::with(['user', 'category', 'assignedAdmin'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'complaintsByCategory', 'statusTrend', 'recentComplaints'));
    }

    /**
     * Display list of all complaints
     */
    public function index(Request $request)
    {
        $query = Complaint::with(['user', 'category', 'assignedAdmin']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filter archived
        if (!$request->filled('show_archived') || $request->show_archived == '0') {
            $query->where('is_archived', false);
        }

        $complaints = $query->orderBy('created_at', 'desc')->paginate(15);
        $categories = Category::where('is_active', true)->get();

        return view('admin.complaints.index', compact('complaints', 'categories'));
    }

    /**
     * Show complaint detail
     */
    public function show(Complaint $complaint)
    {
        $complaint->load(['user', 'category', 'media', 'comments.user', 'assignedAdmin', 'history']);
        $admins = User::whereIn('role', ['admin', 'superadmin'])->get();

        return view('admin.complaints.show', compact('complaint', 'admins'));
    }

    /**
     * Update complaint status
     */
    public function updateStatus(Request $request, Complaint $complaint)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,resolved,rejected',
            'admin_response' => 'nullable|string|max:1000',
        ]);

        $oldStatus = $complaint->status;
        $newStatus = $request->status;

        DB::transaction(function () use ($complaint, $oldStatus, $newStatus, $request) {
            // Update complaint status
            $complaint->update([
                'status' => $newStatus,
                'admin_response' => $request->admin_response,
                'processed_at' => $newStatus === 'processing' ? now() : $complaint->processed_at,
                'resolved_at' => in_array($newStatus, ['resolved', 'rejected']) ? now() : $complaint->resolved_at,
            ]);

            // Record history
            ComplaintHistory::create([
                'complaint_id' => $complaint->id,
                'user_id' => auth()->id(),
                'action' => 'status_changed',
                'old_value' => $oldStatus,
                'new_value' => $newStatus,
                'description' => $request->admin_response,
            ]);

            // Send notification
            Notification::create([
                'user_id' => $complaint->user_id,
                'complaint_id' => $complaint->id,
                'title' => 'Status Laporan Berubah',
                'message' => "Status laporan Anda telah diubah menjadi: {$complaint->status_label}",
                'type' => 'status_changed',
            ]);
        });

        return back()->with('success', 'Status pengaduan berhasil diperbarui');
    }

    /**
     * Assign complaint to admin
     */
    public function assign(Request $request, Complaint $complaint)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $oldAdmin = $complaint->assignedAdmin?->name ?? 'Tidak ada';
        $newAdmin = User::find($request->assigned_to)->name;

        DB::transaction(function () use ($complaint, $request, $oldAdmin, $newAdmin) {
            $complaint->update(['assigned_to' => $request->assigned_to]);

            ComplaintHistory::create([
                'complaint_id' => $complaint->id,
                'user_id' => auth()->id(),
                'action' => 'assigned',
                'old_value' => $oldAdmin,
                'new_value' => $newAdmin,
            ]);
        });

        return back()->with('success', 'Pengaduan berhasil ditugaskan');
    }

    /**
     * Add response to complaint
     */
    public function addResponse(Request $request, Complaint $complaint)
    {
        $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        DB::transaction(function () use ($complaint, $request) {
            Comment::create([
                'complaint_id' => $complaint->id,
                'user_id' => auth()->id(),
                'content' => $request->content,
                'user_type' => 'admin',
            ]);

            ComplaintHistory::create([
                'complaint_id' => $complaint->id,
                'user_id' => auth()->id(),
                'action' => 'response',
                'description' => $request->content,
            ]);

            Notification::create([
                'user_id' => $complaint->user_id,
                'complaint_id' => $complaint->id,
                'title' => 'Balasan dari Admin',
                'message' => 'Admin telah memberikan balasan terhadap laporan Anda',
                'type' => 'new_comment',
            ]);
        });

        return back()->with('success', 'Tanggapan berhasil dikirim');
    }

    /**
     * Archive complaint
     */
    public function archive(Complaint $complaint)
    {
        $complaint->update(['is_archived' => true]);

        ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'user_id' => auth()->id(),
            'action' => 'archived',
        ]);

        return back()->with('success', 'Pengaduan berhasil diarsipkan');
    }

    /**
     * Restore archived complaint
     */
    public function restore(Complaint $complaint)
    {
        $complaint->update(['is_archived' => false]);

        return back()->with('success', 'Pengaduan berhasil dipulihkan');
    }

    /**
     * Export complaints to PDF
     */
    public function exportPDF(Request $request)
    {
        $query = Complaint::with(['user', 'category']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $complaints = $query->get();

        return view('admin.complaints.export-pdf', compact('complaints'));
    }

    /**
     * Export complaints to Excel
     */
    public function exportExcel(Request $request)
    {
        $query = Complaint::with(['user', 'category']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $complaints = $query->get();

        return view('admin.complaints.export-excel', compact('complaints'));
    }
}
