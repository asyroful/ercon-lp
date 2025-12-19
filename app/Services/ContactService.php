<?php

namespace App\Services;

use App\Mail\ContactMessage;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;

class ContactService
{
    protected ServiceService $serviceService;

    public function __construct(ServiceService $serviceService)
    {
        $this->serviceService = $serviceService;
    }

    public function sendEmail(array $data): bool
    {
        $interest = $this->serviceService->getServiceTitle($data['service_id']);

        $data = array_merge($data, [
            'interest' => $interest,
        ]);

        $emails = $this->getEmailContacts($data['company_id'], $data['topic_id']);

        if (empty($emails)) {
            throw new \Exception("No contact emails found for this topic.");
        }

        Mail::to($emails)->send(new ContactMessage($data));

        return true;
    }

    public function getEmailContacts(int $company_id, int $category_contact_id): array
    {
        return Contact::where('company_id', $company_id)
            ->where('category_contact_id', $category_contact_id)
            ->pluck('email')
            ->toArray();
    }
}
