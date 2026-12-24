---
title: Taxes
description: Your tax rates.
---

They're added and changed in [Admin > Taxes](/admin/taxes).

## GET read.php - List tax rates

Needs: Read on Sales

Lists your tax rates.

| Parameter | Type | Notes |
|---|---|---|
| `tax_id` | id | Just this rate, archived or not |
| `archived` | yes or no | `1` to include archived rates |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

`tax_percent` is the whole rate, and `tax_components` its parts. A part that's `compound` is charged on top of the parts before it. `tax_default` is `true` for the rate new lines get, and `tax_replaced_by` is the rate that replaced a changed one. See [Taxes](/admin/taxes).

### Example: List

```request
{}
```

```response 200
{
  "success": "True",
  "count": 2,
  "data": [
    {
      "tax_id": 2,
      "tax_name": "Allegheny County Sales Tax",
      "tax_percent": 7,
      "tax_description": "Pennsylvania 6% plus the Allegheny County local 1%",
      "tax_registration_number": "75520193",
      "tax_archived_at": null,
      "tax_replaced_by": 0,
      "tax_default": false,
      "tax_components": [
        {
          "name": "PA Sales Tax",
          "percent": 6,
          "compound": false,
          "registration_number": "75520193"
        },
        {
          "name": "Allegheny County",
          "percent": 1,
          "compound": false,
          "registration_number": "75520193"
        }
      ]
    },
    {
      "tax_id": 1,
      "tax_name": "PA Sales Tax",
      "tax_percent": 6,
      "tax_description": "Pennsylvania state sales tax",
      "tax_registration_number": "75520193",
      "tax_archived_at": null,
      "tax_replaced_by": 0,
      "tax_default": false,
      "tax_components": [
        {
          "name": "PA Sales Tax",
          "percent": 6,
          "compound": false,
          "registration_number": "75520193"
        }
      ]
    }
  ]
}
```
