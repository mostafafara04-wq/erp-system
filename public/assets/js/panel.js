// إخفاء التوست بعد وقت معين
document.addEventListener("DOMContentLoaded", function () {
    setTimeout(() => removeToast("toast-success"), 6000);
    setTimeout(() => removeToast("toast-danger"), 5000);
    setTimeout(() => removeToast("toast-info"), 5000);

    // Warning toast مع LocalStorage
    if (localStorage.getItem("lowStockClosed")) {
        const warningToast = document.getElementById("toast-warning");
        if (warningToast) warningToast.style.display = "none";
    }
});

// دالة عامة لإزالة التوست
function removeToast(id) {
    const toast = document.getElementById(id);
    if (toast) toast.remove();

    if (id === "toast-warning") {
        localStorage.setItem("lowStockClosed", true);
    }
}

document.addEventListener("DOMContentLoaded", function () {
    const toggleBtn = document.getElementById("mobile-menu-toggle");
    const menu = document.getElementById("layout-menu");

    if (toggleBtn && menu) {
        toggleBtn.addEventListener("click", function () {
            menu.classList.toggle("open");
        });
    } else {
        console.warn("⚠️ الزرار أو القائمة مش موجودين في الصفحة");
    }
});
document.addEventListener("DOMContentLoaded", function () {
    // Weekly Sales Bar Chart
    var weeklySalesData = window.weeklySalesData || []; // لازم تبعت البيانات من السيرفر في window
    if (Array.isArray(weeklySalesData) && weeklySalesData.length > 0) {
        var chartLabels = weeklySalesData.map((item) => "W" + item.week);
        var chartValues = weeklySalesData.map((item) => item.total);

        var chartDom = document.querySelector(".echart-bar-weekly-sales");
        if (chartDom) {
            var chart = echarts.init(chartDom);
            chart.setOption({
                grid: { left: 0, right: 0, top: 10, bottom: 0 },
                xAxis: {
                    type: "category",
                    data: chartLabels,
                    axisLine: { show: false },
                    axisTick: { show: false },
                    axisLabel: { show: false },
                },
                yAxis: {
                    type: "value",
                    axisLine: { show: false },
                    axisTick: { show: false },
                    axisLabel: { show: false },
                    splitLine: { show: false },
                },
                series: [
                    {
                        data: chartValues,
                        type: "bar",
                        barWidth: "40%",
                        itemStyle: {
                            color: function (params) {
                                return params.value >=
                                    chartValues[chartValues.length - 1]
                                    ? "#2c7be5"
                                    : "#d1d1d1";
                            },
                            borderRadius: [4, 4, 0, 0],
                        },
                    },
                ],
            });
        }
    }

    // Market Share Pie Chart
    var topProducts = window.topProducts || [];
    if (Array.isArray(topProducts) && topProducts.length > 0) {
        var chartDomPie = document.querySelector(".echart-market-share");
        if (chartDomPie) {
            var chartPie = echarts.init(chartDomPie);
            chartPie.setOption({
                tooltip: {
                    trigger: "item",
                    formatter: "{b}: {c} ({d}%)",
                },
                series: [
                    {
                        type: "pie",
                        radius: ["50%", "70%"], // Doughnut style
                        avoidLabelOverlap: false,
                        label: { show: false },
                        labelLine: { show: false },
                        data: topProducts.map((item, index) => ({
                            value: item.total,
                            name: item.name,
                            itemStyle: {
                                color:
                                    index === 0
                                        ? "#2c7be5"
                                        : index === 1
                                          ? "#00d4ff"
                                          : "#f44336",
                            },
                        })),
                    },
                ],
            });
        }
    }

    // Simple Weekly Comparison Bar Chart
    var chartDomCompare = document.querySelector(
        ".echart-bar-weekly-sales-compare",
    );
    if (chartDomCompare) {
        var myChart = echarts.init(chartDomCompare);
        var option = {
            tooltip: {},
            xAxis: {
                type: "category",
                data: ["الأسبوع الماضي", "الأسبوع الحالي"],
            },
            yAxis: { type: "value" },
            series: [
                {
                    data: [
                        window.lastWeekSales || 0,
                        window.currentWeekSales || 0,
                    ],
                    type: "bar",
                    itemStyle: { color: "#007bff" },
                },
            ],
        };
        myChart.setOption(option);
    }
});
document.addEventListener("DOMContentLoaded", function () {
    // 🔎 البحث في جدول الطلبات
    const searchInput = document.getElementById("search-input");
    if (searchInput) {
        searchInput.addEventListener("keyup", function () {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll("#table-orders-body tr");

            rows.forEach((row) => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(searchValue) ? "" : "none";
            });
        });
    }

    // ⬇️ توسيع/طي تفاصيل الطلب
    const toggleButtons = document.querySelectorAll(".toggle-details");
    if (toggleButtons.length > 0) {
        toggleButtons.forEach(function (btn) {
            btn.addEventListener("click", function () {
                const id = this.getAttribute("data-id");
                const row = document.getElementById("details-" + id);
                const icon = this.querySelector("i");
                const expanded = this.getAttribute("aria-expanded") === "true";

                if (row) {
                    row.classList.toggle("d-none");
                }

                if (icon) {
                    icon.classList.toggle("fa-chevron-down", expanded);
                    icon.classList.toggle("fa-chevron-up", !expanded);
                }

                this.setAttribute("aria-expanded", (!expanded).toString());
            });
        });
    }
});
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchInput");
    const tableRows = document.querySelectorAll("#categoriesTable tbody tr");

    if (searchInput && tableRows.length > 0) {
        searchInput.addEventListener("keyup", function () {
            const value = this.value.toLowerCase();

            tableRows.forEach(function (row) {
                // تأكد إن فيه خلية تانية (index 1) قبل ما تلمسها
                if (row.cells[1]) {
                    const categoryName = row.cells[1].textContent.toLowerCase();
                    row.style.display = categoryName.includes(value)
                        ? ""
                        : "none";
                }
            });
        });
    } else {
        console.warn("⚠️ عنصر البحث مش موجود في الصفحة");
    }
});
document.addEventListener("DOMContentLoaded", function () {
    const select = document.getElementById("userSelect");
    const apiUrl = "http://127.0.0.1:8000/users/search";

    if (select) {
        fetch(apiUrl)
            .then((response) => {
                if (!response.ok) {
                    throw new Error("HTTP error " + response.status);
                }
                return response.json();
            })
            .then((data) => {
                console.log("API response:", data);
                select.innerHTML = "";

                if (Array.isArray(data.results)) {
                    data.results.forEach((user) => {
                        const option = document.createElement("option");
                        option.value = user.id;
                        option.textContent = user.text;
                        select.appendChild(option);
                    });
                } else {
                    select.innerHTML =
                        "<option disabled>لا توجد بيانات مستخدمين</option>";
                }
            })
            .catch((error) => {
                console.error("Fetch error:", error);
                select.innerHTML =
                    "<option disabled>فشل تحميل المستخدمين</option>";
            });
    } else {
        console.warn("⚠️ عنصر userSelect غير موجود في الصفحة");
    }

    const form = $("#addEmployeeForm");
    if (form.length > 0) {
        form.on("submit", function (e) {
            e.preventDefault();
            $.ajax({
                url: "/employees",
                method: "POST",
                data: $(this).serialize(),
                success: function (response) {
                    alert("تم إضافة الموظف بنجاح");
                    location.reload();
                },
                error: function (err) {
                    alert("حصل خطأ أثناء الحفظ");
                    console.error(err);
                },
            });
        });
    } else {
        console.warn("⚠️ الفورم addEmployeeForm غير موجود في الصفحة");
    }
});
