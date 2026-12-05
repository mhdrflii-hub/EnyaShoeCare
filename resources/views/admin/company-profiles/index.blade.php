@extends('admin.layout')
@section('title', 'Profil Perusahaan')
@section('content')
    <div class="admin-page-heading"><div><h1>Profil perusahaan</h1><p>Kelola informasi publik. Hanya profil aktif yang digunakan di website.</p></div><a class="admin-button" href="{{ route('admin.company-profiles.create') }}">+ Tambah profil</a></div>
    <section class="admin-panel">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Perusahaan</th><th>Email</th><th>WhatsApp</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($profiles as $profile)
                        <tr>
                            <td><strong>{{ $profile->name }}</strong><br><span class="admin-help">{{ $profile->tagline }}</span></td><td>{{ $profile->email ?: '—' }}</td><td>{{ $profile->whatsapp ?: '—' }}</td>
                            <td><span class="admin-badge {{ $profile->is_active ? '' : 'muted' }}">{{ $profile->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td><div class="admin-actions">
                                <a class="admin-button warning" href="{{ route('admin.company-profiles.edit', $profile) }}">Edit</a>
                                <form action="{{ route('admin.company-profiles.destroy', $profile) }}" method="POST" onsubmit="return confirm('Hapus profil {{ $profile->name }}? Website akan memakai fallback aman jika tidak ada profil lain.')">@csrf @method('DELETE')<button class="admin-button danger" type="submit">Hapus</button></form>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td class="admin-empty" colspan="5">Profil perusahaan belum diatur. Website akan menampilkan informasi yang belum tersedia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-pagination">{{ $profiles->links() }}</div>
    </section>
@endsection
