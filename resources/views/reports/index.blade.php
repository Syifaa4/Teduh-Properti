@extends('layout') @section('body')
<h1>Laporan sewa</h1><a href="{{ route('reports.create') }}">+ Tambah laporan</a>
<div class="x"><table><tr><th>Bulan</th><th>Properti</th><th>Status</th><th>Aksi</th></tr>
@forelse($reports as $x)<tr><td>{{ substr($x->period_month,0,7) }}</td><td>{{ $x->property->name }}</td><td>{{ strtoupper($x->status) }}</td>
<td><a href="{{ route('reports.show',$x) }}">Detail</a> <a href="{{ route('reports.edit',$x) }}">Ubah</a>
<form method="post" action="{{ route('reports.destroy',$x) }}" style="display:inline" onsubmit="return confirm('Hapus laporan ini?')">@csrf @method('DELETE')<button>Hapus</button></form></td></tr>
@empty<tr><td colspan="4">Belum ada laporan</td></tr>@endforelse</table></div>
@if($reports->previousPageUrl()) <a href="{{ $reports->previousPageUrl() }}">Sebelumnya</a> @endif
@if($reports->nextPageUrl()) <a href="{{ $reports->nextPageUrl() }}">Berikutnya</a> @endif
@endsection
