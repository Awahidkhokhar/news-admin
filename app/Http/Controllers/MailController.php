<?php

namespace App\Http\Controllers;

use App\Mail\UserInfoMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function sendUserInfoMail($id)
    {

        try {
Mail::raw('This is a raw plain text email body.', function ($message) {
    $message->to('user@example.com')
            ->subject('Raw Email Test');
});

return response()->json(['success' => '✅ Test email sent successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => '❌ Failed to send email: ' . $e->getMessage()]);
        }

        $user = User::find($id);

        if (!$user) {
            return response()->json(['error' => '❌ User not found.']);
        }

        Mail::to('test@test.com')->send(new UserInfoMail($user));

        // 3️⃣ Return response
        return response()->json([
            'success' => " Mail sent successfully to {$user->email}"
            
        ]);
    }
}