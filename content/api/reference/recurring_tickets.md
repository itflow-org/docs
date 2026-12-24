---
title: Recurring tickets
description: Tickets raised on a schedule, such as monthly maintenance.
---

## GET read.php - List recurring tickets

Needs: Read on Support

Lists recurring tickets, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `recurring_ticket_id` | id | Just this one, with its tasks, other assets and fill-ins |
| `client_id` | id | Just this client's |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

Paused ones are listed too, with `recurring_ticket_paused_at` set. With `recurring_ticket_id`, it also has `tasks` (each a `name` and `estimate` in minutes), `asset_ids` - its other assets - and `fill_ins`, its template's fill-ins with their answers.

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
  "total": 20,
  "data": [
    {
      "recurring_ticket_id": "1",
      "recurring_ticket_category": "95",
      "recurring_ticket_subject": "Monthly maintenance visit - Ravenwood Dental",
      "recurring_ticket_details": "<p>Scheduled maintenance visit. Work the task list, log time against this ticket, and note anything needing quoting.</p>",
      "recurring_ticket_priority": "Low",
      "recurring_ticket_frequency": "Monthly",
      "recurring_ticket_by_day": null,
      "recurring_ticket_billable": "0",
      "recurring_ticket_start_date": "2024-12-01",
      "recurring_ticket_next_run": "2026-12-18",
      "recurring_ticket_schedule_time": null,
      "recurring_ticket_schedule_onsite": "0",
      "recurring_ticket_schedule_minutes": "60",
      "recurring_ticket_lead_days": "0",
      "recurring_ticket_lead_mode": "days",
      "recurring_ticket_paused_at": null,
      "recurring_ticket_created_at": "2024-12-01 09:00:00",
      "recurring_ticket_updated_at": null,
      "recurring_ticket_created_by": "1",
      "recurring_ticket_assigned_to": "1",
      "recurring_ticket_client_id": "1",
      "recurring_ticket_contact_id": "1",
      "recurring_ticket_asset_id": "0",
      "recurring_ticket_ticket_template_id": "0"
    },
    {
      "recurring_ticket_id": "2",
      "recurring_ticket_category": "95",
      "recurring_ticket_subject": "Monthly maintenance visit - Kestrel Precision",
      "recurring_ticket_details": "<p>Scheduled maintenance visit. Work the task list, log time against this ticket, and note anything needing quoting.</p>",
      "recurring_ticket_priority": "Low",
      "recurring_ticket_frequency": "Monthly",
      "recurring_ticket_by_day": null,
      "recurring_ticket_billable": "0",
      "recurring_ticket_start_date": "2024-12-01",
      "recurring_ticket_next_run": "2026-12-19",
      "recurring_ticket_schedule_time": null,
      "recurring_ticket_schedule_onsite": "0",
      "recurring_ticket_schedule_minutes": "60",
      "recurring_ticket_lead_days": "0",
      "recurring_ticket_lead_mode": "days",
      "recurring_ticket_paused_at": null,
      "recurring_ticket_created_at": "2024-12-01 09:00:00",
      "recurring_ticket_updated_at": null,
      "recurring_ticket_created_by": "1",
      "recurring_ticket_assigned_to": "1",
      "recurring_ticket_client_id": "2",
      "recurring_ticket_contact_id": "5",
      "recurring_ticket_asset_id": "0",
      "recurring_ticket_ticket_template_id": "0"
    }
  ]
}
```

### Example: One, with its tasks

```request
{
  "recurring_ticket_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "recurring_ticket_id": "1",
      "recurring_ticket_category": "95",
      "recurring_ticket_subject": "Monthly maintenance visit - Ravenwood Dental",
      "recurring_ticket_details": "<p>Scheduled maintenance visit. Work the task list, log time against this ticket, and note anything needing quoting.</p>",
      "recurring_ticket_priority": "Low",
      "recurring_ticket_frequency": "Monthly",
      "recurring_ticket_by_day": null,
      "recurring_ticket_billable": "0",
      "recurring_ticket_start_date": "2024-12-01",
      "recurring_ticket_next_run": "2026-12-18",
      "recurring_ticket_schedule_time": null,
      "recurring_ticket_schedule_onsite": "0",
      "recurring_ticket_schedule_minutes": "60",
      "recurring_ticket_lead_days": "0",
      "recurring_ticket_lead_mode": "days",
      "recurring_ticket_paused_at": null,
      "recurring_ticket_created_at": "2024-12-01 09:00:00",
      "recurring_ticket_updated_at": null,
      "recurring_ticket_created_by": "1",
      "recurring_ticket_assigned_to": "1",
      "recurring_ticket_client_id": "1",
      "recurring_ticket_contact_id": "1",
      "recurring_ticket_asset_id": "0",
      "recurring_ticket_ticket_template_id": "0",
      "tasks": [
        {
          "name": "Check backup job results and last test restore",
          "estimate": 15
        },
        {
          "name": "Review patch and firmware compliance",
          "estimate": 15
        },
        {
          "name": "Check disk, memory and UPS health",
          "estimate": 15
        },
        {
          "name": "Walk the site for anything obviously broken",
          "estimate": 15
        },
        {
          "name": "Review the asset list for anything past warranty",
          "estimate": 15
        }
      ],
      "asset_ids": [
        1,
        8,
        9
      ],
      "fill_ins": []
    }
  ]
}
```

## POST create.php - Create a recurring ticket

Needs: Modify on Support

Makes a recurring ticket.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `subject` | text | Needed unless a template gives it one. `[Month]`, `[Quarter]` and the like are filled in each time. |
| `frequency` | choice: Three Days, Weekly, Biweekly, Monthly, Quarterly, Biannually, Annually, required | `Three Days`, `Weekly`, `Biweekly`, `Monthly`, `Quarterly`, `Biannually` or `Annually` |
| `start_date` | date | Its first run, as `2026-11-05` - today or later. Today if you leave it out. |
| `repeat_on` | text | Monthly to yearly ones: the weekday it repeats on, as its first run falls - `3WE` the third Wednesday, `-1FR` the last Friday. Leave it out for the same date each time. One the first run doesn't fall on is refused. |
| `details` | long text | The description. HTML is kept. |
| `priority` | choice: Low, Medium, High, Urgent | `Low`, `Medium` (the default), `High` or `Urgent` |
| `billable` | yes or no | `1` if the time on its tickets is billable. Needs **Modify** on Sales. Never billable on your own company's client record. |
| `assigned_to` | id | The agent its tickets go to. They're told, unless it's the key's own agent. |
| `contact_id` | id | The client's contact it's for |
| `asset_id` | id | The client's asset it's for |
| `asset_ids` | ids | The client's other assets, as a list |
| `category_id` | id | A ticket [category](/api/categories/read) |
| `ticket_template_id` | id | A [ticket template](/admin/ticket-templates) to raise its tickets from |
| `fill_ins` | JSON | The template's fill-ins answered, as for [tickets](/api/tickets/create#template) - once, for every ticket it raises |
| `tasks` | JSON | Its tasks: names, or `{"name": "Confirm FOC date", "estimate": 10}` |

From a template, it gets the template's subject, details, priority, category and agent unless you send them, its billing when the key's agent may set billing, and its tasks - the ones for the answers given - unless you send `tasks`. A field that won't do - a past date, a frequency or priority that isn't one, a contact or asset that isn't the client's, a required fill-in left out - is refused with `400` and why in `message`. The answer has `next_date`, its first run.

### Example: Example

```request
{
  "client_id": 1,
  "subject": "Quarterly firewall review",
  "frequency": "Quarterly",
  "start_date": "2027-01-15",
  "priority": "Medium",
  "asset_id": 1
}
```

```response 200
{
  "next_date": "2027-01-15",
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 21
    }
  ]
}
```

## POST update.php - Update a recurring ticket

Needs: Modify on Support

Changes a recurring ticket. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `recurring_ticket_id` | id, required | The recurring ticket |
| `client_id` | id | Its client. Needed when the key's agent can see only some clients. |
| `next_date` | date | Its next run, today or later. The schedule keeps to that day from then, and one that repeats on a weekday keeps to the same kind of weekday. |
| `subject` | text | Needed unless a template gives it one. `[Month]`, `[Quarter]` and the like are filled in each time. |
| `frequency` | choice: Three Days, Weekly, Biweekly, Monthly, Quarterly, Biannually, Annually | `Three Days`, `Weekly`, `Biweekly`, `Monthly`, `Quarterly`, `Biannually` or `Annually` |
| `repeat_on` | text | Monthly to yearly ones: the weekday it repeats on, as its first run falls - `3WE` the third Wednesday, `-1FR` the last Friday. Leave it out for the same date each time. One the first run doesn't fall on is refused. |
| `details` | long text | The description. HTML is kept. |
| `priority` | choice: Low, Medium, High, Urgent | `Low`, `Medium` (the default), `High` or `Urgent` |
| `billable` | yes or no | `1` if the time on its tickets is billable. Needs **Modify** on Sales. Never billable on your own company's client record. |
| `assigned_to` | id | The agent its tickets go to. They're told, unless it's the key's own agent. |
| `contact_id` | id | The client's contact it's for |
| `asset_id` | id | The client's asset it's for |
| `asset_ids` | ids | The client's other assets, as a list |
| `category_id` | id | A ticket [category](/api/categories/read) |
| `ticket_template_id` | id | A [ticket template](/admin/ticket-templates) to raise its tickets from |
| `fill_ins` | JSON | The template's fill-ins answered, as for [tickets](/api/tickets/create#template) - once, for every ticket it raises |
| `tasks` | JSON | Its tasks: names, or `{"name": "Confirm FOC date", "estimate": 10}` |

`repeat_on` is checked against its next run, and a frequency that isn't monthly to yearly clears it. `tasks` and `asset_ids` replace what it had. Its fill-ins keep their answers but for the ones you send in `fill_ins`.

### Example: Example

```request
{
  "recurring_ticket_id": 1,
  "client_id": 1,
  "next_date": "2027-02-01"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST raise.php - Raise its ticket now

Needs: Modify on Support

Raises its ticket now, as **Raise Now** does: set up as it says, the client told when ticket emails to clients are on, and the [new-ticket address](/admin/tickets) told. Its next run moves on, so this one takes that one's place. The answer has `ticket_id`, `ticket_reference` and `next_date`.

| Field | Type | Notes |
|---|---|---|
| `recurring_ticket_id` | id, required | The recurring ticket |
| `client_id` | id | Its client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "recurring_ticket_id": 1,
  "client_id": 1
}
```

```response 200
{
  "ticket_id": 1868,
  "ticket_reference": "TCK-1868",
  "next_date": "2027-01-18",
  "success": "True",
  "count": 1
}
```

## POST status.php - Pause or resume

Needs: Modify on Support

Pauses a recurring ticket - kept, raising nothing - or resumes it. Runs it missed while paused aren't raised; it picks up from today. The answer has `next_date`.

| Field | Type | Notes |
|---|---|---|
| `recurring_ticket_id` | id, required | The recurring ticket |
| `client_id` | id | Its client. Needed when the key's agent can see only some clients. |
| `status` | choice: 0, 1, required | `0` pauses it, `1` resumes it |

### Example: Pause

```request
{
  "recurring_ticket_id": 1,
  "client_id": 1,
  "status": 0
}
```

```response 200
{
  "next_date": "2026-12-18",
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a recurring ticket

Needs: Full on Support

Deletes a recurring ticket. Its tasks and other assets go with it, and the tickets it raised stay.

| Field | Type | Notes |
|---|---|---|
| `recurring_ticket_id` | id, required | The recurring ticket |
| `client_id` | id | Its client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "recurring_ticket_id": 1,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
