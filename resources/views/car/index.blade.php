@extends('layouts.list')
@extends('layouts.sidebar')
@section('content')
    <div class="main">
        <div class="topbar">
            <h1>Quản Kho</h1>
            <div>
                <input type="text" placeholder="Search customer...">
                <button class="btn btn-primary">+ Nhập Xe</button>
            </div>
        </div>
        <!-- Stats -->
        <div class="stats">
            <div class="card">
                <h3>Xe</h3>
                <p>120</p>
            </div>
            <a href="{{ route('parsts.index') }}" class="card">
                <div>
                    <h3>Phụ Tùng</h3>
                    <p>250,000,000 VND</p>
                </div>
            </a>
        </div>

        <!-- Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Seri</th>
                        <th>Tên</th>
                        <th>Số Khung</th>
                        <th>Giá Mua</th>
                        <th>Giá Hoá Đơn</th>
                        <th>Giá Bán</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($cars as $car )
                        <tr>
                            <td>
                                <a href="{{ route('cars.show', $car->id) }}">
                                    {{ $car->id }}
                                </a>
                            </td>
                            <td>{{ $car->name }}</td>
                            <td>{{ $car->chassis_number }}</td>
                            <td>{{ $car->buy_price }}</td>
                            <td>{{ $car->sale_price_invoices}}</td>
                            <td>{{ $car->sale_price }}</td>
                            <td>
                                <button class="btn-detail">
                                    <a href="{{ route('cars.show', $car->id) }}">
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
