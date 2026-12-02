---
title: Invoices and billing
description: Invoice and quote numbering and footers, late fees, payment reminders and statements, how ticket time, expenses and trips are billed, and payment methods.
where: Admin > Settings > Invoices and billing
access: Admins
---

**Admin > Settings > Invoices and Billing** decides how billing works for everyone. Quotes have a smaller page of their own, **Admin > Settings > Quotes**.

![Invoice and billing settings](adm-invoice-settings.webp "Invoices and billing: numbering, the footer, late fees, reminders, and how time, expenses and trips are billed")

## Numbering and the invoice

- **Numbering** - the **Prefix** and **Next number** for invoices, and separately for recurring invoices.
- **Invoice footer** - printed at the foot of every invoice, on the page, the PDF and in the portal: payment terms, bank details, the late fee. Each new line is kept.
- **Show your tax ID** - prints the tax ID from [Company details](/admin/settings#company-details) under your address.

## Late fees

Switch on **Late fees** and set **Each late fee** as a percent of what's still owed. It's added to an overdue invoice as a line of its own every 30 days late, by the nightly job, while payment reminders are on. Say so in your invoice footer, so clients know before it comes.

## Paid online {#paid-online}

When a client pays by card, through a [payment provider](/admin/payment-providers), an email goes to **Email invoices paid online to** - a shared mailbox or list works best. The payment is recorded either way.

**A lead that pays an invoice becomes a client** - on unless you turn it off. However an invoice is paid in full - online, by autopay or a payment you record - a lead it's for becomes a client by itself, and the [tickets waiting on it](/billing/payments#paid-in-full) hear that it's paid.

**Offer autopay on recurring invoices** - on unless you turn it off. An invoice from a recurring invoice with no autopay offers the client a **Set up autopay** button, in its email and on its page, to add a card and turn autopay on without signing in. Switch it off for one recurring invoice on its page. See [Offering autopay to the client](/billing/recurring-invoices#offer-autopay).

**Email clients before their autopay card expires** - on unless you turn it off. A month before a card on autopay runs out, and again in the month it does, the client's primary and billing contacts get a link to add their new card without signing in. Cards are checked with Stripe first, so one the bank already replaced isn't asked about. Your team gets a notification either way. See [When the card on autopay runs out](/billing/recurring-invoices#card-expiring).

## Reminders and statements {#reminders-and-statements}

Switch on **Email payment reminders** and set the schedule:

- **Before it is due** - such as 3, or 3, 7 (days before)
- **And on the due date**
- **After it is due** - such as 7, 14, 30 (days late)
- **Then every** so many days until it's paid - 0 for no more after the last one

The page writes the schedule out in plain words as you set it. Reminders go to each client's primary and billing contacts, with a button to view and pay. A client can be left out on the **Billing** tab of their Edit window. A client with more than one invoice late gets one reminder listing all they owe, on the days of the oldest - see [A client with several late invoices](/billing/reminders-and-statements#several-late).

**Email a statement each month to every client with a balance** sends statements on the **Day of the month** you pick.

**Attach the PDF to invoice, quote, reminder and statement emails** - the default in each Send window, and what automatic emails do.

See [Reminders and statements](/billing/reminders-and-statements) for what your team and clients see.

## Billing time {#billing-time}

How ticket time becomes hours on an invoice:

- **Round to** - such as 15 minutes, and the **Rounding**: to the nearest, or always up
- **Least a ticket bills** - such as 30 minutes, once a ticket has any time logged
- **Invoice line** - the name of the line, such as "Support [Hourly]". The ticket number, subject and date go in its description.

## Billable expenses and trips

- **Markup to start with** - the markup a billable expense starts with. 0 bills it at cost.
- **Distance in** - miles or kilometers
- **Paid back a mile** - your reimbursement rate for driving their own vehicle, and the expense category it goes under
- **Trip charge**, **Billed a mile** and **The charge covers the first** so many miles - what a billable trip bills

## Quotes

**Admin > Settings > Quotes** has the quote **Prefix** and **Next number**, the **Quote footer** printed on every quote, and **Email quote answers to** - who's told when a client accepts or declines a quote online.

Under **Pricing**, set how a quote line's price comes from [its cost](/billing/quotes#cost):

- **Price lines by** - **Markup** (a % added to the cost) or **Margin** (a % of the price), for a line whose cost you type in.
- **Markup or margin %** - the % it starts with.
- **Quick picks** - the % buttons in a line's **Edit** window, separated by commas, up to eight.

Under **Pictures**, switch off **Show pictures on quotes** to leave [line pictures](/billing/quotes#pictures) off the quote, the guest link, the client portal and the PDF. They're kept, and come back if you switch it on again.

## Payment methods

**Admin > Payment Methods** lists the ways money comes in and goes out - Cash, Check, Bank Transfer, Credit Card, and your own, such as ACH or the company card. Each shows what it's for, what it has been used on - "138 payments · 38 income", each a link to them in Transactions - and when it was last used.

![Payment methods](adm-payment-methods.webp "Payment methods: what each is offered for, what it was used on, and when")

Click **New Method**, or **Edit** on a method's menu, for its **Name**, a description and what it's offered for:

- **Money in** - payments from clients and other income
- **Money out** - expenses, recurring expenses, reimbursements and mileage claims
- **Money in and out** - both

Each picker only offers the methods that fit, so the company card isn't offered on a client's payment. Transfers between accounts offer every method.

- **Renaming** a method renames it on every payment, income, expense, transfer and autopay that used it, and in the defaults.
- **Defaults** - the default for payments and the default for expenses are marked on the list. **Make the default for payments** (or expenses) on a method's menu sets one - the same settings as [Admin > Settings > Defaults](/admin/settings#defaults).
- **Archive** a method you no longer take. It's no longer offered or a default, and the records that used it keep it. **Undo** on the message puts it back as it was, default and all, and **Restore** brings it back later.
- **Delete** a method nothing used. One that was used is merged into another instead: its records change to the method you pick, which also takes its place as a default. Good for two names for one thing, such as "Card" and "Credit Card".

> [!TIP]
> Methods your records were paid with that aren't in the list - from a bank import, an older version or demo data - are named at the top with how often they were used. **Add it** adds one, so it can be picked, renamed or merged.

Taxes have a page of their own - see [Taxes](/admin/taxes).
