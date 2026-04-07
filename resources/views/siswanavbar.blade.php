{{-- Navigasi siswa untuk membuka fitur form, status, histori, dan feedback. --}}
<nav class="menu">
    <a href="{{ route('siswa.form') }}">Form Aspirasi</a> |
    <a href="{{ route('siswa.status') }}">Status Penyelesaian</a> |
    <a href="{{ route('siswa.histori') }}">Histori Aspirasi</a> |
    <a href="{{ route('siswa.umpanbalik') }}">Umpan Balik Aspirasi</a> |
    <a href="{{ route('siswa.progres') }}">Progres Perbaikan</a>
</nav>
