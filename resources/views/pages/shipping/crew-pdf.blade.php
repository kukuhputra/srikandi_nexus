<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Crew List - Srikandi Nexus</title>
    <style>
        body { font-family: sans-serif; font-size: 11pt; color: #111; margin: 20px; }
        h1 { text-align: center; margin-bottom: 5px; font-size: 16pt; }
        p.subtitle { text-align: center; margin-top: 0; color: #555; font-size: 10pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #444; padding: 6px 8px; text-align: left; font-size: 9.5pt; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
    </style>
</head>
<body onload="window.print()">
    <h1>DAFTAR AWAK KAPAL (CREW ACTIVE - ON BOARD)</h1>
    <p class="subtitle">Dicetak pada: {{ $now }} | Srikandi Nexus Fleet Management</p>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Nama Awak Kapal</th>
                <th>Jabatan (Duties)</th>
                <th>Seaman Book</th>
                <th>Expired</th>
                <th>Vaksin</th>
                <th>Sign On</th>
            </tr>
        </thead>
        <tbody>
            @forelse($crew as $index => $c)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><strong>{{ $c->name }}</strong><br><small>{{ $c->seafarer_code }}</small></td>
                <td>{{ $c->duties_on_board }}</td>
                <td>{{ $c->seaman_book ?: '-' }}</td>
                <td>{{ $c->date_expired ?: '-' }}</td>
                <td class="text-center">{{ $c->vaksin }}</td>
                <td>{{ $c->date_sign_on ?: '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada crew aktif On Board.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
