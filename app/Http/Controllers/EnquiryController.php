<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Services\OwnerNotification;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function __invoke(Request $request, OwnerNotification $notifications, string $type)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'mobile' => ['required', 'regex:/^[6-9][0-9]{9}$/D'],
            'email' => 'nullable|email|max:200',
            'company' => 'nullable|string|max:150',
            'message' => 'required|string|max:2000',
        ]);
        $enquiry = Enquiry::create($data + ['type' => $type]);
        $reference = 'ENQ-'.$enquiry->id;
        $notifications->send($type.' enquiry', $reference);
        $notifications->confirm($enquiry->email, 'enquiry', $reference);

        return redirect('/'.$type.'#enquiry')->with('received', true);
    }
}
