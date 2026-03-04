@extends('layout')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1>Người quản lý đơn hàngt</h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Add New Order</a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Mã đặt hàng</th>
                    <th>Nhà phân phối</th>
                    <th>Số tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <span class="badge bg-info">{{ $order->order_code }}</span>
                        </td>
                        <td>
                            <strong>{{ $order->user->npp_code }}</strong><br>
                            <small>{{ $order->user->name }}</small>
                        </td>
                        <td>{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</td>
                        <td>
                            @if($order->status === 'completed')
                                <span class="badge bg-success">Đã hoàn thành</span>
                            @elseif($order->status === 'pending')
                                <span class="badge bg-warning">Đang chờ xử lý</span>
                            @else
                                <span class="badge bg-danger">Đã hủy</span>
                            @endif
                        </td>
                        <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                        <td>
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">Xem</a>
                            <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-warning">Chỉnh sửa</a>
                            <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Xóa đơn hàng này?')">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">No orders found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-center">
                <div class="pagination-sm">
                    {{ $orders->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
