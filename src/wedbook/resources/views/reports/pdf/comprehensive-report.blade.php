<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprehensive Report - {{ $event->title }}</title>
    <style>
        body { font-family: sans-serif; color: #222; margin: 0; padding: 0; }
        .page { padding: 24px; }
        .header { text-align: center; margin-bottom: 22px; }
        .header h1 { margin: 0; font-size: 22px; }
        .header p { margin: 2px 0; font-size: 12px; color: #555; }
        .section { margin-bottom: 20px; }
        .section h2 { margin-bottom: 8px; font-size: 14px; border-bottom: 1px solid #ccc; padding-bottom: 4px; }
        .summary { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-bottom: 20px; }
        .summary-item { border: 1px solid #ddd; border-radius: 6px; padding: 10px; }
        .summary-item strong { display: block; margin-bottom: 4px; font-size: 11px; color: #555; }
        .summary-item span { font-size: 14px; font-weight: 700; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th, td { border: 1px solid #bbb; padding: 8px; vertical-align: top; }
        th { background: #f7f7f7; }
        .small { font-size: 10px; color: #555; }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <h1>Full Event Report</h1>
            <p>{{ $event->title }}</p>
            <p>{{ $event->event_date->format('d/m/Y') }} · {{ $event->venue_name }}</p>
            <p class="small">Exported: {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>

        <div class="section summary">
            <div class="summary-item">
                <strong>Total Tamu</strong>
                <span>{{ $totalGuests }}</span>
            </div>
            <div class="summary-item">
                <strong>Total Check-in</strong>
                <span>{{ $checkedIn }}</span>
            </div>
            <div class="summary-item">
                <strong>Souvenir Diberikan</strong>
                <span>{{ $souvenirGiven }}</span>
            </div>
            <div class="summary-item">
                <strong>Attendance Rate</strong>
                <span>{{ $attendanceRate }}%</span>
            </div>
        </div>

        <div class="section">
            <h2>Detail Tamu</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Check-in</th>
                        <th>Waktu Check-in</th>
                        <th>Souvenir</th>
                        <th>Waktu Souvenir</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($guests as $guest)
                        <tr>
                            <td>{{ $guest->id }}</td>
                            <td>{{ $guest->name }}</td>
                            <td>{{ $guest->phone ?? '-' }}</td>
                            <td>{{ $guest->email ?? '-' }}</td>
                            <td>{{ $guest->check_in_status ? 'Ya' : 'Belum' }}</td>
                            <td>{{ $guest->check_in_at ? $guest->check_in_at->format('d/m/Y H:i') : '-' }}</td>
                            <td>{{ $guest->souvenir_taken ? 'Ya' : 'Belum' }}</td>
                            <td>{{ $guest->souvenir_taken_at ? $guest->souvenir_taken_at->format('d/m/Y H:i') : '-' }}</td>
                            <td>{{ $guest->notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
