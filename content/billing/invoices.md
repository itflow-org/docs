---
title: Invoices
description: Bill a client - lines from your catalog, tickets, expenses and hardware - send it, let them pay it online, and see what's still owed.
where: Billing > Invoices
---

Invoices are what you bill clients. Most are made for you - by [recurring invoices](/billing/recurring-invoices) each month, from [unbilled time](/billing/unbilled-time), or from an accepted [quote](/billing/quotes#turn-it-into-an-invoice) - but you can make one by hand at any time.

## The invoices list

![The invoices list](bill-invoices.webp "Invoices: what's owed, what's overdue, what's in drafts and what's come in")

Along the top: what's **Owed to you**, what's **Overdue**, what's sitting **In drafts** and what you've **Collected** in the last 30 days.

The tabs are **All**, **Draft** (not sent yet - the client can't see them), **Unpaid** (sent and not paid in full), **Overdue**, **Paid** and **Cancelled**. Search by number, scope or client, and narrow by date, category or client. A draft left more than a week says **Draft 12 days**, say, under its status, and the **Draft** tab's count turns amber while there's one - send it, or delete it if it isn't wanted. A circular arrow beside a number means it was made by a recurring invoice, and **Autopay** under its due date means that recurring invoice's [autopay](/billing/recurring-invoices#autopay) pays it - point at it for how it stands.

An invoice moves through these statuses:

| Status | Meaning |
|---|---|
| **Draft** | Being put together. The client can't see it, and it isn't owed yet. |
| **Sent** | Out with the client and owed |
| **Viewed** | The client has opened it |
| **Partial** | Part paid |
| **Paid** | Paid in full |
| **Cancelled** | Nothing more is owed on it. It stays on record. |

### Do several at once {#bulk}

Tick invoices on the list - or the box at the top for the whole page - and use **Bulk Action**:

- **Mark Sent** - drafts that went out some other way. Pick how, and add a note for their history.
- **Send by Email** - each one goes to its client's primary and billing contacts. Drafts become **Sent**.
- **Mark Paid** - each one gets a payment of what's still owed on it. Pick the **Date**, **Method** and the account it went **Into**, add a **Reference** if you have one, and choose whether each client gets one receipt listing what they paid.
- **Set Category** - the income category reports group them by.
- **Cancel** and **Delete** - as they do on one invoice (see below).

![Mark Paid for several invoices](bill-invoices-bulk-paid.webp "Mark Paid: the invoices it pays, the ones it leaves alone and why, and how they were paid")

Each one is only done to the invoices it suits - a draft can't be marked paid, a paid invoice can't be cancelled. The window lists the invoices it will change and the ones it leaves alone, with why, and the message after says the same. If you can take payments but not change invoices, you can still tick invoices to mark them paid.

## Make an invoice

1. Go to **Billing > Invoices** (or the client's **Invoices**) and click **New Invoice**.
2. Type the **Scope** - what it's for, in a few words.
3. Pick a **Category** and the **Invoice date**. The **Due** date follows from the client's payment terms.
4. Add a **Discount** if there is one - an amount, or click **%** for a percentage of the lines (see [below](#percent)) - and click **Create**.

![The New Invoice window](bill-invoice-new.webp "New Invoice: what it's for, its category and dates")

The invoice opens as a draft, ready for its lines.

### Add and change the lines

Lines go on, and change, on the page itself - nothing reloads, and the totals follow as you go.

Under the lines is one box, **Add a line**:

1. Type a product's or service's name or code. The list shows each match with its price, its tax, how it's billed and, for a stocked product, how many are on the shelf.
2. Press **Enter** to take the one picked out, or click another. It goes on as a line with its description, price and tax.
3. The new line's quantity is ready to type over. Press **Enter** to go back to the box for the next line.

![Adding a line to an invoice from the catalog](bill-add-line.webp "Add a line: type a name or code and pick from your catalog - or add what you typed as a line of its own")

For something that isn't in your catalog, type what it is and pick **Add** at the bottom of the list. With nothing like it in the catalog, that's the only row, so just press **Enter**. Type its quantity, press **Enter**, and type its price.

To change a line, click what you want to change - its name, description, quantity, price or tax - and type over it:

- **Enter**, or clicking somewhere else, saves it. **Esc** puts it back as it was.
- **Tab** moves on to the next thing on the line.
- In a description, **Enter** starts a new line and **Ctrl+Enter** saves.
- **Tax** opens the list of your rates.

![Changing a line's quantity on the invoice](bill-line-change.webp "Click a quantity, a price or anything else on a line to change it where it is")

A line with no description shows **Add a description** while you're working on it. From the keyboard, **Tab** to anything on a line and press **Enter** to change it.

Drag a line by its handle to move it. Its **⋮** menu has **Edit**, which has everything about the line in one window, and **Remove**. Lines can be changed until the invoice is paid or cancelled.

The **Notes** under the lines are printed on the invoice - payment details, terms, a thank you.

### A percentage discount {#percent}

Click **%** beside **Discount**, in the window you make or edit the invoice in, and type the percentage - 10 for 10%. It's a percentage of the lines, so it's worked out again as they change, and the totals say **Discount (10%)**. It leaves out:

- [minimum commit](#minimum) lines
- lines of products marked **Never discounted** - licensing you resell at cost, say (see [Products](/billing/products#add-a-service-or-product)) - and a line you typed with the name of one

Tax is worked out on each line after its share of the discount. Once an invoice is paid, its discount stays what it came to. **Copy** and **Make Recurring** keep the percentage, so the new invoice works it out on its own lines.

### A minimum commit {#minimum}

A line can top an invoice up to a minimum - for a client who pays at least $300 a month, whatever the lines come to:

1. Add a line for it - **Minimum commit**, say - and open its **⋮ > Edit**.
2. Switch on **Minimum commit** and type the **Minimum**.
3. Click **Save**.

Its quantity is 1 and its price is the minimum less every other line, before tax and discount: with $180 of other lines and a $300 minimum, it's $120. As the other lines grow it shrinks, down to $0.00 once they pass the minimum, and it comes back if they shrink again. Under the line, agents see **Minimum $300.00 · other lines $180.00** - the client sees only the line. A percentage discount leaves it out.

![Edit Line with Minimum commit switched on](bill-line-minimum.webp "A minimum commit: its price is the minimum less the other lines, worked out as they change")

On a [recurring invoice](/billing/recurring-invoices) it tops up each invoice it makes. On a [quote](/billing/quotes), it tops up the lines billed as often as it is.

> [!TIP]
> On a billable ticket, **Invoice** - beside **Reopen** once it's resolved, or **⋮ > Create Invoice** while it's open - bills that one ticket's time straight away, on a new draft invoice or added to one of the client's drafts. With AI set up, **Write It** describes the work done for the client, from the ticket's replies and notes.

## The invoice's page

![A draft invoice with hardware on it, ready to send](bill-invoice-draft.webp "A draft invoice: the lines on the left, and what can go on it down the right")

On the left is the invoice as the client will see it. Down the right:

- **Payment** - the balance, when it's due, the client's terms, any reminders sent or due, and your margin on it. When autopay pays it, **Autopay** says which card and when - see below.
- **Payments** - each payment taken. **Add Payment** at the top takes another.
- **Hardware** - products on it that become client assets, with **Add to Assets**. See [Hardware becomes client assets](/billing/products#hardware-becomes-client-assets).
- **Tickets**, **Expenses**, **Travel** and **Parts** - what's been billed on it, and how many unbilled tickets, expenses, trips and [parts used on tickets](/service-desk/working-a-ticket#parts) could go on it, with **Add**. Taking a part's line off the invoice puts the part back to bill.
- **History** - when it was made, sent, viewed, reminded and paid, and an email about it that bounced, with who it didn't reach and why.

### Add unbilled work {#add-unbilled-work}

**Add** on the **Tickets**, **Expenses**, **Travel** or **Parts** card opens **Add Unbilled Work**, on that card's tab. It has a tab for each - with how many are waiting on each - so you can add the tickets, then the expenses, without going back to the invoice.

![Add Unbilled Work on an invoice, on its Tickets tab](bill-add-unbilled.webp "Add Unbilled Work: a tab each for the client's tickets, expenses, travel and parts, and the line and rate to bill the tickets at")

- **Tickets** lists the client's billable tickets, resolved or closed, that aren't on an invoice yet, with the time logged on each - rounded the way your admin set. Tick the ones to bill and change the hours if you need to. With **Bill their time** on, they're added as lines at the client's rate - its contract's, else your default - **One each**, or **One for all** of them. Switch it off to put the tickets on the invoice without adding lines, for work you've already billed by hand.
- **Expenses** does the same for billable expenses - what you paid on the client's behalf - at their cost with their markup. Each goes on as a line of its own.
- **Travel** does the same for billable [trips](/billing/trips), at your trip charge and rate - each a line of its own.
- **Parts** does the same for the parts used on the client's resolved or closed tickets, at the price set on each - give one with no price a price. Each goes on as a line of its own, at its product's tax unless you pick one, and a product that tracks stock comes off the shelf.

Each tab adds its own with its **Add** button. The Expenses and Travel tabs need **Financial** at **Modify**.

To bill everything waiting for a client in one go, use [Unbilled Time](/billing/unbilled-time) instead.

## Send an invoice {#send-an-invoice}

Click **Send** on a draft. Pick who it goes to - the client's primary and billing contacts are ticked - add a message of your own if you like, and choose whether to **Attach the PDF**. The email has a link to view, pay and download it.

To send it to someone who isn't one of the client's contacts - their accountant, say - type their address in **Also send to**. Separate more than one with commas. It's for this once: the address isn't saved as a contact.

![The Send Invoice window](bill-send.webp "Send Invoice: who it goes to, an address that isn't a contact, a message of your own, and the PDF")

The arrow beside **Send** has **Mark Sent**, for an invoice that went out some other way, such as by post. It stops being a draft, counts as owed from now, and the client can open and pay it from its link.

![The menu beside Send](bill-send-menu.webp "Mark Sent, for an invoice that went out another way")

Once sent, **Send Again** sends it again, and **⋮ > Send Reminder** sends a payment reminder - see [Reminders and statements](/billing/reminders-and-statements).

> [!NOTE]
> **Send** needs outgoing mail set up. A client with no primary or billing contact with an email address can still be sent one, to an address typed in **Also send to** - or use **Mark Sent**.

### When autopay pays it {#autopay}

An invoice made by a recurring invoice with [autopay](/billing/recurring-invoices#autopay) says so beside its number, and under **Payment**:

- **Autopay Dec 1** - the card is charged on the due date, for what's still owed then
- **Autopay once sent** - a draft, charged on its due date once it's sent
- **Autopay won't charge** - it won't go through: the card runs out before the due date, or the payment provider is turned off
- **Autopay didn't pay it** - it's past its due date and still owed, with why when the card was declined. Take the payment another way, or ask the client to update their card

The invoices list shows the same under the due date.

## What the client sees

The link in the email opens the invoice, with **Pay Now** when your admin has set up online payments, **Download PDF**, the payments made on it, and what the client owes you in all. When autopay will pay it, the email and the page say so - which card, when, and the card fee when the client pays one - so they don't pay it twice. The email has **View invoice** in place of **View and pay invoice**, says there's nothing for them to do, and that a receipt follows once it's charged. When it comes from a recurring invoice with no autopay, the email and the page also offer **Set up autopay** - see [Offering autopay to the client](/billing/recurring-invoices#offer-autopay). Clients who use the [client portal](/portal/billing) see their invoices there too. A while after an invoice is paid - 90 days, to start with - its link stops working, and **Copy Client Link** on the invoice says **Expired** - emailing it again makes it work again. See [Links in emails](/admin/security#links-in-emails).

![The invoice as the client sees it](bill-guest-invoice.webp "The client's view: what's due, Pay Now, and their other open invoices")

When the client opens it, the invoice is marked **Viewed**. When they pay online, the payment is recorded for you - see [Taking payments](/billing/payments).

## Change, copy or cancel an invoice

A draft or unpaid invoice can still be changed: **Edit** for its scope, dates and discount - in money or a [percentage](#percent) - and the lines themselves. Once it's paid or cancelled, its lines are locked.

The **⋮** menu has:

- **PDF** - the invoice as the client gets it, in a new tab, to print or save - and **Packing Slip**, the items without prices, to go in the box
- **Copy Client Link** and **View as Client**
- **Copy** - a new draft with the same lines, scope, discount and notes
- **Make Recurring** - bill the same lines, with the same discount, again every month, quarter or year from a [recurring invoice](/billing/recurring-invoices)

Neither copies the **Card Fee** line of an invoice paid by card - that [card fee](/admin/payment-providers#card-fee) was for that one payment. A line you typed yourself with that name is copied as usual.
- **Cancel Invoice** - nothing more is owed on it, and it stays on record
- **Delete** - it goes for good, with its lines, payments and history. Its tickets become unbilled again, and its expenses and trips are to bill again.

> [!WARNING]
> Cancel an invoice that went to the client rather than deleting it, so your records still show it. Delete is for a draft made by mistake.

Your admin sets invoice numbering, the footer printed on every invoice, and late fees in **Admin > Settings > Billing**.
