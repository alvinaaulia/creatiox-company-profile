<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Baru</title>
</head>
<body style="font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f5f7fa; margin: 0; padding: 0;">
    <div style="max-width: 640px; margin: 0 auto; padding: 24px;">
        <h1 style="font-size: 1.5rem; margin-bottom: 0.75rem;">Pesan Baru dari Website CreatioX</h1>
        <p>Berikut detail yang dikirim melalui formulir kontak:</p>

        <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
            <tr style="background: #eef2ff;">
                <th style="text-align: left; padding: 0.75rem; border: 1px solid #d1d5db;">Nama</th>
                <td style="padding: 0.75rem; border: 1px solid #d1d5db;">{{ $data['name'] }}</td>
            </tr>
            <tr>
                <th style="text-align: left; padding: 0.75rem; border: 1px solid #d1d5db;">Email</th>
                <td style="padding: 0.75rem; border: 1px solid #d1d5db;">{{ $data['email'] }}</td>
            </tr>
            <tr style="background: #eef2ff;">
                <th style="text-align: left; padding: 0.75rem; border: 1px solid #d1d5db;">Pesan</th>
                <td style="padding: 0.75rem; border: 1px solid #d1d5db; white-space: pre-line;">{{ $data['message'] }}</td>
            </tr>
        </table>

        <p style="margin-top: 1.5rem; color: #6b7280; font-size: 0.9rem;">Dikirim melalui formulir kontak di website CreatioX.</p>
    </div>
</body>
</html>
