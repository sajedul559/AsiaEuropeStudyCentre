<?php

namespace App\Http\Controllers\API;

use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use App\Mail\ContactUsMail;
use App\Http\Requests\Api\ContactUsRequest;
use App\Http\Controllers\Controller;

class ApiContactUsController extends Controller
{
    use ApiResponse;
    //contact us api for mail
    public function contactUs(ContactUsRequest $request)
    {
        try{
            $validatedData = $request->validated();
            ContactMessage::create($validatedData);
            $contact_us_mail = config('settings.contact_us_mail');

            if (filter_var($contact_us_mail, FILTER_VALIDATE_EMAIL)) {
                Mail::to($contact_us_mail)->send(new ContactUsMail($validatedData));
            }
  
            return $this->success($validatedData);
        }catch(\Exception $e){
            logger($e->getMessage());
            return $this->error($e->getMessage());
        }
    }
}
