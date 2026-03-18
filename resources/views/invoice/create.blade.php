@extends('layouts.create')
@section('content')
    <div class="main">
        @extends('layouts.sidebar')
        <div class="header">
            <h1>Tạo Hoá Đơn</h1>
        </div>

        <div class="card">
            <form>

                <!-- ===== Thông tin hoá đơn ===== -->
                <h3 class="section-title">Thông tin chung</h3>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Mã Hoá Đơn</label>
                        <input type="text" placeholder="INV001">
                    </div>

                    <div class="form-group customer-group">
                        <div class="customer-header">
                            <label>Tên Khách Hàng</label>
                            <div class="checkbox-group">
                                <input type="checkbox" class="guestCustomer">
                                <label>Khách Ngoài</label>
                            </div>
                        </div>
                        <div class="field-customer form-group">
                            <input type="text" placeholder="Chọn khách hàng" class="customer-name">
                            <input type="hidden" name="customer_id" class="customer-id">
                            <div class="suggest-box"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Người Nhận Hàng</label>
                        <input type="text" placeholder="Tên người nhận">
                    </div>

                    <div class="form-group">
                        <label>Ngày Bán</label>
                        <input type="date">
                    </div>

                    <div class="form-group">
                        <label>Người Tạo Đơn</label>
                        <input type="text" placeholder="Nhập tên người tạo">
                    </div>

                    <div class="form-group">
                        <label>Ngày Giao Hàng</label>
                        <input type="date">
                    </div>

                    <div class="form-group">
                        <label>Giá Giao Hàng</label>
                        <input type="number" placeholder="Nhập phí giao hàng">
                    </div>

                    <div class="form-group">
                        <label>Giấy Tờ Đã Giao</label>
                        <div class="document-checkbox-group">
                            <label class="document-item">
                                <input type="checkbox" name="documents[]" value="hai_quan">
                                Hải Quan
                            </label>
                            <label class="document-item">
                                <input type="checkbox" name="documents[]" value="dang_kiem">
                                Đăng Kiểm
                            </label>
                            <label class="document-item">
                                <input type="checkbox" name="documents[]" value="hop_dong">
                                Hợp Đồng
                            </label>
                            <label class="document-item">
                                <input type="checkbox" name="documents[]" value="da_giao_du">
                                Đã Giao Đủ
                            </label>
                            <label class="document-item">
                                <input type="checkbox" name="documents[]" value="chua_giao_du">
                                Chưa Giao Đủ
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Trạng Thái</label>
                        <select>
                            <option>Pending</option>
                            <option>Completed</option>
                            <option>Cancelled</option>
                        </select>
                    </div>

                </div>

                <hr class="divider">

                <!-- ===== Invoice Items ===== -->
                <h3 class="section-title">Danh sách sản phẩm</h3>

                <div class="table-wrapper product-table-wrapper" id ="invoice-item-box">
                    <table class="invoice-table product-table">
                        {{-- invoiceCreate.js fill in here --}}
                    </table>
                </div>
                <button type="button" class="btn btn-outline add-btn" id="invoice-add-row-product">
                    + Thêm Sản Phẩm
                </button>

                <hr class="divider">
                <div class="debt-wrapper">

                    <!-- Dư nợ -->
                    <div class="debt-box">
                        <h3>Dư Nợ</h3>
                        <table class="invoice-table">
                            <thead>
                                <tr>
                                    <th>Đã Thanh Toán</th>
                                    <th>Ngày Hẹn Trả</th>
                                    <th>Tiền Cọc</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="number" placeholder="Nhập tiền đã thanh toán" class="paid-amount">
                                    </td>
                                    <td>
                                        <input type="date">
                                    </td>
                                    <td>
                                        <input type="number" placeholder="Nhập tiền đã cọc" class="deposit-amount">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>


                    <!-- Tổng riêng Xe và Phụ Tùng -->
                    <div class="vehicle-part-total">
                        <h3>Tổng Xe / Phụ Tùng</h3>

                        <table class="invoice-table">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Giá Bán</th>
                                    <th>Giá Hoá Đơn</th>
                                </tr>
                            </thead>

                            <tbody>

                                <tr>
                                    <td class="laybel-total-car-parsts">Xe</td>
                                    <td><input type="text" class="car-total-sale" readonly></td>
                                    <td><input type="text" class="car-total-invoice" readonly></td>
                                </tr>

                                <tr>
                                    <td class="laybel-total-car-parsts">Phụ Tùng</td>
                                    <td><input type="text" class="parst-total-sale" readonly></td>
                                    <td><input type="text" class="parst-total-invoice" readonly></td>
                                </tr>

                            </tbody>
                        </table>

                    </div>
                    <div class="hidden-box"></div>
                </div>
                  <hr class="divider">
                <!-- ===== Tổng tiền ===== -->
                <h3>Tổng</h3>
                <div class="summary">
                    <div class="table-wrapper">
                        <table class="invoice-table">
                            <thead>
                                <tr>
                                    <th>Giá Hoá Đơn</th>
                                    <th>Giá Bán</th>
                                    <th>Số Dư Nợ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><input type="text" class="total-invoice" readonly></td>
                                    <td><input type="text" class="total-sale" readonly></td>
                                    <td><input type="text" class="total-debt" readonly></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="form-actions">
                            <a href="#" class="btn btn-back">Huỷ</a>
                            <button type="submit" class="btn btn-primary">Lưu Hoá Đơn</button>
                        </div>
                    </div>
            </form>
        </div>

    </div>
    <script src="{{ asset('js/invoiceCreate.js') }}"></script>
@endsection
