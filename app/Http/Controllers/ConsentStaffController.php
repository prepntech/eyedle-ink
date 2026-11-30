<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class ConsentStaffController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only(['email', 'password']);
        if (! is_string($credentials['email'] ?? null)
            || ! is_string($credentials['password'] ?? null)
            || strlen($credentials['email']) > 254
            || strlen($credentials['password']) > 72
            || ! Auth::attempt([...$credentials, 'is_consent_staff' => true])) {
            return back()->withErrors(['email' => 'The sign-in details were not accepted.']);
        }

        $request->session()->regenerate();

        return redirect()->route('staff.records');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function index()
    {
        $records = DB::table('consent_records')->select('id', 'created_at')->orderByDesc('id')->simplePaginate(25);

        return view('eyedle.staff.records', compact('records'));
    }

    public function show(int $record)
    {
        [$entry, $answers] = $this->record($record);

        return view('eyedle.staff.record', compact('entry', 'answers'));
    }

    public function download(int $record)
    {
        [$entry, $answers] = $this->record($record);
        $lines = ['Eyedle Ink tattoo consent', 'Received: '.$entry->created_at, ''];

        foreach (config('consent.fields') as $key => $label) {
            $lines[] = $label.': '.($answers['fields'][$key] ?? '');
        }

        $lines[] = '';
        foreach ($answers['statements'] as $statement) {
            $lines[] = 'Accepted: '.$statement;
        }

        return response(implode("\r\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="consent-'.$record.'.txt"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function identification(int $record)
    {
        $encrypted = DB::table('consent_records')->where('id', $record)->value('identification');
        abort_if($encrypted === null, 404);
        $image = json_decode(Crypt::decryptString($encrypted), true, flags: JSON_THROW_ON_ERROR);
        $extension = match ($image['mime']) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => abort(404),
        };

        return response(base64_decode($image['contents'], true), 200, [
            'Content-Type' => $image['mime'],
            'Content-Disposition' => 'attachment; filename="identification-'.$record.'.'.$extension.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function record(int $record): array
    {
        $entry = DB::table('consent_records')->select('id', 'answers', 'created_at')->find($record);
        abort_if($entry === null, 404);

        return [$entry, json_decode(Crypt::decryptString($entry->answers), true, flags: JSON_THROW_ON_ERROR)];
    }
}
