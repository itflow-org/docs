---
title: Payments
description: The money in on invoices.
---

They're the ones on [Payments](/billing/payments) in ITFlow. Card payments are charged, and refunded, in ITFlow.

A payment that cleared on a [reconciled statement](/finance/reconciling) keeps its date, amount and account, and can't be deleted - undo that reconciliation first.

## GET read.php - List payments

Needs: Read on Financial, and Read on Sales

Lists payments, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `payment_id` | id | Just this payment |
| `invoice_id` | id | Just this invoice's payments |
| `client_id` | id | Just this client's payments |
| `from` | date | Paid on or after this day |
| `to` | date | Paid on or before this day |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

Each payment comes with its invoice's `invoice_prefix`, `invoice_number` and `invoice_client_id`, and the `account_name` of the account it went into.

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
  "total": 455,
  "data": [
    {
      "payment_id": "1",
      "payment_date": "2024-12-18",
      "payment_amount": "3331.00",
      "payment_currency_code": "USD",
      "payment_method": "ACH",
      "payment_reference": "ACH-1DBAA8A3",
      "payment_created_at": "2024-12-18 14:00:00",
      "payment_updated_at": null,
      "payment_archived_at": null,
      "payment_account_id": "2",
      "payment_invoice_id": "1",
      "payment_import_key": null,
      "payment_reconciliation_id": "1",
      "payment_deposit_transfer_id": null,
      "invoice_prefix": "INV-",
      "invoice_number": "1",
      "invoice_client_id": "1",
      "account_name": "Operating Checking"
    },
    {
      "payment_id": "2",
      "payment_date": "2025-01-17",
      "payment_amount": "3331.00",
      "payment_currency_code": "USD",
      "payment_method": "Check",
      "payment_reference": "CHE-F4F87995",
      "payment_created_at": "2025-01-17 14:00:00",
      "payment_updated_at": null,
      "payment_archived_at": null,
      "payment_account_id": "2",
      "payment_invoice_id": "2",
      "payment_import_key": null,
      "payment_reconciliation_id": "2",
      "payment_deposit_transfer_id": null,
      "invoice_prefix": "INV-",
      "invoice_number": "2",
      "invoice_client_id": "1",
      "account_name": "Operating Checking"
    }
  ]
}
```

### Example: An invoice's

```request
{
  "invoice_id": 431
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "total": 1,
  "data": [
    {
      "payment_id": "417",
      "payment_date": "2026-07-17",
      "payment_amount": "46.00",
      "payment_currency_code": "USD",
      "payment_method": "Check",
      "payment_reference": "CHE-85D607CB",
      "payment_created_at": "2026-07-17 14:00:00",
      "payment_updated_at": null,
      "payment_archived_at": null,
      "payment_account_id": "2",
      "payment_invoice_id": "431",
      "payment_import_key": null,
      "payment_reconciliation_id": "20",
      "payment_deposit_transfer_id": null,
      "invoice_prefix": "INV-",
      "invoice_number": "431",
      "invoice_client_id": "19",
      "account_name": "Operating Checking"
    }
  ]
}
```

### Example: A month

```request
{
  "from": "2026-11-01",
  "to": "2026-11-30",
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 23,
  "data": [
    {
      "payment_id": "24",
      "payment_date": "2026-11-09",
      "payment_amount": "3331.00",
      "payment_currency_code": "USD",
      "payment_method": "Credit Card",
      "payment_reference": "CRE-AC1EC04A",
      "payment_created_at": "2026-11-09 14:00:00",
      "payment_updated_at": null,
      "payment_archived_at": null,
      "payment_account_id": "4",
      "payment_invoice_id": "24",
      "payment_import_key": null,
      "payment_reconciliation_id": null,
      "payment_deposit_transfer_id": null,
      "invoice_prefix": "INV-",
      "invoice_number": "24",
      "invoice_client_id": "1",
      "account_name": "Merchant Settlement"
    },
    {
      "payment_id": "53",
      "payment_date": "2026-11-10",
      "payment_amount": "5502.00",
      "payment_currency_code": "USD",
      "payment_method": "Check",
      "payment_reference": "CHE-81C67C37",
      "payment_created_at": "2026-11-10 14:00:00",
      "payment_updated_at": null,
      "payment_archived_at": null,
      "payment_account_id": "2",
      "payment_invoice_id": "53",
      "payment_import_key": null,
      "payment_reconciliation_id": "24",
      "payment_deposit_transfer_id": null,
      "invoice_prefix": "INV-",
      "invoice_number": "53",
      "invoice_client_id": "2",
      "account_name": "Operating Checking"
    }
  ]
}
```

## POST create.php - Record a payment

Needs: Modify on Financial, and Read on Sales

Records a payment on an invoice.

| Field | Type | Notes |
|---|---|---|
| `invoice_id` | id, required | It has to be sent and still owed on - Sent, Viewed or Partial. |
| `client_id` | id | The invoice's client. Needed when the key's agent can see only some clients. |
| `amount` | number | What was paid - no more than is owed. All that's owed if you leave it out. |
| `date` | date | When, as `2026-11-05`. Today if you leave it out. |
| `account_id` | id | The [account](/api/accounts) it went into. Your default payment account if you leave it out. |
| `payment_method` | text | How it was paid - one of your [payment methods](/admin/billing#payment-methods), such as `Check`. Your default if you leave it out. |
| `reference` | text | A check number or transaction ID |
| `email_receipt` | yes or no | `1` emails the client's primary and billing contacts a receipt, `0` doesn't. Left out, it goes when ITFlow sends mail. |

It's recorded as Add Payment records it, in the invoice's currency. The invoice becomes Partial, or Paid - and a paid one does what paying does in ITFlow: a ticket waiting on it is told, and a lead becomes a client when that's set up. The answer has `invoice_status`, `balance` - what's still owed - and `receipt_to`.

An invoice with nothing owed, too much, or an account or method that isn't one of yours is refused with `400` and why in `message` - the message lists your accounts or methods.

### Example: Example

```request
{
  "invoice_id": 421,
  "client_id": 18,
  "payment_method": "Check",
  "reference": "4471",
  "email_receipt": 0
}
```

```response 200
{
  "invoice_status": "Paid",
  "balance": 0,
  "receipt_to": [],
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 456
    }
  ]
}
```

## POST update.php - Update a payment

Needs: Modify on Financial, and Read on Sales

Changes a payment. Only what you send changes, and the invoice is paid, part paid or owing again to match.

| Field | Type | Notes |
|---|---|---|
| `payment_id` | id, required | The payment |
| `client_id` | id | Its invoice's client. Needed when the key's agent can see only some clients. |
| `amount` | number | What was paid - no more than is owed. All that's owed if you leave it out. |
| `date` | date | When, as `2026-11-05`. Today if you leave it out. |
| `account_id` | id | The [account](/api/accounts) it went into. Your default payment account if you leave it out. |
| `payment_method` | text | How it was paid - one of your [payment methods](/admin/billing#payment-methods), such as `Check`. Your default if you leave it out. |
| `reference` | text | A check number or transaction ID |

The amount can't be more than the invoice's total with its other payments.

### Example: Example

```request
{
  "payment_id": 455,
  "client_id": 18,
  "reference": "4472"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST send.php - Send its receipt again

Needs: Modify on Financial, and Read on Sales

Emails a payment's receipt again, to the client's primary and billing contacts. The answer has `receipt_to`.

| Field | Type | Notes |
|---|---|---|
| `payment_id` | id, required | The payment |
| `client_id` | id | Its invoice's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "payment_id": 455,
  "client_id": 18
}
```

```response 200
{
  "receipt_to": [
    "Walter Corbin (wcorbin@corbinmachine.example)",
    "Gail Prosser (gprosser@corbinmachine.example)"
  ],
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a payment

Needs: Full on Financial, and Read on Sales

Deletes a payment. The invoice is owing again by that much. A card payment isn't refunded by deleting it.

| Field | Type | Notes |
|---|---|---|
| `payment_id` | id, required | The payment |
| `client_id` | id | Its invoice's client. Needed when the key's agent can see only some clients. |

### Example: Example

```request
{
  "payment_id": 455,
  "client_id": 18
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
