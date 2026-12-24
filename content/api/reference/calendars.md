---
title: Calendars
description: The calendars events go on.
---

## GET read.php - List calendars

Needs: Nothing

Lists the calendars. They're added with the **+** beside them on the [calendar](/service-desk/calendar), and their subscription links stay there.

| Parameter | Type | Notes |
|---|---|---|
| `calendar_id` | id | Just this calendar |
| `archived` | yes or no | `1` to include archived calendars |

### Example: List

```request
{}
```

```response 200
{
  "success": "True",
  "count": 4,
  "data": [
    {
      "calendar_id": "1",
      "calendar_name": "Default",
      "calendar_color": "blue",
      "calendar_created_at": "2026-12-13 19:57:50",
      "calendar_updated_at": null,
      "calendar_archived_at": null
    },
    {
      "calendar_id": "4",
      "calendar_name": "Internal",
      "calendar_color": "green",
      "calendar_created_at": "2024-12-01 09:00:00",
      "calendar_updated_at": null,
      "calendar_archived_at": null
    },
    {
      "calendar_id": "3",
      "calendar_name": "Maintenance Windows",
      "calendar_color": "orange",
      "calendar_created_at": "2024-12-01 09:00:00",
      "calendar_updated_at": null,
      "calendar_archived_at": null
    },
    {
      "calendar_id": "2",
      "calendar_name": "Onsite Visits",
      "calendar_color": "blue",
      "calendar_created_at": "2024-12-01 09:00:00",
      "calendar_updated_at": null,
      "calendar_archived_at": null
    }
  ]
}
```
