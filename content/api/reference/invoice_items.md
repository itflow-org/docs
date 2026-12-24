---
title: Invoice lines
description: The lines on an invoice.
---

The invoice's totals are worked out again after each change. The lines of a paid, cancelled or non-billable invoice can't change.

## GET read.php - List lines

Needs: Read on Sales

Lists an invoice's lines, in their order, or gets one. Each comes with its tax rate's `tax_name` and `tax_percent`.

| Parameter | Type | Notes |
|---|---|---|
| `invoice_id` | id | This invoice's lines, in their order. You need this or `item_id`. |
| `item_id` | id | Just this line |
| `client_id` | id | Only if the invoice is this client's |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

### Example: An invoice's

```request
{
  "invoice_id": 431
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "data": [
    {
      "item_id": "1832",
      "item_name": "Web Hosting - Business",
      "item_description": "Two restaurant sites with menus and booking widget",
      "item_quantity": "1.00",
      "item_price": "65.00",
      "item_subtotal": "65.00",
      "item_tax": "0.00",
      "item_total": "65.00",
      "item_minimum": null,
      "item_order": "1",
      "item_created_at": "2026-07-01 06:05:00",
      "item_updated_at": null,
      "item_archived_at": null,
      "item_tax_id": "0",
      "item_product_id": "4",
      "item_invoice_id": "431",
      "tax_name": null,
      "tax_percent": null
    },
    {
      "item_id": "1833",
      "item_name": "Email Hosting - Per Mailbox",
      "item_description": "Management mailboxes",
      "item_quantity": "6.00",
      "item_price": "4.50",
      "item_subtotal": "27.00",
      "item_tax": "0.00",
      "item_total": "27.00",
      "item_minimum": null,
      "item_order": "2",
      "item_created_at": "2026-07-01 06:05:00",
      "item_updated_at": null,
      "item_archived_at": null,
      "item_tax_id": "0",
      "item_product_id": "5",
      "item_invoice_id": "431",
      "tax_name": null,
      "tax_percent": null
    }
  ]
}
```

## POST create.php - Add a line

Needs: Modify on Sales

Adds a line to an invoice.

| Field | Type | Notes |
|---|---|---|
| `invoice_id` | id, required | The invoice can't be paid already. |
| `name` | text, required | Up to 200 characters |
| `qty` | number, required | How many - more than 0 |
| `price` | number | The price of one |
| `description` | long text | What is under its name on the invoice |
| `tax_id` | id | A [tax rate](/api/taxes)'s id, `0` for no tax, or `default` for the rate the client - or the product - usually has |
| `product_id` | id | The [product](/api/products) it is. One whose stock is tracked has the quantity taken from stock, and the line is turned down if there isn't enough. |
| `item_order` | number | Where it goes among the lines |
| `client_id` | id | The invoice's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "invoice_id": 471,
  "name": "Onsite support",
  "qty": 1.5,
  "price": 145,
  "tax_id": 0,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 1951
    }
  ]
}
```

## POST update.php - Update a line

Needs: Modify on Sales

Changes a line. Only what you send changes. A tracked product's stock follows the line.

| Field | Type | Notes |
|---|---|---|
| `item_id` | id, required | The line |
| `client_id` | id | The invoice's client. Needed when the key's agent can see only some clients. |
| `name` | text | Up to 200 characters |
| `qty` | number | How many - more than 0 |
| `price` | number | The price of one |
| `description` | long text | What is under its name on the invoice |
| `tax_id` | id | A [tax rate](/api/taxes)'s id, `0` for no tax, or `default` for the rate the client - or the product - usually has |

### Example: Example

```request
{
  "item_id": 1950,
  "client_id": 1,
  "qty": 2
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a line

Needs: Full on Sales

Takes a line off an invoice. What a tracked product took off the shelf goes back.

| Field | Type | Notes |
|---|---|---|
| `item_id` | id, required | The line |
| `client_id` | id | The invoice's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "item_id": 1950,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
