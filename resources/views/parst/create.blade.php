@extends('layouts.create')
@extends('layouts.sidebar')

@section('content')
<div class="main">

    <div class="header">
        <h1>Nhập Hàng</h1>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('parsts.store') }}">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>ID</label>
                    <input type="text" name="code" placeholder="Enter ID">
                </div>

                <div class="form-group">
                    <label>Tên</label>
                    <input type="text" name="name" placeholder="Enter name">
                </div>

                <div class="form-group">
                    <label>Loại Hàng</label>
                    <input type="text" name="type" placeholder="Enter type">
                </div>

                <div class="form-group">
                    <label>Cũ / Mới</label>
                    <select name="condition">
                        <option value="new">Mới</option>
                        <option value="old">Cũ</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nhà Cung Cấp</label>
                    <input type="text" name="supplier" placeholder="Enter supplier">
                </div>

                <div class="form-group">
                    <label>Số Lượng</label>
                    <input type="number" name="quantity" placeholder="0">
                </div>

                <div class="form-group">
                    <label>Giá Nhập</label>
                    <input type="number" name="purchase_price" placeholder="0">
                </div>

                <div class="form-group">
                    <label>Ngày Nhập</label>
                    <input type="date" name="purchase_date">
                </div>

                <div class="form-group">
                    <label>Ngày Về Bãi</label>
                    <input type="date" name="arrival_date">
                </div>

                <div class="form-group">
                    <label>Trạng Thái</label>
                    <select name="status">
                        <option value="in_stock">Trong kho</option>
                        <option value="sold">Đã bán</option>
                        <option value="reserved">Đã đặt</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Ngày Bán</label>
                    <input type="date" name="sale_date">
                </div>

                <div class="form-group">
                    <label>Giá Bán Hoá Đơn</label>
                    <input type="text" name="invoice_price" placeholder="0">
                </div>

                <div class="form-group">
                    <label>Giá Đã Bán</label>
                    <input type="text" name="sale_price" placeholder="0">
                </div>

            </div>

            <div class="form-actions">
                <a href="" class="btn btn-back">Cancel</a>
                <button type="submit" class="btn btn-primary">Lưu</button>
            </div>

        </form>
    </div>

</div>
@endsection
