---
title: Quotes
description: Quotes, the client's answer, and turning them into invoices.
---

Your [own company's client record](/clients/clients#your-company) isn't billed: a new quote for it is refused with `403`.

## GET read.php - List quotes

Needs: Read on Sales

Lists quotes, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `quote_id` | id | Just this quote |
| `client_id` | id | Just this client's quotes |
| `quote_status` | list | `Draft`, `Sent`, `Viewed`, `Accepted`, `Declined` or `Invoiced` |
| `from` | date | Dated on or after this day |
| `to` | date | Dated on or before this day |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

`quote_status` takes several with commas between them, such as `Sent,Viewed`.

Each comes with `quote_subtotal`, `quote_tax`, `quote_taxes` and `quote_tax_registrations`, as [invoices](/api/invoices/read) do. On a quote with monthly lines, those are for the one-time part, and `quote_monthly_amount` is the monthly total. Its lines are under [quote lines](/api/quote_items).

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
  "total": 85,
  "data": [
    {
      "quote_id": "1",
      "quote_prefix": "QUO-",
      "quote_number": "1",
      "quote_scope": "Workstation refresh - machines past five years old",
      "quote_status": "Invoiced",
      "quote_discount_amount": "0.00",
      "quote_discount_percent": null,
      "quote_date": "2024-12-09",
      "quote_expire": "2025-01-09",
      "quote_amount": "6119.75",
      "quote_monthly_amount": "0.00",
      "quote_currency_code": "USD",
      "quote_note": "Pricing held for 30 days. Lead times confirmed at time of order.",
      "quote_url_key": "JWUujmWsQFjamWrH4WFHxhwq4rL9Suwe",
      "quote_signed_name": null,
      "quote_signed_title": null,
      "quote_signed_at": null,
      "quote_signed_via": null,
      "quote_signed_contact_id": "0",
      "quote_signed_ip": null,
      "quote_signed_user_agent": null,
      "quote_signed_hash": "",
      "quote_created_at": "2024-12-09 11:20:00",
      "quote_updated_at": null,
      "quote_archived_at": null,
      "quote_category_id": "17",
      "quote_client_id": "1",
      "quote_subtotal": 5775,
      "quote_tax": 344.75,
      "quote_taxes": [
        {
          "name": "PA Sales Tax 6%",
          "amount": 295.5
        },
        {
          "name": "Allegheny County 1%",
          "amount": 49.25
        }
      ],
      "quote_tax_registrations": [
        "Allegheny County Sales Tax No. 75520193"
      ]
    },
    {
      "quote_id": "2",
      "quote_prefix": "QUO-",
      "quote_number": "2",
      "quote_scope": "Uninterruptible power supply for the comms rack",
      "quote_status": "Accepted",
      "quote_discount_amount": "0.00",
      "quote_discount_percent": null,
      "quote_date": "2025-05-09",
      "quote_expire": "2025-06-09",
      "quote_amount": "1312.95",
      "quote_monthly_amount": "0.00",
      "quote_currency_code": "USD",
      "quote_note": "Pricing held for 30 days. Lead times confirmed at time of order.",
      "quote_url_key": "wjkWaggBaSXZ6OqZpX4QQXVVOm7AD0Po",
      "quote_signed_name": null,
      "quote_signed_title": null,
      "quote_signed_at": null,
      "quote_signed_via": null,
      "quote_signed_contact_id": "0",
      "quote_signed_ip": null,
      "quote_signed_user_agent": null,
      "quote_signed_hash": "",
      "quote_created_at": "2025-05-09 11:20:00",
      "quote_updated_at": null,
      "quote_archived_at": null,
      "quote_category_id": "17",
      "quote_client_id": "1",
      "quote_subtotal": 1265,
      "quote_tax": 47.95,
      "quote_taxes": [
        {
          "name": "PA Sales Tax 6%",
          "amount": 41.1
        },
        {
          "name": "Allegheny County 1%",
          "amount": 6.85
        }
      ],
      "quote_tax_registrations": [
        "Allegheny County Sales Tax No. 75520193"
      ]
    }
  ]
}
```

### Example: One quote

```request
{
  "quote_id": 83
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "quote_id": "83",
      "quote_prefix": "QUO-",
      "quote_number": "83",
      "quote_scope": "Uninterruptible power supply for the comms rack",
      "quote_status": "Sent",
      "quote_discount_amount": "0.00",
      "quote_discount_percent": null,
      "quote_date": "2026-07-09",
      "quote_expire": "2026-08-09",
      "quote_amount": "1306.10",
      "quote_monthly_amount": "0.00",
      "quote_currency_code": "USD",
      "quote_note": "Pricing held for 30 days. Lead times confirmed at time of order.",
      "quote_url_key": "Uu6rQQEGM6g4Q_34tF8IKc9EvfQOL1ZY",
      "quote_signed_name": null,
      "quote_signed_title": null,
      "quote_signed_at": null,
      "quote_signed_via": null,
      "quote_signed_contact_id": "0",
      "quote_signed_ip": null,
      "quote_signed_user_agent": null,
      "quote_signed_hash": "",
      "quote_created_at": "2026-07-09 11:20:00",
      "quote_updated_at": null,
      "quote_archived_at": null,
      "quote_category_id": "17",
      "quote_client_id": "20",
      "quote_subtotal": 1265,
      "quote_tax": 41.1,
      "quote_taxes": [
        {
          "name": "PA Sales Tax 6%",
          "amount": 41.1
        }
      ],
      "quote_tax_registrations": [
        "PA Sales Tax No. 75520193"
      ]
    }
  ]
}
```

### Example: Waiting on an answer

```request
{
  "quote_status": "Sent, Viewed",
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 14,
  "data": [
    {
      "quote_id": "5",
      "quote_prefix": "QUO-",
      "quote_number": "5",
      "quote_scope": "Uninterruptible power supply for the comms rack",
      "quote_status": "Sent",
      "quote_discount_amount": "0.00",
      "quote_discount_percent": null,
      "quote_date": "2026-08-09",
      "quote_expire": "2026-09-09",
      "quote_amount": "1312.95",
      "quote_monthly_amount": "0.00",
      "quote_currency_code": "USD",
      "quote_note": "Pricing held for 30 days. Lead times confirmed at time of order.",
      "quote_url_key": "lJSclcEKzp7cu7Y5XVo5K8b7bsdmbQhr",
      "quote_signed_name": null,
      "quote_signed_title": null,
      "quote_signed_at": null,
      "quote_signed_via": null,
      "quote_signed_contact_id": "0",
      "quote_signed_ip": null,
      "quote_signed_user_agent": null,
      "quote_signed_hash": "",
      "quote_created_at": "2026-08-09 11:20:00",
      "quote_updated_at": null,
      "quote_archived_at": null,
      "quote_category_id": "17",
      "quote_client_id": "1",
      "quote_subtotal": 1265,
      "quote_tax": 47.95,
      "quote_taxes": [
        {
          "name": "PA Sales Tax 6%",
          "amount": 41.1
        },
        {
          "name": "Allegheny County 1%",
          "amount": 6.85
        }
      ],
      "quote_tax_registrations": [
        "Allegheny County Sales Tax No. 75520193"
      ]
    },
    {
      "quote_id": "15",
      "quote_prefix": "QUO-",
      "quote_number": "15",
      "quote_scope": "Workstation refresh - machines past five years old",
      "quote_status": "Sent",
      "quote_discount_amount": "0.00",
      "quote_discount_percent": null,
      "quote_date": "2026-09-09",
      "quote_expire": "2026-10-09",
      "quote_amount": "3671.85",
      "quote_monthly_amount": "0.00",
      "quote_currency_code": "USD",
      "quote_note": "Pricing held for 30 days. Lead times confirmed at time of order.",
      "quote_url_key": "gL7CZj0fqRYKnAjyI6oprd7V-yxNu5XO",
      "quote_signed_name": null,
      "quote_signed_title": null,
      "quote_signed_at": null,
      "quote_signed_via": null,
      "quote_signed_contact_id": "0",
      "quote_signed_ip": null,
      "quote_signed_user_agent": null,
      "quote_signed_hash": "",
      "quote_created_at": "2026-09-09 11:20:00",
      "quote_updated_at": null,
      "quote_archived_at": null,
      "quote_category_id": "17",
      "quote_client_id": "3",
      "quote_subtotal": 3465,
      "quote_tax": 206.85,
      "quote_taxes": [
        {
          "name": "PA Sales Tax 6%",
          "amount": 177.3
        },
        {
          "name": "Allegheny County 1%",
          "amount": 29.55
        }
      ],
      "quote_tax_registrations": [
        "Allegheny County Sales Tax No. 75520193"
      ]
    }
  ]
}
```

## POST create.php - Create a quote

Needs: Modify on Sales

Makes a draft quote.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `date` | date | Its date, as `2026-11-05`. Today if you leave it out. |
| `expire` | date | The day it runs out. 30 days on if you leave it out. |
| `scope` | text | What it's for |
| `category_id` | id | An income [category](/api/categories) |
| `discount` | number | An amount off it |
| `discount_percent` | number | Or a [percentage](/billing/invoices#percent) off, in its place - 10 for 10%. It comes off each part billed once, monthly, quarterly or yearly apart. |
| `note` | long text | The note it carries |
| `items` | JSON | Its lines, up to 100. Each is a `product_id` - its name, description and price unless you send them - or a `name` and `price`; with `qty` (1 if left out), `description`, `tax_id`: a tax's id, or `default` for the client's usual rate, and `frequency`: billed once if you leave it out, or `month`, `quarter` or `year`. |

It's made as New Quote makes one, and stays a draft until it's sent. The answer has `quote_reference`, `amount` and `url`, where the client views it and accepts or declines.

### Example: Example

```request
{
  "client_id": 1,
  "scope": "Phone system",
  "items": [
    {
      "name": "Desk phones",
      "qty": 12,
      "price": 139,
      "tax_id": "default"
    },
    {
      "name": "Phone service",
      "qty": 12,
      "price": 19,
      "tax_id": 0,
      "frequency": "month"
    }
  ]
}
```

```response 200
{
  "quote_reference": "QUO-86",
  "amount": 1784.76,
  "url": "https://itflow.example.com/guest/guest_view_quote.php?quote_id=86&url_key=Ij5jNelmwu-0A_qxyAdbVQ2v-Vj7a4Hi",
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 86
    }
  ]
}
```

## POST update.php - Update a quote

Needs: Modify on Sales

Changes a quote. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `quote_id` | id, required | The quote |
| `client_id` | id, required | The quote's client |
| `date` | date | Its date, as `2026-11-05`. Today if you leave it out. |
| `expire` | date | The day it runs out. 30 days on if you leave it out. |
| `scope` | text | What it's for |
| `category_id` | id | An income [category](/api/categories) |
| `discount` | number | An amount off it |
| `discount_percent` | number | Or a [percentage](/billing/invoices#percent) off, in its place - 10 for 10%. It comes off each part billed once, monthly, quarterly or yearly apart. |
| `note` | long text | The note it carries |

Its lines change through [quote lines](/api/quote_items).

### Example: Example

```request
{
  "quote_id": 85,
  "client_id": 1,
  "expire": "2027-02-28"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST send.php - Email a quote

Needs: Modify on Sales

Emails a quote, with its link to view and answer it. A draft becomes Sent.

| Field | Type | Notes |
|---|---|---|
| `quote_id` | id, required | The quote |
| `client_id` | id | The quote's client. Needed when the key's agent can see only some clients. |
| `contact_ids` | ids | The client's contacts to email, as a list. Left out, its primary contact. |
| `note` | long text | A note at the top of the email |
| `attach_pdf` | yes or no | `1` to attach the PDF, `0` not to. Left out, as [Invoices and billing](/admin/billing#reminders-and-statements) is set. |

The answer has `emailed_to`, `status` and `url`.

### Example: Example

```request
{
  "quote_id": 85,
  "client_id": 1
}
```

```response 200
{
  "emailed_to": [
    "Marla Whitfield (mwhitfield@ravenwooddental.example)"
  ],
  "status": "Sent",
  "url": "https://itflow.example.com/guest/guest_view_quote.php?quote_id=85&url_key=qlcd-sVytwc2dtblrOd1FOlCb95AKisY",
  "success": "True",
  "count": 1
}
```

## POST mark_sent.php - Mark as sent

Needs: Modify on Sales

Marks a draft as sent some other way. Nobody is emailed.

| Field | Type | Notes |
|---|---|---|
| `quote_id` | id, required | The quote |
| `client_id` | id, required | The quote's client |
| `sent_method` | choice: Sent by Snail Mail, Sent by Email Client, Hand Delivered, Sent by Fax, Sent by Courier, Shared Guest Link, Other, required | How it went |
| `note` | long text | A note for its history |

### Example: Example

```request
{
  "quote_id": 85,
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

## POST accept.php - Accept a quote

Needs: Modify on Sales

Records that the client accepted a quote, as the button on its page does - without a signature. A quote that's been invoiced keeps its answer.

| Field | Type | Notes |
|---|---|---|
| `quote_id` | id, required | The quote |
| `client_id` | id, required | The quote's client |

### Example: Example

```request
{
  "quote_id": 83,
  "client_id": 20
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST decline.php - Decline a quote

Needs: Modify on Sales

Records that the client declined a quote, as the button on its page does - without a signature. A quote that's been invoiced keeps its answer.

| Field | Type | Notes |
|---|---|---|
| `quote_id` | id, required | The quote |
| `client_id` | id, required | The quote's client |

### Example: Example

```request
{
  "quote_id": 83,
  "client_id": 20
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST invoice.php - Turn a quote into invoices

Needs: Modify on Sales

Turns an accepted quote into invoices, as Invoice does on its page. Its one-time lines go on a new draft invoice, and its lines billed each month, quarter or year on a recurring invoice for each.

| Field | Type | Notes |
|---|---|---|
| `quote_id` | id, required | The quote |
| `client_id` | id | The quote's client. Needed when the key's agent can see only some clients. |
| `date` | date | The invoice's date. Today if you leave it out. |
| `first_period` | yes or no | `1` puts the recurring lines on the invoice too, billing their first period now |
| `recurring` | JSON | Where each frequency's lines go: `{"month": {"to": 0, "start": "2026-12-01"}}`. `to` is `0` for a new recurring invoice - the default - or one of the client's billed as often. `start` is a new one's first run, the first of next month if you leave it out. |
| `ticket_covered` | yes or no | `1` when the quote's price covers the time on the ticket it was raised from - that ticket is billed on the invoice with it. Left out, its time stays to bill on its own. |

The quote becomes Invoiced. The answer has `invoice_id` - `0` when there were no one-time lines - `recurring_invoice_ids`, `references`, such as `["INV-477", "REC-20"]`, and `tickets_to_bill`, the quote's tickets whose time is still to bill.

### Example: Example

```request
{
  "quote_id": 80,
  "client_id": 20
}
```

```response 200
{
  "invoice_id": 472,
  "recurring_invoice_ids": [],
  "references": [
    "INV-472"
  ],
  "tickets_to_bill": [],
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a quote

Needs: Full on Sales

Deletes a quote. Its lines and history go with it, and invoices made from it no longer point at it.

| Field | Type | Notes |
|---|---|---|
| `quote_id` | id, required | The quote |
| `client_id` | id, required | The quote's client |

### Example: Example

```request
{
  "quote_id": 85,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
