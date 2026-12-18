<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');

        $enquiries = Enquiry::query()
            ->when($filter === 'unread', fn ($q) => $q->where('is_read', false))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.enquiries.index', [
            'enquiries' => $enquiries,
            'filter' => $filter,
        ]);
    }
    
    public function show(Enquiry $enquiry)
{
    $enquiry->markAsRead();

    return view('admin.enquiries.show', ['enquiry' => $enquiry]);
}

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()
            ->route('admin.enquiries.index')
            ->with('status', 'Enquiry deleted.');
    }
}