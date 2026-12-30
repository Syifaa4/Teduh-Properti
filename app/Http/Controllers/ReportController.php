<?php
namespace App\Http\Controllers;
use App\Models\{Property,RentReport};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index() { return view('reports.index', ['reports' => RentReport::with('property')->orderByDesc('period_month')->orderBy('property_id')->paginate(10)]); }
    public function create() { return $this->form(new RentReport(['status' => 'draft'])); }
    public function edit(RentReport $report) { return $this->form($report); }
    public function show(RentReport $report) { return view('reports.show', compact('report')); }

    public function store(Request $r)
    {
        RentReport::create($this->data($r) + ['user_id' => $r->user()->id]);
        return redirect()->route('reports.index')->with('ok', 'Laporan disimpan.');
    }
    public function update(Request $r, RentReport $report)
    {
        $report->update($this->data($r, $report));
        return redirect()->route('reports.index')->with('ok', 'Laporan diubah.');
    }
    public function destroy(RentReport $report)
    {
        $report->delete();
        return redirect()->route('reports.index')->with('ok', 'Laporan dihapus.');
    }
    private function form(RentReport $report) { return view('reports.form', ['report' => $report, 'properties' => Property::all()]); }

    private function data(Request $r, ?RentReport $report = null): array
    {
        $base = $r->validate([
            'property_id' => 'required|exists:properties,id',
            'period_month' => 'required|date_format:Y-m|before_or_equal:'.now('Asia/Jakarta')->format('Y-m'),
        ]);
        $date = $base['period_month'].'-01';
        $r->merge(['period_date' => $date]);
        $data = $r->validate([
            'period_date' => [Rule::unique('rent_reports', 'period_month')->where('property_id', $base['property_id'])->ignore($report)],
            'occupied_units' => 'required|integer|min:0|max:'.Property::find($base['property_id'])->total_units,
            'rent_collected' => 'required|integer|min:0|max:100000000000',
            'rent_outstanding' => 'required|integer|min:0|max:100000000000',
            'status' => 'required|in:draft,final',
            'notes' => 'nullable|string|max:1000',
        ], ['period_date.unique' => 'Laporan properti ini untuk bulan tersebut sudah ada.']);
        unset($data['period_date']);
        return $data + ['property_id' => $base['property_id'], 'period_month' => $date];
    }
}
