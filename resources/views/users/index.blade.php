@extends('layout')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1>Quản Lý Nhà Phân Phối (NPP)</h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('users.create') }}" class="btn btn-primary">+ Thêm Nhà Phân Phối Mới</a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Mã NPP</th>
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Cấp Trên</th>
                    <th>Cấp Dưới</th>
                    <th>Trạng Thái</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <span class="badge bg-info">{{ $user->npp_code ?? 'N/A' }}</span>
                        </td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->parent)
                                <small>{{ $user->parent->npp_code }} - {{ $user->parent->name }}</small>
                            @else
                                <small class="text-muted">Admin</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $user->children->count() }}</span>
                        </td>
                        <td>
                            @if($user->status === 'active')
                                <span class="badge bg-success">Hoạt Động</span>
                            @else
                                <span class="badge bg-danger">Không Hoạt Động</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-info">Xem</a>
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning">Sửa</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">Không tìm thấy nhà phân phối</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
