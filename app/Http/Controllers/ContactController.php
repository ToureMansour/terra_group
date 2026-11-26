<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\Department;

class ContactController extends Controller
{
    public function create()
    {
        return view('public.contact', [
            'departments' => Department::active()->get(['id', 'slug', 'name_fr', 'name_en']),
        ]);
    }

    public function store(ContactMessageRequest $request)
    {
        ContactMessage::create($request->safe()->except('privacy_consent') + [
            'department_id' => $request->validated('department_id'),
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('contact', ['locale' => app()->getLocale()])
            ->with('success', __('contact.success'));
    }
}
