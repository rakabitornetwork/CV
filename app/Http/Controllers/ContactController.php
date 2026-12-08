<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    /**
     * Store a message sent from the public contact form.
     *
     * Submissions that fill the hidden "website" honeypot field are discarded silently.
     */
    public function __invoke(ContactRequest $request): RedirectResponse
    {
        if (! $request->filled('website')) {
            Message::query()->create($request->safe()->except('website'));
        }

        return redirect()->to(route('home').'#kontak')->with('success', 'Terima kasih! Pesan Anda telah terkirim.');
    }
}
