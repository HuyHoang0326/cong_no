@extends('layouts.create')
@extends('layouts.sidebar')

@section('content')
<div class="main">

    <div class="header">
        <h1>Thêm Khách Hàng</h1>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('customers.store') }}">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>ID</label>
                    <input type="text" name="customer_code" placeholder="Enter ID">
                </div>

                <div class="form-group">
                    <label>Tên</label>
                    <input type="text" name="name" placeholder="Enter name">
                </div>

                <div class="form-group">
                    <label>Số Điện Thoại</label>
                    <input type="text" name="phone" placeholder="Enter phone">
                </div>

                <div class="form-group">
                    <label>Địa Chỉ</label>
                    <input type="text" name="address" placeholder="Enter address">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Enter email">
                </div>

                <div class="form-group">
                    <label>Khách Hàng Tiềm Năng</label>
                    <select name="is_potential">
                        <option value="1">Có</option>
                        <option value="0">Không</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Hoá Đơn Đã Thanh Toán</label>
                    <input type="number" name="paid_invoices" placeholder="0">
                </div>

                <div class="form-group">
                    <label>Hoá Đơn Dư Nợ</label>
                    <input type="number" name="debt_invoices" placeholder="0">
                </div>

                <div class="form-group">
                    <label>Tổng Tiền Đã Mua Hàng</label>
                    <input type="number" name="total_spent" placeholder="0">
                </div>

                <div class="form-group">
                    <label>Tổng Tiền Còn Nợ</label>
                    <input type="number" name="total_debt" placeholder="0">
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
