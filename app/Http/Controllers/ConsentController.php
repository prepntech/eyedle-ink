<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use RuntimeException;
use Throwable;

class ConsentController extends Controller
{
    public function store(Request $request)
    {
        $statements = config('consent.statements');
        $rules = [
            'name' => 'required|string|max:120',
            'dob' => 'required|date_format:Y-m-d|before_or_equal:'.today()->subYearsNoOverflow(18)->toDateString(),
            'phone' => 'required|string|max:50',
            'email' => 'required|email:rfc|max:254',
            'address' => 'nullable|string|max:300',
            'placement' => 'required|string|max:120',
            'description' => 'required|string|max:1000',
            'photos_release' => 'required|in:'.implode(',', array_keys(config('consent.photo_options'))),
            'health_notes' => 'nullable|string|max:1000',
            'signature' => 'required|string|max:120',
            'identification' => 'required|file|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];

        foreach (array_keys($statements) as $key) {
            $rules[$key] = 'accepted';
        }

        $validation = Validator::make($request->all(), $rules);
        if ($validation->fails()) {
            return back()->withErrors($validation);
        }

        $answers = $validation->validated();
        $answers['photos_release'] = config('consent.photo_options')[$answers['photos_release']];
        $file = $answers['identification'];
        unset($answers['identification']);
        $image = file_get_contents($file->getPathname());
        if ($image === false) {
            throw new RuntimeException('The uploaded identification could not be read.');
        }

        $time = now();
        DB::table('consent_records')->insert([
            'answers' => Crypt::encryptString(json_encode([
                'fields' => $answers,
                'statements' => $statements,
            ], JSON_THROW_ON_ERROR)),
            'identification' => Crypt::encryptString(json_encode([
                'mime' => $file->getMimeType(),
                'contents' => base64_encode($image),
            ], JSON_THROW_ON_ERROR)),
            'created_at' => $time,
            'updated_at' => $time,
        ]);

        if ($recipient = config('consent.alert_to')) {
            try {
                Mail::raw(
                    'A new Eyedle Ink consent form is available. Sign in to the staff area to view it.',
                    fn ($message) => $message->to($recipient)->subject('New Eyedle Ink consent form')
                );
            } catch (Throwable) {
                Log::warning('Eyedle Ink consent alert could not be sent.');
            }
        }

        return redirect()->route('consent.received');
    }
}
