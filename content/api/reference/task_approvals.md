---
title: Task approvals
description: Asking the client, or someone on your team, to approve a task before it is done.
---

A task's approvals come with it from [List tasks](/api/tasks/read).

## POST create.php - Ask for approval

Needs: Modify on Support

Asks for a task to be approved.

| Field | Type | Notes |
|---|---|---|
| `task_id` | id, required | The task |
| `client_id` | id | The ticket's client. Needed when the key's agent can see only some clients. |
| `approval_scope` | choice: client, internal, required | `client` or `internal` (your team) |
| `approval_type` | choice: any, technical, billing, specific | From the client: `any` - the ticket's contact, the default - `technical` or `billing` (the client's technical or billing contacts). From your team: `any` - any agent but the key's - or `specific`. |
| `approval_required_user_id` | id | With `specific`, the agent who has to approve it |

They're emailed, with a link to approve or decline it. An agent asked by name is told in ITFlow too. The answer has `emailed`, how many it went to. A task that's done, or on a resolved or closed ticket, isn't asked about.

### Example: Example

```request
{
  "task_id": 3822,
  "client_id": 1,
  "approval_scope": "client",
  "approval_type": "any"
}
```

```response 200
{
  "emailed": 1,
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 2
    }
  ]
}
```

## POST approve.php - Approve a task

Needs: Modify on Support

Approves a task as the key's agent: a pending approval asked of your team - of this agent, or of anyone but the agent who asked. The agent who asked is told. The client approves theirs from the email.

| Field | Type | Notes |
|---|---|---|
| `approval_id` | id, required | The approval |
| `client_id` | id | The ticket's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "approval_id": 1,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Remove an approval

Needs: Full on Support

Takes an approval off a task, whatever its status.

| Field | Type | Notes |
|---|---|---|
| `approval_id` | id, required | The approval |
| `client_id` | id | The ticket's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "approval_id": 1,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
