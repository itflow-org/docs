---
title: Transfers
description: Money moved between two of your accounts - paying off a card, sweeping to savings, a processor's payout.
---

They're your business's own, not a client's, so a key whose agent can see only some clients can't change them. A line that has cleared on a [reconciled statement](/finance/reconciling) keeps its date, amount and account, and can't be deleted - undo that reconciliation first.

## GET read.php - List transfers

Needs: Read on Financial

Lists transfers, or gets one. Each has `transfer_date`, `transfer_amount`, both accounts' ids and names, `transfer_method` and `transfer_notes`.

| Parameter | Type | Notes |
|---|---|---|
| `transfer_id` | id | Just this transfer |
| `account_id` | id | Those out of or into this [account](/api/accounts) |
| `from` | date | Moved on or after this day |
| `to` | date | Moved on or before this day |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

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
  "total": 64,
  "data": [
    {
      "transfer_id": "64",
      "transfer_date": "2026-12-15",
      "transfer_amount": "500.00",
      "transfer_currency_code": "USD",
      "transfer_from_account_id": "2",
      "transfer_from_account_name": "Operating Checking",
      "transfer_to_account_id": "3",
      "transfer_to_account_name": "Business Savings",
      "transfer_method": "",
      "transfer_notes": "",
      "transfer_created_at": "2026-12-23 12:38:08",
      "transfer_updated_at": null
    },
    {
      "transfer_id": "63",
      "transfer_date": "2026-12-05",
      "transfer_amount": "4250.00",
      "transfer_currency_code": "USD",
      "transfer_from_account_id": "4",
      "transfer_from_account_name": "Merchant Settlement",
      "transfer_to_account_id": "2",
      "transfer_to_account_name": "Operating Checking",
      "transfer_method": "Merchant payout",
      "transfer_notes": "Card settlements paid out to the operating account",
      "transfer_created_at": "2026-12-05 10:30:00",
      "transfer_updated_at": null
    }
  ]
}
```

## POST create.php - Record a transfer

Needs: Modify on Financial

Records a transfer between two accounts.

| Field | Type | Notes |
|---|---|---|
| `transfer_date` | date, required | The day it moved |
| `transfer_amount` | number, required | How much |
| `transfer_from_account_id` | id, required | The [account](/api/accounts) it left |
| `transfer_to_account_id` | id, required | The account it went to |
| `transfer_method` | text | One of your [payment methods](/admin/billing#payment-methods) |
| `transfer_notes` | long text | Anything worth knowing |

### Example: Example

```request
{
  "transfer_date": "2026-12-15",
  "transfer_amount": 500,
  "transfer_from_account_id": 2,
  "transfer_to_account_id": 3
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 65
    }
  ]
}
```

## POST update.php - Update a transfer

Needs: Modify on Financial

Changes a transfer. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `transfer_id` | id, required | The transfer |
| `transfer_date` | date | The day it moved |
| `transfer_amount` | number | How much |
| `transfer_from_account_id` | id | The [account](/api/accounts) it left |
| `transfer_to_account_id` | id | The account it went to |
| `transfer_method` | text | One of your [payment methods](/admin/billing#payment-methods) |
| `transfer_notes` | long text | Anything worth knowing |

### Example: Example

```request
{
  "transfer_id": 64,
  "transfer_amount": 550
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a transfer

Needs: Full on Financial

Deletes a transfer - both its sides go.

| Field | Type | Notes |
|---|---|---|
| `transfer_id` | id, required | The transfer |

### Example: Example

```request
{
  "transfer_id": 64
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
