---
title: Prepaid hours
description: The blocks of hours a client paid for ahead.
---

[Prepaid hours](/billing/prepaid-hours) go on a contract, and come with it from [List contracts](/api/contracts/read), with `contract_id`. Time is drawn from them with [Draw time](/api/contracts/draw).

## POST create.php - Add hours

Needs: Modify on Sales

Adds a block of hours to a draft or active contract, or a cancelled one until its last day.

| Field | Type | Notes |
|---|---|---|
| `contract_id` | id, required | The contract |
| `client_id` | id | The contract's client. Needed when the key's agent can see only some clients. |
| `hours` | number, required | How many |
| `bought` | date, required | The day they were bought |
| `expires` | date | The day they run out. Never, if you leave it out. |
| `price` | number | What they cost |
| `note` | text | A note about them |
| `invoice` | yes or no | `1` makes a draft invoice for them. It needs a price. |
| `category` | id | That invoice's income [category](/api/categories) |

The answer has `invoice_id` and `invoice_reference` when an invoice was made.

### Example: Example

```request
{
  "contract_id": 21,
  "client_id": 1,
  "hours": 10,
  "bought": "2026-12-15",
  "expires": "2027-12-15",
  "price": 1250
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 2
    }
  ]
}
```

## POST delete.php - Delete hours

Needs: Full on Sales

Deletes a block of hours. One that time was drawn from is kept, and an invoice made for it stays.

| Field | Type | Notes |
|---|---|---|
| `contract_block_id` | id, required | The block - from the contract's `hours` |
| `client_id` | id | The contract's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "contract_block_id": 1,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
