---
title: Other income
description: Money in that isn't a payment on an invoice - a referral fee, interest, a refund from a supplier.
---

They're on [Payments](/finance/payments#record-another-payment) in ITFlow. A line that has cleared on a [reconciled statement](/finance/reconciling) keeps its date, amount and account, and can't be deleted - undo that reconciliation first.

## GET read.php - List other income

Needs: Read on Financial

Lists other income, or gets one. Each has its `category_name`, `account_name` and `client_name`. The in side of a transfer isn't listed.

| Parameter | Type | Notes |
|---|---|---|
| `revenue_id` | id | Just this one |
| `client_id` | id | Just this client's. `0` for income of no client. |
| `from` | date | Dated on or after this day |
| `to` | date | Dated on or before this day |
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
  "total": 71,
  "data": [
    {
      "revenue_id": "134",
      "revenue_date": "2026-12-12",
      "revenue_amount": "150.00",
      "revenue_currency_code": "USD",
      "revenue_payment_method": null,
      "revenue_reference": "",
      "revenue_description": "Referral fee",
      "revenue_created_at": "2026-12-23 12:38:08",
      "revenue_updated_at": null,
      "revenue_archived_at": null,
      "revenue_category_id": "120",
      "revenue_account_id": "2",
      "revenue_client_id": "0",
      "revenue_created_by": "1",
      "revenue_import_key": null,
      "revenue_reconciliation_id": null,
      "revenue_deposit_transfer_id": null,
      "category_name": "Referral Fees",
      "account_name": "Operating Checking",
      "client_name": null
    },
    {
      "revenue_id": "133",
      "revenue_date": "2026-11-28",
      "revenue_amount": "33.35",
      "revenue_currency_code": "USD",
      "revenue_payment_method": "ACH",
      "revenue_reference": "INT-05DA1A15",
      "revenue_description": "Interest on the tax reserve",
      "revenue_created_at": "2026-11-28 11:05:00",
      "revenue_updated_at": null,
      "revenue_archived_at": null,
      "revenue_category_id": "118",
      "revenue_account_id": "3",
      "revenue_client_id": "0",
      "revenue_created_by": "1",
      "revenue_import_key": null,
      "revenue_reconciliation_id": null,
      "revenue_deposit_transfer_id": null,
      "category_name": "Interest",
      "account_name": "Business Savings",
      "client_name": null
    }
  ]
}
```

## POST create.php - Record other income

Needs: Modify on Financial

Records money in.

| Field | Type | Notes |
|---|---|---|
| `revenue_date` | date, required | The day it came in |
| `revenue_amount` | number, required | How much, in the account's currency |
| `revenue_account_id` | id, required | The [account](/api/accounts) it went into |
| `revenue_category_id` | id, required | An income [category](/api/categories) |
| `revenue_client_id` | id | The client it came from |
| `revenue_payment_method` | text | One of your [payment methods](/admin/billing#payment-methods) |
| `revenue_reference` | text | A check or transaction number |
| `revenue_description` | long text | What it was |

### Example: Example

```request
{
  "revenue_date": "2026-12-12",
  "revenue_amount": 150,
  "revenue_account_id": 2,
  "revenue_category_id": 120,
  "revenue_description": "Referral fee"
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 136
    }
  ]
}
```

## POST update.php - Update other income

Needs: Modify on Financial

Changes one. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `revenue_id` | id, required | The income |
| `client_id` | id | Its client, or `0` for none. Needed when the key's agent can see only some clients. |
| `revenue_date` | date | The day it came in |
| `revenue_amount` | number | How much, in the account's currency |
| `revenue_account_id` | id | The [account](/api/accounts) it went into |
| `revenue_category_id` | id | An income [category](/api/categories) |
| `revenue_client_id` | id | The client it came from |
| `revenue_payment_method` | text | One of your [payment methods](/admin/billing#payment-methods) |
| `revenue_reference` | text | A check or transaction number |
| `revenue_description` | long text | What it was |

### Example: Example

```request
{
  "revenue_id": 134,
  "client_id": 0,
  "revenue_reference": "REF-88"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete other income

Needs: Full on Financial

Deletes one.

| Field | Type | Notes |
|---|---|---|
| `revenue_id` | id, required | The income |
| `client_id` | id | Its client, or `0` for none. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "revenue_id": 134,
  "client_id": 0
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
