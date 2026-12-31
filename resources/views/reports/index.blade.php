@extends('layout') @section('body')
<style>
.head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}.head h1{margin:0;font-size:32px}
.wrap{overflow-x:auto}.list{min-width:780px;border-collapse:separate;border-spacing:0 10px}.list td,.list th{border:0;padding:14px}
.list td{background:#fff}.list td:first-child{border-radius:16px 0 0 16px}.list td:last-child{border-radius:0 16px 16px 0;white-space:nowrap}
.act{border:1px solid var(--l);border-radius:10px;padding:6px 11px;text-decoration:none;font-size:13px}.list td button{font-size:13px}
.pages{display:flex;justify-content:center;gap:8px}.pages a{padding:8px 14px;border-radius:99px;text-decoration:none}.pages a.on{background:var(--p);color:#fff}
</style>
<div class="head"><h1>Laporan Sewa</h1><a class="btn" style="color:#fff" href="{{ route('reports.create') }}">+ Tambah laporan</a></div>
<div class="wrap"><table class="list"><tr><th>#</th><th>Bulan</th><th>Properti</th><th>Hunian</th><th>Tunggakan</th><th>Status</th><th>Aksi</th></tr>
@forelse($reports as $x)<tr>
<td><b>{{ $reports->firstItem() + $loop->index }}</b></td>
<td>{{ substr($x->period_month,0,7) }}</td>
<td><b>{{ $x->property->name }}</b></td>
<td>{{ $x->occupied_units }}/{{ $x->property->total_units }}</td>
<td>Rp {{ number_format($x->rent_outstanding,0,',','.') }}</td>
<td><span @class(['tag', 'draft' => $x->status === 'draft'])>{{ strtoupper($x->status) }}</span></td>
<td><a class="act" href="{{ route('reports.show',$x) }}">Detail</a><a class="act" href="{{ route('reports.edit',$x) }}">Ubah</a>
<form method="post" action="{{ route('reports.destroy',$x) }}" style="display:inline" onsubmit="return confirm('Hapus laporan ini?')">@csrf @method('DELETE')<button>Hapus</button></form></td></tr>
@empty<tr><td colspan="7">Belum ada laporan</td></tr>@endforelse</table></div>
@if($reports->lastPage() > 1)<nav class="pages">@for($i = 1; $i <= $reports->lastPage(); $i++)<a href="{{ $reports->url($i) }}" @class(['on' => $i === $reports->currentPage()])>{{ $i }}</a>@endfor</nav>@endif
@endsection
