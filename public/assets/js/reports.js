$(document).ready(function () {
    // اختيار نوع التقرير
    $("#reportType").on("change", function () {
        let selected = $(this).val();
        $(".report-section").addClass("d-none");
        if (selected) {
            $("#" + selected + "Report").removeClass("d-none");
        }
    });

    /* =========================
       Select2 للمخازن
    ========================= */
    $("#warehouseSelect").select2({
        ajax: {
            url: window.routes.warehouses,
            dataType: "json",
            delay: 250,
            data: (params) => ({ q: params.term }),
            processResults: (data) => ({
                results: data.map((item) => ({
                    id: item.id,
                    text: item.text,
                })),
            }),
            cache: true,
        },
        placeholder: "اختر المخزن",
    });

    /* =========================
       STOCK TABLE
    ========================= */
    let stockChart = null;

    $("#warehouseSelect, #dateFrom, #dateTo").on("change", function () {
        let warehouseId = $("#warehouseSelect").val();
        let from = $("#dateFrom").val();
        let to = $("#dateTo").val();

        if (!warehouseId) return;

        $.ajax({
            url: window.routes.warehouseStock,
            data: { warehouseId, from, to },
            success: function (products) {
                if ($.fn.dataTable.isDataTable("#stockTable")) {
                    let table = $("#stockTable").DataTable();
                    table.clear().rows.add(products).draw();
                } else {
                    $("#stockTable").DataTable({
                        dom: "Bfrtip",
                        buttons: [
                            {
                                extend: "excelHtml5",
                                text: "📊 تصدير Excel",
                                className: "btn btn-success mb-3",
                            },
                            {
                                extend: "print",
                                text: "🖨️ طباعة",
                                className: "btn btn-primary mb-3",
                            },
                        ],
                        data: products,
                        columns: [
                            { title: "الكود", data: "code" },
                            { title: "اسم المنتج", data: "name" },
                            { title: "الكمية", data: "quantity" },
                        ],
                    });
                }

                // تحديث الرسم البياني
                let chartData = products.map((p) => ({
                    label: p.name,
                    value: p.quantity,
                }));
                if (stockChart instanceof Chart) stockChart.destroy();
                const ctx = document
                    .getElementById("stockChart")
                    .getContext("2d");
                stockChart = new Chart(ctx, {
                    type: "pie",
                    data: {
                        labels: chartData.map((c) => c.label),
                        datasets: [
                            {
                                data: chartData.map((c) => c.value),
                                backgroundColor: [
                                    "#007bff",
                                    "#28a745",
                                    "#ffc107",
                                    "#dc3545",
                                    "#6f42c1",
                                ],
                            },
                        ],
                    },
                });
            },
        });
    });

    /* =========================
       Select2 للموردين
    ========================= */
    $("#supplierSelect").select2({
        ajax: {
            url: window.routes.suppliersSelect,
            dataType: "json",
            delay: 250,
            data: (params) => ({ q: params.term }),
            processResults: (data) => ({
                results: data.map((item) => ({
                    id: item.id,
                    text: item.name,
                })),
            }),
            cache: true,
        },
        placeholder: "اختر المورد",
    });

    /* =========================
       SUPPLIERS TABLE
    ========================= */
    let suppliersChart = null;

    $("#supplierSelect, #dateFromSup, #dateToSup").on("change", function () {
        let supplierId = $("#supplierSelect").val();
        let from = $("#dateFromSup").val();
        let to = $("#dateToSup").val();

        if (!supplierId) return;

        $.ajax({
            url: window.routes.suppliersReport,
            data: { supplierId, from, to },
            success: function (data) {
                if ($.fn.dataTable.isDataTable("#suppliersTable")) {
                    let table = $("#suppliersTable").DataTable();
                    table.clear().rows.add(data).draw();
                } else {
                    $("#suppliersTable").DataTable({
                        dom: "Bfrtip",
                        buttons: [
                            {
                                extend: "excelHtml5",
                                text: "📊 تصدير Excel",
                                className: "btn btn-success mb-3",
                            },
                            {
                                extend: "print",
                                text: "🖨️ طباعة / PDF",
                                className: "btn btn-primary mb-3",
                            },
                        ],
                        data: data,
                        columns: [
                            { title: "رقم التليفون", data: "phone" },
                            { title: "اسم المورد", data: "name" },
                            {
                                title: "إجمالي الفواتير",
                                data: "total_invoices",
                            },
                        ],
                    });
                }

                // تحديث الرسم البياني
                let chartData = data.map((s) => ({
                    label: s.name,
                    value: s.total_invoices,
                }));
                if (suppliersChart instanceof Chart) suppliersChart.destroy();
                const ctx = document
                    .getElementById("suppliersChart")
                    .getContext("2d");
                suppliersChart = new Chart(ctx, {
                    type: "bar",
                    data: {
                        labels: chartData.map((c) => c.label),
                        datasets: [
                            {
                                label: "إجمالي المبالغ",
                                data: chartData.map((c) => c.value),
                                backgroundColor: "#28a745",
                            },
                        ],
                    },
                });
            },
        });
    });

    /* =========================
   Select2 للعملاء
========================= */
    $("#customerSelect").select2({
        ajax: {
            url: window.routes.customers,
            dataType: "json",
            delay: 250,
            data: (params) => ({ q: params.term }),
            processResults: (data) => {
                data.unshift({ id: "all", text: "كل العملاء" });
                return { results: data };
            },
            cache: true,
        },
        placeholder: "اختر العميل",
        allowClear: true,
    });

    /* =========================
   CUSTOMERS TABLE
========================= */
    let customersChart = null;

    $("#customerSelect, #dateFromCust, #dateToCust").on("change", function () {
        let selected = $("#customerSelect").val();
        let from = $("#dateFromCust").val();
        let to = $("#dateToCust").val();

        $.ajax({
            url: window.routes.customersReport,
            data: {
                customer_id: selected !== "all" ? selected : null,
                all: selected,
                date_from: from,
                date_to: to,
            },
            success: function (data) {
                if ($.fn.dataTable.isDataTable("#customersTable")) {
                    let table = $("#customersTable").DataTable();
                    table.clear().rows.add(data).draw(); // Array مباشر
                } else {
                    $("#customersTable").DataTable({
                        dom: "Bfrtip",
                        buttons: [
                            {
                                extend: "excelHtml5",
                                text: "📊 تصدير Excel",
                                className: "btn btn-success mb-3",
                            },
                            {
                                extend: "print",
                                text: "🖨️ طباعة / PDF",
                                className: "btn btn-primary mb-3",
                            },
                        ],
                        data: data, // Array مباشر
                        columns: [
                            { title: "اسم العميل", data: "name" },
                            { title: "رقم الهاتف", data: "phone" },
                            { title: "إجمالي المشتريات", data: "total" },
                        ],
                    });
                }
                // تحديث الرسم البياني
                let chartData = data.map((c) => ({
                    label: c.name,
                    value: c.total,
                }));
                if (customersChart instanceof Chart) customersChart.destroy();
                const ctx = document
                    .getElementById("customersChart")
                    .getContext("2d");
                customersChart = new Chart(ctx, {
                    type: "bar",
                    data: {
                        labels: chartData.map((c) => c.label),
                        datasets: [
                            {
                                label: "إجمالي المشتريات",
                                data: chartData.map((c) => c.value),
                                backgroundColor: "#007bff",
                            },
                        ],
                    },
                });
            },
        });
    });
});
