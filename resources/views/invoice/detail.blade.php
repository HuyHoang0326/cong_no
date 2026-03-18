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
                    <span>{{ $invoice->id }}</span>
                </div>

                <div class="detail-item">
                    <label>Tên Khách Hàng</label>
                    <span>{{ $invoice->customer->name }}</span>
                </div>

                 <div class="detail-item">
                    <label>Người Nhận Hàng</label>
                    <span>{{ $invoice->receiver_name }}</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Bán</label>
                    <span>{{ $invoice->sale_date }}</span>
                </div>

                <div class="detail-item">
                    <label>Người Tạo Đơn</label>
                    <span>{{ $invoice->invoicer }}.</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Giao Hàng</label>
                    <span>{{ $invoice->delivery_date }}</span>
                </div>

                 <div class="detail-item">
                    <label>Đã Thanh Toán</label>
                    <span>{{ $invoice->is_pay }}</span>
                </div>

                <div class="detail-item">
                    <label>Còn Nợ</label>
                    <span>{{ $invoice->debt_id }}</span>
                </div>

                <div class="detail-item">
                    <label>Giấy Tờ Đã Giao</label>
                    <span>{{ $invoice->document_delivered }}</span>
                </div>

                <div class="detail-item">
                    <label>Giá Vận Chuyển</label>
                    <span>{{ $invoice->shipping_cost }}</span>
                </div>

                <div class="detail-item">
                    <label>Giá Hoá Đơn</label>
                    <span>{{ $invoice->sale_price_invoices }}</span>
                </div>

                <div class="detail-item">
                    <label>Giá Đã Bán</label>
                    <span>{{ $invoice->price }}</span>
                </div>

                <div class="detail-item">
                    <label>Trạng Thái</label>
                    <span>{{ $invoice->status}}</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Tạo Quản Lí</label>
                    <span>{{ $invoice->created_at}}</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Chỉnh Sửa Quản Lí</label>
                    <span>{{ $invoice->updated_at}}</span>
                </div>
            </div>
        </div>

    </div>
@endsection
