{{-- Navigasi utama admin untuk berpindah antar halaman pengelolaan. --}}
<nav class="menu">
    <a href="{{ route('admin.home') }}">List Aspirasi</a> |
    <a href="{{ route('admin.status') }}">Status Penyelesaian</a> |
    <a href="{{ route('admin.umpanbalik') }}">Umpan Balik Aspirasi</a> |
    <a href="{{ route('admin.histori') }}">Histori Aspirasi</a> |
    <a href="{{ route('admin.siswa') }}">Kelola Siswa</a>
</nav>
