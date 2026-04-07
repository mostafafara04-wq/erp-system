
document.addEventListener("DOMContentLoaded", function () {
    let input = document.getElementById("searchInput");
    if (input) {
        input.addEventListener("keyup", function () {
            let searchValue = this.value.toLowerCase().trim();
            let rows = document.querySelectorAll("#purchasesTable tbody tr");

            rows.forEach((row) => {
                let invoice = row.cells[1].textContent.toLowerCase();
                let supplier = row.cells[2].textContent.toLowerCase();
                let date = row.cells[3].textContent.toLowerCase();

                if (
                    invoice.includes(searchValue) ||
                    supplier.includes(searchValue) ||
                    date.includes(searchValue)
                ) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        });
    }

    $(".item-input").on("change", function () {
        let input = $(this);
        let url = input.data("url");
        let row = input.closest("tr");
        let quantity = row.find('input[name="quantity"]').val();
        let price = row.find('input[name="price"]').val();

        let token = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute("content");

        $.ajax({
            url: url,
            type: "PUT",
            data: {
                _token: token,
                quantity: quantity,
                price: price,
            },
            success: function () {
                let total = (quantity * price).toFixed(2);
                row.find("td:nth-child(6)").text(total);
                location.reload();
            },
            error: function () {
                alert("حصل خطأ أثناء التحديث");
            },
        });
    });

    $("#productSelect").select2({
        ajax: {
            url: "/products/search", // استخدم الفانكشن الجديدة
            dataType: "json",
            delay: 250,
            data: (params) => ({
                q: params.term,
                page: params.page || 1,
                branch_id: $("#branchId").val(), // لو محتاج تبعت الفرع
            }),
            processResults: (data) => ({
                results: data.results.map((item) => ({
                    id: item.id,
                    text: item.text,
                })),
                pagination: { more: data.pagination.more },
            }),
            cache: true,
        },
        placeholder: "اختر المنتج",
        minimumInputLength: 1,
    });

    $("#warehouseSelect").select2({
        ajax: {
            url: "/api/warehouses",
            dataType: "json",
            delay: 250,
            data: (params) => ({
                q: params.term,
                page: params.page || 1,
            }),
            processResults: (data) => ({
                results: data.results.map((item) => ({
                    id: item.id,
                    text: item.name,
                })),
                pagination: { more: data.pagination.more },
            }),
            cache: true,
        },
        placeholder: "اختر المخزن",
        minimumInputLength: 1,
    });

    $("#supplierSelect").select2({
        ajax: {
            url: "/api/suppliers",
            dataType: "json",
            delay: 250,
            data: (params) => ({
                q: params.term,
                page: params.page || 1,
            }),
            processResults: (data) => ({
                results: data.results.map((item) => ({
                    id: item.id,
                    text: item.name,
                })),
                pagination: { more: data.pagination.more },
            }),
            cache: true,
        },
        placeholder: "اختر المورد",
        minimumInputLength: 1,
    });

    $(document).ready(function () {
        $(".datatable").DataTable({
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            ordering: true,
            searching: true,
            paging: true,
            info: true,
            dom: "lfrtip",
        });
    });
});
