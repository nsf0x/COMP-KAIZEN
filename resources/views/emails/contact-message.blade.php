<h1>Pesan kontak baru</h1>
<p><strong>Nama:</strong> {{ $contactMessage->name }}</p>
<p><strong>Telepon/WhatsApp:</strong> {{ $contactMessage->phone }}</p>
<p><strong>Email:</strong> {{ $contactMessage->email ?: '-' }}</p>
<p><strong>Subjek:</strong> {{ $contactMessage->subject }}</p>
<p><strong>Tanggal acara:</strong> {{ $contactMessage->event_date?->format('d-m-Y') ?: '-' }}</p>
<p><strong>Lokasi acara:</strong> {{ $contactMessage->event_location ?: '-' }}</p>
<p><strong>Pesan:</strong></p>
<p>{!! nl2br(e($contactMessage->message)) !!}</p>
