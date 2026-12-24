---
title: Expenses
description: What you spent, and which of it to bill on.
---

The out side of a transfer, money paid back to an agent, and an expense cleared on a [reconciled statement](/finance/reconciling) can't be changed or deleted here - as in ITFlow.

## GET read.php - List expenses

Needs: Read on Financial

Lists expenses, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `expense_id` | id | Just this expense |
| `client_id` | id | Just this client's expenses. `0` for those that aren't a client's. |
| `expense_vendor_id` | ids | To this [vendor](/api/vendors) |
| `expense_category_id` | ids | In this [category](/api/categories/read) |
| `expense_account_id` | ids | Paid from this [account](/api/accounts) |
| `from` | date | Dated on or after this day |
| `to` | date | Dated on or before this day |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

The vendor, category and account each take several ids with commas between them.

### Example: List

```request
{
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 611,
  "data": [
    {
      "expense_id": "1",
      "expense_description": "Hardware supplied to Ravenwood Dental Group",
      "expense_amount": "1762.00",
      "expense_tax_id": "0",
      "expense_tax_amount": "0.00",
      "expense_currency_code": "USD",
      "expense_date": "2024-12-14",
      "expense_reference": "INV-61E2F170",
      "expense_payment_method": "ACH",
      "expense_receipt": null,
      "expense_created_at": "2024-12-14 16:45:00",
      "expense_updated_at": null,
      "expense_archived_at": null,
      "expense_created_by": "0",
      "expense_vendor_id": "1",
      "expense_client_id": "1",
      "expense_category_id": "96",
      "expense_account_id": "2",
      "expense_refund_of_id": null,
      "expense_recurring_expense_id": null,
      "expense_billable": "0",
      "expense_markup": "0.00",
      "expense_invoice_id": null,
      "expense_invoice_item_id": null,
      "expense_import_key": null,
      "expense_paid_by": "0",
      "expense_reimbursement_id": null,
      "expense_reconciliation_id": "1"
    },
    {
      "expense_id": "2",
      "expense_description": "Microsoft 365 licensing for Ravenwood Dental Group",
      "expense_amount": "377.00",
      "expense_tax_id": "0",
      "expense_tax_amount": "0.00",
      "expense_currency_code": "USD",
      "expense_date": "2025-02-14",
      "expense_reference": "INV-CB2D91FB",
      "expense_payment_method": "ACH",
      "expense_receipt": null,
      "expense_created_at": "2025-02-14 16:45:00",
      "expense_updated_at": null,
      "expense_archived_at": null,
      "expense_created_by": "0",
      "expense_vendor_id": "7",
      "expense_client_id": "1",
      "expense_category_id": "97",
      "expense_account_id": "2",
      "expense_refund_of_id": null,
      "expense_recurring_expense_id": null,
      "expense_billable": "0",
      "expense_markup": "0.00",
      "expense_invoice_id": null,
      "expense_invoice_item_id": null,
      "expense_import_key": null,
      "expense_paid_by": "0",
      "expense_reimbursement_id": null,
      "expense_reconciliation_id": "3"
    }
  ]
}
```

### Example: A month

```request
{
  "from": "2026-11-01",
  "to": "2026-11-30",
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 18,
  "data": [
    {
      "expense_id": "36",
      "expense_description": "Backup storage and licensing for Blackburn and Meyer LLP",
      "expense_amount": "101.00",
      "expense_tax_id": "0",
      "expense_tax_amount": "0.00",
      "expense_currency_code": "USD",
      "expense_date": "2026-11-14",
      "expense_reference": "INV-1699FAC5",
      "expense_payment_method": "ACH",
      "expense_receipt": null,
      "expense_created_at": "2026-11-14 16:45:00",
      "expense_updated_at": null,
      "expense_archived_at": null,
      "expense_created_by": "0",
      "expense_vendor_id": "4",
      "expense_client_id": "3",
      "expense_category_id": "98",
      "expense_account_id": "2",
      "expense_refund_of_id": null,
      "expense_recurring_expense_id": null,
      "expense_billable": "1",
      "expense_markup": "15.00",
      "expense_invoice_id": null,
      "expense_invoice_item_id": null,
      "expense_import_key": null,
      "expense_paid_by": "0",
      "expense_reimbursement_id": null,
      "expense_reconciliation_id": "24"
    },
    {
      "expense_id": "57",
      "expense_description": "Backup storage and licensing for Sinclair Property Group",
      "expense_amount": "73.00",
      "expense_tax_id": "0",
      "expense_tax_amount": "0.00",
      "expense_currency_code": "USD",
      "expense_date": "2026-11-14",
      "expense_reference": "INV-4C099C5C",
      "expense_payment_method": "ACH",
      "expense_receipt": null,
      "expense_created_at": "2026-11-14 16:45:00",
      "expense_updated_at": null,
      "expense_archived_at": null,
      "expense_created_by": "0",
      "expense_vendor_id": "5",
      "expense_client_id": "5",
      "expense_category_id": "98",
      "expense_account_id": "2",
      "expense_refund_of_id": null,
      "expense_recurring_expense_id": null,
      "expense_billable": "1",
      "expense_markup": "15.00",
      "expense_invoice_id": null,
      "expense_invoice_item_id": null,
      "expense_import_key": null,
      "expense_paid_by": "0",
      "expense_reimbursement_id": null,
      "expense_reconciliation_id": "24"
    }
  ]
}
```

## POST create.php - Record an expense

Needs: Modify on Financial

Records an expense. A receipt is added in ITFlow.

| Field | Type | Notes |
|---|---|---|
| `expense_date` | date, required | The day it was paid |
| `expense_amount` | number, required | How much |
| `expense_vendor_id` | id, required | One of your [vendors](/api/vendors) |
| `expense_category_id` | id, required | An expense [category](/api/categories/read) |
| `expense_account_id` | id, required | The [account](/api/accounts) it was paid from - or `personal`, with `expense_paid_by` |
| `client_id` | id | The client it was for. Leave it out for overhead. |
| `expense_description` | long text | What it was |
| `expense_reference` | text | A receipt or bill number |
| `expense_payment_method` | text | One of your [payment methods](/admin/billing#payment-methods) |
| `expense_tax_id` | id | The [tax](/api/taxes) included in it. With a rate and no amount, the amount is worked out. |
| `expense_tax_amount` | number | How much of it is tax |
| `expense_billable` | yes or no | `1` to bill it on to the client |
| `expense_markup` | number | The markup to bill it on with, as a percent |
| `expense_refund_of_id` | id | Records money back on that expense, as Refund does |
| `expense_paid_by` | id | With `personal`, the [agent](/api/technicians) who paid it and is to be paid back |

It's checked as the expense window checks it - an amount, one of your vendors, categories and accounts - and a value that won't do is refused with `400` and why in `message`.

### Example: Example

```request
{
  "expense_date": "2026-12-10",
  "expense_amount": 64.18,
  "expense_vendor_id": 8,
  "expense_category_id": 98,
  "expense_account_id": 5,
  "client_id": 1,
  "expense_description": "Patch leads"
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 612
    }
  ]
}
```

## POST update.php - Update an expense

Needs: Modify on Financial

Changes an expense. Only what you send changes - its tax stays unless you send `expense_tax_id` or `expense_tax_amount`.

| Field | Type | Notes |
|---|---|---|
| `expense_id` | id, required | The expense |
| `client_id` | id, required | The expense's client, or `0` for overhead |
| `expense_client_id` | id | Moves it to another client, or to overhead with `0` |
| `expense_date` | date | The day it was paid |
| `expense_amount` | number | How much |
| `expense_vendor_id` | id | One of your [vendors](/api/vendors) |
| `expense_category_id` | id | An expense [category](/api/categories/read) |
| `expense_account_id` | id | The [account](/api/accounts) it was paid from - or `personal`, with `expense_paid_by` |
| `expense_description` | long text | What it was |
| `expense_reference` | text | A receipt or bill number |
| `expense_payment_method` | text | One of your [payment methods](/admin/billing#payment-methods) |
| `expense_tax_id` | id | The [tax](/api/taxes) included in it. With a rate and no amount, the amount is worked out. |
| `expense_tax_amount` | number | How much of it is tax |
| `expense_billable` | yes or no | `1` to bill it on to the client |
| `expense_markup` | number | The markup to bill it on with, as a percent |
| `expense_paid_by` | id | With `personal`, the [agent](/api/technicians) who paid it and is to be paid back |

### Example: Example

```request
{
  "expense_id": 610,
  "client_id": 1,
  "expense_reference": "R-20418"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete an expense

Needs: Full on Financial

Deletes an expense. Its receipt goes with it.

| Field | Type | Notes |
|---|---|---|
| `expense_id` | id, required | The expense |
| `client_id` | id, required | The expense's client, or `0` for overhead |

### Example: Example

```request
{
  "expense_id": 610,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
