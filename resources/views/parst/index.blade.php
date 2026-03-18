@extends('layouts.list')
@extends('layouts.sidebar')
@section('content')
    <div class="main">
        <div class="topbar">
            <h1>Quản Lí Phụ Tùng</h1>
            <div>
                <input type="text" placeholder="Search customer...">
                <button class="btn btn-primary">+ Nhập Phụ Tùng</button>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats">
            <div class="card">
                <h3>Xe</h3>
                <p>120</p>
            </div>
            <div class="card">
                <h3>Phụ Tùng Cũ</h3>
                <p>120</p>
            </div>
            <div class="card">
                <h3>Phụ Tùng Mới</h3>
                <p>250,000,000 VND</p>
            </div>
        </div>

        <!-- Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên</th>
                        <th>Cũ/Mới</th>
                        <th>Số Lượng</th>
                        <th>Giá Bán</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($parsts as $parst )
                        <tr>
                            <td>{{ $parst->id }}</td>
                            <td>{{ $parst->name }}</td>
                            <td>{{ $parst->item_condition }}</td>
                            <td>{{ $parst->quantity }}</td>
                            <td>{{ $parst->sale_price }}</td>
                            <td>
                                <button class="btn-detail">
                                    <a href="{{ route('parsts.show', $parst->id) }}">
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
