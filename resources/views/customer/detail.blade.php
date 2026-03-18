  @extends('layouts.detail')
  @extends('layouts.sidebar')
  @section('content')
  <div class="main">
        <div class="header">
            <h1>Chi Tiết Xe</h1>
            <div>
                <button class="btn btn-back">← Back</button>
                <button class="btn btn-edit">Chỉnh Sửa</button>
            </div>
        </div>

        <div class="card">
            <div class="detail-grid">

                <div class="detail-item">
                    <label>ID</label>
                    <span>{{ $customer->id }}</span>
                </div>

                <div class="detail-item">
                    <label>Tên</label>
                    <span>{{ $customer->name }}</span>
                </div>

                <div class="detail-item">
                    <label>Số Điện Thoại</label>
                    <span>{{ $customer->phone }}</span>
                </div>

                <div class="detail-item">
                    <label>Địa Chỉ</label>
                    <span>{{ $customer->address }}.</span>
                </div>

                <div class="detail-item">
                    <label>Email</label>
                    <span>{{ $customer->email }}</span>
                </div>

                <div class="detail-item">
                    <label>Khách Hàng Tiềm Năng</label>
                    <span>{{ $customer->is_potential }}</span>
                </div>

                <div class="detail-item">
                    <label>Hoá Đơn Đã Thanh Toán</label>
                    <span>{{ $customer->paid_orders_count }}</span>
                </div>

                <div class="detail-item">
                    <label>Hoá Đơn Dư Nợ</label>
                    <span>{{ $customer->unpaid_orders_count }}</span>
                </div>

                <div class="detail-item">
                    <label>Tổng Tiền Đã Mua Hàng</label>
                    <span>{{ $customer->total_purchased_amount }}</span>
                </div>

                <div class="detail-item">
                    <label>Tổng Tiền Còn Nợ</label>
                    <span>{{ $customer->outstanding_amount }}</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Tạo Quản Lí</label>
                    <span>{{ $customer->created_at}}</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Chỉnh Sửa Quản Lí</label>
                    <span>{{ $customer->updated_at}}</span>
                </div>
            </div>
        </div>

    </div>
@endsection
