---
title: Prepaid hours
description: Hours a client buys up front, that a contract includes each month, or unlimited support hours - drawn down by the time on their tickets before it's billed, with a warning when they run low.
where: Billing > Contracts > a contract > Prepaid hours
---

A [contract](/billing/contracts) can hold hours the client has paid for - a block of 20 hours, say - and hours it includes each month. ITFlow takes the time on the client's billable tickets from those hours before it's billed, so the tickets they cover never reach an invoice.

## Hours included each month {#monthly}

Set **Hours included each month** on the **Cover** tab of the contract's window - or its [template's](/admin/contract-templates). They're for that month only: what isn't used doesn't carry over. `[Monthly Hours]` puts them in the contract's terms.

A contract that renews on a day other than the 1st - the 15th, say - keeps its month's hours to the end of the month, or to the last day of its new term when that's sooner.

## Unlimited support hours {#unlimited}

For an all-you-can-eat plan, switch on **Unlimited support hours** on the **Cover** tab, in place of the hours included each month. While the contract is in force, every billable ticket the client has is drawn in full, so none of its time goes to bill, and nobody is told the hours run low.

After-hours work is covered too, unless the contract has an **After hours** rate of its own. For a plan that covers business hours only, put one in: time worked outside the business days and hours in [Admin > Settings > Tickets > SLAs](/admin/tickets#slas) isn't drawn, and bills at that rate - a ticket worked partly after hours has its business-hours time covered and the rest left to bill (see [Time after hours](/billing/unbilled-time#after-hours)). Leave it empty - the field reads **Covered** - and all of it is covered, whenever it was worked. The note under the switch says which, and names the business hours.

![The Cover tab with Unlimited support hours on](bill-contract-unlimited.webp "Unlimited support hours with an After hours rate: business-hours time is covered, after-hours time bills at the rate")

- The contract, the contracts list, the client's overview, Unbilled Time and the client portal say **Unlimited** in place of the hours left. With an after-hours rate, the contract and the client portal say the hours are unlimited during business hours, and that time worked outside them is billed.
- The contract's document says **Unlimited support hours each month** - with an after-hours rate, during the business hours it names, and that after-hours time is billed. `[Monthly Hours]` reads **Unlimited hours**.
- Hours the client bought on the contract are kept, for if it stops being unlimited.
- A [contract template](/admin/contract-templates) can be unlimited too, and a contract started from it is.

## Add hours the client bought {#add}

1. On the contract's page, click **Add Hours** on the **Prepaid hours** card - or **Add Prepaid Hours** on the contract's menu.
2. Give the **Hours**, the **Price**, the day they were **Bought**, and the day they **Run out**. Leave **Run out** empty if they don't.
3. Add a **Note**, such as the client's purchase order.
4. Switch on **Make a draft invoice for them, at the price** to bill them, and pick the invoice category. It's one line, at the client's usual tax rate for time. Send it from the invoice when it's ready.
5. Click **Add Hours**.

Hours are added to a draft or active contract, or a cancelled one until its last day.

![The Add Hours window](bill-contract-hours-add.webp "Add Hours: how many, the price, the days they're good for, and a draft invoice")

## How hours are drawn {#draw}

Every night, the time on the client's billable tickets is drawn from their hours, ticket by ticket:

- the oldest ticket first, from the hours that run out first
- only from hours that cover the day the ticket was done
- only while the contract is active - or, once it's cancelled, until its last day
- rounded the way [Billing time](/admin/billing#billing-time) in Admin > Settings > Invoice says

A ticket the hours cover leaves [Unbilled time](/billing/unbilled-time). One they run out on part way stays there with the rest of its time, billed at the usual rate. **Draw Now** - on the contract, or on the client's Unbilled Time - does it straight away.

Each ticket's history says what it drew. A ticket worked on again after it was covered goes back to Unbilled Time for the extra time.

A billable ticket with no time on it is covered too, with nothing drawn, so it doesn't wait in Unbilled Time at 0.00. It shows as **No time** among the tickets drawn, and the line under the **Time** row of the ticket's Details says it's covered by the contract. Time added to it later sends it back to Unbilled Time for the next draw.

## The Prepaid hours card {#card}

![The Prepaid hours card](bill-contract-hours.webp "Prepaid hours: what's left, what runs out when, each block bought, and the tickets drawn from them")

The card shows:

- what's left, and of how much
- what runs out when
- each block of hours, with the days it's good for, what was used of it, and its invoice
- the tickets drawn from them

**Put back**, beside a ticket, returns its hours and bills it as usual. The nightly draw then leaves it alone until you click **Draw it** on the ticket. Hours nothing was drawn from can be deleted. Once a ticket is invoiced, its hours stay drawn.

## When hours run low {#low}

Set **Tell the owner under** on the **Cover** tab - 5 hours, say. When the hours left fall below it, the contract's owner is emailed and agents are notified in ITFlow - once, until more hours are added. Agents are also told when the hours run out part way through a ticket.

## Where else they show {#elsewhere}

- The contracts list shows the hours left on each contract, and the client overview the hours left across them - or **Unlimited**.
- A ticket shows what it drew.
- Unbilled Time shows what's left, with **Draw Now**, and how much a ticket's hours were cut by.
- In the client portal, a contract shows the hours left, what runs out when, and the tickets they went on - a ticket's subject only to a contact who can open it.
