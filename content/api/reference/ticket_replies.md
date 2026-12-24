---
title: Ticket replies
description: The conversation on a ticket - replies to the client, theirs, and your team's notes.
---

## GET read.php - List replies

Needs: Read on Support

Lists replies and notes, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `ticket_reply_id` | id | Just this reply |
| `ticket_id` | id | Just this ticket's replies, oldest first |
| `type` | choice: Internal, Public, Client | `Internal` (notes), `Public` (replies to the client) or `Client` (the client's own replies) |
| `include_archived` | yes or no | `1` to include archived replies |
| `client_id` | id | Just replies on this client's tickets |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

The answer has a `total` only with `ticket_id`.

`ticket_reply_by` is an agent's id on Internal and Public replies, and a contact's id on Client replies. `ticket_reply_by_name` is their name either way.

`ticket_reply_emailed` is `1` when a Public reply was emailed and `0` when one of your replies wasn't. It's `null` on a Client reply, and on one from before ITFlow kept this. `ticket_reply_emailed_to` is who it went to, as a JSON list - `[{"email": "praghavan@ravenwooddental.example", "name": "Priya Raghavan"}]`, with an empty name for a CC.

### Example: A ticket's

```request
{
  "ticket_id": 93
}
```

```response 200
{
  "success": "True",
  "count": 7,
  "total": 7,
  "data": [
    {
      "ticket_reply_id": "131",
      "ticket_reply": "<p>WAN interface is flapping in the firewall logs. Raised it with the circuit provider and gave them the timestamps.</p>",
      "ticket_reply_type": "Public",
      "ticket_reply_emailed": null,
      "ticket_reply_emailed_to": null,
      "ticket_reply_time_worked": "00:40:00",
      "ticket_reply_work_start": null,
      "ticket_reply_work_end": null,
      "ticket_reply_created_at": "2026-12-08 10:15:00",
      "ticket_reply_updated_at": null,
      "ticket_reply_archived_at": null,
      "ticket_reply_pinned_at": null,
      "ticket_reply_by": "1",
      "ticket_reply_from_name": null,
      "ticket_reply_from_email": null,
      "ticket_reply_vendor": "0",
      "ticket_reply_stranger": "0",
      "ticket_reply_held": null,
      "ticket_reply_ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_client_id": "1",
      "ticket_reply_by_name": "Jordan Lee"
    },
    {
      "ticket_reply_id": "132",
      "ticket_reply": "<p>Provider found a bad line card at the pole. Replacement scheduled - monitor for another 48 hours before closing.</p>",
      "ticket_reply_type": "Internal",
      "ticket_reply_emailed": null,
      "ticket_reply_emailed_to": null,
      "ticket_reply_time_worked": "00:15:00",
      "ticket_reply_work_start": null,
      "ticket_reply_work_end": null,
      "ticket_reply_created_at": "2026-12-09 11:15:00",
      "ticket_reply_updated_at": null,
      "ticket_reply_archived_at": null,
      "ticket_reply_pinned_at": null,
      "ticket_reply_by": "1",
      "ticket_reply_from_name": null,
      "ticket_reply_from_email": null,
      "ticket_reply_vendor": "0",
      "ticket_reply_stranger": "0",
      "ticket_reply_held": null,
      "ticket_reply_ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_client_id": "1",
      "ticket_reply_by_name": "Jordan Lee"
    },
    {
      "ticket_reply_id": "133",
      "ticket_reply": "<p>Any update on this one? It is still happening.</p>",
      "ticket_reply_type": "Client",
      "ticket_reply_emailed": null,
      "ticket_reply_emailed_to": null,
      "ticket_reply_time_worked": null,
      "ticket_reply_work_start": null,
      "ticket_reply_work_end": null,
      "ticket_reply_created_at": "2026-12-12 09:05:00",
      "ticket_reply_updated_at": null,
      "ticket_reply_archived_at": null,
      "ticket_reply_pinned_at": null,
      "ticket_reply_by": "4",
      "ticket_reply_from_name": null,
      "ticket_reply_from_email": null,
      "ticket_reply_vendor": "0",
      "ticket_reply_stranger": "0",
      "ticket_reply_held": null,
      "ticket_reply_ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_client_id": "1",
      "ticket_reply_by_name": "Priya Raghavan"
    },
    {
      "ticket_reply_id": "2680",
      "ticket_reply": "<p>test timer reset</p>",
      "ticket_reply_type": "Internal",
      "ticket_reply_emailed": "0",
      "ticket_reply_emailed_to": null,
      "ticket_reply_time_worked": "00:10:00",
      "ticket_reply_work_start": "2026-12-13 17:22:00",
      "ticket_reply_work_end": "2026-12-13 17:32:00",
      "ticket_reply_created_at": "2026-12-13 17:32:53",
      "ticket_reply_updated_at": "2026-12-14 03:01:21",
      "ticket_reply_archived_at": null,
      "ticket_reply_pinned_at": null,
      "ticket_reply_by": "1",
      "ticket_reply_from_name": null,
      "ticket_reply_from_email": null,
      "ticket_reply_vendor": "0",
      "ticket_reply_stranger": "0",
      "ticket_reply_held": null,
      "ticket_reply_ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_client_id": "1",
      "ticket_reply_by_name": "Jordan Lee"
    },
    {
      "ticket_reply_id": "2685",
      "ticket_reply": "<p>All sorted, closing out.</p>",
      "ticket_reply_type": "Internal",
      "ticket_reply_emailed": "0",
      "ticket_reply_emailed_to": null,
      "ticket_reply_time_worked": "00:05:00",
      "ticket_reply_work_start": "2026-12-13 17:32:00",
      "ticket_reply_work_end": "2026-12-13 17:37:00",
      "ticket_reply_created_at": "2026-12-13 17:37:01",
      "ticket_reply_updated_at": "2026-12-14 03:01:21",
      "ticket_reply_archived_at": null,
      "ticket_reply_pinned_at": null,
      "ticket_reply_by": "1",
      "ticket_reply_from_name": null,
      "ticket_reply_from_email": null,
      "ticket_reply_vendor": "0",
      "ticket_reply_stranger": "0",
      "ticket_reply_held": null,
      "ticket_reply_ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_client_id": "1",
      "ticket_reply_by_name": "Jordan Lee"
    },
    {
      "ticket_reply_id": "2772",
      "ticket_reply": "Called the provider - a line card is being swapped tonight.",
      "ticket_reply_type": "Internal",
      "ticket_reply_emailed": "0",
      "ticket_reply_emailed_to": null,
      "ticket_reply_time_worked": "00:15:00",
      "ticket_reply_work_start": null,
      "ticket_reply_work_end": null,
      "ticket_reply_created_at": "2026-12-23 12:38:07",
      "ticket_reply_updated_at": null,
      "ticket_reply_archived_at": null,
      "ticket_reply_pinned_at": null,
      "ticket_reply_by": "1",
      "ticket_reply_from_name": null,
      "ticket_reply_from_email": null,
      "ticket_reply_vendor": "0",
      "ticket_reply_stranger": "0",
      "ticket_reply_held": null,
      "ticket_reply_ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_client_id": "1",
      "ticket_reply_by_name": "Jordan Lee"
    },
    {
      "ticket_reply_id": "2773",
      "ticket_reply": "Provider confirmed the fix. Testing at 8 AM.",
      "ticket_reply_type": "Internal",
      "ticket_reply_emailed": "0",
      "ticket_reply_emailed_to": null,
      "ticket_reply_time_worked": "00:25:00",
      "ticket_reply_work_start": null,
      "ticket_reply_work_end": null,
      "ticket_reply_created_at": "2026-12-23 12:38:07",
      "ticket_reply_updated_at": null,
      "ticket_reply_archived_at": null,
      "ticket_reply_pinned_at": null,
      "ticket_reply_by": "1",
      "ticket_reply_from_name": null,
      "ticket_reply_from_email": null,
      "ticket_reply_vendor": "0",
      "ticket_reply_stranger": "0",
      "ticket_reply_held": null,
      "ticket_reply_ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_client_id": "1",
      "ticket_reply_by_name": "Jordan Lee"
    }
  ]
}
```

### Example: A ticket's notes

```request
{
  "ticket_id": 93,
  "type": "Internal"
}
```

```response 200
{
  "success": "True",
  "count": 5,
  "total": 5,
  "data": [
    {
      "ticket_reply_id": "132",
      "ticket_reply": "<p>Provider found a bad line card at the pole. Replacement scheduled - monitor for another 48 hours before closing.</p>",
      "ticket_reply_type": "Internal",
      "ticket_reply_emailed": null,
      "ticket_reply_emailed_to": null,
      "ticket_reply_time_worked": "00:15:00",
      "ticket_reply_work_start": null,
      "ticket_reply_work_end": null,
      "ticket_reply_created_at": "2026-12-09 11:15:00",
      "ticket_reply_updated_at": null,
      "ticket_reply_archived_at": null,
      "ticket_reply_pinned_at": null,
      "ticket_reply_by": "1",
      "ticket_reply_from_name": null,
      "ticket_reply_from_email": null,
      "ticket_reply_vendor": "0",
      "ticket_reply_stranger": "0",
      "ticket_reply_held": null,
      "ticket_reply_ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_client_id": "1",
      "ticket_reply_by_name": "Jordan Lee"
    },
    {
      "ticket_reply_id": "2680",
      "ticket_reply": "<p>test timer reset</p>",
      "ticket_reply_type": "Internal",
      "ticket_reply_emailed": "0",
      "ticket_reply_emailed_to": null,
      "ticket_reply_time_worked": "00:10:00",
      "ticket_reply_work_start": "2026-12-13 17:22:00",
      "ticket_reply_work_end": "2026-12-13 17:32:00",
      "ticket_reply_created_at": "2026-12-13 17:32:53",
      "ticket_reply_updated_at": "2026-12-14 03:01:21",
      "ticket_reply_archived_at": null,
      "ticket_reply_pinned_at": null,
      "ticket_reply_by": "1",
      "ticket_reply_from_name": null,
      "ticket_reply_from_email": null,
      "ticket_reply_vendor": "0",
      "ticket_reply_stranger": "0",
      "ticket_reply_held": null,
      "ticket_reply_ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_client_id": "1",
      "ticket_reply_by_name": "Jordan Lee"
    },
    {
      "ticket_reply_id": "2685",
      "ticket_reply": "<p>All sorted, closing out.</p>",
      "ticket_reply_type": "Internal",
      "ticket_reply_emailed": "0",
      "ticket_reply_emailed_to": null,
      "ticket_reply_time_worked": "00:05:00",
      "ticket_reply_work_start": "2026-12-13 17:32:00",
      "ticket_reply_work_end": "2026-12-13 17:37:00",
      "ticket_reply_created_at": "2026-12-13 17:37:01",
      "ticket_reply_updated_at": "2026-12-14 03:01:21",
      "ticket_reply_archived_at": null,
      "ticket_reply_pinned_at": null,
      "ticket_reply_by": "1",
      "ticket_reply_from_name": null,
      "ticket_reply_from_email": null,
      "ticket_reply_vendor": "0",
      "ticket_reply_stranger": "0",
      "ticket_reply_held": null,
      "ticket_reply_ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_client_id": "1",
      "ticket_reply_by_name": "Jordan Lee"
    },
    {
      "ticket_reply_id": "2772",
      "ticket_reply": "Called the provider - a line card is being swapped tonight.",
      "ticket_reply_type": "Internal",
      "ticket_reply_emailed": "0",
      "ticket_reply_emailed_to": null,
      "ticket_reply_time_worked": "00:15:00",
      "ticket_reply_work_start": null,
      "ticket_reply_work_end": null,
      "ticket_reply_created_at": "2026-12-23 12:38:07",
      "ticket_reply_updated_at": null,
      "ticket_reply_archived_at": null,
      "ticket_reply_pinned_at": null,
      "ticket_reply_by": "1",
      "ticket_reply_from_name": null,
      "ticket_reply_from_email": null,
      "ticket_reply_vendor": "0",
      "ticket_reply_stranger": "0",
      "ticket_reply_held": null,
      "ticket_reply_ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_client_id": "1",
      "ticket_reply_by_name": "Jordan Lee"
    },
    {
      "ticket_reply_id": "2773",
      "ticket_reply": "Provider confirmed the fix. Testing at 8 AM.",
      "ticket_reply_type": "Internal",
      "ticket_reply_emailed": "0",
      "ticket_reply_emailed_to": null,
      "ticket_reply_time_worked": "00:25:00",
      "ticket_reply_work_start": null,
      "ticket_reply_work_end": null,
      "ticket_reply_created_at": "2026-12-23 12:38:07",
      "ticket_reply_updated_at": null,
      "ticket_reply_archived_at": null,
      "ticket_reply_pinned_at": null,
      "ticket_reply_by": "1",
      "ticket_reply_from_name": null,
      "ticket_reply_from_email": null,
      "ticket_reply_vendor": "0",
      "ticket_reply_stranger": "0",
      "ticket_reply_held": null,
      "ticket_reply_ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_client_id": "1",
      "ticket_reply_by_name": "Jordan Lee"
    }
  ]
}
```

## POST create.php - Add a reply or note

Needs: Modify on Support

Adds a reply or a note to a ticket.

| Field | Type | Notes |
|---|---|---|
| `ticket_id` | id, required | The ticket |
| `ticket_reply` | long text, required | HTML is kept, and a picture in it as data is kept as the ticket's file, as for `ticket_details`. |
| `ticket_reply_type` | choice: Internal, Public | `Internal`, a note only your team sees - the default - or `Public`, which emails the contact and the ticket's CCs, and counts as the first response |
| `ticket_reply_time_worked` | time | Time to log, as `HH:MM:SS`. None if you leave it out. |
| `ticket_status` | number | Also set the ticket's status, by number - an active one, not New (`1`) or Closed (`5`). `4` resolves it once its tasks are done, and a working status reopens a resolved ticket. |
| `client_id` | id | The ticket's client. Needed when the key's agent can see only some clients. |

The reply is from the key's agent. A closed ticket takes no replies.

### Example: Internal note

```request
{
  "ticket_id": 95,
  "ticket_reply": "Repository share was offline after a NAS update. Remounted and re-ran the job - it completed.",
  "ticket_reply_time_worked": "00:25:00",
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 2775
    }
  ]
}
```

### Example: Reply to the client

```request
{
  "ticket_id": 93,
  "ticket_reply": "We've found the fault with your provider and it's being fixed now.",
  "ticket_reply_type": "Public",
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 2775
    }
  ]
}
```

## POST update.php - Edit a reply or note

Needs: Modify on Support

Edits a reply or note. Only what you send changes, and a client's own reply can't be edited.

| Field | Type | Notes |
|---|---|---|
| `ticket_reply_id` | id, required | The reply |
| `client_id` | id, required | The ticket's client |
| `ticket_reply` | long text | What it says. HTML is kept. |
| `ticket_reply_type` | choice: Internal, Public | `Internal`, a note only your team sees, or `Public` |
| `ticket_reply_time_worked` | time | Time logged with it, as `HH:MM:SS` |

Making a reply Public doesn't email it. An agent newly @mentioned in an internal note is told, as in ITFlow.

### Example: Example

```request
{
  "ticket_reply_id": 2773,
  "client_id": 1,
  "ticket_reply_time_worked": "00:40:00"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a reply or note

Needs: Modify on Support

Takes a reply or note off its ticket. Its time worked stops counting.

| Field | Type | Notes |
|---|---|---|
| `ticket_reply_id` | id, required | The reply |
| `client_id` | id, required | The ticket's client |

### Example: Example

```request
{
  "ticket_reply_id": 2773,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
