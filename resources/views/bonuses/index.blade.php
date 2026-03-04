@extends('layout')

@section('content')
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Bonus Distribution History</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('bonuses.calculate-form') }}" class="btn btn-success">Thống kê tiền thưởng</a>
            <a href="{{ route('bonuses.summary') }}" class="btn btn-info">Xem báo cáo</a>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('bonuses.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="month" class="form-label">Tháng</label>
                    <select class="form-select" name="month" id="month">
                        <option value="">-- Tất Cả Các Tháng --</option>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ now()->createFromFormat('m', sprintf('%02d', $m))->format('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="year" class="form-label">Năm</label>
                    <input type="number" class="form-control" name="year" id="year" value="{{ request('year') }}">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Trạng Thái</label>
                    <select class="form-select" name="status" id="status">
                        <option value="">-- Tất Cả Các Trạng Thái --</option>
                        <option value="qualified" {{ request('status') === 'qualified' ? 'selected' : '' }}>Đủ Điều Kiện
                        </option>
                        <option value="unqualified" {{ request('status') === 'unqualified' ? 'selected' : '' }}>
                            Không Đủ Điều Kiện
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">Lọc</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                <tr>
                    <th>Nhà phân phối</th>
                    <th>Thời gian</th>
                    <th>Doanh thu cá nhân</th>
                    <th>Chi nhánh đủ điều kiện</th>
                    <th>Trạng thái</th>
                    <th>Số tiền thưởng</th>
                    <th>Hành động</th>
                </tr>
                </thead>
                <tbody>
                @forelse($bonuses as $bonus)
                    <tr>
                        <td>
                            <strong>{{ $bonus->user->npp_code }}</strong><br>
                            <small>{{ $bonus->user->name }}</small>
                        </td>
                        <td>
                            {{ $bonus->month }}/{{ $bonus->year }}
                        </td>
                        <td>
                            {{ number_format($bonus->personal_revenue, 0, ',', '.') }} VĐ
                        </td>
                        <td>
                            {{ $bonus->qualified_branches }} / {{ $bonus->branch_count }}
                        </td>
                        <td>
                            @if($bonus->is_qualified)
                                <span class="badge bg-success">✓ Đủ Điều Kiện</span>
                            @else
                                <span class="badge bg-danger">✗ Không Đủ Điều Kiện</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ number_format($bonus->bonus_amount, 0, ',', '.') }} VĐ</strong>
                        </td>
                        <td>
                            <a href="{{ route('bonuses.show', $bonus) }}" class="btn btn-sm btn-info">Xem</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">Không tìm thấy phân phối tiền thưởng</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($bonuses->hasPages())
            <div class="card-footer">
                <div class="d-flex justify-content-center">
                    <div class="pagination-sm">
                        {{ $bonuses->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
