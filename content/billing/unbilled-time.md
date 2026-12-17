---
title: Unbilled time
description: Everything you've done for clients that hasn't been billed yet - ticket time, expenses, trips and the parts used on tickets - and turning it into invoices in a few clicks.
where: Billing > Invoices > Unbilled Time
---

**Unbilled Time**, a tab of **Invoices**, gathers the work you haven't billed yet, client by client:

- **tickets** - billable tickets that are resolved or closed and aren't on an invoice, with the time logged on them
- **expenses** - billable expenses you paid on a client's behalf, at their cost plus markup
- **trips** - billable trips to the client, at your trip charge
- **parts** - the hardware and materials used on tickets that are resolved or closed, at the price set on each

From here you turn it into draft invoices - for one client, or for every client at the end of the month.

## Every client at once

![Unbilled Time for every client](bill-unbilled.webp "Unbilled Time: what each client has waiting, and making all their invoices at once")

Along the top: the total **To bill**, the **Hours** (logged, and rounded the way your admin set), how many tickets and other items, and what's been **Waiting longest**.

The list shows each client's tickets, the time **Logged**, the hours to **Bill**, their **Rate**, their **Expenses & travel** and **Parts**, the **Amount** and how old the oldest item is. A client with a draft invoice says so under its name.

To bill them all:

1. Untick any client you don't want to bill now.
2. Under **Bill these clients**, pick **Invoices**: **A new draft for each client**, or **Each client's newest draft, or a new one**.
3. Set the **Invoice date** and **Category**, and the **Scope** - such as "Support - October 2026".
4. **Line** is the name of the time lines, such as "Support [Hourly]". **Tax** is **Each client's usual rates** unless you pick one.
5. Under **Lines**, pick **A line for each ticket**, or **One line for all of them**.
6. Click **Make Invoices**.

Expenses, trips and parts go on with a line each, at their price. A part with no price yet stays waiting - give it one on the client's own Unbilled Time. Each client's time is billed at the rate its contract sets, else your default rate.

## One client {#one-client}

Click **Review** on a client, or open the **Unbilled Time** tab of the client's **Invoices**, to see everything item by item.

![One client's unbilled time](bill-unbilled-client.webp "One client: the expenses and tickets to bill, with the hours and prices you can change")

- **Expenses to bill** shows what each cost, its markup and the price to **Bill**. Change a price before billing.
- **Unbilled Time** lists each ticket, when it was done, the time **Logged** and the hours to **Bill**. Change the hours if you need to - a ticket left at 0 goes on the invoice with no charge.
- Trips to bill are listed the same way.
- **Parts to bill** lists the parts used on the client's done tickets - see [Parts](#parts) below.

Untick anything to leave it for later. Then, under **Bill them**:

1. Pick the **Invoice**: **A new draft invoice**, or one of the client's drafts to add it to.
2. Set the **Invoice date**, **Category** and **Scope**, the **Line** name, the **Rate** (the client's rate to start with - its contract's, else your default) and the **Tax**.
3. Pick **Lines**: one for each ticket, or one for all.
4. Click **Make Invoice**.

The draft invoice opens. Check it and [send it](/billing/invoices#send-an-invoice). The tickets, expenses, trips and parts on it stop being unbilled.

### Parts {#parts}

**Parts to bill** shows each [part used on a ticket](/service-desk/working-a-ticket#parts) - its ticket and the asset it went into, when the ticket was done, **How many** and the price **Each**, ready to change. A part that isn't a product may have no price yet: give it one before you bill it. Each part goes on as a line of its own, and a product that [tracks stock](/billing/products#keep-track-of-stock) comes off the shelf.

### Work you won't bill

Tick the tickets that shouldn't be billed - a warranty fix, a goodwill visit - and click **Not Billable**. They stop being billable and leave the list. The same goes for expenses, trips and parts - a part from a product that tracks stock is written off the shelf, as it was used.

> [!TIP]
> Want time on a ticket that's still open? Unbilled Time only lists tickets once they're resolved or closed, so the bill reflects finished work. To bill an open ticket now, use **⋮ > Create Invoice** on the ticket.

## How the hours are worked out

Each ticket's billed hours start as the time logged on it, rounded the way your admin set in **Admin > Settings > Billing**: to the nearest 15 minutes, say, or always up, and with the least a ticket bills, such as half an hour. The page says how it's rounding, with a link to change it.

A ticket with no time logged goes on with no charge unless you type the hours. A client whose contract sets no hourly rate - or that has no contract in force - uses your default rate from [Admin > Settings > Billing](/admin/billing#rates), and its time worked out of hours your default after-hours rate, when you have one - see [Time after hours](#after-hours).

While a [contract](/billing/contracts#in-force) is in force, its rates apply - a rate of 0 too, for time it covers: each ticket bills at its own rate, its time after hours at the after-hours rate, and the rate is left empty when a client's tickets don't all bill at one rate - type one to bill them all at it. Time covered by a contract's [prepaid hours](/billing/prepaid-hours) never shows here. **Draw Now** takes what's waiting from the hours straight away, and a ticket says how much its hours were cut by. When a client's tickets bill at a contract's rate of 0, a note at the top says how many, and that Unlimited support hours on the contract covers tickets like them.

### Time after hours {#after-hours}

Time worked outside your business days and hours - before opening, after closing, at the weekend or on a closure day, as set in [Admin > Settings > Tickets > SLAs](/admin/tickets#slas) - bills at the after-hours rate: the contract's, else your default in [Admin > Settings > Billing](/admin/billing#rates). What counts is when the work was done, not when the ticket was opened: a ticket opened at 2 PM and worked on at 10 PM bills the evening's time after hours, and one opened at 11 PM and worked on the next morning bills at the usual rate.

ITFlow goes by each note's [start and end](/service-desk/working-a-ticket#reply) - a note from 4:30 to 5:30 PM, with business hours ending at 5, is half an hour of each - and a note without them by when it was posted, the time logged ending then. The after-hours time is rounded the same way as the rest.

A ticket with time after hours says so with a moon, and how much, and has two hours boxes: the usual rate's, and the after-hours one's under the moon. Each makes a line of its own on the invoice - **Support [Hourly]**, and **Support [Hourly] - After Hours** at the after-hours rate. Change the boxes to bill it differently: work you did at night for your own convenience can go in the first box, to bill at the usual rate. A rate typed in place of each ticket's own is for the usual hours; the after-hours ones keep their rate. **Add Unbilled** on an invoice and the ticket's **Invoice** window show the two the same way.

With no after-hours rate - none on the contract and no default - all the time bills at the hourly rate.

