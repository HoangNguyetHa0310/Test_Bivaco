@extends('layout')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Thêm Đơn Hàng Mới</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="user_id" class="form-label">Nhà Phân Phối (NPP) *</label>
                        <select class="form-select @error('user_id') is-invalid @enderror"
                                id="user_id" name="user_id" required>
                            <option value="">-- Chọn Nhà Phân Phối --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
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
                               id="order_code" name="order_code" value="{{ old('order_code') }}" required>
                        <small class="text-muted">Mã định danh duy nhất cho đơn hàng này</small>
                        @error('order_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="total_amount" class="form-label">Số Tiền Đơn Hàng (VĐ) *</label>
                        <input type="number" class="form-control @error('total_amount') is-invalid @enderror"
                               id="total_amount" name="total_amount" value="{{ old('total_amount') }}"
                               step="0.01" min="0" required>
                        @error('total_amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Trạng Thái *</label>
                        <select class="form-select @error('status') is-invalid @enderror"
                                id="status" name="status" required>
                            <option value="">-- Chọn Trạng Thái --</option>
                            <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Chờ Xử Lý</option>
                            <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Hoàn Thành</option>
                            <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>Bị Hủy</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Tạo Đơn Hàng</button>
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
