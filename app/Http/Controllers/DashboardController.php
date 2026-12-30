<?php
namespace App\Http\Controllers;
use App\Models\{Property,RentReport};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $r)
    {
        $r->validate(['month' => 'nullable|date_format:Y-m']);
        $month = $r->month ?: substr(RentReport::max('period_month') ?? now()->format('Y-m'), 0, 7);
        $reports = RentReport::whereDate('period_month', "$month-01")->get()->keyBy('property_id');
        $properties = Property::orderBy('id')->get();
        $units = $properties->whereIn('id', $reports->keys())->sum('total_units');
        $occupancy = $units ? number_format($reports->sum('occupied_units') / $units * 100, 1, ',', '.').'%' : '-';
        return view('dashboard', compact('month', 'reports', 'properties', 'occupancy'));
    }
}
