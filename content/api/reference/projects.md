---
title: Projects
description: Larger work, made of tickets.
---

A project with no client (`project_client_id` `0`) is internal work. A key whose agent can see only some clients can read internal projects, but not change them.

## GET read.php - List projects

Needs: Read on Support

Lists projects, or gets one with its tickets, phases and progress.

| Parameter | Type | Notes |
|---|---|---|
| `project_id` | id | Just this project, with its tickets and progress |
| `client_id` | id | Just this client's projects. `0` for internal ones. |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

Open, completed and archived projects are all listed - `project_completed_at` and `project_archived_at` tell them apart. Each has its `project_reference`, the number people see.

With `project_id`, the project also has `tickets` - its tickets of the clients the key's agent can see, with their status and `ticket_project_phase_id`, the phase each is in (`0` for none) - `phases`, its [phases](/service-desk/projects#phases) in order, each with its `project_phase_id`, `project_phase_number`, `project_phase_name`, `project_phase_start`, `project_phase_due`, `project_phase_budget_hours`, `project_phase_completed_at` and its own `stats` (tickets, open, done, overdue and seconds, as below), and `stats`, its progress as on its page:

| Field | Notes |
|---|---|
| `tickets`, `open`, `done`, `overdue` | How many tickets it has, how many are open and done, and how many open ones are past due |
| `tasks`, `tasks_done` | The tasks on its tickets, and how many are done |
| `seconds`, `billable_seconds`, `unbilled_seconds` | The time logged on its tickets - all of it, the billable part, and what of that isn't invoiced yet - in seconds |
| `last_activity` | When one of its tickets last changed |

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
  "total": 42,
  "data": [
    {
      "project_id": "1",
      "project_prefix": "PRJ-",
      "project_number": "1",
      "project_name": "Onboarding - Ravenwood Dental Group",
      "project_description": "Take on Ravenwood Dental Group: document the environment, deploy monitoring and backup, capture credentials, standardize the endpoint build and hand over to the service desk.",
      "project_start": "2024-12-03",
      "project_due": "2025-01-28",
      "project_budget_hours": "16.00",
      "project_manager": "1",
      "project_contact_id": "1",
      "project_created_at": "2024-12-03 09:30:00",
      "project_updated_at": null,
      "project_completed_at": "2025-01-26 16:00:00",
      "project_archived_at": null,
      "project_client_id": "1",
      "project_reference": "PRJ-1"
    },
    {
      "project_id": "2",
      "project_prefix": "PRJ-",
      "project_number": "2",
      "project_name": "Server and network refresh",
      "project_description": "Replaced end of life server hardware, rebuilt the switching and brought the site onto the standard build.",
      "project_start": "2025-09-04",
      "project_due": "2025-11-20",
      "project_budget_hours": "40.00",
      "project_manager": "1",
      "project_contact_id": "1",
      "project_created_at": "2025-09-04 09:30:00",
      "project_updated_at": null,
      "project_completed_at": "2025-11-18 16:45:00",
      "project_archived_at": null,
      "project_client_id": "1",
      "project_reference": "PRJ-2"
    }
  ]
}
```

### Example: One, with its progress

```request
{
  "project_id": 3
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "project_id": "3",
      "project_prefix": "PRJ-",
      "project_number": "3",
      "project_name": "Imaging server replacement",
      "project_description": "Replace the end of life imaging server and migrate the patient imaging database with no clinic downtime.",
      "project_start": "2026-10-29",
      "project_due": "2026-12-07",
      "project_budget_hours": "12.00",
      "project_manager": "1",
      "project_contact_id": "1",
      "project_created_at": "2026-11-08 10:00:00",
      "project_updated_at": null,
      "project_completed_at": null,
      "project_archived_at": null,
      "project_client_id": "1",
      "project_reference": "PRJ-3",
      "tickets": [
        {
          "ticket_id": "93",
          "ticket_prefix": "TCK-",
          "ticket_number": "93",
          "ticket_subject": "Site internet dropping intermittently",
          "ticket_status": "2",
          "ticket_status_name": "Open",
          "ticket_priority": "High",
          "ticket_assigned_to": "1",
          "ticket_due_at": null,
          "ticket_resolved_at": null,
          "ticket_closed_at": null,
          "ticket_client_id": "1",
          "ticket_project_phase_id": "0"
        },
        {
          "ticket_id": "94",
          "ticket_prefix": "TCK-",
          "ticket_number": "94",
          "ticket_subject": "New starter setup - workstation, mailbox and access",
          "ticket_status": "3",
          "ticket_status_name": "On Hold",
          "ticket_priority": "Medium",
          "ticket_assigned_to": "1",
          "ticket_due_at": null,
          "ticket_resolved_at": null,
          "ticket_closed_at": null,
          "ticket_client_id": "1",
          "ticket_project_phase_id": "0"
        }
      ],
      "stats": {
        "tickets": 2,
        "open": 2,
        "done": 0,
        "overdue": 0,
        "tasks": 10,
        "tasks_done": 2,
        "seconds": 7800,
        "billable_seconds": 7800,
        "unbilled_seconds": 7800,
        "last_activity": "2026-12-14 16:02:00"
      },
      "phases": []
    }
  ]
}
```

## POST create.php - Create a project

Needs: Modify on Support

Starts a project, with a project template's tickets if you like.

| Field | Type | Notes |
|---|---|---|
| `project_name` | text, required | Its name |
| `client_id` | id | The client. Leave it out for internal work. |
| `project_description` | long text | Its scope - what it's for and what's included |
| `project_start` | date | When it starts, as `2026-11-05` |
| `project_due` | date | When it's due. It can't be before the start. |
| `project_budget_hours` | number | The hours sold for it |
| `project_manager` | id | An active agent's `technician_id`. They're told, unless it's the key's own agent. |
| `project_contact_id` | id | The client contact who signs it off - one of the client's |
| `project_template_id` | id | A [project template](/admin/ticket-templates) whose tickets to raise on it, in order |
| `assign_to_manager` | yes or no | `1` gives the template's tickets to the manager. Otherwise each goes to its ticket template's agent. |

It gets the next project number, as New Project gives it. A template's tickets are each set up as their ticket template says - category, priority, billing, agent, due time, tags and tasks - for the project's contact. The client isn't emailed about them. The answer has `project_reference` and `tickets_raised`.

A name left out, a date that isn't one, or a manager, contact, client or template that won't do is refused with `400` and why in `message`.

### Example: Example

```request
{
  "project_name": "Phone system replacement",
  "client_id": 1,
  "project_description": "Move both sites to the new phone system.",
  "project_start": "2027-01-11",
  "project_due": "2027-02-26",
  "project_manager": 1
}
```

```response 200
{
  "project_reference": "PRJ-43",
  "tickets_raised": 0,
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 43
    }
  ]
}
```

## POST update.php - Update a project

Needs: Modify on Support

Changes a project. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `project_id` | id, required | The project |
| `client_id` | id | The project's client. Needed when the key's agent can see only some clients. |
| `project_name` | text | Its name |
| `project_description` | long text | Its scope - what it's for and what's included |
| `project_start` | date | When it starts, as `2026-11-05` |
| `project_due` | date | When it's due. It can't be before the start. |
| `project_budget_hours` | number | The hours sold for it |
| `project_manager` | id | An active agent's `technician_id`. They're told, unless it's the key's own agent. |
| `project_contact_id` | id | The client contact who signs it off - one of the client's |

Send an empty `project_start`, `project_due` or `project_budget_hours` to clear it. A new manager is told. An archived project can't be changed - unarchive it first.

### Example: Example

```request
{
  "project_id": 3,
  "client_id": 1,
  "project_due": "2027-01-29"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST apply_template.php - Add a template's tickets

Needs: Modify on Support

Raises a project template's tickets on an open project, as **Add Tickets** does on its page. The answer has `tickets_raised`.

| Field | Type | Notes |
|---|---|---|
| `project_id` | id, required | The project |
| `client_id` | id | The project's client. Needed when the key's agent can see only some clients. |
| `project_template_id` | id, required | The project template |
| `assign_to_manager` | yes or no | Gives them to the project's manager |

To put one ticket on a project, send `ticket_project_id` when you [create](/api/tickets/create) or [update](/api/tickets/update) it, and `0` to take it off. The project has to be the ticket's client's, or an internal one - an internal project takes any client's tickets. `ticket_project_phase_id` puts it in one of the project's phases.

### Example: Example

```request
{
  "project_id": 3,
  "client_id": 1,
  "project_template_id": 1
}
```

```response 200
{
  "tickets_raised": 1,
  "success": "True",
  "count": 1
}
```

## POST complete.php - Complete a project

Needs: Modify on Support

Marks a project complete - only once none of its tickets is open. Otherwise the answer says how many are.

| Field | Type | Notes |
|---|---|---|
| `project_id` | id, required | The project |
| `client_id` | id | The project's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "project_id": 42,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST reopen.php - Reopen a project

Needs: Modify on Support

Brings a completed project back. An archived one has to be unarchived first.

| Field | Type | Notes |
|---|---|---|
| `project_id` | id, required | The project |
| `client_id` | id | The project's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "project_id": 2,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a project

Needs: Modify on Support

Archives a project. Its tickets stay as they are.

| Field | Type | Notes |
|---|---|---|
| `project_id` | id, required | The project |
| `client_id` | id | The project's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "project_id": 2,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a project

Needs: Modify on Support

Brings an archived project back. It's open again, or completed if it was.

| Field | Type | Notes |
|---|---|---|
| `project_id` | id, required | The project |
| `client_id` | id | The project's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "project_id": 2,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a project

Needs: Full on Support

Deletes an archived project for good. Its tickets stay, no longer part of a project. It has to be [archived](/api/projects/archive) first.

| Field | Type | Notes |
|---|---|---|
| `project_id` | id, required | The project |
| `client_id` | id | The project's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "project_id": 2,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
