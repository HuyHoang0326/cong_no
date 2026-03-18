// ---------------fill invoice item product in invoice create----------
let index = 0;
document
    .getElementById("invoice-add-row-product")
    .addEventListener("click", function () {
        const invoiceItemBox = document.getElementById("invoice-item-box");
        const newRow = document.createElement("table");
        newRow.classList.add("invoice-table","product-table");

        newRow.innerHTML = `
            <thead>
                <tr>
                    <th>Xe/Phụ Tùng</th>
                    <th class="field-car">Mã Xe</th>
                    <th class="field-car">Tên Xe</th>
                    <th class="field-car">Hãng</th>
                    <th class="field-car">Số Máy</th>
                    <th class="field-car">Số Khung</th>
                    <th class="field-car">Trọng Tải</th>
                    <th class="field-car">Đơn Giá Bán</th>
                    <th class="field-car">Đơn Giá Hoá Đơn</th>
                    <th class="field-parst">Mã Phụ Tùng</th>
                    <th class="field-parst">Tên</th>
                    <th class="field-parst">Loại Hàng</th>
                    <th class="field-parst">Cũ/Mới</th>
                    <th class="field-parst">Nhà Cung Cấp</th>
                    <th class="field-parst">Số Lượng Còn</th>
                    <th class="field-parst">Số Lượng Bán</th>
                    <th class="field-parst">Đơn Giá Bán</th>
                    <th class="field-parst" readonly>Tổng Giá Bán</th>
                    <th class="field-parst">Đơn Giá Hoá Đơn</th>
                    <th class="field-parst" readonly>Tổng Giá Hoá Đơn</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <tr>

                    <!-- Loại -->
                    <td>
                        <select name="items[${index}][type]" class="invoice-select item-type">
                            <option value="car">Xe</option>
                            <option value="parst">Phụ Tùng</option>
                        </select>
                    </td>

                    <!-- ===== CAR ===== -->
                    <td class="field-car">
                        <div class="search-box">
                            <input type="text"
                            name="items[${index}][car_serial]"
                            class="car-serial"
                            placeholder="Mã Xe">
                            <div class="suggest-box"></div>
                        </div>
                    </td>

                    <td class="field-car">
                        <input type="text"
                            name="items[${index}][car_name]"
                            class="car-name"
                            placeholder="Tên Xe">
                    </td>

                    <td class="field-car">
                        <input type="text"
                            name="items[${index}][brand]"
                            class="car-brand">
                    </td>

                    <td class="field-car">
                        <input type="text"
                            name="items[${index}][engine_number]"
                            class="car-engine">
                    </td>

                    <td class="field-car">
                        <input type="text"
                            name="items[${index}][chassis_number]"
                            class="car-chassis">
                    </td>

                    <td class="field-car">
                        <input type="text"
                            name="items[${index}][payload]"
                            class="car-payload">
                    </td>

                    <td class="field-car">
                        <input type="number"
                            name="items[${index}][car_price]"
                            class="car-price price-sale">
                    </td>

                    <td class="field-car">
                        <input type="number"
                            name="items[${index}][car_invoice_price]"
                            class="car-invoice-price price-invoice">
                    </td>


                    <!-- ===== PARST ===== -->
                    <td class="field-parst">
                        <div class="search-box">
                            <input type="text"
                                name="items[${index}][parst_code]"
                                class="parst-code"
                                placeholder="Mã Phụ Tùng">
                                <div class="suggest-box"></div>
                        </div>
                    </td>

                    <td class="field-parst">
                        <input type="text"
                            name="items[${index}][parst_name]"
                            class="parst-name">
                    </td>

                    <td class="field-parst">
                        <input type="text"
                            name="items[${index}][category]"
                            class="parst-category">
                    </td>

                    <td class="field-parst">
                        <input type="text"
                            name="items[${index}][condition]"
                            class="parst-condition">
                    </td>

                    <td class="field-parst">
                        <input type="text"
                            name="items[${index}][supplier]"
                            class="parst-supplier">
                    </td>

                    <td class="field-parst">
                        <input type="number"
                            name="items[${index}][quantity-stock]"
                            class="parst-stock-quantity">
                    </td>

                    <td class="field-parst">
                        <input type="number"
                            name="items[${index}][quantity-sold]"
                            class="parst-sold-quantity">
                    </td>

                    <td class="field-parst">
                        <input type="number"
                            name="items[${index}][parst_price]"
                            class="parst-price price-sale">
                    </td>

                    <td class="field-parst">
                        <input type="number"
                            name="items[${index}][total_parst_price]"
                            class="total-parst-price total-parst-price-sale" readonly>
                    </td>

                    <td class="field-parst">
                        <input type="number"
                            name="items[${index}][parst_invoice_price]"
                            class="parst-invoice-price price-invoice">
                    </td>

                    <td class="field-parst">
                        <input type="number"
                            name="items[${index}][total_past_invoice_price]"
                            class="total-parst-invoice-price price-invoice readonly">
                    </td>

                    <td>
                        <button type="button" class="btn btn-delete remove-item">X</button>
                    </td>

                </tr>
            </tbody>
    `;
        invoiceItemBox.appendChild(newRow);
        //------------off class field parst--------------
        const parstFields = newRow.querySelectorAll(".field-parst");
        parstFields.forEach((el) => (el.style.display = "none"));

        index++;
    });
// ---------delete invoice item product----------------
document.addEventListener("click", function (e) {
    if (e.target.classList.contains("btn-delete")) {
        e.target.closest("table").remove();
        calculateParstTotals();
        calculateCarTotals();
    }
});
// ----------- select type for product and change field-------------------
document.addEventListener("change", function (e) {
    if (e.target.classList.contains("invoice-select")) {
        const type = e.target.value;
        const row = e.target.closest("table");
        const carFields = row.querySelectorAll(".field-car");
        const parstFields = row.querySelectorAll(".field-parst");

        if (type == "car") {
            carFields.forEach((el) => (el.style.display = ""));
            parstFields.forEach((el) => (el.style.display = "none"));
        }
        if (type == "parst") {
            carFields.forEach((el) => (el.style.display = "none"));
            parstFields.forEach((el) => (el.style.display = ""));
        }
    }
});
// ---------- search serial car and fill field for input in add product for invoice-------------------

document.addEventListener("input", function (e) {

    if (e.target.classList.contains("car-serial")) {

        let keyword = e.target.value;
        let suggestBox = e.target.closest(".field-car").querySelector(".suggest-box");

        if (keyword.length === 0) {
            suggestBox.innerHTML = "";
            return;
        }

        fetch(`/cars/search-serial?keyword=${keyword}`)
            .then(res => res.json())
            .then(data => {

                suggestBox.innerHTML = "";

                data.forEach(car => {

                    let div = document.createElement("div");
                    div.classList.add("suggest-item");
                    div.innerText = car.id;

                    div.addEventListener("click", function () {

                        let row = e.target.closest("tr");

                        row.querySelector(".car-serial").value = car.id ?? '';
                        row.querySelector(".car-name").value = car.name ?? '';
                        row.querySelector(".car-brand").value = car.brand_name ?? '';
                        row.querySelector(".car-engine").value = car.engine_number ?? '';
                        row.querySelector(".car-chassis").value = car.chassis_number ?? '';
                        row.querySelector(".car-payload").value = car.payload ?? '';
                        row.querySelector(".car-price").value = car.sale_price ?? '';
                        row.querySelector(".car-invoice-price").value = car.sale_price ?? '';

                        suggestBox.innerHTML = "";
                        calculateCarTotals()
                    });

                    suggestBox.appendChild(div);
                });
            });
    }

});
// ---------- search serial parsts and fill field for input in add product for invoice-------------------
document.addEventListener("input", function (e) {

    if (e.target.classList.contains("parst-code")) {

        let keyword = e.target.value;
        let suggestBox = e.target.closest(".field-parst").querySelector(".suggest-box");

        if (keyword.length === 0) {
            suggestBox.innerHTML = "";
            return;
        }

        fetch(`/parsts/search-serial?keyword=${keyword}`)
            .then(res => res.json())
            .then(data => {

                suggestBox.innerHTML = "";

                data.forEach(parst => {

                    let div = document.createElement("div");
                    div.classList.add("suggest-item");
                    div.innerText = parst.id;

                    div.addEventListener("click", function () {

                        let row = e.target.closest("tr");

                        row.querySelector(".parst-code").value = parst.id ?? '';
                        row.querySelector(".parst-name").value = parst.name ?? '';
                        row.querySelector(".parst-category").value = parst.category_name ?? '';
                        row.querySelector(".parst-condition").value = parst.condition ?? '';
                        row.querySelector(".parst-supplier").value = parst.supplier ?? '';
                        row.querySelector(".parst-stock-quantity").value = parst.quantity ?? '';
                        row.querySelector(".parst-price").value = parst.sale_price ?? '';
                        row.querySelector(".parst-invoice-price").value = parst.sale_price ?? '';
                        suggestBox.innerHTML = "";

                        calculateParstRow(row);
                    });

                    suggestBox.appendChild(div);
                });
            })
    }
});
//---------- search name customer for invoice-------------------
document.addEventListener("input", function (e) {

    if (e.target.classList.contains("customer-name")) {

        let parentGroup = e.target.closest(".customer-group");
        let guestCheckbox = parentGroup.querySelector(".guestCustomer");
        let suggestBox = parentGroup.querySelector(".suggest-box");
        let hiddenIdInput = parentGroup.querySelector(".customer-id");

        // Nếu tick Khách Ngoài thì không search
        if (guestCheckbox.checked) return;

        let keyword = e.target.value.trim();

        // Nếu người dùng sửa tay → reset id
        hiddenIdInput.value = "";

        if (keyword.length === 0) {
            suggestBox.innerHTML = "";
            return;
        }

        fetch(`/customers/search?keyword=${keyword}`)
            .then(res => res.json())
            .then(data => {

                suggestBox.innerHTML = "";

                data.forEach(customer => {

                    let div = document.createElement("div");
                    div.classList.add("suggest-item");

                    div.innerText = customer.name;
                    div.dataset.id = customer.id; // lưu id

                    div.addEventListener("click", function () {

                        // Hiển thị tên
                        e.target.value = customer.name;

                        // Gán id để submit
                        hiddenIdInput.value = customer.id;

                        // Ẩn gợi ý
                        suggestBox.innerHTML = "";
                    });

                    suggestBox.appendChild(div);
                });
            });
    }
});
//--------------- close check box when value true---------------
document.addEventListener("change", function (e) {

    if (e.target.classList.contains("guestCustomer")) {

        let parentGroup = e.target.closest(".customer-group");
        let hiddenIdInput = parentGroup.querySelector(".customer-id");
        let suggestBox = parentGroup.querySelector(".suggest-box");

        if (e.target.checked) {

            suggestBox.innerHTML = "";
            hiddenIdInput.disabled = true; // không gửi lên API
            hiddenIdInput.style.display = "none";

        } else {

            hiddenIdInput.disabled = false; // gửi lại id cũ
            hiddenIdInput.style.display = "";

        }

    }

});
// -------------------check box document-----------------------
document.addEventListener("DOMContentLoaded", function () {

    const haiQuan = document.querySelector('input[value="hai_quan"]');
    const dangKiem = document.querySelector('input[value="dang_kiem"]');
    const hopDong = document.querySelector('input[value="hop_dong"]');

    const daGiaoDu = document.querySelector('input[value="da_giao_du"]');
    const chuaGiaoDu = document.querySelector('input[value="chua_giao_du"]');

    const docs = [haiQuan, dangKiem, hopDong];

    // ===== ĐÃ GIAO ĐỦ =====
    daGiaoDu.addEventListener("change", function () {
        if (this.checked) {

            docs.forEach(doc => doc.checked = false);

            chuaGiaoDu.checked = false;
        }
    });

    // ===== CHƯA GIAO ĐỦ =====
    chuaGiaoDu.addEventListener("change", function () {
        if (this.checked) {

            docs.forEach(doc => doc.checked = false);

            daGiaoDu.checked = false;
        }
    });

    // ===== GIẤY TỜ RIÊNG =====
    docs.forEach(doc => {

        doc.addEventListener("change", function () {

            if (this.checked) {
                daGiaoDu.checked = false;
                chuaGiaoDu.checked = false;
            }

        });

    });

});
//--------------- total one parst -------------------
function calculateParstRow(row) {

    const quantity = parseFloat(row.querySelector(".parst-sold-quantity")?.value) || 0;
    const priceSale = parseFloat(row.querySelector(".parst-price")?.value) || 0;
    const priceInvoice = parseFloat(row.querySelector(".parst-invoice-price")?.value) || 0;

    const totalSale = quantity * priceSale;
    const totalInvoice = quantity * priceInvoice;

    const totalSaleInput = row.querySelector(".total-parst-price-sale");
    const totalInvoiceInput = row.querySelector(".total-parst-invoice-price");

    if (totalSaleInput) totalSaleInput.value = totalSale;
    if (totalInvoiceInput) totalInvoiceInput.value = totalInvoice;
    calculateParstTotals();
}
// -----------listen-----------------------
document.addEventListener("input", function (e) {

    const row = e.target.closest("tr");
    if (!row) return;

    // PARST
    if (
        e.target.classList.contains("parst-sold-quantity") ||
        e.target.classList.contains("parst-price") ||
        e.target.classList.contains("parst-invoice-price")
    ) {
        calculateParstRow(row);
    }

    // CAR
    if (
        e.target.classList.contains("car-price") ||
        e.target.classList.contains("car-invoice-price")
    ) {
        calculateCarTotals();
    }

});
//--------------- total all parst -------------------
function calculateParstTotals() {
    let totalSale = 0;
    let totalInvoice = 0;

    document.querySelectorAll(".total-parst-price-sale").forEach(input => {
        totalSale += parseFloat(input.value) || 0;
    });

    document.querySelectorAll(".total-parst-invoice-price").forEach(input => {
        totalInvoice += parseFloat(input.value) || 0;
    });

    document.querySelector(".parst-total-sale").value = totalSale;
    document.querySelector(".parst-total-invoice").value = totalInvoice;

    calculateInvoiceTotals();
}
// -----------------total all car------------------------
function calculateCarTotals() {

    let totalSale = 0;
    let totalInvoice = 0;

    document.querySelectorAll(".car-price").forEach(input => {
        totalSale += parseFloat(input.value) || 0;
    });

    document.querySelectorAll(".car-invoice-price").forEach(input => {
        totalInvoice += parseFloat(input.value) || 0;
    });

    document.querySelector(".car-total-sale").value = totalSale;
    document.querySelector(".car-total-invoice").value = totalInvoice;

    calculateInvoiceTotals();
}
//-----------------total-------------
function calculateInvoiceTotals() {

    const carSale = parseFloat(document.querySelector(".car-total-sale")?.value) || 0;
    const parstSale = parseFloat(document.querySelector(".parst-total-sale")?.value) || 0;

    const carInvoice = parseFloat(document.querySelector(".car-total-invoice")?.value) || 0;
    const parstInvoice = parseFloat(document.querySelector(".parst-total-invoice")?.value) || 0;

    const paid = parseFloat(document.querySelector(".paid-amount")?.value) || 0;
    const deposit = parseFloat(document.querySelector(".deposit-amount")?.value) || 0;

    const totalSale = carSale + parstSale;
    const totalInvoice = carInvoice + parstInvoice;
    const totalDebt = totalSale - paid - deposit;

    document.querySelector(".total-sale").value = totalSale;
    document.querySelector(".total-invoice").value = totalInvoice;
    document.querySelector(".total-debt").value = totalDebt;
}

document.addEventListener("input", function(e){
    if(
        e.target.classList.contains("paid-amount") ||
        e.target.classList.contains("deposit-amount")
    ){
        console.log('123');
        calculateInvoiceTotals();
    }

});
