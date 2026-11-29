<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori - Sistem Perpustakaan</title>
</head>
<body>
    <h1>Daftar Kategori Buku</h1>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories ?? [] as $index => $category)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $category->name ?? $category['name'] ?? '-' }}</td>
                    <td>{{ $category->description ?? $category['description'] ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada data kategori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>