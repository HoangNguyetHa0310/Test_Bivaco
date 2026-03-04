<?php

namespace App\Http\Controllers;

use App\Models\BonusDistribution;
use App\Services\BonusCalculationService;
use Illuminate\Http\Request;

class BonusController extends Controller
{
    protected BonusCalculationService $bonusService;

    public function __construct(BonusCalculationService $bonusService)
    {
        $this->bonusService = $bonusService;
    }

    /**
     * Display all bonus distributions
     */
    public function index(Request $request)
    {
        $query = BonusDistribution::with('user');

        // Filter by month and year if provided
        if ($request->has('month') && $request->month) {
            $query->where('month', $request->month);
        }
        if ($request->has('year') && $request->year) {
            $query->where('year', $request->year);
        }

        // Filter by qualification status
        if ($request->has('status') && $request->status) {
            $query->where('is_qualified', $request->status === 'qualified');
        }

        $bonuses = $query->latest('year', 'month')->paginate(15);

        return view('bonuses.index', compact('bonuses'));
    }

    /**
     * Show bonus details
     */
    public function show(BonusDistribution $bonus)
    {
        $bonus->load('user');
        return view('bonuses.show', compact('bonus'));
    }

    /**
     * Trigger monthly bonus calculation
     */
    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2000',
        ]);

        try {
            $this->bonusService->calculateMonthlyBonus($validated['month'], $validated['year']);

            return redirect()->route('bonuses.index')
                ->with('success', "Tính thưởng thành công cho tháng {$validated['month']}/{$validated['year']}!");
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi tính thưởng: ' . $e->getMessage());
        }
    }

    /**
     * Show month and year selection form
     */
    public function calculateForm()
    {
        return view('bonuses.calculate');
    }

    /**
     * Get summary statistics
     */
    public function summary(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;

        $bonuses = BonusDistribution::where('month', $month)
            ->where('year', $year)
            ->with('user')
            ->get();

        $totalSystemRevenue = $bonuses->first()?->total_system_revenue ?? 0;
        $totalBonusPool = $bonuses->first()?->bonus_fund ?? 0;
        $qualifiedCount = $bonuses->where('is_qualified', true)->count();
        $totalBonusDistributed = $bonuses->where('is_qualified', true)->sum('bonus_amount');

        return view('bonuses.summary', compact(
            'bonuses',
            'month',
            'year',
            'totalSystemRevenue',
            'totalBonusPool',
            'qualifiedCount',
            'totalBonusDistributed'
        ));
    }
}
