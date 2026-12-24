---
title: Client portal invites
description: Inviting people to a client's portal.
---

## GET read.php - List waiting invites

Needs: Read on Clients

Lists the invites to a client's portal that nobody has accepted yet, newest first.

| Parameter | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |

`invite_state` is `pending`, or `expired` once its link has run out. `invite_by` is who sent it, `invite_sent_count` how many times it has gone, and `invite_expires_at` when its link stops working. To send one again with a new link, [invite](/api/portal_invites/create) the same email again.

### Example: Example

```request
{
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "invite_id": 1,
      "invite_email": "jortiz@ravenwooddental.example",
      "invite_name": "Janelle Ortiz",
      "invite_billing": 1,
      "invite_technical": 0,
      "invite_state": "pending",
      "invite_by": "",
      "invite_created_at": "2026-12-23 12:38:07",
      "invite_sent_at": "2026-12-23 12:38:07",
      "invite_sent_count": 1,
      "invite_expires_at": "2026-12-30 12:38:07"
    }
  ]
}
```

## POST create.php - Invite someone

Needs: Modify on Clients

Invites someone to a client's portal.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `email` | text, required | Who to invite |
| `name` | text | Their name, filled in for them |
| `billing` | yes or no | They join as a billing contact |
| `technical` | yes or no | They join as a technical contact |

They get the same invite an agent sends from the client's Contacts, from your company: they choose their own password from its link, and become a contact with portal access - or the client's contact with that address is given access. Asked again, a waiting invite goes again with a new link. It needs mail set up, to send it.

The answer's `invite` is `invited`, `resent` or `skipped` - with why in `message`, such as someone who signs in already.

### Example: Example

```request
{
  "client_id": 1,
  "email": "jortiz@ravenwooddental.example",
  "name": "Janelle Ortiz",
  "billing": 1
}
```

```response 200
{
  "invite": "resent",
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 1
    }
  ]
}
```

## POST cancel.php - Cancel an invite

Needs: Modify on Clients

Cancels a waiting invite. Its link stops working.

| Field | Type | Notes |
|---|---|---|
| `invite_id` | id, required | The invite |
| `client_id` | id, required | The client |

### Example: Example

```request
{
  "invite_id": 1,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
