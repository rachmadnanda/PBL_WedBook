<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Undangan - {{ $guest->name }}</title>
    @php
        $fontFamily = $customFields['font_family'] ?? 'Georgia, serif';
        $bg = $template->background_color ?? '#ffffff';
        $text = $template->text_color ?? '#1a1a1a';
        $accent = $template->accent_color ?? '#7a5d47';
        $namePos = json_decode($template->guest_name_position, true) ?? [];
        $namePosX = $namePos['x'] ?? 50;
        $namePosY = $namePos['y'] ?? 80;
    @endphp
    <style>
        @page {
            margin: 0;
            padding: 0;
            size: a5 portrait;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; /* fallback for dompdf */
            width: 100%;
            height: 100%;
            background-color: {{ $bg }};
            color: {{ $text }};
        }
        .web-layout {
            width: 100%;
        }
        
        /* GrapesJS Custom CSS */
        {!! $customFields['custom_css'] ?? '' !!}
        
        .image-layout {
            position: relative;
            width: 100%;
            height: 100%;
        }
        .image-layout .bg-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }
        .image-layout .guest-name {
            position: absolute;
            transform: translate(-50%, -50%);
            font-size: 28px;
            font-weight: bold;
            text-align: center;
            width: 80%;
            text-shadow: 0 0 10px white, 0 0 20px white;
        }
        .image-layout .qr-container-img {
            position: absolute;
            bottom: 40px;
            right: 40px;
            background: white;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

    @if($invitationType === 'web')
        <div class="web-layout">
            @php
                $htmlContent = $template->message ?? '';
                
                // Replace Placeholders
                $htmlContent = str_replace('[[GUEST_NAME]]', $guest->name, $htmlContent);
                
                if (str_contains($htmlContent, '[[QR_CODE]]')) {
                    // Convert SVG to Base64 to ensure domPDF compatibility
                    $qrSvg = QrCode::format('svg')->size(150)->generate(route('guest.show', $guest->qr_code));
                    $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);
                    $htmlContent = str_replace('[[QR_CODE]]', '<img src="'.$qrBase64.'" width="150" height="150">', $htmlContent);
                }
            @endphp
            
            {!! $htmlContent !!}
            
            @if($template->include_qr_code && !str_contains($template->message, '[[QR_CODE]]'))
                <div style="text-align: center; padding: 20px; margin-top: 30px; border-top: 1px solid #ccc;">
                    <p style="font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">Akses Masuk</p>
                    <img src="data:image/svg+xml;base64, {!! base64_encode(QrCode::format('svg')->size(150)->generate(route('guest.show', $guest->qr_code))) !!} " style="width: 150px; height: 150px;">
                    <p style="font-size: 10px; margin-top: 10px;">Scan QR Code ini untuk akses masuk acara</p>
                </div>
            @endif
        </div>
    @else
        <div class="image-layout">
            @if($template->template_image)
                @php
                    $imagePath = storage_path('app/public/' . $template->template_image);
                    $imageData = base64_encode(file_get_contents($imagePath));
                    $src = 'data:image/jpeg;base64,'.$imageData;
                @endphp
                <img src="{{ $src }}" class="bg-image">
            @endif
            
            <div class="guest-name" style="top: {{ $namePosY }}%; left: {{ $namePosX }}%;">
                <div style="font-size: 12px; text-transform: uppercase; font-weight: normal; margin-bottom: 5px;">Kpd Yth:</div>
                {{ $guest->name }}
            </div>

            @if($template->include_qr_code)
            <div class="qr-container-img">
                <img src="data:image/svg+xml;base64, {!! base64_encode(QrCode::format('svg')->size(100)->generate(route('guest.show', $guest->qr_code))) !!} " style="width: 100px; height: 100px;">
            </div>
            @endif
        </div>
    @endif

</body>
</html>