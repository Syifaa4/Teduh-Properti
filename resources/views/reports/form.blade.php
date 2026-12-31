@extends('layout') @section('body')
<style>
.f{display:grid;grid-template-columns:minmax(0,2fr) minmax(0,1fr);gap:20px;align-items:start}.fields{display:grid;grid-template-columns:1fr 1fr;gap:0 18px}
.fields label input,.fields label select,.fields label textarea{max-width:none}.full{grid-column:1/-1}
.act{display:flex;justify-content:flex-end;gap:10px;border-top:1px solid var(--l);padding-top:16px}.ghost{border:1px solid var(--l);border-radius:12px;padding:10px 18px;text-decoration:none}
.info{padding:0;overflow:hidden}.info img{width:100%;height:160px;object-fit:cover;object-position:80% center}.info div.b{padding:20px}.info p{display:flex;justify-content:space-between;gap:10px}
@media(max-width:900px){.f,.fields{grid-template-columns:1fr}}
</style>
<p><a href="{{ route('reports.index') }}">Laporan Sewa</a> / {{ $report->exists ? 'Ubah' : 'Tambah' }} laporan</p>
<h1>{{ $report->exists ? 'Ubah' : 'Tambah' }} Laporan</h1>
<div class="f"><form class="card" method="post" action="{{ $report->exists ? route('reports.update',$report) : route('reports.store') }}">@csrf @if($report->exists) @method('PUT') @endif
<b>Formulir Laporan Sewa</b><div class="fields">
<label>Properti <select id="prop" name="property_id" required>@foreach($properties as $p)<option value="{{ $p->id }}" data-name="{{ $p->name }}" data-city="{{ $p->city }}" data-units="{{ $p->total_units }}" @selected(old('property_id',$report->property_id)==$p->id)>{{ $p->name }} ({{ $p->total_units }} unit)</option>@endforeach</select></label>
<label>Bulan <input type="month" name="period_month" value="{{ old('period_month', substr($report->period_month ?? '',0,7)) }}" required></label>
@foreach(['occupied_units'=>'Unit terisi','rent_collected'=>'Sewa diterima (Rp)','rent_outstanding'=>'Tunggakan (Rp)'] as $f=>$l)
<label>{{ $l }} <input id="{{ $f }}" type="number" min="0" name="{{ $f }}" value="{{ old($f,$report->$f) }}" required></label>@endforeach
<label>Status <select name="status">@foreach(['draft','final'] as $s)<option value="{{ $s }}" @selected(old('status',$report->status)==$s)>{{ ucfirst($s) }}</option>@endforeach</select></label>
<label class="full">Catatan <textarea name="notes" rows="3" placeholder="Keterangan tambahan...">{{ old('notes',$report->notes) }}</textarea></label></div>
<div class="act"><a class="ghost" href="{{ route('reports.index') }}">Batal</a><button>Simpan Laporan</button></div></form>
<div class="card info"><img src="/images/banner.jpg" alt="Ilustrasi properti"><div class="b"><b id="iName"></b>
<p><span>Total unit</span><b id="iUnits"></b></p><p><span>Lokasi</span><b id="iCity"></b></p><p><span>Keterisian</span><b id="iPct"></b></p><div class="bar"><i id="iBar"></i></div>
<p><small>Pastikan unit terisi, sewa diterima, dan tunggakan sudah dicek sebelum status dibuat Final.</small></p></div></div></div>
<script>
const prop=document.getElementById('prop'),occ=document.getElementById('occupied_units');
function sync(){const d=prop.selectedOptions[0].dataset,p=Math.min(100,(occ.value||0)/d.units*100);
iName.textContent='Informasi '+d.name;iUnits.textContent=d.units+' unit';iCity.textContent=d.city;
iPct.textContent=p.toFixed(1).replace('.',',')+'%';iBar.style.width=p+'%';occ.max=d.units}
prop.addEventListener('change',sync);occ.addEventListener('input',sync);sync();
</script>
@endsection
