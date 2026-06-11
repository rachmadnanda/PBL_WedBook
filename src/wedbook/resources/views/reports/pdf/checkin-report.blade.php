<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check-in Report - {{ $event->title }}</title>
    <style>
        body { font-family: sans-serif; color: #212121; margin: 0; padding: 0; }
        .page { padding: 24px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 22px; }
        .header p { margin: 2px 0; font-size: 12px; color: #555; }
        .summary { margin-top: 16px; margin-bottom: 24px; border: 1px solid #ddd; padding: 12px; border-radius: 6px; }
        .summary p { margin: 4px 0; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th, td { border: 1px solid #bbb; padding: 8px 10px; vertical-align: top; }
        th { background: #f7f7f7; text-align: left; }
        .small { font-size: 10px; color: #555; }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <h1>Check-in Report</h1>
            <p>{{ $event->title }}</p>
            <p>{{ $event->event_date->format('d/m/Y') }} · {{ $event->venue_name }}</p>
            <p class="small">Exported: {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>

        <div class="summary">
            <p><strong>Total Tamu Check-in:</strong> {{ $guests->count() }}</p>
            <p><strong>Souvenir Diberikan:</strong> {{ $guests->where('souvenir_taken', true)->count() }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Telepon</th>
                    <th>Waktu Check-in</th>
                    <th>Souvenir</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($guests as $guest)
                    <tr>
                        <td>{{ $guest->name }}</td>
                        <td>{{ $guest->phone ?? '-' }}</td>
                        <td>{{ $guest->check_in_at ? $guest->check_in_at->format('d/m/Y H:i:s') : '-' }}</td>
                        <td>{{ $guest->souvenir_taken ? 'Ya' : 'Belum' }}</td>
                        <td>{{ $guest->notes ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
