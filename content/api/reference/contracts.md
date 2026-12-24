---
title: Contracts
description: Agreements with clients - starting, renewing, signing and billing them.
---

Your [own company's client record](/clients/clients#your-company) isn't billed: a new contract for it is refused with `403`.

## GET read.php - List contracts

Needs: Read on Sales

Lists contracts, or gets one with its prepaid hours and signature.

| Parameter | Type | Notes |
|---|---|---|
| `contract_id` | id | Just this contract, with its `hours` and `signature` |
| `client_id` | id | Just this client's |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

`contract_status` is `Draft`, `Active`, `Ended` or `Cancelled`. With `contract_id`, `hours` is its [prepaid hours](/billing/prepaid-hours) - `bought`, `used`, `left`, `lapsed`, `next_expiry`, `unlimited` (`true` while it has [unlimited support hours](/billing/prepaid-hours#unlimited)) and each of its `blocks` - and `signature` its latest [signing request](/billing/contract-signing): its `contract_signature_id`, `state` - `sent` or `viewed` while it waits on the client, `countersign` once they signed, `signed` by both, or `withdrawn` - and who it went to.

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
  "total": 22,
  "data": [
    {
      "contract_id": "1",
      "contract_name": "Managed Services Agreement",
      "contract_status": "Active",
      "contract_type": "managed",
      "contract_details": null,
      "contract_client_id": "1",
      "contract_rate_standard": "145.00",
      "contract_rate_after_hours": "220.00",
      "contract_net_terms": "15",
      "contract_support_hours": "Weekdays 8:00 to 18:00",
      "contract_start_date": "2024-12-01",
      "contract_end_date": "2027-11-30",
      "contract_created_at": "2024-12-01 09:20:00",
      "contract_updated_at": null,
      "contract_archived_at": null,
      "contract_term_months": "12",
      "contract_auto_renew": "1",
      "contract_notice_days": "60",
      "contract_sla_low_id": "1",
      "contract_sla_medium_id": "1",
      "contract_sla_high_id": "3",
      "contract_sla_urgent_id": "3",
      "contract_template_id": "0",
      "contract_contact_id": "0",
      "contract_owner_id": "0",
      "contract_notes": null,
      "contract_renewed_at": null,
      "contract_reminded_at": null,
      "contract_cancelled_at": null,
      "contract_cancel_reason": null,
      "contract_created_by": "0",
      "contract_monthly_hours": "0.00",
      "contract_unlimited_hours": "0",
      "contract_hours_alert": "0.00",
      "contract_hours_alerted_at": null,
      "contract_recurring_invoice_id": "0",
      "contract_recurring_stopped_at": null
    },
    {
      "contract_id": "2",
      "contract_name": "Managed Services Agreement",
      "contract_status": "Active",
      "contract_type": "managed",
      "contract_details": null,
      "contract_client_id": "2",
      "contract_rate_standard": "155.00",
      "contract_rate_after_hours": "235.00",
      "contract_net_terms": "30",
      "contract_support_hours": "Weekdays 8:00 to 18:00",
      "contract_start_date": "2024-12-01",
      "contract_end_date": "2027-11-30",
      "contract_created_at": "2024-12-01 09:20:00",
      "contract_updated_at": null,
      "contract_archived_at": null,
      "contract_term_months": "12",
      "contract_auto_renew": "1",
      "contract_notice_days": "60",
      "contract_sla_low_id": "1",
      "contract_sla_medium_id": "1",
      "contract_sla_high_id": "3",
      "contract_sla_urgent_id": "3",
      "contract_template_id": "0",
      "contract_contact_id": "0",
      "contract_owner_id": "0",
      "contract_notes": null,
      "contract_renewed_at": null,
      "contract_reminded_at": null,
      "contract_cancelled_at": null,
      "contract_cancel_reason": null,
      "contract_created_by": "0",
      "contract_monthly_hours": "0.00",
      "contract_unlimited_hours": "0",
      "contract_hours_alert": "0.00",
      "contract_hours_alerted_at": null,
      "contract_recurring_invoice_id": "0",
      "contract_recurring_stopped_at": null
    }
  ]
}
```

### Example: One contract

```request
{
  "contract_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "contract_id": "1",
      "contract_name": "Managed Services Agreement",
      "contract_status": "Active",
      "contract_type": "managed",
      "contract_details": null,
      "contract_client_id": "1",
      "contract_rate_standard": "145.00",
      "contract_rate_after_hours": "220.00",
      "contract_net_terms": "15",
      "contract_support_hours": "Weekdays 8:00 to 18:00",
      "contract_start_date": "2024-12-01",
      "contract_end_date": "2027-11-30",
      "contract_created_at": "2024-12-01 09:20:00",
      "contract_updated_at": null,
      "contract_archived_at": null,
      "contract_term_months": "12",
      "contract_auto_renew": "1",
      "contract_notice_days": "60",
      "contract_sla_low_id": "1",
      "contract_sla_medium_id": "1",
      "contract_sla_high_id": "3",
      "contract_sla_urgent_id": "3",
      "contract_template_id": "0",
      "contract_contact_id": "0",
      "contract_owner_id": "0",
      "contract_notes": null,
      "contract_renewed_at": null,
      "contract_reminded_at": null,
      "contract_cancelled_at": null,
      "contract_cancel_reason": null,
      "contract_created_by": "0",
      "contract_monthly_hours": "0.00",
      "contract_unlimited_hours": "0",
      "contract_hours_alert": "0.00",
      "contract_hours_alerted_at": null,
      "contract_recurring_invoice_id": "0",
      "contract_recurring_stopped_at": null,
      "hours": {
        "bought": 0,
        "used": 0,
        "left": 0,
        "lapsed": 0,
        "next_expiry": "",
        "next_expiry_hours": 0,
        "blocks": [],
        "unlimited": false
      },
      "signature": null
    }
  ]
}
```

## POST create.php - Create a contract

Needs: Modify on Sales

Makes a contract, as a draft or active.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `contract_name` | text, required | Its name |
| `contract_type` | choice: managed, comanaged, block, time_materials, break_fix, project, other | `managed` (the default), `comanaged`, `block`, `time_materials`, `break_fix`, `project` or `other` |
| `contract_status` | choice: Draft, Active | `Draft` if you leave it out |
| `contract_start_date` | date | The day it starts |
| `contract_end_date` | date | Its last day |
| `contract_term_months` | number | Its term, in months |
| `contract_auto_renew` | yes or no | Whether it renews by itself |
| `contract_notice_days` | number | The notice to cancel, in days |
| `contract_contact_id` | id | The client's [contact](/api/contacts) |
| `contract_owner_id` | id | Your [agent](/api/technicians) who owns it |
| `contract_template_id` | id | A [contract template](/admin/contract-templates) |
| `contract_details` | long text | What it says, as HTML |
| `contract_notes` | long text | Notes only your team sees |
| `contract_net_terms` | number | Its payment terms, in days |
| `contract_rate_standard` | number | Its hourly rate. Empty for your default - 0 is a rate of nothing. |
| `contract_rate_after_hours` | number | Its hourly rate outside business hours. Empty for your default. |
| `contract_support_hours` | text | When support is there, in your own words |
| `contract_sla_low_id` | id | The [SLA](/admin/tickets#slas) for Low tickets |
| `contract_sla_medium_id` | id | The SLA for Medium tickets |
| `contract_sla_high_id` | id | The SLA for High tickets |
| `contract_sla_urgent_id` | id | The SLA for Urgent tickets |
| `contract_monthly_hours` | number | Hours included each month |
| `contract_hours_alert` | number | How few hours left to be told at |
| `contract_unlimited_hours` | yes or no | `1` for [unlimited support hours](/billing/prepaid-hours#unlimited), or `0`. It empties `contract_monthly_hours` and `contract_hours_alert`. With a `contract_rate_after_hours` above 0, time worked outside business hours isn't covered and bills at it. |

### Example: Example

```request
{
  "client_id": 1,
  "contract_name": "After-hours support",
  "contract_type": "time_materials",
  "contract_start_date": "2027-01-01",
  "contract_end_date": "2027-12-31",
  "contract_rate_after_hours": 195
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 23
    }
  ]
}
```

## POST update.php - Update a contract

Needs: Modify on Sales

Changes a contract. Only what you send changes, and it stays with its client and in its status.

| Field | Type | Notes |
|---|---|---|
| `contract_id` | id, required | The contract |
| `client_id` | id | The contract's client. Needed when the key's agent can see only some clients. |
| `contract_name` | text | Its name |
| `contract_type` | choice: managed, comanaged, block, time_materials, break_fix, project, other | `managed` (the default), `comanaged`, `block`, `time_materials`, `break_fix`, `project` or `other` |
| `contract_start_date` | date | The day it starts |
| `contract_end_date` | date | Its last day |
| `contract_term_months` | number | Its term, in months |
| `contract_auto_renew` | yes or no | Whether it renews by itself |
| `contract_notice_days` | number | The notice to cancel, in days |
| `contract_contact_id` | id | The client's [contact](/api/contacts) |
| `contract_owner_id` | id | Your [agent](/api/technicians) who owns it |
| `contract_template_id` | id | A [contract template](/admin/contract-templates) |
| `contract_details` | long text | What it says, as HTML |
| `contract_notes` | long text | Notes only your team sees |
| `contract_net_terms` | number | Its payment terms, in days |
| `contract_rate_standard` | number | Its hourly rate. Empty for your default - 0 is a rate of nothing. |
| `contract_rate_after_hours` | number | Its hourly rate outside business hours. Empty for your default. |
| `contract_support_hours` | text | When support is there, in your own words |
| `contract_sla_low_id` | id | The [SLA](/admin/tickets#slas) for Low tickets |
| `contract_sla_medium_id` | id | The SLA for Medium tickets |
| `contract_sla_high_id` | id | The SLA for High tickets |
| `contract_sla_urgent_id` | id | The SLA for Urgent tickets |
| `contract_monthly_hours` | number | Hours included each month |
| `contract_hours_alert` | number | How few hours left to be told at |
| `contract_unlimited_hours` | yes or no | `1` for [unlimited support hours](/billing/prepaid-hours#unlimited), or `0`. It empties `contract_monthly_hours` and `contract_hours_alert`. With a `contract_rate_after_hours` above 0, time worked outside business hours isn't covered and bills at it. |

A contract out for signature whose wording changes has that request withdrawn; the answer's `withdrawn` is `1` then.

### Example: Example

```request
{
  "contract_id": 21,
  "client_id": 1,
  "contract_notice_days": 60
}
```

```response 200
{
  "withdrawn": 1,
  "success": "True",
  "count": 1
}
```

## POST activate.php - Put a draft in force

Needs: Modify on Sales

Makes a draft contract active.

| Field | Type | Notes |
|---|---|---|
| `contract_id` | id, required | The contract |
| `client_id` | id | The contract's client. Needed when the key's agent can see only some clients. |
| `start_date` | date, required | The day it's in force from |

Its recurring invoice starts or stops to match - the answer's `recurring` says which.

### Example: Example

```request
{
  "contract_id": 21,
  "client_id": 1,
  "start_date": "2027-01-01"
}
```

```response 200
{
  "recurring": "",
  "success": "True",
  "count": 1
}
```

## POST renew.php - Renew a contract

Needs: Modify on Sales

Gives a contract a new last day.

| Field | Type | Notes |
|---|---|---|
| `contract_id` | id, required | The contract |
| `client_id` | id | The contract's client. Needed when the key's agent can see only some clients. |
| `end_date` | date, required | Its new last day - after its current one, and not in the past |

Its recurring invoice starts or stops to match - the answer's `recurring` says which.

### Example: Example

```request
{
  "contract_id": 21,
  "client_id": 1,
  "end_date": "2028-12-31"
}
```

```response 200
{
  "recurring": "",
  "success": "True",
  "count": 1
}
```

## POST cancel.php - Cancel a contract

Needs: Modify on Sales

Cancels a contract. A signing request still out is withdrawn.

| Field | Type | Notes |
|---|---|---|
| `contract_id` | id, required | The contract |
| `client_id` | id | The contract's client. Needed when the key's agent can see only some clients. |
| `last_day` | date, required | The day it's in force until |
| `reason` | text | Why |

Its recurring invoice starts or stops to match - the answer's `recurring` says which.

### Example: Example

```request
{
  "contract_id": 21,
  "client_id": 1,
  "last_day": "2027-06-30",
  "reason": "Moved to managed services"
}
```

```response 200
{
  "recurring": "",
  "withdrawn": 1,
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a contract

Needs: Full on Sales

Deletes a contract - not once tickets drew on its prepaid hours, or it was signed by both sides.

| Field | Type | Notes |
|---|---|---|
| `contract_id` | id, required | The contract |
| `client_id` | id | The contract's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "contract_id": 21,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST send.php - Send it for signature

Needs: Modify on Sales

Emails one of the client's contacts a link to read and sign it. Countersigning is done in ITFlow.

| Field | Type | Notes |
|---|---|---|
| `contract_id` | id, required | The contract |
| `client_id` | id | The contract's client. Needed when the key's agent can see only some clients. |
| `contact_id` | id | One of the client's [contacts](/api/contacts) with an email address |
| `to_name` | text | Or the name of someone else |
| `to_email` | email | And their email address |
| `note` | long text | A note for the email |
| `contract_signature_id` | id | Sends the link of a request still waiting again, instead |

The answer has `contract_signature_id`, and `emailed` - `0` when ITFlow doesn't send mail, and the link is then on the contract's page to send yourself.

### Example: Example

```request
{
  "contract_id": 21,
  "client_id": 1,
  "contact_id": 2
}
```

```response 200
{
  "contract_signature_id": 2,
  "emailed": 1,
  "success": "True",
  "count": 1
}
```

## POST withdraw.php - Withdraw a signing request

Needs: Modify on Sales

Takes back a signing request. Its link no longer signs anything.

| Field | Type | Notes |
|---|---|---|
| `contract_id` | id, required | The contract |
| `client_id` | id | The contract's client. Needed when the key's agent can see only some clients. |
| `contract_signature_id` | id, required | The request - from the contract's `signature` |

### Example: Example

```request
{
  "contract_id": 21,
  "client_id": 1,
  "contract_signature_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST draw.php - Draw time from its hours

Needs: Modify on Sales

Draws the time on the client's done tickets waiting to bill from the contract's prepaid hours now. The nightly run does it too.

| Field | Type | Notes |
|---|---|---|
| `contract_id` | id, required | The contract |
| `client_id` | id | The contract's client. Needed when the key's agent can see only some clients. |
| `ticket_id` | id | Just this ticket's time |

The answer has `tickets`, `hours`, what's `left`, `overage` - hours over what was left, still to bill - and `unlimited`, `true` when it drew on unlimited support hours.

### Example: Example

```request
{
  "contract_id": 22,
  "client_id": 1
}
```

```response 200
{
  "tickets": [
    "TCK-90",
    "TCK-86",
    "TCK-87",
    "TCK-91",
    "TCK-88",
    "TCK-1867"
  ],
  "hours": 5,
  "left": 5,
  "unlimited": false,
  "overage": 0,
  "success": "True",
  "count": 1
}
```

## POST put_back.php - Put time back

Needs: Modify on Sales

Gives a ticket's time back to the contract's prepaid hours, so it's to bill as usual again - not once it's on an invoice. The answer has `hours`.

| Field | Type | Notes |
|---|---|---|
| `contract_id` | id, required | The contract |
| `client_id` | id | The contract's client. Needed when the key's agent can see only some clients. |
| `ticket_id` | id, required | The ticket |

### Example: Example

```request
{
  "contract_id": 22,
  "client_id": 1,
  "ticket_id": 1867
}
```

```response 200
{
  "hours": 1.5,
  "success": "True",
  "count": 1
}
```

## POST recurring.php - Give it a recurring invoice

Needs: Modify on Sales

Gives a contract the recurring invoice that bills it. It runs while the contract is in force.

| Field | Type | Notes |
|---|---|---|
| `contract_id` | id, required | The contract |
| `client_id` | id | The contract's client. Needed when the key's agent can see only some clients. |
| `recurring_invoice_id` | id | One of the client's [recurring invoices](/api/recurring_invoices) that isn't another contract's. Leave it out to make a new one. |
| `item_name` | text | A new one's line. Needed to make one. |
| `amount` | number | A new one's amount. Needed to make one. |
| `frequency` | choice: month, quarter, year | `month` if you leave it out |
| `start` | date | Its first invoice |
| `description` | long text | What is under the line's name |
| `tax_id` | id | The line's [tax](/api/taxes) |
| `category` | id | Its income [category](/api/categories) |

The answer has `recurring_invoice_id`, `reference` and `state`.

### Example: Make a new one

```request
{
  "contract_id": 21,
  "client_id": 1,
  "item_name": "After-hours support",
  "amount": 250
}
```

```response 200
{
  "recurring_invoice_id": 20,
  "reference": "REC-20",
  "state": "stopped",
  "success": "True",
  "count": 1
}
```

## POST unlink.php - Unlink its recurring invoice

Needs: Modify on Sales

Takes the recurring invoice off a contract. The recurring invoice carries on as it is, running or paused.

| Field | Type | Notes |
|---|---|---|
| `contract_id` | id, required | The contract |
| `client_id` | id | The contract's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "contract_id": 21,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
