@extends('layout')

@section('content')
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Tóm tắt phân phối tiền thưởng - {{ $month }}/{{ $year }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('bonuses.index') }}" class="btn btn-secondary">Quay lại danh sách</a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <h5>Tổng doanh thu hệ thống</h5>
                <div class="stat-value">{{ number_format($totalSystemRevenue, 0, ',', '.') }}</div>
                <small>VNĐ</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <h5>Quỹ thưởng (1%)</h5>
                <div class="stat-value">{{ number_format($totalBonusPool, 0, ',', '.') }}</div>
                <small>VNĐ</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <h5>NPP đủ điều kiện</h5>
                <div class="stat-value">{{ $qualifiedCount }}</div>
                <small>of {{ count($bonuses) }} total</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <h5>Tổng số phân phối</h5>
                <div class="stat-value">{{ number_format($totalBonusDistributed, 0, ',', '.') }}</div>
                <small>VNĐ</small>
            </div>
        </div>
    </div>

    <!-- Qualified NPPs Table -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h6 class="mb-0">✓ Nhà phân phối đủ điều kiện ({{ $bonuses->where('is_qualified', true)->count() }})</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                <tr>
                    <th>Mã NPP</th>
                    <th>Tên</th>
                    <th>Doanh thu cá nhân</th>
                    <th>Chi nhánh đủ điều kiện</th>
                    <th>Số tiền thưởng</th>
                </tr>
                </thead>
                <tbody>
                @forelse($bonuses->where('is_qualified', true) as $bonus)
                    <tr>
                        <td><span class="badge bg-success">{{ $bonus->user->npp_code }}</span></td>
                        <td>{{ $bonus->user->name }}</td>
                        <td>{{ number_format($bonus->personal_revenue, 0, ',', '.') }} VNĐ</td>
                        <td>
                            <span
                                class="badge bg-info">{{ $bonus->qualified_branches }}/{{ $bonus->branch_count }}</span>
                        </td>
                        <td>
                            <strong style="color: #27ae60;">{{ number_format($bonus->bonus_amount, 0, ',', '.') }}
                                VĐ</strong>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">Không có nhà phân phối đủ điều kiện trong tháng này
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Unqualified NPPs Table -->
    @if($bonuses->where('is_qualified', false)->count() > 0)
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h6 class="mb-0">✗ Nhà phân phối không đủ tiêu chuẩn
                    ({{ $bonuses->where('is_qualified', false)->count() }})</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Mã NPP</th>
                        <th>Tên</th>
                        <th>Doanh thu cá nhân</th>
                        <th>Chi nhánh đủ điều kiện</th>
                        <th>Lý do bị loại</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($bonuses->where('is_qualified', false) as $bonus)
                        <tr>
                            <td><span class="badge bg-danger">{{ $bonus->user->npp_code }}</span></td>
                            <td>{{ $bonus->user->name }}</td>
                            <td>{{ number_format($bonus->personal_revenue, 0, ',', '.') }} VĐ</td>
                            <td>
                                <span
                                    class="badge bg-secondary">{{ $bonus->qualified_branches }}/{{ $bonus->branch_count }}</span>
                            </td>
                            <td>
                                <small>{{ $bonus->qualification_reason ?? 'Unknown' }}</small>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

@endsection
