---
title: Quote lines
description: The lines on a quote.
---

The quote's totals are worked out again after each change. A quote that's been accepted, declined or invoiced keeps its lines.

## GET read.php - List lines

Needs: Read on Sales

Lists a quote's lines, in their order, or gets one. Each comes with its tax rate's `tax_name` and `tax_percent`.

| Parameter | Type | Notes |
|---|---|---|
| `quote_id` | id | This quote's lines. You need this or `item_id`. |
| `item_id` | id | Just this line |
| `client_id` | id | Only if the quote is this client's |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

### Example: A quote's

```request
{
  "quote_id": 83
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "data": [
    {
      "item_id": "214",
      "item_name": "Rack Mount UPS 1500VA",
      "item_description": "Rack mount UPS with network management card",
      "item_quantity": "1.00",
      "item_price": "685.00",
      "item_cost": null,
      "item_price_method": null,
      "item_price_percent": null,
      "item_image": null,
      "item_subtotal": "685.00",
      "item_tax": "41.10",
      "item_total": "726.10",
      "item_minimum": null,
      "item_order": "1",
      "item_frequency": null,
      "item_created_at": "2026-07-09 11:20:00",
      "item_updated_at": null,
      "item_archived_at": null,
      "item_tax_id": "1",
      "item_product_id": "22",
      "item_quote_id": "83",
      "tax_name": "PA Sales Tax",
      "tax_percent": "6.0000"
    },
    {
      "item_id": "215",
      "item_name": "Installation and Shutdown Configuration",
      "item_description": "Install, cable and configure graceful shutdown",
      "item_quantity": "4.00",
      "item_price": "145.00",
      "item_cost": null,
      "item_price_method": null,
      "item_price_percent": null,
      "item_image": null,
      "item_subtotal": "580.00",
      "item_tax": "0.00",
      "item_total": "580.00",
      "item_minimum": null,
      "item_order": "2",
      "item_frequency": null,
      "item_created_at": "2026-07-09 11:20:00",
      "item_updated_at": null,
      "item_archived_at": null,
      "item_tax_id": "0",
      "item_product_id": "0",
      "item_quote_id": "83",
      "tax_name": null,
      "tax_percent": null
    }
  ]
}
```

## POST create.php - Add a line

Needs: Modify on Sales

Adds a line to a quote.

| Field | Type | Notes |
|---|---|---|
| `quote_id` | id, required | The quote |
| `client_id` | id | The quote's client. Needed when the key's agent can see only some clients. |
| `name` | text, required | Up to 200 characters |
| `qty` | number, required | How many - more than 0 |
| `price` | number | The price of one |
| `frequency` | choice: month, quarter, year | How often it's billed. Once if you leave it out. |
| `description` | long text | What is under its name on the quote |
| `tax_id` | id | A [tax rate](/api/taxes)'s id, `0` for no tax, or `default` for the rate the client - or the product - usually has |
| `product_id` | id | The [product](/api/products) it is |
| `item_order` | number | Where it goes among the lines |

### Example: Example

```request
{
  "quote_id": 85,
  "client_id": 1,
  "name": "Headsets",
  "qty": 4,
  "price": 89,
  "tax_id": 0
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 221
    }
  ]
}
```

## POST update.php - Update a line

Needs: Modify on Sales

Changes a line. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `item_id` | id, required | The line |
| `client_id` | id | The quote's client. Needed when the key's agent can see only some clients. |
| `name` | text | Up to 200 characters |
| `qty` | number | How many - more than 0 |
| `price` | number | The price of one |
| `frequency` | choice: month, quarter, year | How often it's billed. Once if you leave it out. |
| `description` | long text | What is under its name on the quote |
| `tax_id` | id | A [tax rate](/api/taxes)'s id, `0` for no tax, or `default` for the rate the client - or the product - usually has |

### Example: Example

```request
{
  "item_id": 219,
  "client_id": 1,
  "qty": 6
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

Takes a line off a quote.

| Field | Type | Notes |
|---|---|---|
| `item_id` | id, required | The line |
| `client_id` | id | The quote's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "item_id": 219,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
