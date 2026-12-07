---
title: Reminders and statements
description: Chase unpaid invoices without lifting a finger - automatic payment reminders, late fees and monthly statements - or send one by hand.
where: Billing > Invoices
---

ITFlow can chase payment for you. Your admin sets a reminder schedule once, and every unpaid invoice follows it until it's paid. You can also send a reminder or a statement yourself at any time.

## Automatic payment reminders

When your admin sets the days for payment reminders, ITFlow emails a reminder on them:

- a few days **before it is due** - "3, 7" sends two
- **on the due date**
- some days **after it is due** - such as 7, 14 and 30 days late
- **then every 30 days** until it's paid

Reminders go to the client's primary and billing contacts, with the invoice's link so they can pay it there and then. Each invoice's **Payment** card shows the reminders sent and when the next one is due.

![An overdue invoice's page](bill-invoice.webp "An overdue invoice: what's owed, the reminders sent, and when the next one goes")

Some things are left out:

- clients with **Payment reminders and statements** switched off in their [billing details](/clients/clients#billing-details)
- an invoice that a recurring invoice's [autopay](/billing/recurring-invoices#autopay) will charge on its due date isn't reminded before then

Agents get a notification about late invoices on their reminder days too, so someone can pick up the phone.

### A client with several late invoices {#several-late}

A client with more than one invoice late isn't sent a reminder for each. On the days of their oldest late invoice, one reminder lists everything they owe - each invoice with its link, the late ones marked, and the total - with the statement PDF attached. An invoice that goes late in between waits for the next one, and its **Payment** card says when that is.

A client with just one late invoice gets that invoice's own reminder. Reminders before and on the due date are always one per invoice. If the monthly statement falls on the same day, the reminder goes instead of it.

### Late fees

Your admin can also add a late fee: a percent of what's still owed, added to the invoice as a line of its own every 30 days late, while there are reminders. Say so in your invoice footer, so clients know before it comes.

## Send a reminder yourself

On a sent invoice that's still owed, use **⋮ > Send Reminder**. The **Send Invoice** window opens with **A reminder** picked, saying how late it is. Pick who it goes to, add a word of your own, and click **Send**.

![The Send window with A reminder picked](bill-reminder.webp "Send Reminder: the same window as sending the invoice, worded as a reminder")

## Statements

A statement lists a client's invoices - what's open, how late each is and what's owed in all - as an email and a PDF. It's the easiest way to sort out a client with several unpaid invoices.

To send one, open the client's **Invoices**, use the arrow beside **New Invoice** and pick **Send Statement**.

![The Send Account Statement window](bill-statement.webp "Send Account Statement: the period, whether to include paid invoices, and who it goes to")

1. Set the period **From** and **To**. Leave **From** blank for all their history.
2. Switch on **Include paid invoices** for a full history. Off, it shows only what's outstanding.
3. **Download PDF** gets the statement without sending it.
4. Pick who to **Send to**, add a message if you like, and click **Send Statement**.

Where mail isn't set up, or your role can't send statements, the menu has **Statement PDF** instead - it downloads the statement straight away, outstanding items only.

Your admin can also have a statement emailed to every client with a balance on the 1st of each month.

> [!NOTE]
> The reminder schedule, late fees and monthly statements are set in **Admin > Settings > Billing**. Reminders and statements need outgoing mail set up.
