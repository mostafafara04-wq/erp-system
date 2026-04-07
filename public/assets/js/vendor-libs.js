import { library, dom } from '@fortawesome/fontawesome-svg-core';
import { faHome, faFileAlt, faWarehouse, faUsers, faFileInvoice, faShoppingCart, faUserTie, faCashRegister, faChartBar, faSignOutAlt } from '@fortawesome/free-solid-svg-icons';

// أضف الأيقونات للمكتبة
library.add(
  faHome,         // الرئيسية
  faFileAlt,      // الصفحات
  faWarehouse,    // المخازن والفروع
  faUsers,        // الموردين والعملاء
  faFileInvoice,  // الفواتير
  faShoppingCart, // الطلبات
  faUserTie,      // الموظفين
  faCashRegister, // الخزينة
  faChartBar,     // التقارير
  faSignOutAlt    // تسجيل خروج
);

// فعل المراقبة عشان الأيقونات تترندر تلقائيًا
dom.watch();
