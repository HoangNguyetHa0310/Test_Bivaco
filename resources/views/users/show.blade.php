@extends('layout')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>{{ $user->name }} ({{ $user->npp_code }})</h1>
            <div>
                <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">Chỉnh Sửa</a>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Quay Lại</a>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0">Thông Tin Cá Nhân</h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Email:</strong> {{ $user->email }}</p>
                        <p><strong>Mã NPP:</strong> <span class="badge bg-info">{{ $user->npp_code }}</span></p>
                        <p><strong>Trạng Thái:</strong>
                            @if($user->status === 'active')
                                <span class="badge bg-success">Hoạt Động</span>
                            @else
                                <span class="badge bg-danger">Không Hoạt Động</span>
                            @endif
                        </p>
                        @if($user->parent)
                            <p><strong>Cấp Cao Hơn:</strong> {{ $user->parent->npp_code }} - {{ $user->parent->name }}</p>
                        @else
                            <p><strong>Cấp Cao Hơn:</strong> <span class="text-muted">Cấp Gốc (Người Sáng Lập)</span></p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0">Thông Tin Doanh Thu (Tháng Hiện Tại)</h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Doanh Thu Cá Nhân:</strong>
                            <span class="h5">{{ number_format($personalRevenue, 0, ',', '.') }} VĐ</span>
                            @if($personalRevenue >= 5000000)
                                <span class="badge bg-success ms-2">✓ Đủ Điều Kiện</span>
                            @else
                                <span class="badge bg-danger ms-2">✗ Chưa Đủ Điều Kiện</span>
                            @endif
                        </p>
                        <p><strong>Nhà Phân Phối Trực Tiếp:</strong> {{ $user->children->count() }}</p>
                        <p><strong>Chi Nhánh Đủ Điều Kiện:</strong>
                            <span class="h5">{{ $qualifiedBranches }}</span>
                            @if($qualifiedBranches >= 2)
                                <span class="badge bg-success ms-2">✓ Đủ Điều Kiện</span>
                            @else
                                <span class="badge bg-danger ms-2">✗ Chưa Đủ Điều Kiện</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">Nhà Phân Phối Trực Tiếp</h6>
                    </div>
                    <div class="card-body">
                        @if($user->children->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Mã</th>
                                            <th>Tên</th>
                                            <th>Trạng Thái</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($user->children as $child)
                                            <tr>
                                                <td>{{ $child->npp_code }}</td>
                                                <td>{{ $child->name }}</td>
                                                <td>
                                                    @if($child->status === 'active')
                                                        <span class="badge bg-success">Hoạt Động</span>
                                                    @else
                                                        <span class="badge bg-danger">Không Hoạt Động</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('users.show', $child) }}" class="btn btn-sm btn-info">Xem</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">Không có nhà phân phối trực tiếp</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0">Doanh Thu Chi Nhánh (Tháng Hiện Tại)</h6>
                    </div>
                    <div class="card-body">
                        @if($user->children->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Mã</th>
                                            <th>Doanh Thu</th>
                                            <th>Trạng Thái</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($user->children as $child)
                                            @php
                                                $branchRevenue = $child->orders()
                                                    ->whereMonth('created_at', now()->month)
                                                    ->whereYear('created_at', now()->year)
                                                    ->where('status', 'completed')
                                                    ->sum('total_amount');
                                            @endphp
                                            <tr>
                                                <td>{{ $child->npp_code }}</td>
                                                <td>{{ number_format($branchRevenue, 0, ',', '.') }} VĐ</td>
                                                <td>
                                                    @if($branchRevenue >= 250000000)
                                                        <span class="badge bg-success">✓ Đủ Điều Kiện</span>
                                                    @else
                                                        <span class="badge bg-warning">✗ Chưa Đủ Điều Kiện</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">Không có chi nhánh để hiển thị</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-dark text-white">
                <h6 class="mb-0">Đơn đặt hàng gần đây</h6>
            </div>
            <div class="card-body">
                @if($user->orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Mã Đơn Hàng</th>
                                    <th>Số Tiền</th>
                                    <th>Trạng Thái</th>
                                    <th>Ngày</th>
                                    <th>Các Hành Động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($user->orders->take(10) as $order)
                                    <tr>
                                        <td>{{ $order->order_code }}</td>
                                        <td>{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</td>
                                        <td>
                                            @if($order->status === 'completed')
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($order->status === 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @else
                                                <span class="badge bg-danger">Cancelled</span>
                                            @endif
                                        </td>
                                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">Xem</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Không tìm thấy đơn hàng nào</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
