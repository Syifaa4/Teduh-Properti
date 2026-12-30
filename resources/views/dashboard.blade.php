@extends('layout') @section('body')
@php $rp = fn($n) => 'Rp '.number_format($n, 0, ',', '.'); @endphp
<h1>Dashboard</h1><form><input type="month" name="month" value="{{ $month }}"> <button>Lihat</button></form>
<p class="c">Sewa diterima<br><b>{{ $rp($reports->sum('rent_collected')) }}</b></p>
<p class="c">Tunggakan<br><b>{{ $rp($reports->sum('rent_outstanding')) }}</b></p>
<p class="c">Tingkat hunian<br><b>{{ $occupancy }}</b></p>
<p class="c">Laporan draft<br><b>{{ $reports->where('status','draft')->count() }}</b></p>
<div class="x"><table><tr><th>Properti</th><th>Hunian</th><th>Diterima</th><th>Tunggakan</th><th>Status</th></tr>
@foreach($properties as $p) @php $x = $reports->get($p->id); @endphp
<tr><td>{{ $p->name }}</td>@if($x)<td>{{ $x->occupied_units }}/{{ $p->total_units }}</td><td>{{ $rp($x->rent_collected) }}</td><td @class(['e' => $x->rent_outstanding > 0])>{{ $rp($x->rent_outstanding) }}</td><td>{{ strtoupper($x->status) }}</td>@else<td colspan="4">Belum ada laporan</td>@endif</tr>
@endforeach</table></div>
@endsection
