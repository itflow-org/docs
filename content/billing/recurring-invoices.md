---
title: Recurring invoices
description: Bill managed services, licenses and hosting automatically every month, quarter or year - per user, per device, per managed device or per license seat, counted fresh each time.
where: Billing > Invoices > Recurring
---

A recurring invoice is a client's agreement: the lines you bill them again and again. ITFlow makes the invoice for you on the day - monthly, quarterly or yearly - and emails it to the client. Per-user and per-device lines count the client's users and devices each time, so the bill keeps up with the client.

## The recurring invoices list

![The recurring invoices list, two ticked and the Bulk Action menu open](bill-recurring.webp "Recurring invoices: what each bills, what that is a month, and when it next runs - with two ticked for a bulk action")

Along the top: your **Monthly recurring** revenue (quarterly ones count as a third, yearly as a twelfth), what **Bills in 30 days**, how many are **Running**, and how many **Need a look**.

The tabs are **Active**, **Next 7 days**, **Late**, **Paused** and **All**. Each row shows the amount, what that is **A month**, and the **Next** and **Last** invoice dates. A paused one says until when, if it has a day to run again.

Tick some and **Bulk Action** can **Pause** them, **Resume** them, or **Edit** them: their **Next date** and how often they're **Billed**, in one window - each left as it is unless you set it. A new next date sets the day of the month they bill on from then. A new **Billed** keeps their lines as they are, so a monthly one made yearly bills the same amount once a year - change its lines to match.

## Set one up

There are three ways to start one:

- accept a [quote](/billing/quotes#turn-it-into-an-invoice) with monthly, quarterly or yearly lines, and click **Start Billing**
- on an invoice you've already made, use **⋮ > Make Recurring** to bill the same lines again and again
- from scratch, as below
- copied from another client's - see [Copy to another client](#copy)

1. Go to **Billing > Invoices**, open the **Recurring** tab (or the client's) and click **New Recurring Invoice**.
2. Type the **Scope**. Put `{month}`, `{quarter}`, `{year}` or `{period}` in it and each invoice says the period it covers: "Managed services - {month}" reads "Managed services - November 2026".
3. Pick a **Category**, how often it's **Billed** - **Monthly**, **Quarterly** or **Yearly** - and the date of the **First invoice**.
4. Click **Create**, then add its lines - the same way as on an invoice: see [Add and change the lines](/billing/invoices#add-and-change-the-lines).

![The New Recurring Invoice window](bill-recurring-new.webp "New Recurring Invoice: who it's for, what it's for, how often it bills and when it starts")

A discount, and making each invoice before its date, are set with **Edit** on its page once it has its lines. The **Discount** is an amount, or click **%** for a percentage of the lines, worked out again on each invoice it makes - see [A percentage discount](/billing/invoices#percent). For making it early, see [Make it ahead](#ahead).

The placeholders work in the notes and on lines too - a line described as "Support for {month}" changes every month.

A [minimum commit](/billing/invoices#minimum) line tops up each invoice it makes - with seats counted per user or per device, it shrinks as the client grows.

## The recurring invoice's page

![A recurring invoice with a per-seat line](bill-recurring-page.webp "A recurring invoice: the lines it bills, its schedule, its seats, and the invoices it has made")

On the left are the lines, as each invoice will have them. Down the right:

- **Schedule** - what it bills each period, the **Next** invoice and the period it covers, the **Last**, your **Margin**, and who each invoice is emailed to.
- **Seats** - lines counted from the client's users, devices or licenses, with what they count now.
- **Costs** - the recurring expenses it pays for, such as the licenses, hosting or backup it resells. **Add** one to see the margin it leaves each month.
- **Autopay** - a saved card to charge on each invoice's due date.
- **Invoices made** - every invoice it has made, and whether each is paid.

Along the top:

- **Invoice Now** makes the next invoice straight away, dated today, and moves the next one on a period.
- **Pause** stops it making invoices. Pick a day in **Until** and it runs again by itself that day, from its next date after it - nothing is billed for the runs in between. Leave **Until** empty to pause it until you **Resume** it.
- **Edit** changes the scope, category, how often it bills, the **Next invoice** date, the discount and [Make it ahead](#ahead).
- **⋮** has **Print**, **Invoices Made**, **Copy to Another Client** and **Delete**. Deleting it leaves the invoices it made.

![The Pause window, paused until a day in January](bill-recurring-pause.webp "Pause: until a day, when it runs again by itself - or empty, until you resume it")

## Copy to another client {#copy}

When the same package goes to another client, copy it rather than building it again: **⋮ > Copy to Another Client**, on its page or in its row's menu in the list.

1. Pick the **Client**.
2. Set the day of its **First invoice**. The runs after follow on from it.
3. Click **Copy**.

The new one has the same lines, scope, category, discount and notes, bills as often and is sent the same way. A line billed per user or per device counts the new client's - the message after says what changed. A line counting license seats keeps its quantity and stops counting, as the license is the first client's: change it to the new client's license. Autopay isn't copied.

## Bill per user, per device or per seat {#bill-per-user-per-device-or-per-seat}

A line's quantity can be counted from the client each time an invoice is made, instead of typed in. Click a line's **⋮ > Edit** and set **Quantity from**:

| Quantity from | Counts |
|---|---|
| **Typed in** | the same every time |
| **Users** | the client's contacts - all of them, or only those with a tag such as "Licensed user" |
| **Devices** | the client's assets - every device, or only some types: Desktop and Laptop for a per-workstation line, Server and Virtual Machine for per-server |
| **Managed devices** | the client's devices in your [RMM](/admin/rmm) - all of them, or only some types or a tag, as for **Devices**. With more than one RMM, every one's or just one's. Only there once an RMM is set up. |
| **License seats** | one of the client's [licenses](/documentation/licenses) - the **Seats bought** or the **Seats in use** |

![The Edit Line window, counting license seats](bill-edit-line.webp "Edit Line: count the quantity from a license's seats, with a contract minimum")

Devices that are lost, stolen or retired aren't counted, and a managed device stops counting once your RMM no longer has it. **At least** sets a contract's minimum, so the line never bills fewer. The window shows what it counts now.

Products set up as **Per user**, **Per device** or **Per managed device** in the [catalog](/billing/products) start counted that way when you add them. A quantity that's counted can't be typed over on the line - change what it counts in **Edit**.

> [!TIP]
> Keep the client's contacts, assets and licenses up to date and their bill follows: a new starter added in ITFlow is on next month's invoice, and a retired laptop drops off it.

## Autopay {#autopay}

When the client has saved a card in the client portal, the **Autopay** card can charge it on the due date of each invoice this makes. Pick the card - it's saved as you pick it - or **Off** for the client to pay each invoice themselves. Invoices autopay will charge aren't sent payment reminders before their due date. Each one's email tells the client which card is charged and when, with the card fee when they pay one, and says there's nothing for them to do - as the invoice's page and the client portal do. See [When autopay pays it](/billing/invoices#autopay) and [What the client sees](/billing/invoices#what-the-client-sees).

When part of an invoice has already been paid, autopay charges what's still owed.

Autopay only charges an invoice on its due date, so one already past due when autopay goes on isn't charged by it. When the client turns autopay on themselves, they're offered to pay those at the same time - see [What's past due](#past-due). When you turn it on for them, use [Charge Saved Card](/billing/payments#saved-cards-and-autopay) on each invoice still owed.

When the client pays the [card fee](/admin/payment-providers#card-fee), autopay charges it too, and it goes on the invoice as a **Card Fee** line.

### Offering autopay to the client {#offer-autopay}

Many clients never turn autopay on because they don't know they can. So while a recurring invoice has no autopay, each invoice it makes offers it: the invoice email has a **Set up autopay** box under **View and pay invoice**, and the invoice's page has the same button. It opens a page that needs no sign-in:

1. It says what autopay pays - the recurring invoice, how much each month, quarter or year, when the next invoice comes, whether this invoice is charged too, and the [card fee](/admin/payment-providers#card-fee) when the client pays one. Anything already past due from it is listed with a box to [pay it now too](#past-due).
2. The client enters their name and email, and ticks the box to agree.
3. Stripe's own form takes the card. Once it's added, autopay is on for that recurring invoice.

From then on autopay charges each invoice on its due date - the one they set it up from too, when it isn't due yet. The card is saved for the client, the recurring invoice's **History** keeps who set it up, from which invoice and what they agreed to, your team gets a notification, and whoever set it up gets a confirmation email. In the [client portal](/portal/billing), a client with a card already saved can turn autopay on right from the invoice, with that card.

### What's past due {#past-due}

Wherever the client turns autopay on - from an invoice's link, the invoice in the client portal, the recurring invoice's page there or **Cards & Autopay** - the invoices from that recurring invoice that are already past due are listed with what they come to, card fee included, under a box ticked to **pay them now too**:

- Ticked, the same card is charged for them as autopay goes on, with a receipt by email. In the portal they go on to the payment's receipt.
- Unticked, autopay goes on and they stay owed.
- If one was paid or changed after the page opened, nothing is charged for them and the client is told. A declined card leaves autopay on, with the bank's reason.

The recurring invoice's **History** says when they ticked to pay. With autopay already on, the portal names what's past due, says autopay won't pay it, and has **Pay now**.

The offer needs Stripe set up in [Payment providers](/admin/payment-providers), and isn't made for a recurring invoice that bills more than its **Card limit**. To stop offering it to one client - one who pays by bank transfer, say - switch off **Offer autopay to the client** in the **Autopay** card. **Offer autopay on recurring invoices** in [Invoices and billing](/admin/billing#paid-online) turns it off for everyone.

### When the card on autopay runs out {#card-expiring}

A card that pays by autopay stops working at the end of the month it expires. ITFlow watches for it each night:

- **Stripe is checked first.** When a bank sends a new card, Stripe often updates the saved card by itself - a new expiry date, sometimes new last four digits. ITFlow reads the card back from Stripe and keeps what Stripe has, so a card the bank replaced isn't asked about.
- **A month before** the month it expires, the client's primary and billing contacts get an email: which card, what it pays, and an **Add your new card** button.
- **In the month it expires**, they get it once more. A card that has already run out, without a word, gets one email saying so, as long as it was in the last 60 days.
- **Your team gets a notification each time**, saying what the card pays and whether the client was emailed.

The button opens a page that needs no sign-in, like the autopay offer: the client sees the card and what it pays, enters their name and email, ticks the box to agree, and adds the new card through Stripe's form. The new card takes the old one's place on every recurring invoice it paid, and each one's **History** keeps who changed it and what they agreed to. Your team gets a notification, and whoever changed it gets a confirmation email. The link stops working once it's used.

The client isn't emailed when they're left out of reminders on the **Billing** tab of their Edit window - your team still gets the notification, so you can call them. [Saved cards](/admin/payment-providers#saved-cards) shows which cards your team was told about, and when each was last checked with Stripe.

> [!TIP]
> When autopay doesn't go through - a declined card, an expired one - your team gets an **Autopay Failed** notification with Stripe's reason. The invoice is still owed, and its reminders carry on as usual.

## When the invoices are made

ITFlow's nightly job makes each invoice on its day, dated that day:

- per-user, per-device, per-managed-device and per-seat lines are counted again
- placeholders such as `{month}` are filled in for the period
- it's emailed to the client's primary and billing contacts and marked sent. It's left as a draft in **Invoices**, for you to send, only while outgoing mail isn't set up or when none of those contacts has an email address - the **Sending** line on its page says which

If a run is missed - the server was off, say - the job catches up on runs up to a week old. A recurring invoice whose next date has passed further back than that is listed under **Late**, and won't bill until you use **Invoice Now** or **Edit** its **Next invoice** date.

### Make it ahead {#ahead}

Some clients want their invoice before the month starts. **Make it ahead**, in the recurring invoice's **Edit** window, makes each invoice so many days before its date - dated the day it's made. Once it's above 0, **Due** sets when it's due:

- **Its date, plus** the client's terms - with Net 15, an invoice for December 1 made on November 24 is due December 16
- **On its date** - due December 1

The date stays the period it bills for, and the next one is made the same number of days before its own date. Days ahead stop short of a whole period. With 0, it's made on its date, as before.

A recurring invoice that bills a [contract](/billing/contracts#recurring) shows the contract, on its page and in the list. It's paused while the contract is a draft, starts when the contract is made active or renewed, and is paused once the contract ends.
