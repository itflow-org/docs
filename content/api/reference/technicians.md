---
title: Technicians
description: Your agents, and the time they worked.
---

## GET read.php - List technicians

Needs: Read on Support

Lists your agents, with their role, or finds one.

| Parameter | Type | Notes |
|---|---|---|
| `technician_id` | id | Just this agent |
| `archived` | yes or no | `1` to include archived agents |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

`technician_status` is `1` for active and `0` for disabled. Passwords and sign-in details are never included. Use `technician_id` for `ticket_assigned_to`.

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
  "data": [
    {
      "technician_id": "1",
      "technician_name": "Jordan Lee",
      "technician_email": "jordan.lee@summit-it.example",
      "technician_status": "1",
      "role_id": "3",
      "role_name": "Administrator",
      "role_is_admin": "1",
      "technician_created_at": "2026-12-13 19:57:50",
      "technician_archived_at": null
    },
    {
      "technician_id": "2",
      "technician_name": "Tess Tech",
      "technician_email": "tess@example.com",
      "technician_status": "1",
      "role_id": "1",
      "role_name": "Accountant",
      "role_is_admin": "0",
      "technician_created_at": "2026-12-13 21:13:13",
      "technician_archived_at": null
    }
  ]
}
```

## GET time.php - Time worked

Needs: Read on Support

The time worked in a month or a year, by ticket and technician.

| Parameter | Type | Notes |
|---|---|---|
| `year` | number | The year. This year if you leave it out. |
| `month` | number | `1` to `12`. Every month of the year if you leave it out. |
| `technician_id` | id | Just this agent's time |
| `client_id` | id | Just time on this client's tickets |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

Each row is one technician's total on one ticket, from the time on their replies in that month or year. Tickets that aren't for a client are left out.

### Example: A month

```request
{
  "year": 2026,
  "month": 11,
  "limit": 3
}
```

```response 200
{
  "success": "True",
  "count": 3,
  "data": [
    {
      "ticket_id": "1859",
      "ticket_number": "TCK-1859",
      "ticket_subject": "Outlook stuck on disconnected after password reset",
      "client_id": "20",
      "company": "Ashford Legal Services",
      "technician_id": "1",
      "technician": "Jordan Lee",
      "time_worked": "00:30:00"
    },
    {
      "ticket_id": "1860",
      "ticket_number": "TCK-1860",
      "ticket_subject": "Workstation running very slowly since last week",
      "client_id": "20",
      "company": "Ashford Legal Services",
      "technician_id": "1",
      "technician": "Jordan Lee",
      "time_worked": "00:55:00"
    },
    {
      "ticket_id": "1862",
      "ticket_number": "TCK-1862",
      "ticket_subject": "Suspicious invoice email reported by staff",
      "client_id": "20",
      "company": "Ashford Legal Services",
      "technician_id": "1",
      "technician": "Jordan Lee",
      "time_worked": "01:00:00"
    }
  ]
}
```
