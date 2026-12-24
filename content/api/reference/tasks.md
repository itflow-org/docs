---
title: Tasks
description: The checklist on a ticket.
---

Once a ticket is resolved or closed its tasks stay as they are.

## GET read.php - List tasks

Needs: Read on Support

Lists a ticket's tasks with their approvals, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `ticket_id` | id | This ticket's tasks, in their order. You need this or `task_id`. |
| `task_id` | id | Just this task |
| `client_id` | id | Only if the ticket is this client's |

Each task has its `approvals`: who is asked - `approval_scope` `client` or `internal`, and `approval_type` - and `approval_status`: `pending`, `approved` or `declined`.

`task_completion_estimate` is in minutes.

### Example: A ticket's

```request
{
  "ticket_id": 1866
}
```

```response 200
{
  "success": "True",
  "count": 3,
  "data": [
    {
      "task_id": "3816",
      "task_name": "Free immediate space",
      "task_status": null,
      "task_order": "1",
      "task_completion_estimate": "15",
      "task_completed_at": null,
      "task_completed_by": null,
      "task_created_at": "2026-12-13 13:25:00",
      "task_updated_at": null,
      "task_ticket_id": "1866",
      "ticket_prefix": "TCK-",
      "ticket_number": "1866",
      "ticket_client_id": "20",
      "approvals": []
    },
    {
      "task_id": "3817",
      "task_name": "Identify growth",
      "task_status": null,
      "task_order": "2",
      "task_completion_estimate": "15",
      "task_completed_at": null,
      "task_completed_by": null,
      "task_created_at": "2026-12-13 13:25:00",
      "task_updated_at": null,
      "task_ticket_id": "1866",
      "ticket_prefix": "TCK-",
      "ticket_number": "1866",
      "ticket_client_id": "20",
      "approvals": []
    },
    {
      "task_id": "3818",
      "task_name": "Schedule capacity expansion",
      "task_status": null,
      "task_order": "3",
      "task_completion_estimate": "15",
      "task_completed_at": null,
      "task_completed_by": null,
      "task_created_at": "2026-12-13 13:25:00",
      "task_updated_at": null,
      "task_ticket_id": "1866",
      "ticket_prefix": "TCK-",
      "ticket_number": "1866",
      "ticket_client_id": "20",
      "approvals": []
    }
  ]
}
```

## POST create.php - Add a task

Needs: Modify on Support

Adds a task to the end of a ticket's list.

| Field | Type | Notes |
|---|---|---|
| `ticket_id` | id, required | The ticket |
| `client_id` | id | The ticket's client. Needed when the key's agent can see only some clients. |
| `task_name` | text, required | What to do - up to 255 characters |
| `task_completion_estimate` | number | How long it should take, in minutes |

### Example: Example

```request
{
  "ticket_id": 93,
  "client_id": 1,
  "task_name": "Call the provider",
  "task_completion_estimate": 15
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 3824
    }
  ]
}
```

## POST update.php - Update a task

Needs: Modify on Support

Changes a task. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `task_id` | id, required | The task |
| `client_id` | id | The ticket's client. Needed when the key's agent can see only some clients. |
| `task_name` | text | What to do - up to 255 characters |
| `task_order` | number | Its place in the list |
| `task_completion_estimate` | number | How long it should take, in minutes |

### Example: Example

```request
{
  "task_id": 3822,
  "client_id": 1,
  "task_name": "Call the provider and log the case"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST complete.php - Mark a task done

Needs: Modify on Support

Marks a task done, as the key's agent - or not done again. The ticket's history says so, as when it's ticked on the ticket.

| Field | Type | Notes |
|---|---|---|
| `task_id` | id, required | The task |
| `client_id` | id | The ticket's client. Needed when the key's agent can see only some clients. |
| `completed` | yes or no | `1`, the default, marks it done, and `0` not done again |

A task waiting on an approval, or whose approval was declined, can't be marked done.

### Example: Example

```request
{
  "task_id": 3822,
  "client_id": 1,
  "completed": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a task

Needs: Full on Support

Deletes a task. Its approvals go with it.

| Field | Type | Notes |
|---|---|---|
| `task_id` | id, required | The task |
| `client_id` | id | The ticket's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "task_id": 3822,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
