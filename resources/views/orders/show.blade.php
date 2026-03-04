@extends('layout')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Đetail  Đơn Hàng</h1>
            <div>
                <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning">Chỉnh Sửa</a>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">Quay Lại</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">Thông Tin Đơn Hàng</h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Mã Đơn Hàng:</strong> <span class="badge bg-info">{{ $order->order_code }}</span></p>
                        <p><strong>Số Tiền:</strong> <span class="h5">{{ number_format($order->total_amount, 0, ',', '.') }} VĐ</span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Trạng Thái:</strong>
                            @if($order->status === 'completed')
                                <span class="badge bg-success">Hoàn Thành</span>
                            @elseif($order->status === 'pending')
                                <span class="badge bg-warning">Chờ Xử Lý</span>
                            @else
                                <span class="badge bg-danger">Bị Hủy</span>
                            @endif
                        </p>
                        <p><strong>Ngày Tạo:</strong> {{ $order->created_at->format('M d, Y H:i:s') }}</p>
                    </div>
                </div>
                <hr>
                <h6>Thông Tin Nhà Phân Phối</h6>
                <p><strong>Mã NPP:</strong> <span class="badge bg-secondary">{{ $order->user->npp_code }}</span></p>
                <p><strong>Tên:</strong> {{ $order->user->name }}</p>
                <p><strong>Email:</strong> {{ $order->user->email }}</p>
                <p>
                    <a href="{{ route('users.show', $order->user) }}" class="btn btn-sm btn-info">Xem Hồ Sơ Nhà Phân Phối</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
