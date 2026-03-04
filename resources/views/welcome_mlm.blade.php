@extends('layout')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="jumbotron bg-light p-5 rounded-lg m-0">
            <h1 class="display-4">🏆 MLM Bonus Distribution System</h1>
            <p class="lead">Hệ thống quản lý tính thưởng dông chia 1% cho mạng lưới phân phối</p>
            <hr class="my-4">
            <p>Quản lý cấu trúc phân phối, theo dõi doanh số, và tự động tính toán thưởng dông chia dựa trên tiêu chí cụ thể.</p>
        </div>

        <div class="row mt-5">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">📊 Nhà phân phối</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Quản lý các nhà phân phối (NPP), cấu trúc mạng lưới và thông tin chi tiết của từng đối tác.</p>
                        <a href="{{ route('users.index') }}" class="btn btn-primary">Xem Danh Sách</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">📦 Đơn đặt hàng</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Quản lý đơn hàng, theo dõi doanh số của từng NPP hàng tháng.</p>
                        <a href="{{ route('orders.index') }}" class="btn btn-success">Xem Danh Sách</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">💰 Tiền thưởng</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Tính toán và quản lý thưởng dông chia dựa trên tiêu chí đủ điều kiện.</p>
                        <a href="{{ route('bonuses.index') }}" class="btn btn-warning">Xem Danh Sách</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">📋 Tiêu Chí Đủ Điều Kiện Thưởng Dông Chia</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>1. Doanh Số Cá Nhân</h6>
                                <ul>
                                    <li><strong>Yêu cầu:</strong> Doanh số cá nhân >= 5,000,000 VNĐ/tháng</li>
                                    <li><strong>Tính chất:</strong> Phải đạt trong 3 tháng liên tiếp (T, T-1, T-2)</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>2. Cấu Trúc Nhánh</h6>
                                <ul>
                                    <li><strong>Yêu cầu:</strong> Tối thiểu 2 nhánh, mỗi nhánh >= 250,000,000 VNĐ/tháng</li>
                                    <li><strong>Tính chất:</strong> Phải đạt trong 3 tháng liên tiếp (T, T-1, T-2)</li>
                                </ul>
                            </div>
                        </div>
                        <hr>
                        <h6>3. Tính Thưởng</h6>
                        <ul>
                            <li><strong>Quỹ Thưởng:</strong> 1% tổng doanh số toàn hệ thống trong tháng</li>
                            <li><strong>Chia Đều:</strong> Quỹ thưởng chia đều cho số lượng NPP đủ điều kiện</li>
                            <li><strong>Công Thức:</strong> Thưởng/NPP = (Tổng Doanh Số × 1%) / Số NPP Đủ Điều Kiện</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
