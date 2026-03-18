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
                    <label>Seri</label>
                    <span>{{ $car->id }}</span>
                </div>

                <div class="detail-item">
                    <label>Tên</label>
                    <span>{{ $car->name }}</span>
                </div>

                <div class="detail-item">
                    <label>Hãng</label>
                    <span>{{ $car->carBrand->name }}</span>
                </div>

                <div class="detail-item">
                    <label>Số Máy</label>
                    <span>{{ $car->engine_number }}.</span>
                </div>

                <div class="detail-item">
                    <label>Số Khung</label>
                    <span>{{ $car->chassis_number }}</span>
                </div>

                <div class="detail-item">
                    <label>Trọng Tải</label>
                    <span>{{ $car->payload }}</span>
                </div>

                <div class="detail-item">
                    <label>Nhà Cung Cấp</label>
                    <span>{{ $car->supplier }}</span>
                </div>

                <div class="detail-item">
                    <label>Giá Nhập</label>
                    <span>{{ $car->buy_price }}</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Nhập</label>
                    <span>{{ $car->buy_date }}</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Về Bãi</label>
                    <span>{{ $car->stock_in_date }}</span>
                </div>

                <div class="detail-item">
                    <label>Bãi</label>
                    <span>{{ $car->warehouse_id }}</span>
                </div>

                <div class="detail-item">
                    <label>Giấy Tờ Trong Kho</label>
                    <span>{{ $car->document_in_stock }}</span>
                </div>

                <div class="detail-item">
                    <label>Trạng Thái</label>
                    <span class="status sold">{{ $car->sale_status }}</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Bán</label>
                    <span>{{ $car->sale_date }}</span>
                </div>

                <div class="detail-item">
                    <label>Giá Bán</label>
                    <span>{{ $car->sale_price }}</span>
                </div>

                <div class="detail-item">
                    <label>Giá Bán Hoá Đơn</label>
                    <span>{{ $car->sale_price_invoices}}</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Tạo Quản Lí</label>
                    <span>{{ $car->created_at}}</span>
                </div>

                <div class="detail-item">
                    <label>Ngày Chỉnh Sửa Quản Lí</label>
                    <span>{{ $car->updated_at}}</span>
                </div>
            </div>
        </div>

    </div>
@endsection
