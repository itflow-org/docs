---
title: Recurring expenses
description: Bills that come round, such as hosting each month or a domain each year.
---

Each is recorded as an [expense](/api/expenses) on its date by the nightly run. See [Recurring expenses](/finance/recurring-expenses).

## GET read.php - List recurring expenses

Needs: Read on Financial

Lists recurring expenses, soonest first, or gets one. `recurring_expense_status` is `1` while it runs and `0` once paused or ended.

| Parameter | Type | Notes |
|---|---|---|
| `recurring_expense_id` | id | Just this one |
| `client_id` | id | Just this client's. `0` for the business's own. |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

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
  "total": 5,
  "data": [
    {
      "recurring_expense_id": "5",
      "recurring_expense_frequency": "month",
      "recurring_expense_anchor_day": "5",
      "recurring_expense_last_sent": null,
      "recurring_expense_next_date": "2026-10-05",
      "recurring_expense_end_date": null,
      "recurring_expense_status": "1",
      "recurring_expense_description": "Status page",
      "recurring_expense_amount": "49.00",
      "recurring_expense_tax_id": "0",
      "recurring_expense_tax_amount": "0.00",
      "recurring_expense_payment_method": null,
      "recurring_expense_reference": "",
      "recurring_expense_currency_code": "USD",
      "recurring_expense_created_at": "2026-12-23 12:38:08",
      "recurring_expense_updated_at": "2026-12-23 17:38:08",
      "recurring_expense_archived_at": null,
      "recurring_expense_vendor_id": "8",
      "recurring_expense_client_id": "0",
      "recurring_expense_category_id": "98",
      "recurring_expense_account_id": "2",
      "recurring_expense_billable": "0",
      "recurring_expense_markup": "0.00",
      "recurring_expense_recurring_invoice_id": null,
      "vendor_name": "Three Rivers Colocation",
      "category_name": "Cloud and Hosting",
      "account_name": "Operating Checking",
      "client_name": null
    },
    {
      "recurring_expense_id": "1",
      "recurring_expense_frequency": "month",
      "recurring_expense_anchor_day": "1",
      "recurring_expense_last_sent": "2026-12-01",
      "recurring_expense_next_date": "2027-01-01",
      "recurring_expense_end_date": null,
      "recurring_expense_status": "1",
      "recurring_expense_description": "Office rent",
      "recurring_expense_amount": "1850.00",
      "recurring_expense_tax_id": "0",
      "recurring_expense_tax_amount": "0.00",
      "recurring_expense_payment_method": "ACH",
      "recurring_expense_reference": "STANDING-823110",
      "recurring_expense_currency_code": "USD",
      "recurring_expense_created_at": "2024-12-01 09:00:00",
      "recurring_expense_updated_at": null,
      "recurring_expense_archived_at": null,
      "recurring_expense_vendor_id": "12",
      "recurring_expense_client_id": "0",
      "recurring_expense_category_id": "109",
      "recurring_expense_account_id": "2",
      "recurring_expense_billable": "0",
      "recurring_expense_markup": "0.00",
      "recurring_expense_recurring_invoice_id": null,
      "vendor_name": "Monongahela Property Group",
      "category_name": "Rent and Utilities",
      "account_name": "Operating Checking",
      "client_name": null
    }
  ]
}
```

## POST create.php - Create a recurring expense

Needs: Modify on Financial

Makes a recurring expense.

| Field | Type | Notes |
|---|---|---|
| `recurring_expense_vendor_id` | id, required | One of your [vendors](/api/vendors) |
| `recurring_expense_amount` | number, required | How much, each time |
| `recurring_expense_frequency` | choice: month, quarter, year, required | `month`, `quarter` or `year` |
| `recurring_expense_next_date` | date, required | The first one. A moved date is the day it keeps to from then. |
| `recurring_expense_account_id` | id, required | The [account](/api/accounts) it's paid from |
| `recurring_expense_category_id` | id, required | An expense [category](/api/categories) |
| `recurring_expense_end_date` | date | The last day it runs |
| `recurring_expense_client_id` | id | The client it's for |
| `recurring_expense_billing` | choice: bill, covered, none | `bill` to the client, at a markup, `covered` by one of the client's recurring invoices, or `none` |
| `recurring_expense_tax_id` | id | The [tax](/api/taxes) in it |
| `recurring_expense_tax_amount` | number | How much of it is tax |
| `recurring_expense_payment_method` | text | One of your [payment methods](/admin/billing#payment-methods) |
| `recurring_expense_reference` | text | An account or bill number |
| `recurring_expense_description` | long text | What it's for |
| `recurring_expense_markup` | number | With `bill`, the markup as a percent |
| `recurring_expense_recurring_invoice_id` | id | With `covered`, the client's [recurring invoice](/api/recurring_invoices) |

### Example: Example

```request
{
  "recurring_expense_vendor_id": 8,
  "recurring_expense_amount": 49,
  "recurring_expense_frequency": "month",
  "recurring_expense_next_date": "2027-01-05",
  "recurring_expense_account_id": 2,
  "recurring_expense_category_id": 98,
  "recurring_expense_description": "Status page"
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 6
    }
  ]
}
```

## POST update.php - Update a recurring expense

Needs: Modify on Financial

Changes a recurring expense. Only what you send changes - its tax included.

| Field | Type | Notes |
|---|---|---|
| `recurring_expense_id` | id, required | The recurring expense |
| `client_id` | id | Its client, or `0` for the business's own. Needed when the key's agent can see only some clients. |
| `recurring_expense_vendor_id` | id | One of your [vendors](/api/vendors) |
| `recurring_expense_amount` | number | How much, each time |
| `recurring_expense_frequency` | choice: month, quarter, year | `month`, `quarter` or `year` |
| `recurring_expense_next_date` | date | The first one. A moved date is the day it keeps to from then. |
| `recurring_expense_account_id` | id | The [account](/api/accounts) it's paid from |
| `recurring_expense_category_id` | id | An expense [category](/api/categories) |
| `recurring_expense_end_date` | date | The last day it runs |
| `recurring_expense_client_id` | id | The client it's for |
| `recurring_expense_billing` | choice: bill, covered, none | `bill` to the client, at a markup, `covered` by one of the client's recurring invoices, or `none` |
| `recurring_expense_tax_id` | id | The [tax](/api/taxes) in it |
| `recurring_expense_tax_amount` | number | How much of it is tax |
| `recurring_expense_payment_method` | text | One of your [payment methods](/admin/billing#payment-methods) |
| `recurring_expense_reference` | text | An account or bill number |
| `recurring_expense_description` | long text | What it's for |
| `recurring_expense_markup` | number | With `bill`, the markup as a percent |
| `recurring_expense_recurring_invoice_id` | id | With `covered`, the client's [recurring invoice](/api/recurring_invoices) |

### Example: Example

```request
{
  "recurring_expense_id": 1,
  "client_id": 0,
  "recurring_expense_amount": 52
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST status.php - Pause or resume

Needs: Modify on Financial

Pauses a recurring expense, or resumes it. One that has ended runs again only once its end date is moved. Resumed with its next date long past, the answer's `message` says to record the missed runs or move it on.

| Field | Type | Notes |
|---|---|---|
| `recurring_expense_id` | id, required | The recurring expense |
| `client_id` | id | Its client, or `0` for the business's own. Needed when the key's agent can see only some clients. |
| `status` | choice: 0, 1, required | `0` pauses it, `1` resumes it |

### Example: Pause

```request
{
  "recurring_expense_id": 1,
  "client_id": 0,
  "status": 0
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST record.php - Record it now

Needs: Modify on Financial

Records its next run now, as **Record Now** does. The answer has `expense_id`, and `next_date` - `null` once it has ended.

| Field | Type | Notes |
|---|---|---|
| `recurring_expense_id` | id, required | The recurring expense |
| `client_id` | id | Its client, or `0` for the business's own. Needed when the key's agent can see only some clients. |
| `run` | date | The run due on this day, which is recorded once however often it's asked for |

### Example: Example

```request
{
  "recurring_expense_id": 1,
  "client_id": 0
}
```

```response 200
{
  "expense_id": 612,
  "next_date": "2027-02-01",
  "success": "True",
  "count": 1
}
```

## POST move_on.php - Skip missed runs

Needs: Modify on Financial

Skips the runs it missed without recording them. The answer has `next_date`.

| Field | Type | Notes |
|---|---|---|
| `recurring_expense_id` | id, required | The recurring expense |
| `client_id` | id | Its client, or `0` for the business's own. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "recurring_expense_id": 5,
  "client_id": 0
}
```

```response 200
{
  "next_date": "2027-01-05",
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a recurring expense

Needs: Full on Financial

Deletes a recurring expense. The expenses it recorded stay.

| Field | Type | Notes |
|---|---|---|
| `recurring_expense_id` | id, required | The recurring expense |
| `client_id` | id | Its client, or `0` for the business's own. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "recurring_expense_id": 5,
  "client_id": 0
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
