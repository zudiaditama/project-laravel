<?php

namespace App\Http\Controllers\Citizen;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Complaint;
use App\Models\ComplaintHistory;
use App\Models\ComplaintMedia;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    use AuthorizesRequests;
    /**
     * Show citizen dashboard
     */
    public function dashboard()
    {
        $user = auth()->user();
        $stats = [
            'total_complaints' => $user->complaints()->count(),
            'pending_complaints' => $user->complaints()->where('status', 'pending')->count(),
            'processing_complaints' => $user->complaints()->where('status', 'processing')->count(),
            'resolved_complaints' => $user->complaints()->where('status', 'resolved')->count(),
            'rejected_complaints' => $user->complaints()->where('status', 'rejected')->count(),
            'unread_notifications' => $user->notifications()->where('is_read', false)->count(),
        ];

        $recentComplaints = $user->complaints()
            ->with(['category', 'comments'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentNotifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('citizen.dashboard', compact('stats', 'recentComplaints', 'recentNotifications'));
    }

    /**
     * Display list of user's complaints
     */
    public function index(Request $request)
    {
        $query = auth()->user()->complaints();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $complaints = $query->with(['category'])->orderBy('created_at', 'desc')->paginate(10);
        $categories = Category::where('is_active', true)->get();

        return view('citizen.complaints.index', compact('complaints', 'categories'));
    }

    /**
     * Show form to create complaint
     */
    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('order')->get();
        return view('citizen.complaints.create', compact('categories'));
    }

    /**
     * Store new complaint
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10|max:5000',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:30',
            'media' => 'nullable|array|max:5',
            'media.*' => 'file|max:5120|mimes:jpeg,png,jpg,gif,mp4,webm',
        ]);

        DB::transaction(function () use ($request) {
            $complaint = auth()->user()->complaints()->create([
                'category_id' => $request->category_id,
                'title' => $request->title,
                'address' => $request->address,
                'phone' => $request->phone,
                'description' => $request->description,
                'status' => 'pending',
            ]);

            // Store media files
            if ($request->hasFile('media')) {
                foreach ($request->file('media') as $file) {
                    $path = $file->store('complaints/' . $complaint->id, 'public');
                    $type = str_starts_with($file->getMimeType(), 'image/') ? 'image' : 'video';

                    ComplaintMedia::create([
                        'complaint_id' => $complaint->id,
                        'file_path' => $path,
                        'type' => $type,
                        'mime_type' => $file->getMimeType(),
                        'size' => $file->getSize(),
                    ]);
                }
            }

            // Record history
            ComplaintHistory::create([
                'complaint_id' => $complaint->id,
                'user_id' => auth()->id(),
                'action' => 'created',
                'description' => 'Laporan dibuat oleh masyarakat',
            ]);

            session()->flash('success', 'Laporan berhasil dibuat! Nomor laporan: #' . str_pad($complaint->id, 6, '0', STR_PAD_LEFT));
        });

        return redirect()->route('citizen.complaints.index');
    }

    /**
     * Show complaint detail
     */
    public function show(Complaint $complaint)
    {
        $this->authorize('view', $complaint);

        $complaint->load(['category', 'media', 'comments.user', 'assignedAdmin', 'history']);

        return view('citizen.complaints.show', compact('complaint'));
    }

    /**
     * Show form to edit complaint
     */
    public function edit(Complaint $complaint)
    {
        $this->authorize('update', $complaint);

        if (!$complaint->canBeEdited()) {
            return back()->with('error', 'Laporan tidak dapat diedit karena sudah diproses');
        }

        $categories = Category::where('is_active', true)->get();
        $complaint->load('media');

        return view('citizen.complaints.edit', compact('complaint', 'categories'));
    }

    /**
     * Update complaint
     */
    public function update(Request $request, Complaint $complaint)
    {
        $this->authorize('update', $complaint);

        if (!$complaint->canBeEdited()) {
            return back()->with('error', 'Laporan tidak dapat diedit karena sudah diproses');
        }

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10|max:5000',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:30',
            'media' => 'nullable|array|max:5',
            'media.*' => 'file|max:5120|mimes:jpeg,png,jpg,gif,mp4,webm',
        ]);

        DB::transaction(function () use ($request, $complaint) {
            $oldData = $complaint->only(['category_id', 'title', 'description']);

            $complaint->update([
                'category_id' => $request->category_id,
                'title' => $request->title,
                'address' => $request->address,
                'phone' => $request->phone,
                'description' => $request->description,
            ]);

            // Add new media files
            if ($request->hasFile('media')) {
                foreach ($request->file('media') as $file) {
                    $path = $file->store('complaints/' . $complaint->id, 'public');
                    $type = str_starts_with($file->getMimeType(), 'image/') ? 'image' : 'video';

                    ComplaintMedia::create([
                        'complaint_id' => $complaint->id,
                        'file_path' => $path,
                        'type' => $type,
                        'mime_type' => $file->getMimeType(),
                        'size' => $file->getSize(),
                    ]);
                }
            }

            // Record history
            ComplaintHistory::create([
                'complaint_id' => $complaint->id,
                'user_id' => auth()->id(),
                'action' => 'updated',
                'description' => 'Laporan diperbarui',
            ]);
        });

        return redirect()->route('citizen.complaints.show', $complaint)->with('success', 'Laporan berhasil diperbarui');
    }

    /**
     * Cancel complaint
     */
    public function cancel(Complaint $complaint)
    {
        $this->authorize('delete', $complaint);

        if (!$complaint->canBeCancelled()) {
            return back()->with('error', 'Laporan tidak dapat dibatalkan karena sudah selesai atau ditolak');
        }

        DB::transaction(function () use ($complaint) {
            $complaint->update(['status' => 'rejected']);

            ComplaintHistory::create([
                'complaint_id' => $complaint->id,
                'user_id' => auth()->id(),
                'action' => 'cancelled',
                'description' => 'Laporan dibatalkan oleh masyarakat',
            ]);
        });

        return back()->with('success', 'Laporan berhasil dibatalkan');
    }

    /**
     * Delete media from complaint
     */
    public function deleteMedia(ComplaintMedia $media)
    {
        $complaint = $media->complaint;
        $this->authorize('update', $complaint);

        if (!$complaint->canBeEdited()) {
            return back()->with('error', 'Media tidak dapat dihapus karena laporan sudah diproses');
        }

        Storage::disk('public')->delete($media->file_path);
        $media->delete();

        return back()->with('success', 'Media berhasil dihapus');
    }

    /**
     * Add comment to complaint
     */
    public function addComment(Request $request, Complaint $complaint)
    {
        $this->authorize('view', $complaint);

        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        Comment::create([
            'complaint_id' => $complaint->id,
            'user_id' => auth()->id(),
            'content' => $request->content,
            'user_type' => 'citizen',
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan');
    }

    /**
     * Mark all notifications as read
     */
    public function markNotificationsRead()
    {
        auth()->user()->notifications()
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return back();
    }
}
