<?php

namespace App\Services;

use App\Models\BonusDistribution;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BonusCalculationService
{
    // ==============================
    // CÁC HẰNG SỐ QUY ĐỊNH ĐIỀU KIỆN
    // ==============================

    const MIN_PERSONAL_REVENUE = 5000000;     // Doanh số cá nhân tối thiểu: 5 triệu VNĐ
    const MIN_BRANCH_REVENUE = 250000000;     // Doanh số tối thiểu của 1 nhánh: 250 triệu VNĐ
    const MIN_QUALIFIED_BRANCHES = 2;         // Số nhánh đạt chuẩn tối thiểu
    const BONUS_PERCENTAGE = 0.01;            // Tỷ lệ trích quỹ thưởng: 1%
    const RETENTION_MONTHS = 3;               // Số tháng liên tiếp phải duy trì điều kiện

    /**
     * Tính thưởng đồng chia cho toàn bộ hệ thống theo tháng/năm.
     *
     * Nếu không truyền vào tháng/năm → mặc định lấy tháng hiện tại.
     *
     * Quy trình:
     * 1. Tính tổng doanh số toàn hệ thống
     * 2. Tính quỹ thưởng (1%)
     * 3. Duyệt từng NPP để kiểm tra điều kiện
     * 4. Chia thưởng cho các NPP đủ điều kiện
     *
     * @param int|null $month
     * @param int|null $year
     * @return Collection Danh sách bản ghi thưởng đã tạo/cập nhật
     */
    public function calculateMonthlyBonus(?int $month = null, ?int $year = null): Collection
    {
        if (is_null($month)) {
            $month = now()->month;
        }

        if (is_null($year)) {
            $year = now()->year;
        }

        // Lấy tổng doanh số toàn hệ thống của tháng hiện tại
        $totalSystemRevenue = $this->getTotalSystemRevenue($month, $year);

        // Tính quỹ thưởng = 1% tổng doanh số
        $bonusFund = $totalSystemRevenue * self::BONUS_PERCENTAGE;

        // Lấy tất cả NPP đang hoạt động
        $users = User::where('status', 'active')->get();

        $bonusRecords = new Collection();

        // Duyệt từng NPP để tính điều kiện thưởng
        foreach ($users as $user) {
            $bonusRecord = $this->calculateUserBonus(
                $user,
                $month,
                $year,
                $totalSystemRevenue,
                $bonusFund
            );

            $bonusRecords->push($bonusRecord);
        }

        // Chia quỹ thưởng cho các NPP đủ điều kiện
        $this->distributeBonus($bonusRecords, $bonusFund);

        return $bonusRecords;
    }

    /**
     * Tính điều kiện và tạo bản ghi thưởng cho 1 NPP cụ thể.
     *
     * Các bước:
     * - Tính doanh số cá nhân
     * - Tính số nhánh đạt chuẩn
     * - Kiểm tra điều kiện 3 tháng liên tiếp
     * - Lưu kết quả vào bảng bonus_distributions
     */
    private function calculateUserBonus(
        User $user,
        int $month,
        int $year,
        float $totalSystemRevenue,
        float $bonusFund
    ): BonusDistribution {

        // Doanh số cá nhân tháng hiện tại
        $personalRevenue = $this->getPersonalRevenue($user, $month, $year);

        // Lấy danh sách nhánh đạt chuẩn
        $qualifiedBranches = $this->getQualifiedBranches($user, $month, $year);
        $qualifiedCount = count($qualifiedBranches);

        $isQualified = true;
        $qualificationReason = '';

        // Kiểm tra điều kiện doanh số cá nhân tối thiểu
        if ($personalRevenue < self::MIN_PERSONAL_REVENUE) {
            $isQualified = false;
            $qualificationReason =
                "Doanh số cá nhân ($personalRevenue VNĐ) nhỏ hơn mức tối thiểu (" .
                self::MIN_PERSONAL_REVENUE . " VNĐ)";
        }

        // Kiểm tra điều kiện duy trì 3 tháng liên tiếp (doanh số cá nhân)
        if ($isQualified && !$this->meetsHistoryCondition($user, $month, $year, 'personal')) {
            $isQualified = false;
            $qualificationReason =
                "Không duy trì đủ doanh số cá nhân trong 3 tháng liên tiếp";
        }

        // Kiểm tra số nhánh đạt chuẩn tối thiểu
        if ($isQualified && $qualifiedCount < self::MIN_QUALIFIED_BRANCHES) {
            $isQualified = false;
            $qualificationReason =
                "Chỉ có $qualifiedCount nhánh đạt chuẩn, yêu cầu tối thiểu " .
                self::MIN_QUALIFIED_BRANCHES;
        }

        // Kiểm tra điều kiện duy trì nhánh 3 tháng liên tiếp
        if ($isQualified && !$this->meetsHistoryCondition($user, $month, $year, 'branches')) {
            $isQualified = false;
            $qualificationReason =
                "Không duy trì đủ số nhánh đạt chuẩn trong 3 tháng liên tiếp";
        }

        // Tạo mới hoặc cập nhật bản ghi thưởng
        $record = BonusDistribution::updateOrCreate(
            ['user_id' => $user->id, 'month' => $month, 'year' => $year],
            [
                'total_system_revenue' => $totalSystemRevenue,
                'bonus_fund' => $bonusFund,
                'personal_revenue' => $personalRevenue,
                'branch_count' => count($user->children),
                'qualified_branches' => $qualifiedCount,
                'is_qualified' => $isQualified,
                'qualification_reason' => $qualificationReason,
            ]
        );

        return $record;
    }

    /**
     * Kiểm tra điều kiện duy trì trong 3 tháng liên tiếp.
     *
     * $type:
     * - personal  → kiểm tra doanh số cá nhân
     * - branches  → kiểm tra số nhánh đạt chuẩn
     */
    private function meetsHistoryCondition(
        User $user,
        int $currentMonth,
        int $currentYear,
        string $type = 'personal'
    ): bool {

        $dates = [];

        // Lấy 3 tháng gần nhất (bao gồm tháng hiện tại)
        for ($i = 0; $i < self::RETENTION_MONTHS; $i++) {
            $date = Carbon::createFromDate($currentYear, $currentMonth, 1)
                ->subMonths($i);

            $dates[] = [
                'month' => $date->month,
                'year'  => $date->year
            ];
        }

        // Kiểm tra từng tháng
        foreach ($dates as $date) {

            if ($type === 'personal') {
                $revenue = $this->getPersonalRevenue(
                    $user,
                    $date['month'],
                    $date['year']
                );

                if ($revenue < self::MIN_PERSONAL_REVENUE) {
                    return false;
                }

            } elseif ($type === 'branches') {

                $qualifiedCount = count(
                    $this->getQualifiedBranches(
                        $user,
                        $date['month'],
                        $date['year']
                    )
                );

                if ($qualifiedCount < self::MIN_QUALIFIED_BRANCHES) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Lấy tổng doanh số cá nhân của 1 NPP trong 1 tháng.
     */
    private function getPersonalRevenue(User $user, int $month, int $year): float
    {
        return Order::where('user_id', $user->id)
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->where('status', 'completed')
            ->sum('total_amount');
    }

    /**
     * Lấy danh sách các nhánh đạt điều kiện doanh số tối thiểu.
     */
    private function getQualifiedBranches(User $user, int $month, int $year): Collection
    {
        $qualifiedBranches = new Collection();

        foreach ($user->children as $child) {

            $branchRevenue = Order::where('user_id', $child->id)
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', $year)
                ->where('status', 'completed')
                ->sum('total_amount');

            if ($branchRevenue >= self::MIN_BRANCH_REVENUE) {
                $qualifiedBranches->push($child);
            }
        }

        return $qualifiedBranches;
    }

    /**
     * Lấy tổng doanh số toàn hệ thống trong 1 tháng.
     */
    private function getTotalSystemRevenue(int $month, int $year): float
    {
        return Order::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->where('status', 'completed')
            ->sum('total_amount');
    }

    /**
     * Chia quỹ thưởng cho các NPP đủ điều kiện.
     *
     * - Lọc các NPP có is_qualified = true
     * - Chia đều quỹ thưởng
     * - Cập nhật bonus_amount
     */
    private function distributeBonus(Collection $bonusRecords, float $bonusFund): void
    {
        $qualifiedUsers = $bonusRecords->where('is_qualified', true);

        if ($qualifiedUsers->isEmpty()) {
            return;
        }

        $bonusPerUser = $bonusFund / $qualifiedUsers->count();
        $bonusPerUser = round($bonusPerUser, 2);
        foreach ($qualifiedUsers as $record) {
            $record->update([
                'bonus_amount' => $bonusPerUser
            ]);
        }
    }
}
