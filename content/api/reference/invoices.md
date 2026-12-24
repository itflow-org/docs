---
title: Invoices
description: Making, sending and cancelling invoices.
---

Your [own company's client record](/clients/clients#your-company) isn't billed: a new invoice for it is refused with `403`.

## GET read.php - List invoices

Needs: Read on Sales

Lists invoices, whatever their status, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `invoice_id` | id | Just this invoice |
| `client_id` | id | Just this client's invoices |
| `invoice_status` | list | `Draft`, `Sent`, `Viewed`, `Partial`, `Paid`, `Cancelled` or `Non-Billable` |
| `overdue` | yes or no | `1` for invoices past their due date that still wait on a payment, `0` for the rest |
| `from` | date | Dated on or after this day |
| `to` | date | Dated on or before this day |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

`invoice_status` takes several with commas between them, such as `Sent,Viewed,Partial`. An invoice that's late has no status of its own - it's still Sent, Viewed or Partial - so ask for `overdue`.

`invoice_amount` is its total. ITFlow works out the rest of the sums and adds them to each invoice:

| Field | Notes |
|---|---|
| `invoice_subtotal` | The total before tax |
| `invoice_tax` | The tax |
| `invoice_taxes` | The tax by each part of it, as on the invoice: a `name` and an `amount` |
| `invoice_tax_registrations` | The tax registration lines printed on the invoice |

Its lines are under [invoice lines](/api/invoice_items), and its payments under [payments](/api/payments).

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
  "total": 471,
  "data": [
    {
      "invoice_id": "1",
      "invoice_prefix": "INV-",
      "invoice_number": "1",
      "invoice_scope": "Managed services - December 2024",
      "invoice_status": "Paid",
      "invoice_date": "2024-12-01",
      "invoice_due": "2024-12-16",
      "invoice_discount_amount": "0.00",
      "invoice_discount_percent": null,
      "invoice_credit_amount": "0.00",
      "invoice_amount": "3331.00",
      "invoice_currency_code": "USD",
      "invoice_note": "Agreement billing for the month ahead.",
      "invoice_url_key": "qyF-m0R0OHzR656BixXVUSJVgtytJT4u",
      "invoice_created_at": "2024-12-01 06:05:00",
      "invoice_updated_at": null,
      "invoice_archived_at": null,
      "invoice_category_id": "15",
      "invoice_recurring_invoice_id": "1",
      "invoice_quote_id": "0",
      "invoice_client_id": "1",
      "invoice_subtotal": 3331,
      "invoice_tax": 0,
      "invoice_taxes": [],
      "invoice_tax_registrations": []
    },
    {
      "invoice_id": "2",
      "invoice_prefix": "INV-",
      "invoice_number": "2",
      "invoice_scope": "Managed services - January 2025",
      "invoice_status": "Paid",
      "invoice_date": "2025-01-01",
      "invoice_due": "2025-01-16",
      "invoice_discount_amount": "0.00",
      "invoice_discount_percent": null,
      "invoice_credit_amount": "0.00",
      "invoice_amount": "3331.00",
      "invoice_currency_code": "USD",
      "invoice_note": "Agreement billing for the month ahead.",
      "invoice_url_key": "b__LnhClGQZAq2_xx6jBU5vHay-ZDwJi",
      "invoice_created_at": "2025-01-01 06:05:00",
      "invoice_updated_at": null,
      "invoice_archived_at": null,
      "invoice_category_id": "15",
      "invoice_recurring_invoice_id": "1",
      "invoice_quote_id": "0",
      "invoice_client_id": "1",
      "invoice_subtotal": 3331,
      "invoice_tax": 0,
      "invoice_taxes": [],
      "invoice_tax_registrations": []
    }
  ]
}
```

### Example: One invoice

```request
{
  "invoice_id": 431
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "invoice_id": "431",
      "invoice_prefix": "INV-",
      "invoice_number": "431",
      "invoice_scope": "Managed services - July 2026",
      "invoice_status": "Partial",
      "invoice_date": "2026-07-01",
      "invoice_due": "2026-07-16",
      "invoice_discount_amount": "0.00",
      "invoice_discount_percent": null,
      "invoice_credit_amount": "0.00",
      "invoice_amount": "92.00",
      "invoice_currency_code": "USD",
      "invoice_note": "Agreement billing for the month ahead.",
      "invoice_url_key": "Kcvr2cJ8HbzQMUxMQDpjOThC8h_Dqht1",
      "invoice_created_at": "2026-07-01 06:05:00",
      "invoice_updated_at": null,
      "invoice_archived_at": null,
      "invoice_category_id": "15",
      "invoice_recurring_invoice_id": "17",
      "invoice_quote_id": "0",
      "invoice_client_id": "19",
      "invoice_subtotal": 92,
      "invoice_tax": 0,
      "invoice_taxes": [],
      "invoice_tax_registrations": []
    }
  ]
}
```

### Example: Overdue

```request
{
  "overdue": 1,
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 13,
  "data": [
    {
      "invoice_id": "49",
      "invoice_prefix": "INV-",
      "invoice_number": "49",
      "invoice_scope": "Managed services - July 2026",
      "invoice_status": "Partial",
      "invoice_date": "2026-07-01",
      "invoice_due": "2026-07-31",
      "invoice_discount_amount": "0.00",
      "invoice_discount_percent": null,
      "invoice_credit_amount": "0.00",
      "invoice_amount": "5502.00",
      "invoice_currency_code": "USD",
      "invoice_note": "Agreement billing for the month ahead.",
      "invoice_url_key": "13rkFTHQ1A4cXj8de4KPSr31QIqmyVwE",
      "invoice_created_at": "2026-07-01 06:05:00",
      "invoice_updated_at": null,
      "invoice_archived_at": null,
      "invoice_category_id": "15",
      "invoice_recurring_invoice_id": "2",
      "invoice_quote_id": "0",
      "invoice_client_id": "2",
      "invoice_subtotal": 5502,
      "invoice_tax": 0,
      "invoice_taxes": [],
      "invoice_tax_registrations": []
    },
    {
      "invoice_id": "165",
      "invoice_prefix": "INV-",
      "invoice_number": "165",
      "invoice_scope": "Managed services - July 2026",
      "invoice_status": "Partial",
      "invoice_date": "2026-07-01",
      "invoice_due": "2026-07-31",
      "invoice_discount_amount": "0.00",
      "invoice_discount_percent": null,
      "invoice_credit_amount": "0.00",
      "invoice_amount": "2677.00",
      "invoice_currency_code": "USD",
      "invoice_note": "Agreement billing for the month ahead.",
      "invoice_url_key": "vAxI0iAXpnkcDWpytagxZ9bAI_jw0tHW",
      "invoice_created_at": "2026-07-01 06:05:00",
      "invoice_updated_at": null,
      "invoice_archived_at": null,
      "invoice_category_id": "15",
      "invoice_recurring_invoice_id": "6",
      "invoice_quote_id": "0",
      "invoice_client_id": "7",
      "invoice_subtotal": 2677,
      "invoice_tax": 0,
      "invoice_taxes": [],
      "invoice_tax_registrations": []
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
  "total": 23,
  "data": [
    {
      "invoice_id": "24",
      "invoice_prefix": "INV-",
      "invoice_number": "24",
      "invoice_scope": "Managed services - November 2026",
      "invoice_status": "Paid",
      "invoice_date": "2026-11-01",
      "invoice_due": "2026-11-16",
      "invoice_discount_amount": "0.00",
      "invoice_discount_percent": null,
      "invoice_credit_amount": "0.00",
      "invoice_amount": "3331.00",
      "invoice_currency_code": "USD",
      "invoice_note": "Agreement billing for the month ahead.",
      "invoice_url_key": "mcRO6mecH-1AGMfq17cqlhZ1SrfODgQO",
      "invoice_created_at": "2026-11-01 06:05:00",
      "invoice_updated_at": null,
      "invoice_archived_at": null,
      "invoice_category_id": "15",
      "invoice_recurring_invoice_id": "1",
      "invoice_quote_id": "0",
      "invoice_client_id": "1",
      "invoice_subtotal": 3331,
      "invoice_tax": 0,
      "invoice_taxes": [],
      "invoice_tax_registrations": []
    },
    {
      "invoice_id": "53",
      "invoice_prefix": "INV-",
      "invoice_number": "53",
      "invoice_scope": "Managed services - November 2026",
      "invoice_status": "Paid",
      "invoice_date": "2026-11-01",
      "invoice_due": "2026-12-01",
      "invoice_discount_amount": "0.00",
      "invoice_discount_percent": null,
      "invoice_credit_amount": "0.00",
      "invoice_amount": "5502.00",
      "invoice_currency_code": "USD",
      "invoice_note": "Agreement billing for the month ahead.",
      "invoice_url_key": "VnRkPZEwCYdHhn0oHiWiVEl7e78uMGcd",
      "invoice_created_at": "2026-11-01 06:05:00",
      "invoice_updated_at": null,
      "invoice_archived_at": null,
      "invoice_category_id": "15",
      "invoice_recurring_invoice_id": "2",
      "invoice_quote_id": "0",
      "invoice_client_id": "2",
      "invoice_subtotal": 5502,
      "invoice_tax": 0,
      "invoice_taxes": [],
      "invoice_tax_registrations": []
    }
  ]
}
```

## POST create.php - Create an invoice

Needs: Modify on Sales

Makes a draft invoice.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `date` | date | Its date, as `2026-11-05`. Today if you leave it out. It's due on the client's terms from then. |
| `scope` | text | What it's for |
| `category_id` | id | An income [category](/api/categories/read) |
| `discount` | number | An amount off it |
| `discount_percent` | number | Or a [percentage](/billing/invoices#percent) of the lines off it, in its place - 10 for 10% |
| `note` | long text | The note it carries |
| `items` | JSON | Its lines, up to 100. Each is a `product_id` - its name, description and price unless you send them - or a `name` and `price`; with `qty` (1 if left out), `description`, and `tax_id`: a tax's id, or `default` for the client's usual rate. A product whose stock is tracked has to have enough on the shelf. |

It's made as New Invoice makes one - the next number, in your company's currency - and stays a draft until it's sent. A client, date or line that won't do is refused with `400` and why in `message`.

`url` is where the client views and pays it, once it's sent.

### Example: Example

```request
{
  "client_id": 1,
  "scope": "Workstation replacement",
  "items": [
    {
      "name": "Dell OptiPlex 7020",
      "qty": 2,
      "price": 899,
      "tax_id": "default"
    },
    {
      "name": "Setup",
      "qty": 3,
      "price": 145,
      "tax_id": 0
    }
  ]
}
```

```response 200
{
  "invoice_reference": "INV-472",
  "amount": 2358.86,
  "url": "https://itflow.example.com/guest/guest_view_invoice.php?invoice_id=472&url_key=2rM4xiKa1JeOGSPylKjjd41qdSzIJ4gy",
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 472
    }
  ]
}
```

## POST update.php - Update an invoice

Needs: Modify on Sales

Changes an invoice. Only what you send changes, and the total follows the discount.

| Field | Type | Notes |
|---|---|---|
| `invoice_id` | id, required | The invoice |
| `client_id` | id, required | The invoice's client |
| `due` | date | When it's due |
| `date` | date | Its date, as `2026-11-05`. Today if you leave it out. It's due on the client's terms from then. |
| `scope` | text | What it's for |
| `category_id` | id | An income [category](/api/categories/read) |
| `discount` | number | An amount off it |
| `discount_percent` | number | Or a [percentage](/billing/invoices#percent) of the lines off it, in its place - 10 for 10% |
| `note` | long text | The note it carries |

`discount` replaces a percentage, and `discount_percent` an amount - `0` for no discount. Its lines change through [invoice lines](/api/invoice_items).

### Example: Example

```request
{
  "invoice_id": 471,
  "client_id": 1,
  "scope": "Workstations and setup",
  "discount": 50
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST send.php - Email an invoice

Needs: Modify on Sales

Emails an invoice to the client, with its link to view and pay it.

| Field | Type | Notes |
|---|---|---|
| `invoice_id` | id, required | The invoice |
| `client_id` | id | The invoice's client. Needed when the key's agent can see only some clients. |
| `contact_ids` | ids | The client's contacts to email, as a list. Left out, its primary and billing contacts. |
| `kind` | choice: invoice, reminder | `invoice`, the default, or `reminder` - a reminder of what is still owed on one already sent |
| `note` | long text | A note at the top of the email |
| `attach_pdf` | yes or no | `1` to attach the PDF, `0` not to. Left out, as [Invoices and billing](/admin/billing#reminders-and-statements) is set. |

It goes as Send does in ITFlow, from your billing address, with the invoice's link to view and pay it. A draft becomes Sent; anything further along keeps its status. Those of the contacts who agreed to texts get its link by text too, when [text messaging](/admin/text-messaging) is set up. A cancelled or non-billable invoice isn't sent.

### Example: Example

```request
{
  "invoice_id": 471,
  "client_id": 1,
  "note": "Thanks for having us out on Friday."
}
```

```response 200
{
  "emailed_to": [
    "Marla Whitfield (mwhitfield@ravenwooddental.example)",
    "Dana Prescott (dprescott@ravenwooddental.example)"
  ],
  "status": "Sent",
  "url": "https://itflow.example.com/guest/guest_view_invoice.php?invoice_id=471&url_key=U6-6edzBW0ONvHyoXW2pbSdGt2EjYJ60",
  "success": "True",
  "count": 1
}
```

## POST mark_sent.php - Mark as sent

Needs: Modify on Sales

Marks a draft as sent some other way. Nobody is emailed.

| Field | Type | Notes |
|---|---|---|
| `invoice_id` | id, required | The invoice |
| `client_id` | id, required | The invoice's client |
| `sent_method` | choice: Sent by Snail Mail, Sent by Email Client, Hand Delivered, Sent by Fax, Sent by Courier, Shared Guest Link, Other, required | How it went |
| `note` | long text | A note for its history |

### Example: Example

```request
{
  "invoice_id": 471,
  "client_id": 1,
  "sent_method": "Hand Delivered"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST cancel.php - Cancel an invoice

Needs: Modify on Sales

Marks an invoice Cancelled. It stays, and what it took off the shelf goes back.

| Field | Type | Notes |
|---|---|---|
| `invoice_id` | id, required | The invoice |
| `client_id` | id, required | The invoice's client |

### Example: Example

```request
{
  "invoice_id": 471,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete an invoice

Needs: Full on Sales

Deletes an invoice. Its lines, history and payments go with it, what it took off the shelf goes back, and the tickets, expenses and trips billed on it are to bill again.

| Field | Type | Notes |
|---|---|---|
| `invoice_id` | id, required | The invoice |
| `client_id` | id, required | The invoice's client |

Once a payment on it has cleared on a [reconciled statement](/finance/reconciling), it can't be deleted - [cancel](/api/invoices/cancel) it instead.

### Example: Example

```request
{
  "invoice_id": 471,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
