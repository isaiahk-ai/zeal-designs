<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Models\Category;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Mail;

class EnquiryController extends Controller
{
    public function create()
    {
        $categories = Category::orderBy('id')->pluck('name', 'slug');

        return view('contact.create', [
            'categories' => $categories,
        ]);
    }

    public function store(StoreEnquiryRequest $request)
    {
        $enquiry = Enquiry::create([
            ...$request->validated(),
            'ip_hash' => hash('sha256', $request->ip() . config('app.key')),
        ]);

        Mail::raw(
            $this->notificationBody($enquiry),
            function ($message) {
                $message->to(config('site.email'))
                    ->subject('New quote request from the website');
            }
        );

        return redirect()
            ->route('contact')
            ->with('status', 'Thank you. Your enquiry has been received.');
    }

    private function notificationBody(Enquiry $enquiry): string
    {
        return implode("\n", [
            'Name: ' . $enquiry->name,
            'Email: ' . $enquiry->email,
            'Phone: ' . ($enquiry->phone ?: 'Not given'),
            'Town: ' . $enquiry->town,
            'Category: ' . ($enquiry->category ?: 'Not given'),
            'Reply by: ' . $enquiry->contact_method,
            'Received: ' . $enquiry->created_at->format('j F Y, H:i'),
            '',
            'Message:',
            $enquiry->message,
        ]);
    }
}