<?php
// app/Enums/Permissions/FinancePermission.php
namespace App\Enums\Permissions;

use App\Traits\Enums\HasValues;

enum FinancePermission: string
{
    use HasValues;

    // Zasób: INVOICE, Akcja: VIEW
    // Faktury (Zgrupowane razem)
    case INVOICE_CREATE = 'finance.invoice.create';
    case INVOICE_DELETE = 'finance.invoice.delete';
    case INVOICE_EDIT   = 'finance.invoice.edit';
    case INVOICE_VIEW   = 'finance.invoice.view';

        // Płatności
    case PAYMENT_MANAGE = 'finance.payment.manage';

        // Raporty
    case REPORT_DOWNLOAD = 'finance.report.download';
}
