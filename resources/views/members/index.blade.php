<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Member') }}
            </h2>
            @if (\Illuminate\Support\Facades\Route::has('members.create'))
                <a href="{{ route('members.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded">
                    + Tambah Member
                </a>
            @endif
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
                            <th class="border p-2 text-left">ID</th>
                            <th class="border p-2 text-left">Nama</th>
                            <th class="border p-2 text-left">Email</th>
                            <th class="border p-2 text-left">Kontak</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($members as $member)
                            <tr>
                                <td class="border p-2">{{ $member->id }}</td>
                                <td class="border p-2">{{ $member->name ?? $member->nama ?? '-' }}</td>
                                <td class="border p-2">{{ $member->email ?? '-' }}</td>
                                <td class="border p-2">{{ $member->phone ?? $member->no_hp ?? $member->telepon ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="border p-2 text-center">Belum ada data member.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>