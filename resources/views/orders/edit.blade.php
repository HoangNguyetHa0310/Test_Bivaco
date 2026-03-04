@extends('layout')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Chỉnh Sửa Đơn Hàng: {{ $order->order_code }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('orders.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="user_id" class="form-label">Nhà Phân Phối (NPP) *</label>
                        <select class="form-select @error('user_id') is-invalid @enderror"
                                id="user_id" name="user_id" required>
                            <option value="">-- Chọn Nhà Phân Phối --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $order->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->npp_code }} - {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="order_code" class="form-label">Mã Đơn Hàng *</label>
                        <input type="text" class="form-control @error('order_code') is-invalid @enderror"
                               id="order_code" name="order_code" value="{{ old('order_code', $order->order_code) }}" required>
                        @error('order_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="total_amount" class="form-label">Số Tiền Đơn Hàng (VĐ) *</label>
                        <input type="number" class="form-control @error('total_amount') is-invalid @enderror"
                               id="total_amount" name="total_amount" value="{{ old('total_amount', $order->total_amount) }}"
                               step="0.01" min="0" required>
                        @error('total_amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Trạng Thái *</label>
                        <select class="form-select @error('status') is-invalid @enderror"
                                id="status" name="status" required>
                            <option value="pending" {{ old('status', $order->status) === 'pending' ? 'selected' : '' }}>Chờ Xử Lý</option>
                            <option value="completed" {{ old('status', $order->status) === 'completed' ? 'selected' : '' }}>Hoàn Thành</option>
                            <option value="cancelled" {{ old('status', $order->status) === 'cancelled' ? 'selected' : '' }}>Bị Hủy</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">Cập Nhật Đơn Hàng</button>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
