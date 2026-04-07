import { library, dom } from "@fortawesome/fontawesome-svg-core";
import {
    faHome,
    faFileAlt,
    faWarehouse,
    faUsers,
    faFileInvoice,
    faShoppingCart,
    faUserTie,
    faCashRegister,
    faChartBar,
    faSignOutAlt,
    faMoneyBillWave,
    faBox,
    faFileInvoiceDollar,
    faCalendarAlt,
    faPlus,
    faFilter,
    faFileExcel,
    faSyncAlt,
    faList,
    faEdit,
    faEye,
    faTrash,
    faArrowCircleRight,
    faExchangeAlt,
    // ✅ الأيقونات الخاصة بالـ Toasts
    faCheckCircle,   // success
    faTimesCircle,   // danger
    faInfoCircle     // info
} from "@fortawesome/free-solid-svg-icons";

// أضف الأيقونات للمكتبة
library.add(
    faHome,
    faFileAlt,
    faWarehouse,
    faUsers,
    faFileInvoice,
    faShoppingCart,
    faUserTie,
    faCashRegister,
    faChartBar,
    faSignOutAlt,
    faMoneyBillWave,
    faBox,
    faFileInvoiceDollar,
    faCalendarAlt,
    faPlus,
    faFilter,
    faFileExcel,
    faSyncAlt,
    faList,
    faEdit,
    faEye,
    faTrash,
    faArrowCircleRight,
    faExchangeAlt,
    // ✅ هنا كمان
    faCheckCircle,
    faTimesCircle,
    faInfoCircle
);

// فعل المراقبة عشان الأيقونات تترندر تلقائيًا
dom.watch();
