@extends('layouts.create')
@extends('layouts.sidebar')
@section('content')
<div class="main">

    <div class="header">
        <h1>Nhập Xe</h1>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('cars.store') }}">
            @csrf
            <div class="form-grid">

                <div class="form-group">
                    <label>Seri</label>
                    <input type="text" placeholder="Enter name">
                </div>

                <div class="form-group">
                    <label>Tên</label>
                    <input type="email" placeholder="Enter email">
                </div>

                <div class="form-group">
                    <label>Hãng</label>
                    <input type="text" placeholder="Enter phone">
                </div>

                <div class="form-group">
                    <label>Số Máy</label>
                    <input type="text" placeholder="Enter debt">
                </div>

                 <div class="form-group">
                    <label>Số Khung</label>
                    <input type="text" placeholder="Enter debt">
                </div>

                 <div class="form-group">
                    <label>Trọng Tải</label>
                    <input type="text" placeholder="Enter debt">
                </div>

                 <div class="form-group">
                    <label>Nhà Cung Cấp</label>
                    <input type="text" placeholder="Enter debt">
                </div>

                 <div class="form-group">
                    <label>Giá Nhập</label>
                    <input type="text" placeholder="Enter debt">
                </div>

                <div class="form-group">
                    <label>Ngày Nhập</label>
                    <input type="text" placeholder="Enter debt">
                </div>

                 <div class="form-group">
                    <label>Ngày Về Bãi</label>
                    <input type="text" placeholder="Enter debt">
                </div>

                 <div class="form-group">
                    <label>Bãi</label>
                    <input type="text" placeholder="Enter debt">
                </div>

                 <div class="form-group">
                    <label>Giấy Tờ Trong Kho</label>
                    <input type="text" placeholder="Enter debt">
                </div>

                 <div class="form-group">
                    <label>Trạng Thái</label>
                    <input type="text" placeholder="Enter debt">
                </div>

                <div class="form-group">
                    <label>Ngày Bán</label>
                    <input type="text" placeholder="Enter debt">
                </div>

                <div class="form-group">
                    <label>Giá Bán</label>
                    <input type="text" placeholder="Enter debt">
                </div>

                <div class="form-group">
                    <label>Giá Bán Hoá Đơn</label>
                    <input type="text" placeholder="Enter debt">
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-back">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Customer</button>
            </div>

        </form>
    </div>

</div>
@endsection
