---
title: Invoices and billing
description: Invoice and quote numbering and footers, the rates and terms a client is billed on, late fees, who hears of a payment or a quote answered, payment reminders and statements, how ticket time, expenses and trips are billed, the accounts money starts in, and payment methods.
where: Admin > Settings > Billing, Admin > Settings > Billing > Payment Methods
access: Admins
---

**Admin > Settings > Billing** decides how billing works for everyone. Its tabs are **Invoices and Billing**, **Quotes**, **Purchase Orders** (with purchasing on), [**Taxes**](/admin/taxes) and [**Payment Methods**](#payment-methods).

![Invoice and billing settings](adm-invoice-settings.webp "Invoices and billing: numbering, rates and terms, the footer, payments, reminders and late fees, time and expenses, trips, and the accounts")

## Numbering and the invoice

- **Numbering** - the **Prefix** and **Next number** for invoices, and separately for recurring invoices.
- **Invoice footer** - printed at the foot of every invoice, on the page, the PDF and in the portal: payment terms, bank details, the late fee. Each new line is kept.
- Your **Tax ID**, from [Company details](/admin/settings#company-details), is printed under your address whenever there's one - change it or take it off there.

## Rates and terms {#rates}

What a client is billed on when no [contract](/billing/contracts#in-force) in force sets it - a client has none of its own:

- **Net terms** - when an invoice is due.
- **Hourly rate** - what time bills at.
- **After-hours rate** - what time worked outside the business days and hours in [Admin > Settings > Tickets > SLAs](/admin/tickets#slas) bills at, going by each note's start and end - see [Time after hours](/billing/unbilled-time#after-hours). Leave it empty and that time bills at the hourly rate.

![Rates and terms](adm-rates-terms.webp "Rates and terms: net terms, the hourly rate and the after-hours rate a client is billed on without a contract")

## Payments and answers {#paid-online}

When a client pays by card, through a [payment provider](/admin/payment-providers), an email goes to the [billing notices](#billing-notices) address. The payment is recorded either way.

However an invoice is paid in full - online, by autopay or a payment you record - a lead it's for becomes a client by itself, and the [tickets waiting on it](/billing/payments#paid-in-full) hear that it's paid.

**Offer autopay on recurring invoices** - on unless you turn it off. An invoice from a recurring invoice with no autopay offers the client a **Set up autopay** button, in its email and on its page, to add a card and turn autopay on without signing in. Switch it off for one recurring invoice on its page. See [Offering autopay to the client](/billing/recurring-invoices#offer-autopay).

A month before a card on autopay runs out, and again in the month it does, the client's primary and billing contacts get a link to add their new card without signing in. Cards are checked with Stripe first, so one the bank already replaced isn't asked about. Your team gets a notification either way. See [When the card on autopay runs out](/billing/recurring-invoices#card-expiring).

### Billing notices {#billing-notices}

**Email billing notices to** tells your team when a client pays an invoice online, or accepts or declines a quote - in the client portal or from the link in its email. A shared mailbox or list works best. Empty, nobody is emailed: the payment is still recorded, and the quote still shows the answer.

## Reminders, late fees and statements {#reminders-and-statements}

Set the days payment reminders go on:

- **Before it is due** - such as 3, or 3, 7 (days before)
- **And on the due date**
- **After it is due** - such as 7, 14, 30 (days late)

After the last of them, a reminder goes every 30 days until it's paid. Leave them all empty for no reminders. The page writes the schedule out in plain words as you set it. Reminders go to each client's primary and billing contacts, with a button to view and pay, and the invoice's PDF. A client can be left out on the **Billing** tab of their Edit window. A client with more than one invoice late gets one reminder listing all they owe, on the days of the oldest - see [A client with several late invoices](/billing/reminders-and-statements#several-late).

### Late fees {#late-fees}

Set **Each late fee** as a percent of what's still owed - 0 for none. It's added to an overdue invoice as a line of its own every 30 days late, by the nightly job, while there are payment reminders. Say so in your invoice footer, so clients know before it comes.

### Statements {#statements}

**Email a statement on the 1st of each month to every client with a balance** sends each one their statement, as a PDF too.

Invoice, quote, reminder and statement emails carry their PDF. The **Send** window has **Attach the PDF** ticked, to leave it off one.

See [Reminders and statements](/billing/reminders-and-statements) for what your team and clients see.

## Time and expenses {#billing-time}

How ticket time becomes hours on an invoice:

- **Round time** - to the nearest step, or always up to the next, for a step of 6, 12, 15 or 30 minutes or an hour - "To the nearest 15 minutes", "Up to the next 6 minutes"
- **Least a ticket bills** - such as 30 minutes, once a ticket has any time logged
- **Invoice line** - the name of the line, such as "Support [Hourly]". The ticket number, subject and date go in its description.
- **Expense markup to start with** - the markup a billable expense starts with. 0 bills it at cost. With ticketing off, it's alone under **Billable expenses**.

## Trips and mileage {#trips}

With trips on:

- **Distance in** - miles or kilometers
- **Paid back a mile** - your reimbursement rate for driving their own vehicle. The expenses go under the category Mileage, to the vendor Mileage - made the first time if you have neither
- **Trip charge**, **Billed a mile** and **The charge covers the first** so many miles - what a billable trip bills

## Accounts {#accounts}

The account **Payments go into** and the one **Expenses come out of**, to start with - each can be changed as a payment or expense is entered. With Bookkeeping switched off, they're where all payments go and all expenses come from. A new transfer starts with the accounts of the last one.

The payment method a payment or an expense starts with is set in [Payment methods](#payment-methods), with **Make the Default for** - the line under the accounts says which they are.

## Quotes

**Admin > Settings > Billing > Quotes** has the quote **Prefix** and **Next number**, and the **Quote footer** printed on every quote. Who's told when a client accepts or declines a quote online is the [billing notices](#billing-notices) address.

Under **Pricing**, set how a quote line's price comes from [its cost](/billing/quotes#cost):

- **Price lines by** - **Markup** (a % added to the cost) or **Margin** (a % of the price), for a line whose cost you type in.
- **Markup or margin %** - the % it starts with. A line's **Edit** window has buttons for 15, 20, 25 and 35%.

## Payment methods {#payment-methods}

**Admin > Settings > Billing > Payment Methods** lists the ways money comes in and goes out - Cash, Check, Bank Transfer, Credit Card, and your own, such as ACH or the company card. Each shows what it's for, what it has been used on - "138 payments · 38 income", each a link to them in Transactions - and when it was last used.

![Payment methods](adm-payment-methods.webp "Payment methods: what each is offered for, the defaults, what it was used on, and when")

Click **New Payment Method**, or **Edit** on a method's menu, for its **Name**, a description and what it's offered for:

- **Money in** - payments, on invoices and otherwise
- **Money out** - expenses, recurring expenses, reimbursements and mileage claims
- **Money in and out** - both

Each picker only offers the methods that fit, so the company card isn't offered on a client's payment. Transfers between accounts offer every method.

- **Renaming** a method renames it on every payment, income, expense, transfer and autopay that used it, and in the defaults.
- **Defaults** - the default for payments and the default for expenses are marked on the list: a new payment, or expense, starts with it. **Make the Default for Payments** (or Expenses) on a method's menu sets one, and **No Longer the Default for Payments** (or Expenses) clears it. While there's no default for one, a line above the list says so.
- **Archive** a method you no longer take. It's no longer offered or a default, and the records that used it keep it. **Undo** on the message puts it back as it was, default and all, and **Restore** brings it back later.
- **Delete** a method nothing used. One that was used has **Merge into Another** instead: its records change to the method you pick, which also takes its place as a default. Good for two names for one thing, such as "Card" and "Credit Card".

> [!TIP]
> Methods your records were paid with that aren't in the list - from a bank import, an older version or demo data - are named at the top with how often they were used. **Add it** adds one, so it can be picked, renamed or merged.

Taxes have a page of their own - see [Taxes](/admin/taxes).
