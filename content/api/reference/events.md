---
title: Calendar events
description: Events, who is on them, and their invitations.
---

An event with no client is anyone's, as on the [calendar](/service-desk/calendar). A client's event needs the **Clients** area of the key's role: **Read** to see it - or the key's agent made it or is on it - **Modify** to make or change one, and **Full** to delete one (Modify for one its agent made). See [Keys and permissions](/api/permissions).

## GET read.php - List events

Needs: Read on Clients, for a client's event

Lists events, or gets one with who is on it.

| Parameter | Type | Notes |
|---|---|---|
| `event_id` | id | Just this event, with its `attendees` |
| `calendar_id` | id | Just this calendar's |
| `client_id` | id | Just this client's. `0` for those of no client. |
| `from` | date | Starting on or after this day |
| `to` | date | Starting on or before this day |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

A repeating event is one row: `event_repeat` - `Day`, `Week`, `Month` or `Year` - every `event_repeat_interval`, until `event_repeat_until`, without the days in `event_repeat_skip`. A monthly or yearly one with `event_repeat_by_day` falls on that weekday of the month instead of the same date - `3WE` the third Wednesday, `-1FR` the last Friday. Each attendee has its `kind` - `agent`, `contact` or `guest` - `name`, `email` and `invited_at`, when it was sent the invitation.

### Example: A month

```request
{
  "from": "2026-12-01",
  "to": "2026-12-31",
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 18,
  "data": [
    {
      "event_id": "56",
      "event_title": "Insurance renewal call",
      "event_location": "Office",
      "event_description": "Annual review of liability, errors and omissions and cyber cover.",
      "event_start": "2026-12-04 09:00:00",
      "event_end": "2026-12-04 11:00:00",
      "event_all_day": "0",
      "event_repeat": null,
      "event_repeat_interval": "1",
      "event_repeat_by_day": null,
      "event_repeat_until": null,
      "event_repeat_skip": null,
      "event_sequence": "0",
      "event_reminder": null,
      "event_created_at": "2026-11-20 09:00:00",
      "event_updated_at": null,
      "event_archived_at": null,
      "event_created_by": "0",
      "event_client_id": "0",
      "event_location_id": "0",
      "event_calendar_id": "4",
      "calendar_name": "Internal"
    },
    {
      "event_id": "1",
      "event_title": "RDG - Quarterly review and maintenance",
      "event_location": "1140 Ridge Avenue, Pittsburgh",
      "event_description": "Scheduled onsite visit. Site contact is expecting us.",
      "event_start": "2026-12-16 10:00:00",
      "event_end": "2026-12-16 12:30:00",
      "event_all_day": "0",
      "event_repeat": null,
      "event_repeat_interval": "1",
      "event_repeat_by_day": null,
      "event_repeat_until": null,
      "event_repeat_skip": null,
      "event_sequence": "0",
      "event_reminder": null,
      "event_created_at": "2026-12-06 09:00:00",
      "event_updated_at": null,
      "event_archived_at": null,
      "event_created_by": "1",
      "event_client_id": "1",
      "event_location_id": "1",
      "event_calendar_id": "2",
      "calendar_name": "Onsite Visits"
    }
  ]
}
```

### Example: One event

```request
{
  "event_id": 3
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "event_id": "3",
      "event_title": "RDG - quarterly business review",
      "event_location": "Pittsburgh, PA",
      "event_description": "Spend to date, open projects, asset age and anything coming up in the next quarter.",
      "event_start": "2026-06-30 14:00:00",
      "event_end": "2026-06-30 15:30:00",
      "event_all_day": "0",
      "event_repeat": "Month",
      "event_repeat_interval": "3",
      "event_repeat_by_day": null,
      "event_repeat_until": null,
      "event_repeat_skip": null,
      "event_sequence": "0",
      "event_reminder": null,
      "event_created_at": "2026-06-26 09:00:00",
      "event_updated_at": null,
      "event_archived_at": null,
      "event_created_by": "1",
      "event_client_id": "1",
      "event_location_id": "1",
      "event_calendar_id": "4",
      "calendar_name": "Internal",
      "attendees": [
        {
          "attendee_id": 5,
          "kind": "agent",
          "user_id": 1,
          "contact_id": 0,
          "name": "Jordan Lee",
          "email": "jordan.lee@summit-it.example",
          "invited_at": null
        },
        {
          "attendee_id": 6,
          "kind": "contact",
          "user_id": 0,
          "contact_id": 1,
          "name": "Marla Whitfield",
          "email": "mwhitfield@ravenwooddental.example",
          "invited_at": null
        }
      ]
    }
  ]
}
```

## POST create.php - Create an event

Needs: Modify on Clients, for a client's event

Puts an event on a calendar.

| Field | Type | Notes |
|---|---|---|
| `event_title` | text, required | What it is |
| `event_calendar_id` | id, required | The [calendar](/api/calendars/read) it goes on |
| `event_start` | date and time, required | `2026-11-20 14:00`, or a day - `2026-11-20` - with `event_all_day` |
| `event_end` | date and time | The same. An hour after the start if you leave it out. |
| `event_all_day` | yes or no | `1` for a whole-day event |
| `client_id` | id | The client it's for. Leave it out for one that's nobody's. |
| `event_location` | long text | Where, in words |
| `event_location_id` | id | One of the client's locations |
| `event_description` | long text | More about it |
| `event_repeat` | choice: Day, Week, Month, Year | How often it repeats. Left out, it happens once. |
| `event_repeat_interval` | number | Every how many - `Week` and `2` is every other week. 1 if you leave it out. |
| `event_repeat_until` | date | Its last day |
| `event_repeat_by_day` | yes or no | `Month` and `Year` only: the weekday it repeats on, as its start falls - `3WE` the third Wednesday, `-1FR` the last Friday. Leave it out, or send it empty, for the same date each time. One that doesn't match the start is refused. |
| `attendee_user_ids` | ids | Agents on it, by `technician_id` |
| `attendee_contact_ids` | ids | The client's contacts on it |
| `attendee_emails` | list | Anyone else, by email - a list, or separated by commas |
| `send_invites` | yes or no | `1` emails each of them an invitation for their calendar |

The answer has `invited`, how many it was emailed to.

### Example: Example

```request
{
  "event_title": "RDG - Network walk-through",
  "event_calendar_id": 2,
  "event_start": "2027-01-12 09:00",
  "event_end": "2027-01-12 10:30",
  "client_id": 1,
  "event_location": "Main Office",
  "attendee_user_ids": [
    1
  ],
  "attendee_contact_ids": [
    2
  ]
}
```

```response 200
{
  "invited": 0,
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 61
    }
  ]
}
```

## POST update.php - Update an event

Needs: Modify on Clients, for a client's event

Changes an event, or who is on it. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `event_id` | id, required | The event |
| `client_id` | id | The event's client. Another one moves it there. |
| `event_title` | text | What it is |
| `event_calendar_id` | id | The [calendar](/api/calendars/read) it goes on |
| `event_start` | date and time | `2026-11-20 14:00`, or a day - `2026-11-20` - with `event_all_day` |
| `event_end` | date and time | The same. An hour after the start if you leave it out. |
| `event_all_day` | yes or no | `1` for a whole-day event |
| `event_location` | long text | Where, in words |
| `event_location_id` | id | One of the client's locations |
| `event_description` | long text | More about it |
| `event_repeat` | choice: Day, Week, Month, Year | How often it repeats. Left out, it happens once. |
| `event_repeat_interval` | number | Every how many - `Week` and `2` is every other week. 1 if you leave it out. |
| `event_repeat_until` | date | Its last day |
| `event_repeat_by_day` | yes or no | `Month` and `Year` only: the weekday it repeats on, as its start falls - `3WE` the third Wednesday, `-1FR` the last Friday. Leave it out, or send it empty, for the same date each time. One that doesn't match the start is refused. |
| `attendee_user_ids` | ids | Agents on it, by `technician_id` |
| `attendee_contact_ids` | ids | The client's contacts on it |
| `attendee_emails` | list | Anyone else, by email - a list, or separated by commas |
| `send_invites` | yes or no | `1` emails each of them an invitation for their calendar |

Sending any of the attendee lists sets who is on it - a list you leave out stays. With `send_invites`, anyone new gets the invitation, those who have it get the change, and anyone taken off is told it's off for them. The answer has `emailed`.

### Example: Example

```request
{
  "event_id": 3,
  "client_id": 1,
  "event_location": "Wexford Practice"
}
```

```response 200
{
  "emailed": 0,
  "success": "True",
  "count": 1
}
```

## POST send.php - Email the invitation

Needs: Modify on Clients, for a client's event

Emails the invitation, as **Email the invitation** does: to those not sent it yet, and again, as an update, to those who were. ITFlow has to be set up to send mail.

| Field | Type | Notes |
|---|---|---|
| `event_id` | id, required | The event |
| `client_id` | id | The event's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "event_id": 59,
  "client_id": 1
}
```

```response 200
{
  "emailed": 2,
  "success": "True",
  "count": 1
}
```

## POST skip.php - Skip one day

Needs: Modify on Clients, for a client's event

Leaves one day out of a repeating event, as **Skip This One** does. Those who have it get the series without that day.

| Field | Type | Notes |
|---|---|---|
| `event_id` | id, required | The event |
| `client_id` | id | The event's client. Needed when the key's agent can see only some clients. |
| `date` | date, required | The day to leave out |

### Example: Example

```request
{
  "event_id": 60,
  "client_id": 1,
  "date": "2027-01-19"
}
```

```response 200
{
  "emailed": 0,
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete an event

Needs: Full on Clients, for a client's event

Deletes an event. Those who have it in their calendar are told it's off.

| Field | Type | Notes |
|---|---|---|
| `event_id` | id, required | The event |
| `client_id` | id | The event's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "event_id": 3,
  "client_id": 1
}
```

```response 200
{
  "emailed": 0,
  "success": "True",
  "count": 1
}
```
