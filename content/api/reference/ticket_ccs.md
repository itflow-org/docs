---
title: Ticket CCs
description: The people copied in on every email about a ticket.
---

A ticket's CCs are copied in on every email about it, and their replies count as the client's - the **CC** list under the contact on the [ticket page](/service-desk/working-a-ticket#contact-site-and-vendor).

## GET read.php - List CCs

Needs: Read on Support

Lists a ticket's CCs, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `ticket_id` | id | This ticket's CCs, as they were added. You need this or `ticket_cc_id`. |
| `ticket_cc_id` | id | Just this CC |
| `client_id` | id | Only if the ticket is this client's |

`ticket_cc_vendor` is `1` for a [CC at the vendor](/service-desk/working-a-ticket#vendor-cc) - sent none of the client's emails, only the replies sent to them - and `0` for the client's. [Tickets](/api/tickets/read) come with their CCs too, as `ticket_ccs`.

### Example: A ticket's

```request
{
  "ticket_id": 93
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "ticket_cc_id": "1",
      "ticket_cc_name": null,
      "ticket_cc_email": "mwhitfield@ravenwooddental.example",
      "ticket_cc_vendor": "0",
      "ticket_cc_ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_client_id": "1"
    }
  ]
}
```

## POST create.php - Add CCs

Needs: Modify on Support

Adds CCs to a ticket.

| Field | Type | Notes |
|---|---|---|
| `ticket_id` | id, required | The ticket |
| `ticket_cc_email` | list, required | An email address, or several - a list, or one string separated by commas. One that isn't an email address is refused with `400`, and nothing is added. |
| `ticket_cc_notify` | yes or no | `1` to email each new CC a link to the ticket now, as the paper plane beside a CC on the ticket does - when ITFlow sends email. Never a CC at the vendor. |
| `ticket_cc_vendor` | yes or no | `1` to add them as [CCs at the vendor](/service-desk/working-a-ticket#vendor-cc), `0` as the client's. Left out, someone at the domain of the ticket's vendor, or of one of its CCs at the vendor, is one - as on the ticket page. |
| `client_id` | id | The ticket's client. Needed when the key's agent can see only some clients. |

Addresses already on the ticket and your own support addresses are left off - with nothing left to add, it's refused with `400`. A closed ticket's CCs can't be changed. Each one added goes in the ticket's history, from the key's agent.

`added` is each CC added, with the `ticket_cc_id` to take it off again and whether they're at the vendor. `notified` is how many were emailed.

### Example: Example

```request
{
  "ticket_id": 93,
  "ticket_cc_email": [
    "jlee@ravenwooddental.example",
    "it@ravenwooddental.example"
  ],
  "client_id": 1
}
```

```response 200
{
  "added": [
    {
      "ticket_cc_id": 25,
      "ticket_cc_email": "jlee@ravenwooddental.example",
      "ticket_cc_vendor": 0
    },
    {
      "ticket_cc_id": 26,
      "ticket_cc_email": "it@ravenwooddental.example",
      "ticket_cc_vendor": 0
    }
  ],
  "notified": 0,
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 25
    }
  ]
}
```

## POST delete.php - Remove a CC

Needs: Modify on Support

Takes a CC off a ticket. They get no more of its emails, and the ticket's history says who took them off.

| Field | Type | Notes |
|---|---|---|
| `ticket_cc_id` | id | The CC |
| `ticket_id` | id | Or the ticket, with `ticket_cc_email` |
| `ticket_cc_email` | text | Whose address to take off it |
| `client_id` | id | The ticket's client. Needed when the key's agent can see only some clients. |

It needs **Modify**, as taking a CC off on the ticket page does - not **Full**. A closed ticket's CCs can't be changed.

### Example: Example

```request
{
  "ticket_id": 93,
  "ticket_cc_email": "mwhitfield@ravenwooddental.example",
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
