@extends('layout')

@section('content')
    <div class="row">
        <div class="col-md-10 offset-md-1">

            {{-- Tiêu đề trang và nút quay lại --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Chi tiết phân phối thưởng</h1>
                <a href="{{ route('bonuses.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>

            <div class="row mb-4">

                {{-- Thông tin Nhà Phân Phối --}}
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0">Thông tin Nhà Phân Phối</h6>
                        </div>
                        <div class="card-body">
                            <p><strong>Họ tên:</strong> {{ $bonus->user->name }}</p>
                            <p><strong>Mã NPP:</strong>
                                <span class="badge bg-secondary">{{ $bonus->user->npp_code }}</span>
                            </p>
                            <p><strong>Email:</strong> {{ $bonus->user->email }}</p>
                            <p>
                                <a href="{{ route('users.show', $bonus->user) }}"
                                   class="btn btn-sm btn-info">
                                    Xem hồ sơ đầy đủ
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Thông tin kỳ tính thưởng và trạng thái đạt điều kiện --}}
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">Kỳ tính thưởng & Trạng thái điều kiện</h6>
                        </div>
                        <div class="card-body">
                            <p><strong>Tháng/Năm:</strong> {{ $bonus->month }}/{{ $bonus->year }}</p>
                            <p><strong>Trạng thái đủ điều kiện:</strong>
                                @if($bonus->is_qualified)
                                    <span class="badge bg-success">✓ ĐỦ ĐIỀU KIỆN</span>
                                @else
                                    <span class="badge bg-danger">✗ KHÔNG ĐỦ ĐIỀU KIỆN</span>
                                @endif
                            </p>

                            {{-- Nếu không đủ điều kiện thì hiển thị lý do --}}
                            @if(!$bonus->is_qualified && $bonus->qualification_reason)
                                <p><strong>Lý do:</strong></p>
                                <p class="alert alert-warning">{{ $bonus->qualification_reason }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">

                {{-- Điều kiện doanh thu cá nhân --}}
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0">Điều kiện doanh thu cá nhân</h6>
                        </div>
                        <div class="card-body">
                            <p><strong>Yêu cầu:</strong> ≥ 5.000.000 VNĐ trong 3 tháng liên tiếp</p>
                            <p><strong>Doanh thu tháng hiện tại:</strong>
                                {{ number_format($bonus->personal_revenue, 0, ',', '.') }} VNĐ
                            </p>

                            {{-- Kiểm tra đạt điều kiện doanh thu --}}
                            @if($bonus->personal_revenue >= 5000000)
                                <p><span class="badge bg-success">✓ Đạt yêu cầu</span></p>
                            @else
                                <p>
                                    <span class="badge bg-danger">✗ Chưa đạt yêu cầu</span>
                                    <small class="text-muted d-block mt-2">
                                        Còn thiếu:
                                        {{ number_format(5000000 - $bonus->personal_revenue, 0, ',', '.') }} VNĐ
                                    </small>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Điều kiện cơ cấu nhánh --}}
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-warning text-dark">
                            <h6 class="mb-0">Điều kiện cơ cấu nhánh</h6>
                        </div>
                        <div class="card-body">
                            <p><strong>Yêu cầu:</strong> Ít nhất 2 nhánh ≥ 250.000.000 VNĐ trong 3 tháng liên tiếp</p>
                            <p><strong>Tổng số nhánh:</strong> {{ $bonus->branch_count }}</p>
                            <p><strong>Số nhánh đạt điều kiện:</strong> {{ $bonus->qualified_branches }}</p>

                            {{-- Kiểm tra số nhánh đủ điều kiện --}}
                            @if($bonus->qualified_branches >= 2)
                                <p><span class="badge bg-success">✓ Đạt yêu cầu</span></p>
                            @else
                                <p>
                                    <span class="badge bg-danger">✗ Chưa đạt yêu cầu</span>
                                    <small class="text-muted d-block mt-2">
                                        Còn thiếu: {{ 2 - $bonus->qualified_branches }} nhánh
                                    </small>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">

                {{-- Quỹ thưởng toàn hệ thống --}}
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-secondary text-white">
                            <h6 class="mb-0">Quỹ thưởng toàn hệ thống</h6>
                        </div>
                        <div class="card-body">
                            <p><strong>Tổng doanh thu hệ thống:</strong>
                                {{ number_format($bonus->total_system_revenue, 0, ',', '.') }} VNĐ
                            </p>
                            <p><strong>Quỹ thưởng (1%):</strong>
                                {{ number_format($bonus->bonus_fund, 0, ',', '.') }} VNĐ
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Số tiền thưởng nhận được --}}
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h6 class="mb-0">Tiền thưởng nhận được</h6>
                        </div>
                        <div class="card-body">
                            <p><strong>Số tiền thưởng:</strong></p>
                            <p class="h5">
                                {{ number_format($bonus->bonus_amount, 0, ',', '.') }} VNĐ
                            </p>

                            {{-- Nếu không đủ điều kiện thì không có thưởng --}}
                            @if($bonus->bonus_amount > 0)
                                <small class="text-muted">
                                    Phân bổ từ quỹ thưởng 1% toàn hệ thống
                                </small>
                            @else
                                <small class="text-muted">
                                    Không có thưởng (không đủ điều kiện)
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bảng tổng hợp tính toán --}}
            <div class="card">
                <div class="card-header text-white" style="background-color: #7f8c8d;">
                    <h6 class="mb-0">Tóm tắt tính toán</h6>
                </div>
                <div class="card-body">
                    <table class="table table-striped">

                        <tr>
                            <td><strong>Tổng doanh thu hệ thống (tháng):</strong></td>
                            <td class="text-end">
                                {{ number_format($bonus->total_system_revenue, 0, ',', '.') }} VNĐ
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Quỹ thưởng (1%):</strong></td>
                            <td class="text-end">
                                {{ number_format($bonus->bonus_fund, 0, ',', '.') }} VNĐ
                            </td>
                        </tr>

                        <tr style="border-top: 2px solid #ddd;">
                            <td><strong>Kiểm tra doanh thu cá nhân:</strong></td>
                            <td class="text-end">
                                @if($bonus->personal_revenue >= 5000000)
                                    <span class="badge bg-success">ĐẠT</span>
                                @else
                                    <span class="badge bg-danger">KHÔNG ĐẠT</span>
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Kiểm tra số nhánh:</strong></td>
                            <td class="text-end">
                                @if($bonus->qualified_branches >= 2)
                                    <span class="badge bg-success">ĐẠT</span>
                                @else
                                    <span class="badge bg-danger">KHÔNG ĐẠT</span>
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Kiểm tra lịch sử (3 tháng):</strong></td>
                            <td class="text-end">
                                @if($bonus->is_qualified && $bonus->personal_revenue >= 5000000 && $bonus->qualified_branches >= 2)
                                    <span class="badge bg-success">ĐẠT</span>
                                @else
                                    <span class="badge bg-danger">KHÔNG ĐẠT</span>
                                @endif
                            </td>
                        </tr>

                        <tr style="border-top: 2px solid #ddd; background-color: #f8f9fa;">
                            <td><strong>Kết quả cuối cùng:</strong></td>
                            <td class="text-end">
                                @if($bonus->is_qualified)
                                    <span class="badge bg-success"
                                          style="font-size: 14px; padding: 8px 12px;">
                                          ĐỦ ĐIỀU KIỆN
                                    </span>
                                @else
                                    <span class="badge bg-danger"
                                          style="font-size: 14px; padding: 8px 12px;">
                                          KHÔNG ĐỦ ĐIỀU KIỆN
                                    </span>
                                @endif
                            </td>
                        </tr>

                        <tr style="background-color: #f8f9fa;">
                            <td><strong>Số tiền thưởng được phân bổ:</strong></td>
                            <td class="text-end h5">
                                {{ number_format($bonus->bonus_amount, 0, ',', '.') }} VNĐ
                            </td>
                        </tr>

                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection
