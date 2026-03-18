@extends('layouts.list')
@extends('layouts.sidebar')
@section('content')
    <div class="main">
        <div class="topbar">
            <h1>Quản Lí Hoá Đơn</h1>
            <div>
                <input type="text" placeholder="Search customer...">
                <button class="btn btn-primary">+ Tạo Hoá Đơn</button>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats">
            <div class="card">
                <h3>Tổng Khách Hàng</h3>
                <p>120</p>
            </div>
            <div class="card">
                <h3>Tổng Tiền Nợ</h3>
                <p>250,000,000 VND</p>
            </div>
            <div class="card">
                <h3>Số Nợ Quá Hạn</h3>
                <p>15</p>
            </div>
        </div>

        <!-- Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên Khách Hàng</th>
                        <th>Ngày Giao Hàng</th>
                        <th>Số Nợ</th>
                        <th>Giá Bán</th>
                        <th>Trạng Thái</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoices as $invoice )
                        <tr>
                            <td>{{ $invoice->id }}</td>
                            <td>{{ $invoice->customer->name }}</td>
                            <td>{{ $invoice->delivery_date }}</td>
                            <td>{{ $invoice->debt_id }}</td>
                            <td>{{ $invoice->price }}</td>
                            <td>{{ $invoice->status }}</td>
                            <td>
                               <button class="btn-detail">
                                    <a href="{{ route('invoices.show', $invoice->id) }}">
                                        Chi Tiết
                                    </a>
                               </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                <button>1</button>
                <button>2</button>
                <button>3</button>
            </div>
        </div>

    </div>
@endsection
