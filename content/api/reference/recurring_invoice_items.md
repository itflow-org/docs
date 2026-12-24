---
title: Recurring invoice lines
description: The lines on a recurring invoice.
---

## GET read.php - List lines

Needs: Read on Sales

Lists a recurring invoice's lines, in their order, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `recurring_invoice_id` | id | This recurring invoice's lines. You need this or `item_id`. |
| `item_id` | id | Just this line |
| `client_id` | id | Only if the recurring invoice is this client's |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

### Example: A recurring invoice's

```request
{
  "recurring_invoice_id": 1,
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "data": [
    {
      "item_id": "1",
      "item_name": "Managed Services - Per User",
      "item_description": "Monitoring, patching, endpoint protection and remote support",
      "item_quantity": "26.00",
      "item_price": "89.00",
      "item_subtotal": "2314.00",
      "item_tax": "0.00",
      "item_total": "2314.00",
      "item_minimum": null,
      "item_order": "1",
      "item_created_at": "2024-12-01 09:30:00",
      "item_updated_at": null,
      "item_archived_at": null,
      "item_tax_id": "0",
      "item_product_id": "0",
      "item_seat_source": null,
      "item_seat_filter": null,
      "item_seat_minimum": "0.00",
      "item_recurring_invoice_id": "1",
      "tax_name": null,
      "tax_percent": null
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
      "item_minimum": null,
      "item_order": "2",
      "item_created_at": "2024-12-01 09:30:00",
      "item_updated_at": null,
      "item_archived_at": null,
      "item_tax_id": "0",
      "item_product_id": "0",
      "item_seat_source": null,
      "item_seat_filter": null,
      "item_seat_minimum": "0.00",
      "item_recurring_invoice_id": "1",
      "tax_name": null,
      "tax_percent": null
    }
  ]
}
```

## POST create.php - Add a line

Needs: Modify on Sales

Adds a line to a recurring invoice. Each needs a `product_id`, or a `name` and `price`.

| Field | Type | Notes |
|---|---|---|
| `recurring_invoice_id` | id, required | The recurring invoice |
| `client_id` | id | The recurring invoice's client. Needed when the key's agent can see only some clients. |
| `product_id` | id | The [product](/api/products) it is - its name, description and price unless you send them |
| `name` | text | Up to 200 characters |
| `price` | number | The price of one |
| `qty` | number | How many. 1 if you leave it out. |
| `description` | long text | What is under its name on each invoice |
| `tax_id` | id | A [tax rate](/api/taxes)'s id, `0` for no tax, or `default` for the rate the client - or the product - usually has |
| `seat_source` | choice: contacts, assets, managed, license | Counts its quantity from the client: `contacts` (users), `assets` (devices), `managed` (the devices your [RMM](/admin/rmm) has) or `license` (a license's seats). Empty stops counting, and the line keeps its quantity. |
| `seat_tag` | text | Only those with this tag - users or devices |
| `seat_types` | list | Devices of these types only, as a list - such as `["Desktop", "Laptop"]` |
| `seat_rmm` | id | With `managed`, one RMM provider's devices |
| `seat_software_id` | id | With `license`, the [license](/api/software) |
| `seat_count` | choice: used, total | With `license`, the seats to count. `used` if you leave it out. |
| `seat_minimum` | number | The least it bills, whatever the count |

A line can count its quantity from the client with `seat_source`, as [Quantity from](/billing/recurring-invoices) does in the line window.

### Example: A set quantity

```request
{
  "recurring_invoice_id": 1,
  "client_id": 1,
  "name": "Endpoint backup",
  "price": 6,
  "qty": 10
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 86
    }
  ]
}
```

### Example: Counted from the client

```request
{
  "recurring_invoice_id": 1,
  "client_id": 1,
  "name": "Per user support",
  "price": 95,
  "seat_source": "contacts"
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 86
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
| `client_id` | id | The recurring invoice's client. Needed when the key's agent can see only some clients. |
| `name` | text | Up to 200 characters |
| `price` | number | The price of one |
| `qty` | number | How many. 1 if you leave it out. |
| `description` | long text | What is under its name on each invoice |
| `tax_id` | id | A [tax rate](/api/taxes)'s id, `0` for no tax, or `default` for the rate the client - or the product - usually has |
| `seat_source` | choice: contacts, assets, managed, license | Counts its quantity from the client: `contacts` (users), `assets` (devices), `managed` (the devices your [RMM](/admin/rmm) has) or `license` (a license's seats). Empty stops counting, and the line keeps its quantity. |
| `seat_tag` | text | Only those with this tag - users or devices |
| `seat_types` | list | Devices of these types only, as a list - such as `["Desktop", "Laptop"]` |
| `seat_rmm` | id | With `managed`, one RMM provider's devices |
| `seat_software_id` | id | With `license`, the [license](/api/software) |
| `seat_count` | choice: used, total | With `license`, the seats to count. `used` if you leave it out. |
| `seat_minimum` | number | The least it bills, whatever the count |

### Example: Example

```request
{
  "item_id": 85,
  "client_id": 1,
  "qty": 12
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

Takes a line off a recurring invoice.

| Field | Type | Notes |
|---|---|---|
| `item_id` | id, required | The line |
| `client_id` | id | The recurring invoice's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "item_id": 85,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
