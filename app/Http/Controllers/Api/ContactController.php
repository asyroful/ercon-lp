<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CategoryContact;
use App\Models\Contact;
use App\Services\ContactService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    public function categories()
    {
        $categories = CategoryContact::select('id', 'name')->get();

        return response()->json($categories);
    }

    public function index()
    {
        $contacts = Contact::with('company')
            ->orderBy('company_id')
            ->orderBy('id')
            ->get()
            ->groupBy(fn($item) => $item->company->name)
            ->map(function ($items) {
                $pairs = $items->map(fn($c) => [
                    'email' => $c->email,
                    'phone' => $c->phone,
                    'address' => $c->address,
                ]);

                $unique = $pairs->unique()->values();

                return $unique;
            });

        return response()->json($contacts);
    }

    public function addresses()
    {
        $addresses = Contact::whereNotNull('address')
            ->pluck('address')
            ->unique()
            ->values();

        return response()->json($addresses);
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'nullable|string|max:20',
            'company'    => 'required|string|max:255',
            'position'   => 'required|string|max:255',
            'company_id' => 'required|integer',
            'service_id' => 'required|integer',
            'topic_id'   => 'required|integer',
            'topic_name' => 'required|string|max:255',
            'project_name' => 'required|string|max:255',
            'message'    => 'required|string|max:2000',
        ]);

        $this->contactService->sendEmail($data);

        return response()->json([
            'status' => true,
            'message' => 'Message Sent Successfully.'
        ]);
    }
}
