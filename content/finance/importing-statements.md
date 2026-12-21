---
title: Importing statements
description: Bring a bank or card statement into ITFlow in one go - charges as expenses, deposits as payments and income - matched to your vendors and clients.
where: Finance > Accounts > Import Statement
---

Instead of typing in every card charge and deposit, download the statement from your bank as a CSV file and import it. ITFlow reads it, matches each line to a vendor or client, leaves out what you've already entered, and lets you check everything before anything is saved.

One import takes both sides of a statement. Its review has a tab for each:

- **Money out** brings in the charges as expenses.
- **Money in** brings in the deposits - as payments on your clients' invoices, other payments, or transfers from your other accounts.

## 1. The statement

Use **Import Statement** in the menu beside **New Account** on **Accounts**, in the menu on **Transactions**, or in the menu beside **New Expense** or **New Payment** on **Payments**.

1. Pick the account **It is the statement of** - the card or bank account.
2. Pick how its charges were paid under **Charges paid by**, such as Credit Card, and how its deposits usually are under **Deposits usually paid by**. A deposit that says ACH, check or wire in its text is read as that.
3. Choose the CSV your bank or card's website exports. It's often under **Download**, **Export** or **Activity**.
4. Click **Read Statement**.

![Import Statement, the first step](fin-import-upload.webp "The first step: which account, how its charges and deposits are paid, and the file")

## 2. The columns

ITFlow shows the first lines of the file and works out which column is which: the **Date** and its format, the **Description**, a **Reference**, and the **Amount** - one column, or money out and money in in two. Check them, and whether **Money out is** positive or negative in this file.

![Matching the statement's columns](fin-import-columns.webp "The columns: which is the date, the description and the amount")

Click **Review the Lines**. The columns are remembered on the account, so the next statement from it goes straight to the review.

## 3. Money out

The review opens on **Money out**: every charge, with the vendor, category and client it was matched to. Each tab shows how many lines it has still to bring in.

![Reviewing the charges before importing](fin-import-review.webp "Money out: each charge matched to a vendor, ready to check before importing")

- A line is matched to a vendor you picked for that merchant last time, or one of your vendors whose name is in it. Otherwise it's a **New vendor** - change the name if you like. When a [vendor template](/admin/license-and-vendor-templates)'s name is in the line, it says **from a template**, and the new vendor gets the template's name and support details. The rest are named from the line's text - on a card line with a `*`, the merchant before it.
- Picking a vendor for one line fills in the other lines from the same merchant, and is remembered for next time.
- Lines **already in** - imported before, or matching an expense entered by hand within a few days - are left out unless you tick them.
- **Money in** - payments to the card and refunds - is on the **Money in** tab. A refund from a vendor can be ticked here instead, to come in as money back.

Set a category or client for all the ticked lines at once from the boxes above the list. When it looks right, click **Import**. Nothing is saved until you do. If the statement has deposits still to bring in, ITFlow goes on to **Money in**.

> [!TIP]
> The more statements you import, the less there is to check: each vendor you pick for a merchant, and each client you pick for a payer, is remembered, and the first step shows how many it knows. **See them** lists them, a tab for **Money out** and one for **Money in** - forget one with its **×** and the next statement matches it afresh.

## 4. Money in

Each deposit is matched as:

- a **payment** on a client's invoices - it shows which invoices it pays off
- **other payments**, such as interest or a rebate
- a **transfer** from another of your accounts, such as a payout from your payment processor

![Reviewing the deposits before importing](fin-import-money-in.webp "Money in: a payment on an invoice and another payment, ready to check before importing")

Deposits imported before, ones that look entered already, and payouts recorded already are left out. Tick the ones to bring in, choose whether to email receipts for the payments, and click **Import**.

Lines brought in from a statement start ticked when you [reconcile](/finance/reconciling) the account.
