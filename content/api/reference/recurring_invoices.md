---
title: Recurring invoices
description: Invoices made on a schedule.
---

Your [own company's client record](/clients/clients#your-company) isn't billed: a new recurring invoice for it is refused with `403`.

## GET read.php - List recurring invoices

Needs: Read on Sales

Lists recurring invoices, or gets one with its lines.

| Parameter | Type | Notes |
|---|---|---|
| `recurring_invoice_id` | id | Just this one, with its lines as `items` |
| `client_id` | id | Just this client's |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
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
  "total": 19,
  "data": [
    {
      "recurring_invoice_id": "1",
      "recurring_invoice_prefix": "REC-",
      "recurring_invoice_number": "1",
      "recurring_invoice_scope": "Monthly managed services agreement",
      "recurring_invoice_frequency": "month",
      "recurring_invoice_last_sent": "2026-12-01",
      "recurring_invoice_next_date": "2027-01-01",
      "recurring_invoice_anchor_day": "0",
      "recurring_invoice_lead_days": "0",
      "recurring_invoice_due_mode": "terms",
      "recurring_invoice_status": "1",
      "recurring_invoice_paused_until": null,
      "recurring_invoice_discount_amount": "0.00",
      "recurring_invoice_discount_percent": null,
      "recurring_invoice_amount": "3391.00",
      "recurring_invoice_currency_code": "USD",
      "recurring_invoice_note": "Billed on the first of each month in advance. Out of scope work is billed separately at the agreed rate.",
      "recurring_invoice_offer_autopay": "1",
      "recurring_invoice_created_at": "2024-12-01 09:30:00",
      "recurring_invoice_updated_at": "2026-12-23 12:38:08",
      "recurring_invoice_archived_at": null,
      "recurring_invoice_category_id": "15",
      "recurring_invoice_quote_id": "0",
      "recurring_invoice_client_id": "1"
    },
    {
      "recurring_invoice_id": "2",
      "recurring_invoice_prefix": "REC-",
      "recurring_invoice_number": "2",
      "recurring_invoice_scope": "Monthly managed services agreement",
      "recurring_invoice_frequency": "month",
      "recurring_invoice_last_sent": "2026-12-01",
      "recurring_invoice_next_date": "2027-01-01",
      "recurring_invoice_anchor_day": "0",
      "recurring_invoice_lead_days": "0",
      "recurring_invoice_due_mode": "terms",
      "recurring_invoice_status": "1",
      "recurring_invoice_paused_until": null,
      "recurring_invoice_discount_amount": "0.00",
      "recurring_invoice_discount_percent": null,
      "recurring_invoice_amount": "5502.00",
      "recurring_invoice_currency_code": "USD",
      "recurring_invoice_note": "Billed on the first of each month in advance. Out of scope work is billed separately at the agreed rate.",
      "recurring_invoice_offer_autopay": "1",
      "recurring_invoice_created_at": "2024-12-01 09:30:00",
      "recurring_invoice_updated_at": null,
      "recurring_invoice_archived_at": null,
      "recurring_invoice_category_id": "15",
      "recurring_invoice_quote_id": "0",
      "recurring_invoice_client_id": "2"
    }
  ]
}
```

### Example: One, with its lines

```request
{
  "recurring_invoice_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "recurring_invoice_id": "1",
      "recurring_invoice_prefix": "REC-",
      "recurring_invoice_number": "1",
      "recurring_invoice_scope": "Monthly managed services agreement",
      "recurring_invoice_frequency": "month",
      "recurring_invoice_last_sent": "2026-12-01",
      "recurring_invoice_next_date": "2027-01-01",
      "recurring_invoice_anchor_day": "0",
      "recurring_invoice_lead_days": "0",
      "recurring_invoice_due_mode": "terms",
      "recurring_invoice_status": "1",
      "recurring_invoice_paused_until": null,
      "recurring_invoice_discount_amount": "0.00",
      "recurring_invoice_discount_percent": null,
      "recurring_invoice_amount": "3391.00",
      "recurring_invoice_currency_code": "USD",
      "recurring_invoice_note": "Billed on the first of each month in advance. Out of scope work is billed separately at the agreed rate.",
      "recurring_invoice_offer_autopay": "1",
      "recurring_invoice_created_at": "2024-12-01 09:30:00",
      "recurring_invoice_updated_at": "2026-12-23 12:38:08",
      "recurring_invoice_archived_at": null,
      "recurring_invoice_category_id": "15",
      "recurring_invoice_quote_id": "0",
      "recurring_invoice_client_id": "1",
      "items": [
        {
          "item_id": "1",
          "item_name": "Managed Services - Per User",
          "item_description": "Monitoring, patching, endpoint protection and remote support",
          "item_quantity": "26.00",
          "item_price": "89.00",
          "item_subtotal": "2314.00",
          "item_tax": "0.00",
          "item_total": "2314.00",
          "item_order": "1",
          "item_tax_id": "0",
          "item_product_id": "0",
          "item_created_at": "2024-12-01 09:30:00",
          "tax_name": null,
          "tax_percent": null,
          "item_seat_source": null,
          "item_seat_filter": null,
          "item_seat_minimum": "0.00",
          "item_minimum": null
        },
        {
          "item_id": "2",
          "item_name": "Managed Services - Per Server",
          "item_description": "Server monitoring, patching and backup verification",
          "item_quantity": "2.00",
          "item_price": "145.00",
          "item_subtotal": "290.00",
          "item_tax": "0.00",
          "item_total": "290.00",
          "item_order": "2",
          "item_tax_id": "0",
          "item_product_id": "0",
          "item_created_at": "2024-12-01 09:30:00",
          "tax_name": null,
          "tax_percent": null,
          "item_seat_source": null,
          "item_seat_filter": null,
          "item_seat_minimum": "0.00",
          "item_minimum": null
        },
        {
          "item_id": "3",
          "item_name": "Microsoft 365 Business Premium",
          "item_description": "Per user license, resold and managed",
          "item_quantity": "26.00",
          "item_price": "22.00",
          "item_subtotal": "572.00",
          "item_tax": "0.00",
          "item_total": "572.00",
          "item_order": "3",
          "item_tax_id": "0",
          "item_product_id": "0",
          "item_created_at": "2024-12-01 09:30:00",
          "tax_name": null,
          "tax_percent": null,
          "item_seat_source": null,
          "item_seat_filter": null,
          "item_seat_minimum": "0.00",
          "item_minimum": null
        },
        {
          "item_id": "4",
          "item_name": "Cloud Backup",
          "item_description": "Offsite backup with monthly test restore",
          "item_quantity": "2.00",
          "item_price": "65.00",
          "item_subtotal": "130.00",
          "item_tax": "0.00",
          "item_total": "130.00",
          "item_order": "4",
          "item_tax_id": "0",
          "item_product_id": "0",
          "item_created_at": "2024-12-01 09:30:00",
          "tax_name": null,
          "tax_percent": null,
          "item_seat_source": null,
          "item_seat_filter": null,
          "item_seat_minimum": "0.00",
          "item_minimum": null
        },
        {
          "item_id": "5",
          "item_name": "Web Hosting - Standard",
          "item_description": "Practice website hosting with TLS and nightly backup",
          "item_quantity": "1.00",
          "item_price": "25.00",
          "item_subtotal": "25.00",
          "item_tax": "0.00",
          "item_total": "25.00",
          "item_order": "5",
          "item_tax_id": "0",
          "item_product_id": "3",
          "item_created_at": "2024-12-01 09:30:00",
          "tax_name": null,
          "tax_percent": null,
          "item_seat_source": null,
          "item_seat_filter": null,
          "item_seat_minimum": "0.00",
          "item_minimum": null
        },
        {
          "item_id": "85",
          "item_name": "Endpoint backup",
          "item_description": "",
          "item_quantity": "10.00",
          "item_price": "6.00",
          "item_subtotal": "60.00",
          "item_tax": "0.00",
          "item_total": "60.00",
          "item_order": "6",
          "item_tax_id": "0",
          "item_product_id": "0",
          "item_created_at": "2026-12-23 12:38:08",
          "tax_name": null,
          "tax_percent": null,
          "item_seat_source": null,
          "item_seat_filter": null,
          "item_seat_minimum": "0.00",
          "item_minimum": null
        }
      ]
    }
  ]
}
```

## POST create.php - Create a recurring invoice

Needs: Modify on Sales

Makes a recurring invoice.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `items` | JSON, required | Its lines, 1 to 100. Each is a `product_id` - its name, description and price unless you send them - or a `name` and `price`; with `qty` (1 if left out), `description`, and `tax_id`: a tax's id, or `default` for the client's usual rate. |
| `frequency` | choice: month, quarter, year | `month` (the default), `quarter` or `year` |
| `start_date` | date | Its first run, as `2026-11-05`. Today if you leave it out. |
| `scope` | text | What it's for, shown on each invoice |
| `note` | long text | The note each invoice carries |
| `category_id` | id | An income [category](/api/categories) |
| `discount` | number | An amount off each one |
| `discount_percent` | number | Or a [percentage](/billing/invoices#percent) of the lines off each one, in its place |
| `invoice_now` | yes or no | `1` makes the first invoice now, in place of the run on `start_date` - the next is a period later. It's emailed to the client's primary and billing contacts while outgoing mail is set up, and marked Sent either way, so it can be paid from its link. |

It's made in the client's currency, as a recurring invoice in ITFlow is. A client, date, product or line that won't do is refused with `400` and why in `message`.

`invoice.url` is where the client views and pays it - put it behind a Pay button. To have a ticket wait for that invoice to be paid, raise it with `ticket_invoice_id` - see [Tickets](/api/tickets/create).

### Example: Starts later

```request
{
  "client_id": 1,
  "items": [
    {
      "name": "Server backup",
      "qty": 2,
      "price": 45,
      "tax_id": 0
    }
  ],
  "frequency": "month",
  "start_date": "2027-01-01",
  "scope": "Backup monitoring"
}
```

```response 200
{
  "recurring_invoice_reference": "REC-20",
  "amount": 90,
  "next_date": "2027-01-01",
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 20
    }
  ]
}
```

### Example: First invoice now

```request
{
  "client_id": 1,
  "items": [
    {
      "name": "Website hosting",
      "price": 25
    }
  ],
  "scope": "Website hosting",
  "invoice_now": 1
}
```

```response 200
{
  "recurring_invoice_reference": "REC-20",
  "amount": 25,
  "invoice": {
    "invoice_id": 472,
    "reference": "INV-472",
    "amount": 25,
    "currency": "USD",
    "due": "2027-01-07",
    "status": "Sent",
    "url": "https://itflow.example.com/guest/guest_view_invoice.php?invoice_id=472&url_key=0USULzcvY9h5eKZeGXmsUdGSqQPf5Js5",
    "emailed_to": [
      "Marla Whitfield (mwhitfield@ravenwooddental.example)",
      "Dana Prescott (dprescott@ravenwooddental.example)"
    ]
  },
  "next_date": "2027-01-23",
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 20
    }
  ]
}
```

## POST update.php - Update a recurring invoice

Needs: Modify on Sales

Changes a recurring invoice. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `recurring_invoice_id` | id, required | The recurring invoice |
| `client_id` | id, required | The recurring invoice's client |
| `next_date` | date | Its next run. The day of the month it bills on moves with it. |
| `frequency` | choice: month, quarter, year | `month` (the default), `quarter` or `year` |
| `scope` | text | What it's for, shown on each invoice |
| `note` | long text | The note each invoice carries |
| `category_id` | id | An income [category](/api/categories) |
| `discount` | number | An amount off each one |
| `discount_percent` | number | Or a [percentage](/billing/invoices#percent) of the lines off each one, in its place |

Its lines change through [recurring invoice lines](/api/recurring_invoice_items).

### Example: Example

```request
{
  "recurring_invoice_id": 1,
  "client_id": 1,
  "scope": "Managed services"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST status.php - Pause or resume

Needs: Modify on Sales

Pauses a recurring invoice, or resumes it. Resumed with its next run already past, it won't run until `next_date` is moved on - the answer's `message` says so.

| Field | Type | Notes |
|---|---|---|
| `recurring_invoice_id` | id, required | The recurring invoice |
| `client_id` | id, required | The recurring invoice's client |
| `status` | choice: 0, 1, required | `0` pauses it, `1` resumes it |

### Example: Pause

```request
{
  "recurring_invoice_id": 1,
  "client_id": 1,
  "status": 0
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a recurring invoice

Needs: Full on Sales

Deletes a recurring invoice. Its lines, history and autopay go with it, and the invoices it made stay.

| Field | Type | Notes |
|---|---|---|
| `recurring_invoice_id` | id, required | The recurring invoice |
| `client_id` | id, required | The recurring invoice's client |

### Example: Example

```request
{
  "recurring_invoice_id": 19,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
