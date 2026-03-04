@extends('layout')

@section('content')
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">Tính tiền thưởng hàng tháng</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('bonuses.calculate') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <p class="text-muted">
                                <strong>Lưu Ý:</strong> Điều này sẽ tính toán phân phối tiền thưởng cho tất cả các nhà
                                phân phối đủ điều kiện
                                dựa trên các tiêu chí sau:
                            </p>
                            <ul class="text-muted small">
                                <li>Doanh thu cá nhân >= 5.000.000 VNĐ</li>
                                <li>Ít nhất 2 chi nhánh đủ điều kiện (mỗi >= 250.000.000 VNĐ)</li>
                                <li>Cả hai điều kiện phải được duy trì trong 3 tháng liên tục (T, T-1, T-2)</li>
                            </ul>
                        </div>

                        <div class="mb-3">
                            <label for="month" class="form-label">Tháng *</label>
                            <select class="form-select @error('month') is-invalid @enderror"
                                    id="month" name="month" required>
                                <option value="">-- Chọn Tháng --</option>
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ old('month', now()->month) == $m ? 'selected' : '' }}>
                                        {{ now()->createFromFormat('m', sprintf('%02d', $m))->format('F (m)') }}
                                    </option>
                                @endfor
                            </select>
                            @error('month')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="year" class="form-label">Năm *</label>
                            <input type="number" class="form-control @error('year') is-invalid @enderror"
                                   id="year" name="year" value="{{ old('year', now()->year) }}"
                                   min="2000" max="2099" required>
                            @error('year')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-success btn-lg">
                                Thống kê
                            </button>
                        </div>

                        <div class="text-center">
                            <a href="{{ route('bonuses.index') }}" class="btn btn-secondary">Quay lại</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
