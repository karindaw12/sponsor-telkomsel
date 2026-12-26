@extends('layouts.app')

@section('content')
<div class="main-content">
    <a href="{{ route('ajuan.create') }}" class="btn btn-custom" style="background-color:#2D60FF; margin-right:50px; display:flex; gap:20px;">+ Buat Ajuan</a>
    <div class="container-table" style="margin-top: 0;">
        <table class="table-custom" style="background-color: white;">
            <thead>
                <tr>
                <th>No.</th>
                    <th>ID</th>
                    <th>Nama Event</th>
                    <th>Jadwal Meeting</th>
                    <th>Hasil Meeting</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @php $number = 1; @endphp
                @foreach($ajuan as $pengajuan)
                <tr>
                <td>{{ $number++ }}</td>
                    <td>{{ $pengajuan->id }}</td>
                    <td>{{ $pengajuan->event_name }}</td>
                    <td>
                        @if($pengajuan->meeting_date && $pengajuan->meeting_time && $pengajuan->meeting_location)
                        <div>
                            <strong>{{ $pengajuan->pr->name }}</strong><br>
                            {{ \Carbon\Carbon::parse($pengajuan->meeting_date)->translatedFormat('d M Y') }}<br>
                            {{ \Carbon\Carbon::parse($pengajuan->meeting_time)->translatedFormat('H:i') }}<br>
                            {{ $pengajuan->meeting_location }}
                        </div>
                        @else
                        Tidak ada jadwal
                        @endif
                    </td>

                    <td>
                        @if(!empty($pengajuan->catatan_meeting))
                        <span style="color: green; font-weight: bold;">&#10004;</span> <!-- Checklist Hijau -->
                        @else
                        <span style="color: red;">&#10008;</span> <!-- Silang Merah -->
                        @endif
                    </td>

                    <td>
                        <a class="status {{ strtolower($pengajuan->status_class) }}">
                            {{ $pengajuan->status }}
                        </a>
                    </td>
                    <td>
                        <a href="{{ route('ajuan.show', $pengajuan->id) }}" class="btn-detail">Lihat Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection