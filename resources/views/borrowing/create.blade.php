<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Form Tambah Peminjaman Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if ($errors->any())
                        <div style="color: red; margin-bottom: 15px;">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('borrowings.store') }}" method="POST">
                        @csrf

                        <div style="margin-bottom: 15px;">
                            <label for="member_id">Pilih Anggota (Member):</label><br>
                            <select name="member_id" id="member_id" required style="padding: 6px; width: 300px; color: black;">
                                <option value="">-- Pilih Anggota --</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="margin-bottom: 15px;">
                            <label for="book_id">Pilih Buku (Stok Tersedia):</label><br>
                            <select name="book_id" id="book_id" required style="padding: 6px; width: 300px; color: black;">
                                <option value="">-- Pilih Buku --</option>
                                @foreach($books as $book)
                                    <option value="{{ $book->id }}">{{ $book->title ?? $book->judul }} (Stok: {{ $book->stock ?? $book->stok }})</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" style="padding: 8px 15px; background-color: #4F53EA; color: white; border: none; cursor: pointer; border-radius: 4px;">
                            Simpan Peminjaman
                        </button>
                        <a href="{{ route('borrowings.index') }}" style="margin-left: 10px; text-decoration: none; color: gray;">Batal</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>