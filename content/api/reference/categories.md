---
title: Categories
description: The lists your records are sorted by, from expense categories to asset statuses.
---

They're added and changed in [Admin > Lists > Categories](/admin/categories-and-tags).

## GET read.php - List categories

Needs: Read on the area its kind of record belongs to

Lists categories, or finds one.

| Parameter | Type | Notes |
|---|---|---|
| `kind` | choice: Expense, Income, Referral, Ticket, asset_status, software_type, network_interface, rack_type, contact_note_type, kb, asset_note_type | Just categories of this kind - see below |
| `category_id` | id | Just this category, archived or not |
| `category_name` | text | Categories with this name, in any case |
| `archived` | yes or no | `1` to include archived categories |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

| `kind` | Is | Needs |
|---|---|---|
| `Expense` | Expense categories | Financial |
| `Income` | Income categories | Sales or Financial |
| `Referral` | How clients found you | Clients |
| `Ticket` | Ticket categories | Support |
| `asset_status` | Asset statuses | Support |
| `software_type` | License types | Support |
| `network_interface` | Network interface types | Support |
| `rack_type` | Rack types | Support |
| `contact_note_type` | Contact note types | Clients |
| `kb` | [Knowledge Base](/api/kb_articles) categories | Support |
| `asset_note_type` | Asset note types | Support |

`kind` can also be the name Admin > Lists > Categories shows, such as `Asset Status`, and capitals don't matter. With no `kind`, the list has every kind the key's agent can read.

`category_used` is how many records have the category, archived ones too, and `category_used_by` breaks that down by kind of record. Both are `null` for a key whose agent can't see every client.

### Example: Expense categories

```request
{
  "kind": "Expense",
  "limit": 3
}
```

```response 200
{
  "success": "True",
  "count": 3,
  "data": [
    {
      "category_id": 116,
      "category_name": "Account Transfer",
      "category_description": null,
      "category_type": "Expense",
      "category_color": "#dc3545",
      "category_icon": null,
      "category_order": 0,
      "category_created_at": "2024-12-01 09:00:00",
      "category_updated_at": null,
      "category_archived_at": null,
      "category_used": 63,
      "category_used_by": {
        "expenses": 63
      }
    },
    {
      "category_id": 3,
      "category_name": "Advertising",
      "category_description": null,
      "category_type": "Expense",
      "category_color": "#ffa500",
      "category_icon": null,
      "category_order": 0,
      "category_created_at": "2026-12-13 19:57:50",
      "category_updated_at": null,
      "category_archived_at": null,
      "category_used": 24,
      "category_used_by": {
        "budget": 24
      }
    },
    {
      "category_id": 7,
      "category_name": "Bank Fees",
      "category_description": null,
      "category_type": "Expense",
      "category_color": "#ffff00",
      "category_icon": null,
      "category_order": 0,
      "category_created_at": "2026-12-13 19:57:50",
      "category_updated_at": null,
      "category_archived_at": null,
      "category_used": 24,
      "category_used_by": {
        "expenses": 24
      }
    }
  ]
}
```

### Example: Asset statuses

```request
{
  "kind": "asset_status"
}
```

```response 200
{
  "success": "True",
  "count": 6,
  "data": [
    {
      "category_id": 44,
      "category_name": "Ready to Deploy",
      "category_description": "Asset is configured and ready to be assigned",
      "category_type": "asset_status",
      "category_color": null,
      "category_icon": null,
      "category_order": 1,
      "category_created_at": "2026-12-13 19:57:50",
      "category_updated_at": null,
      "category_archived_at": null,
      "category_used": 75,
      "category_used_by": {
        "assets": 75
      }
    },
    {
      "category_id": 45,
      "category_name": "Deployed",
      "category_description": "Asset is actively in use and assigned to a client or location",
      "category_type": "asset_status",
      "category_color": null,
      "category_icon": null,
      "category_order": 2,
      "category_created_at": "2026-12-13 19:57:50",
      "category_updated_at": null,
      "category_archived_at": null,
      "category_used": 724,
      "category_used_by": {
        "assets": 724
      }
    },
    {
      "category_id": 46,
      "category_name": "Out for Repair",
      "category_description": "Asset has been sent out for servicing or repair",
      "category_type": "asset_status",
      "category_color": null,
      "category_icon": null,
      "category_order": 3,
      "category_created_at": "2026-12-13 19:57:50",
      "category_updated_at": null,
      "category_archived_at": null,
      "category_used": 0,
      "category_used_by": {}
    },
    {
      "category_id": 47,
      "category_name": "Lost",
      "category_description": "Asset location is unknown and cannot be accounted for",
      "category_type": "asset_status",
      "category_color": null,
      "category_icon": null,
      "category_order": 4,
      "category_created_at": "2026-12-13 19:57:50",
      "category_updated_at": null,
      "category_archived_at": null,
      "category_used": 0,
      "category_used_by": {}
    },
    {
      "category_id": 48,
      "category_name": "Stolen",
      "category_description": "Asset has been reported stolen",
      "category_type": "asset_status",
      "category_color": null,
      "category_icon": null,
      "category_order": 5,
      "category_created_at": "2026-12-13 19:57:50",
      "category_updated_at": null,
      "category_archived_at": null,
      "category_used": 0,
      "category_used_by": {}
    },
    {
      "category_id": 49,
      "category_name": "Retired",
      "category_description": "Asset has been decommissioned and is no longer in service",
      "category_type": "asset_status",
      "category_color": null,
      "category_icon": null,
      "category_order": 6,
      "category_created_at": "2026-12-13 19:57:50",
      "category_updated_at": null,
      "category_archived_at": null,
      "category_used": 0,
      "category_used_by": {}
    }
  ]
}
```
