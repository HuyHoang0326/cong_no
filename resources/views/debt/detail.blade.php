  @extends('layouts.detail')
  @extends('layouts.sidebar')
  @section('content')
  <div class="main">
        <div class="header">
            <h1>Chi Dư Nợ</h1>
            <div>
                <button class="btn btn-back">← Back</button>
                <button class="btn btn-edit">Chỉnh Sửa</button>
            </div>
        </div>

        <div class="card">
            <div class="detail-grid">

                <div class="detail-item">
                    <label>ID</label>
                    <span>{{ $debt->id }}</span>
                </div>

                <div class="detail-item">
                    <label>Mã Hoá Đơn</label>
                    <span>{{ $debt->invoices_id }}</span>
                </div>

                <div class="detail-item">
                    <label>Tên Khách Hàng</label>
                    <span>{{ $debt->customer->name }}</span>
                </div>

                <div class="detail-item">
                    <label>Dư Nợ</label>
                    <span>{{ $debt->debt_amount }}.</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Nợ</label>
                    <span>{{ $debt->debt_date }}</span>
                </div>

                 <div class="detail-item">
                    <label>Ngày Hẹn Trả</label>
                    <span>{{ $debt->debt_due_date }}</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Trả</label>
                    <span>{{ $debt->payment_date }}</span>
                </div>

                <div class="detail-item">
                    <label>Trạng Thái</label>
                    <span>{{ $debt->status }}</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Tạo Quản Lí</label>
                    <span>{{ $debt->created_at}}</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Chỉnh Sửa Quản Lí</label>
                    <span>{{ $debt->updated_at}}</span>
                </div>
            </div>
        </div>

    </div>
@endsection
