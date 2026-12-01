<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function thankYou(Request $request)
    {
        if (! $request->session()->pull('form_submitted', false)) {
            return redirect()->route('contact');
        }

        return view('thanks', [
            'trackConversion' => true,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required',
                'string',
                'max:20',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $phone = preg_replace('/[\s().-]/', '', (string) $value);

                    if (! preg_match('/^(?:08[1-9]\d{6,11}|\+?628[1-9]\d{6,11})$/', $phone)) {
                        $fail('Masukkan nomor WhatsApp/telepon Indonesia yang valid, misalnya 08xx atau +62xx.');
                    }
                },
            ],
            'email' => ['nullable', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
            'event_date' => ['nullable', 'date'],
            'event_location' => ['nullable', 'string', 'max:255'],
            'company_website' => ['prohibited'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'phone.required' => 'Nomor WhatsApp/telepon wajib diisi.',
            'phone.max' => 'Nomor WhatsApp/telepon maksimal 20 karakter.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'subject.required' => 'Subjek atau jenis acara wajib diisi.',
            'subject.max' => 'Subjek maksimal 255 karakter.',
            'message.required' => 'Pesan wajib diisi.',
            'message.max' => 'Pesan maksimal 2000 karakter.',
            'event_date.date' => 'Masukkan tanggal acara yang valid.',
            'event_location.max' => 'Lokasi acara maksimal 255 karakter.',
            'company_website.prohibited' => 'Permintaan tidak dapat diproses.',
        ]);

        unset($validated['company_website']);

        $contactMessage = ContactMessage::create($validated);

        Mail::to(config('company.contact_email'))->send(new ContactMessageReceived($contactMessage));

        return redirect()->route('terima-kasih')->with('form_submitted', true);
    }
}
