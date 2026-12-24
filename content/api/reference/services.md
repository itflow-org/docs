---
title: Services
description: What a client depends on, such as email or a line-of-business app.
---

## GET read.php - List services

Needs: Read on Support

Lists services, or finds one.

| Parameter | Type | Notes |
|---|---|---|
| `service_id` | id | Just this service, archived or not |
| `service_name` | text | Services with exactly this name |
| `review_due` | yes or no | `1` for services whose review is due in the next 30 days or overdue, soonest first |
| `archived` | yes or no | `1` to include archived services |
| `client_id` | id | Just this client's services |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out, and always soonest first with `review_due`. |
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
  "total": 109,
  "data": [
    {
      "service_id": "1",
      "service_name": "Microsoft 365",
      "service_description": "Company mail, calendars and identity for 26 users",
      "service_category": "Email",
      "service_importance": "High",
      "service_backup": "Third party mailbox backup",
      "service_notes": "Tenant administered by us. License count is reconciled against the monthly invoice.",
      "service_favorite": "0",
      "service_created_at": "2024-12-09 10:30:00",
      "service_updated_at": null,
      "service_accessed_at": "2026-12-13 16:20:00",
      "service_archived_at": null,
      "service_review_due": "2027-05-22",
      "service_reviewed_at": "2026-11-23 14:30:00",
      "service_review_interval": "6",
      "service_client_id": "1",
      "tags": []
    },
    {
      "service_id": "2",
      "service_name": "Managed Backup",
      "service_description": "Image level backup of 2 servers with offsite copy",
      "service_category": "Backup",
      "service_importance": "High",
      "service_backup": "Offsite replication",
      "service_notes": "Nightly job with a monthly test restore. Evidence is filed against the client documentation.",
      "service_favorite": "0",
      "service_created_at": "2024-12-09 10:30:00",
      "service_updated_at": null,
      "service_accessed_at": "2026-12-13 16:20:00",
      "service_archived_at": null,
      "service_review_due": "2027-03-12",
      "service_reviewed_at": "2026-09-13 14:30:00",
      "service_review_interval": "6",
      "service_client_id": "1",
      "tags": []
    }
  ]
}
```

### Example: Due a review

```request
{
  "review_due": 1,
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 30,
  "data": [
    {
      "service_id": "8",
      "service_name": "Edge Firewall and Site VPN",
      "service_description": "Perimeter filtering, DNS filtering and the site to site tunnel",
      "service_category": "Network",
      "service_importance": "High",
      "service_backup": "Nightly config export",
      "service_notes": "Config backup is pulled nightly. Rule changes go through a ticket, never verbally.",
      "service_favorite": "0",
      "service_created_at": "2024-12-09 10:30:00",
      "service_updated_at": null,
      "service_accessed_at": "2026-12-12 16:20:00",
      "service_archived_at": null,
      "service_review_due": "2026-11-24",
      "service_reviewed_at": "2026-05-28 14:30:00",
      "service_review_interval": "6",
      "service_client_id": "2",
      "tags": []
    },
    {
      "service_id": "101",
      "service_name": "Google Workspace",
      "service_description": "Company mail, calendars and identity for 6 users",
      "service_category": "Email",
      "service_importance": "High",
      "service_backup": "Third party mailbox backup",
      "service_notes": "Tenant administered by us. License count is reconciled against the monthly invoice.",
      "service_favorite": "0",
      "service_created_at": "2025-04-09 10:30:00",
      "service_updated_at": null,
      "service_accessed_at": "2026-12-06 16:20:00",
      "service_archived_at": null,
      "service_review_due": "2026-12-10",
      "service_reviewed_at": "2026-06-13 14:30:00",
      "service_review_interval": "6",
      "service_client_id": "20",
      "tags": []
    }
  ]
}
```

## POST create.php - Create a service

Needs: Modify on Support

Adds a service to a client.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `service_name` | text, required | Its name |
| `service_importance` | choice: High, Medium, Low | `High`, `Medium` (the default) or `Low` |
| `service_category` | text | Such as Email, Backup or Line of business |
| `service_description` | text | What it does |
| `service_backup` | text | How it's backed up |
| `service_notes` | long text | Anything worth knowing |
| `service_review_interval` | choice: 0, 1, 3, 6, 12, 24 | How often it's reviewed, in months: `1`, `3`, `6`, `12` or `24`. `0`, the default, is no schedule. |
| `service_review_due` | date | Its next review, as `2026-11-05`. With an interval and no date, it's worked out from today. |

What it runs on and depends on is linked in ITFlow, on the service's page.

### Example: Example

```request
{
  "client_id": 1,
  "service_name": "Appointment reminders",
  "service_importance": "Medium",
  "service_category": "Line of business",
  "service_description": "Texts patients the day before",
  "service_review_interval": 6
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 110
    }
  ]
}
```

## POST update.php - Update a service

Needs: Modify on Support

Changes a service. Only what you send changes, and only active services can be changed.

| Field | Type | Notes |
|---|---|---|
| `service_id` | id, required | The service |
| `client_id` | id, required | The service's client |
| `service_name` | text | Its name |
| `service_importance` | choice: High, Medium, Low | `High`, `Medium` (the default) or `Low` |
| `service_category` | text | Such as Email, Backup or Line of business |
| `service_description` | text | What it does |
| `service_backup` | text | How it's backed up |
| `service_notes` | long text | Anything worth knowing |
| `service_review_interval` | choice: 0, 1, 3, 6, 12, 24 | How often it's reviewed, in months: `1`, `3`, `6`, `12` or `24`. `0`, the default, is no schedule. |
| `service_review_due` | date | Its next review, as `2026-11-05`. With an interval and no date, it's worked out from today. |

### Example: Example

```request
{
  "service_id": 1,
  "client_id": 1,
  "service_importance": "High"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a service

Needs: Modify on Support

Archives a service.

| Field | Type | Notes |
|---|---|---|
| `service_id` | id, required | The service |
| `client_id` | id, required | The service's client |

### Example: Example

```request
{
  "service_id": 109,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a service

Needs: Modify on Support

Brings an archived service back.

| Field | Type | Notes |
|---|---|---|
| `service_id` | id, required | The service |
| `client_id` | id, required | The service's client |

### Example: Example

```request
{
  "service_id": 109,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a service

Needs: Full on Support

Deletes an archived service for good. Its links and tags go with it. It has to be [archived](/api/services/archive) first.

| Field | Type | Notes |
|---|---|---|
| `service_id` | id, required | The service |
| `client_id` | id, required | The service's client |

### Example: Example

```request
{
  "service_id": 109,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
