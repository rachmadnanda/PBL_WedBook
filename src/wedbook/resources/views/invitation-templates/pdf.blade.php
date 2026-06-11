<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Undangan - {{ $guest->name }}</title>
    @php
        $imageSrc = null;
        if ($template->template_image) {
            $imagePath = storage_path('app/public/' . $template->template_image);
            if (is_file($imagePath)) {
                $mime = mime_content_type($imagePath) ?: 'image/jpeg';
                $imageSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($imagePath));
            }
        }

        $qrHtml = '';
        if ($template->include_qr_code) {
            $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode(
                QrCode::format('svg')->size(120)->generate(route('guest.show', $guest->qr_code))
            );
            $qrHtml = '<img src="' . $qrBase64 . '" alt="QR Code">';
        }
    @endphp
    <style>
        @page {
            size: 108mm 192mm;
            margin: 0;
        }

        * { box-sizing: border-box; }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 108mm;
            height: 192mm;
            overflow: hidden;
        }
    </style>
</head>
<body>
    @include('invitation-templates.partials.card', [
        'event' => $event,
        'template' => $template,
        'customFields' => $customFields,
        'guestName' => $guest->name,
        'qrHtml' => $qrHtml,
        'includeQr' => $template->include_qr_code,
        'templateImageSrc' => $imageSrc,
        'isPdf' => true,
    ])
</body>
</html>
