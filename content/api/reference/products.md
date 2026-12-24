---
title: Products
description: What you sell - services and products, with their prices.
---

Products aren't a client's, so `client_id` doesn't apply, and a key whose agent can see only some clients can't change them.

## GET read.php - List products

Needs: Read on Sales

Lists products, archived ones too, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `product_id` | id | Just this product |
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
  "total": 23,
  "data": [
    {
      "product_id": "1",
      "product_name": "Nextcloud Hosting - Per User",
      "product_type": "service",
      "product_description": "Per user, per month. Managed Nextcloud instance with sync, sharing and mobile access, backed up nightly.",
      "product_notes": null,
      "product_code": "HOST-NC",
      "product_vendor_part": null,
      "product_location": null,
      "product_price": "6.50",
      "product_cost": "2.40",
      "product_image": null,
      "product_currency_code": "USD",
      "product_frequency": "month",
      "product_seat_source": "contacts",
      "product_track_stock": "0",
      "product_never_discounted": "0",
      "product_reorder_level": "0.00",
      "product_reorder_qty": "0.00",
      "product_asset_type": null,
      "product_make": null,
      "product_model": null,
      "product_warranty_months": "0",
      "product_created_at": "2026-12-13 14:59:10",
      "product_updated_at": null,
      "product_archived_at": null,
      "product_tax_id": "0",
      "product_category_id": "76",
      "product_vendor_id": "6"
    },
    {
      "product_id": "2",
      "product_name": "Nextcloud Hosting - Instance",
      "product_type": "service",
      "product_description": "Per instance, per month. Dedicated Nextcloud instance, updates, monitoring and support.",
      "product_notes": null,
      "product_code": "HOST-NCI",
      "product_vendor_part": null,
      "product_location": null,
      "product_price": "95.00",
      "product_cost": "38.00",
      "product_image": null,
      "product_currency_code": "USD",
      "product_frequency": "month",
      "product_seat_source": null,
      "product_track_stock": "0",
      "product_never_discounted": "0",
      "product_reorder_level": "0.00",
      "product_reorder_qty": "0.00",
      "product_asset_type": null,
      "product_make": null,
      "product_model": null,
      "product_warranty_months": "0",
      "product_created_at": "2026-12-13 14:59:10",
      "product_updated_at": null,
      "product_archived_at": null,
      "product_tax_id": "0",
      "product_category_id": "76",
      "product_vendor_id": "6"
    }
  ]
}
```

## POST create.php - Create a product

Needs: Modify on Sales

Adds a product or service.

| Field | Type | Notes |
|---|---|---|
| `product_name` | text, required | Its name |
| `product_type` | choice: service, product | `service` if you leave it out |
| `product_category_id` | id | An income [category](/api/categories) |
| `product_price` | number | What you charge for one |
| `product_cost` | number | What one costs you |
| `product_tax_id` | id | The [tax](/api/taxes) its lines get |
| `product_frequency` | choice: month, quarter, year | How it's billed. Once if you leave it out. |
| `product_seat_source` | choice: contacts, assets, managed | On a recurring invoice, its quantity from the client: `contacts` (per user), `assets` (per device) or `managed` (per managed device) |
| `product_description` | long text | What goes on the line under its name |
| `product_code` | text | Your code for it |
| `product_vendor_id` | id | The [vendor](/api/vendors) you buy it from |
| `product_vendor_part` | text | The vendor's part number |
| `product_track_stock` | yes or no | `1` to keep count of its stock |
| `product_reorder_level` | number | Its stock is low at this many |
| `product_reorder_qty` | number | How many to order when it is |
| `product_location` | text | Where it's kept |
| `product_asset_type` | text | The type of asset it becomes at a client, such as `Laptop` |
| `product_make` | text | Who makes it |
| `product_model` | text | Its model |
| `product_warranty_months` | number | Its warranty, in months |
| `product_notes` | long text | Anything worth knowing |

Prices are in your company's currency.

### Example: Example

```request
{
  "product_name": "Endpoint protection",
  "product_type": "service",
  "product_price": 8,
  "product_cost": 3.25,
  "product_frequency": "month",
  "product_seat_source": "managed"
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 24
    }
  ]
}
```

## POST update.php - Update a product

Needs: Modify on Sales

Changes a product. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `product_id` | id, required | The product |
| `product_name` | text | Its name |
| `product_type` | choice: service, product | `service` if you leave it out |
| `product_category_id` | id | An income [category](/api/categories) |
| `product_price` | number | What you charge for one |
| `product_cost` | number | What one costs you |
| `product_tax_id` | id | The [tax](/api/taxes) its lines get |
| `product_frequency` | choice: month, quarter, year | How it's billed. Once if you leave it out. |
| `product_seat_source` | choice: contacts, assets, managed | On a recurring invoice, its quantity from the client: `contacts` (per user), `assets` (per device) or `managed` (per managed device) |
| `product_description` | long text | What goes on the line under its name |
| `product_code` | text | Your code for it |
| `product_vendor_id` | id | The [vendor](/api/vendors) you buy it from |
| `product_vendor_part` | text | The vendor's part number |
| `product_track_stock` | yes or no | `1` to keep count of its stock |
| `product_reorder_level` | number | Its stock is low at this many |
| `product_reorder_qty` | number | How many to order when it is |
| `product_location` | text | Where it's kept |
| `product_asset_type` | text | The type of asset it becomes at a client, such as `Laptop` |
| `product_make` | text | Who makes it |
| `product_model` | text | Its model |
| `product_warranty_months` | number | Its warranty, in months |
| `product_notes` | long text | Anything worth knowing |

### Example: Example

```request
{
  "product_id": 1,
  "product_price": 150
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a product

Needs: Modify on Sales

Archives a product.

| Field | Type | Notes |
|---|---|---|
| `product_id` | id, required | The product |

### Example: Example

```request
{
  "product_id": 23
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a product

Needs: Modify on Sales

Brings an archived product back.

| Field | Type | Notes |
|---|---|---|
| `product_id` | id, required | The product |

### Example: Example

```request
{
  "product_id": 23
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a product

Needs: Full on Sales

Deletes an archived product for good. Its stock and price history go with it, and lines it's on keep their text and amounts. It has to be [archived](/api/products/archive) first.

| Field | Type | Notes |
|---|---|---|
| `product_id` | id, required | The product |

### Example: Example

```request
{
  "product_id": 23
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
