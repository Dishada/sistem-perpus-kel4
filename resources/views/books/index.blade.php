<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Sistem Perpustakaan</title>
</head>
<body>
    <h1>Daftar Koleksi Buku</h1>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books ?? [] as $index => $book)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $book->title ?? $book['title'] ?? '-' }}</td>
                    <td>{{ $book->author ?? $book['author'] ?? '-' }}</td>
                    <td>{{ $book->category->name ?? $book['category'] ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>