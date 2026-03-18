@extends('layouts.list')
@extends('layouts.sidebar')
@section('content')
    <div class="main">
        <div class="topbar">
            <h1>Quản Dư Nợ</h1>
            <div>
                <input type="text" placeholder="Search customer...">
            </div>
        </div>

        <!-- Stats -->
        <div class="stats">
            <div class="card">
                <h3>Hoá Đơn Còn Nợ</h3>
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
                        <th>Mã Hoá Đơn</th>
                        <th>Tên Khách Hàng</th>
                        <th>Số Nợ</th>
                        <th>Ngày Nợ</th>
                        <th>Trạng Thái</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($debts as $debt )
                        <tr>
                            <td>{{ $debt->id }}</td>
                            <td>{{ $debt->invoices_id }}</td>
                            <td>{{ $debt->customer->name }}</td>
                            <td>{{ $debt->debt_amount }}</td>
                            <td>{{ $debt->debt_date }}</td>
                            <td>{{ $debt->status }}</td>
                            <td>
                                <button class="btn-detail">
                                    <a href="{{ route('debts.show', $debt->id) }}">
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
