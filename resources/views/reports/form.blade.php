@extends('layout') @section('body')
<h1>{{ $report->exists ? 'Ubah' : 'Tambah' }} laporan</h1>
<form method="post" action="{{ $report->exists ? route('reports.update',$report) : route('reports.store') }}">@csrf @if($report->exists) @method('PUT') @endif
<label>Properti <select name="property_id" required>@foreach($properties as $p)<option value="{{ $p->id }}" @selected(old('property_id',$report->property_id)==$p->id)>{{ $p->name }} ({{ $p->total_units }} unit)</option>@endforeach</select></label>
<label>Bulan <input type="month" name="period_month" value="{{ old('period_month', substr($report->period_month ?? '',0,7)) }}" required></label>
@foreach(['occupied_units'=>'Unit terisi','rent_collected'=>'Sewa diterima (Rp)','rent_outstanding'=>'Tunggakan (Rp)'] as $f=>$l)
<label>{{ $l }} <input type="number" min="0" name="{{ $f }}" value="{{ old($f,$report->$f) }}" required></label>@endforeach
<label>Status <select name="status">@foreach(['draft','final'] as $s)<option @selected(old('status',$report->status)==$s)>{{ $s }}</option>@endforeach</select></label>
<label>Catatan <textarea name="notes">{{ old('notes',$report->notes) }}</textarea></label><button>Simpan</button></form>
@endsection
