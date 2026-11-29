<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Peminjaman Buku') }}
            </h2>
            <a href="{{ route('borrowings.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded">
                + Tambah Peminjaman
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                @if (session('success'))
                    <div class="mb-4 text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                <table class="w-full border-collapse border">
                    <thead>
                        <tr>
                            <th class="border p-2">Member</th>
                            <th class="border p-2">Buku</th>
                            <th class="border p-2">Tgl Pinjam</th>
                            <th class="border p-2">Jatuh Tempo</th>
                            <th class="border p-2">Tgl Kembali</th>
                            <th class="border p-2">Status</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($borrowings as $borrowing)
                            <tr>
                                <td class="border p-2">{{ $borrowing->member->name ?? $borrowing->member_id }}</td>
                                <td class="border p-2">{{ $borrowing->book->title ?? $borrowing->book_id }}</td>
                                <td class="border p-2">{{ $borrowing->borrow_date }}</td>
                                <td class="border p-2">{{ $borrowing->due_date }}</td>
                                <td class="border p-2">{{ $borrowing->return_date ?? '-' }}</td>
                                <td class="border p-2">{{ $borrowing->status }}</td>
                                <td class="border p-2">
                                    @if ($borrowing->status === 'borrowed')
                                        <form action="{{ route('borrowings.return', $borrowing->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @else
                                        <span>Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="border p-2 text-center">Belum ada data peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>