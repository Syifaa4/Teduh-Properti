@extends('layout') @section('body')
<h1>{{ $report->property->name }} ({{ substr($report->period_month,0,7) }})</h1>
<p>Unit terisi: {{ $report->occupied_units }}/{{ $report->property->total_units }}</p>
<p>Sewa diterima: Rp {{ number_format($report->rent_collected,0,',','.') }}</p>
<p>Tunggakan: Rp {{ number_format($report->rent_outstanding,0,',','.') }}</p>
<p>Status: {{ strtoupper($report->status) }}</p><p>Catatan: {{ $report->notes ?: '-' }}</p>
<p>Dicatat oleh {{ $report->user->name }}, diubah {{ $report->updated_at->timezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB</p>
<a href="{{ route('reports.edit',$report) }}">Ubah</a>
@endsection
