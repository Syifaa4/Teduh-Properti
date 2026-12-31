@extends('layout') @section('body')
@php
$rp = fn($n) => 'Rp '.number_format($n, 0, ',', '.');
$in = $reports->sum('rent_collected'); $out = $reports->sum('rent_outstanding');
$pct = ($in + $out) ? round($in / ($in + $out) * 100, 1) : 0;
$max = max(1, $reports->max('rent_collected'), $reports->max('rent_outstanding'));
@endphp
<div class="hero" style="min-height:260px;color:#fff;background:linear-gradient(90deg,#1e1b4bd9 25%,transparent 65%),url(/images/banner.jpg) right center/cover"><div><h1>Halo, {{ auth()->user()->name }} 👋</h1><p>Ringkasan sewa semua properti.</p>
<form><input type="month" name="month" value="{{ $month }}"> <button>Lihat</button> <a class="btn" href="{{ route('reports.create') }}">+ Tambah laporan</a></form></div>
</div>
<div class="grid">
<div class="card dark"><small>Sewa diterima</small><strong>{{ $rp($in) }}</strong></div>
<div class="card"><small>Tunggakan</small><strong class="e">{{ $rp($out) }}</strong></div>
<div class="card"><small>Tingkat hunian</small><strong>{{ $occupancy }}</strong></div>
<div class="card"><small>Laporan draft</small><strong>{{ $reports->where('status','draft')->count() }}</strong></div></div>
<div class="two"><div class="card"><b>Diterima vs Tunggakan</b>
@foreach($properties as $p) @php $x = $reports->get($p->id); @endphp
<p><small>{{ $p->name }}</small></p>
<div class="bar"><i style="width:{{ ($x?->rent_collected ?? 0) / $max * 100 }}%"></i></div>
<div class="bar r"><i style="width:{{ ($x?->rent_outstanding ?? 0) / $max * 100 }}%"></i></div>
@endforeach<small>Ungu: diterima · Merah: tunggakan</small></div>
<div class="card"><b>Rasio penagihan</b><div class="donut" style="background:conic-gradient(#4f46e5 {{ $pct }}%,#fb7185 0)"><span>{{ $reports->count() ? number_format($pct,1,',','.').'%' : '-' }}</span></div><small>Persentase tagihan yang sudah diterima</small></div></div>
<div class="x"><table><tr><th>Properti</th><th>Hunian</th><th>Diterima</th><th>Tunggakan</th><th>Status</th></tr>
@foreach($properties as $p) @php $x = $reports->get($p->id); @endphp
<tr><td><b>{{ $p->name }}</b><br><small>{{ $p->city }}</small></td>
@if($x)<td>{{ $x->occupied_units }}/{{ $p->total_units }}<div class="bar"><i style="width:{{ $x->occupied_units / max(1,$p->total_units) * 100 }}%"></i></div></td><td>{{ $rp($x->rent_collected) }}</td><td @class(['e' => $x->rent_outstanding > 0])>{{ $rp($x->rent_outstanding) }}</td><td><span @class(['tag', 'draft' => $x->status === 'draft'])>{{ strtoupper($x->status) }}</span></td>
@else<td colspan="4">Belum ada laporan</td>@endif</tr>
@endforeach</table></div>
@endsection
