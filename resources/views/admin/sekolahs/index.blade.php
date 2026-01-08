<x-app-layout>
    <h1 class="text-xl font-bold mb-4">Data Sekolah</h1>

    <a href="{{ route('admin.sekolahs.create') }}">Tambah Sekolah</a>

    <table>
        @foreach($sekolahs as $sekolah)
        <tr>
            <td>{{ $sekolah->nama }}</td>
            <td>{{ $sekolah->desa->desa }}</td>
            <td>
                <a href="{{ route('admin.sekolahs.edit', $sekolah) }}">Edit</a>
            </td>
        </tr>
        @endforeach
    </table>
</x-app-layout>
