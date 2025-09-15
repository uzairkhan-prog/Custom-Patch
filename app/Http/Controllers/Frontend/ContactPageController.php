<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Client;
use App\Models\Portfolio;
use App\Models\Blog;
use Illuminate\Support\Facades\Mail;
use App\Mail\ClientInquiryMail;

class ContactPageController extends Controller
{
    // Method to show the main page with services
    public function index()
    {
        $services = Service::all(); // Fetch all services
        $portfolios = Portfolio::all();
        $blogs = Blog::paginate(3); // 3 items per page
        return view('contact', compact('services', 'portfolios', 'blogs')); // Adjust this to your actual view name
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:50',
            'phone' => 'required|string|max:20',
            'service' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Store the client data
        $clientData = $request->all();
        Client::create($clientData);

        // Send email directly (without queue)
        try {
            Mail::to('AHcustomspatches@gmail.com')->send(new ClientInquiryMail($clientData));
            return response()->json(['success' => true, 'message' => 'Your message was sent successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to send email. Please try again later.']);
        }
    }
}
