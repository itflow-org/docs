---
title: Invoices, quotes and payments
description: What billing contacts see in the portal - their invoices and statement, paying by card, signing quotes to accept them, their contracts, and saving a card for autopay.
where: Client portal > Billing
---

Billing contacts and the primary contact see the client's money side of things under **Billing**. They can pay what's owed by card, accept or decline quotes, sign contracts, and look up any invoice or receipt themselves - which saves you a lot of "can you resend that invoice?" emails.

## Invoices

**Invoices** shows what they owe - and how much of it is late - with tabs for **To pay**, **Paid** and **All**. Drafts never show.

![The client's invoices](portal-invoices.webp "Invoices: what they owe, and every invoice to look up")

Each invoice opens in the portal as it prints, with what's due, **Pay**, **Download PDF** and print. **Ask us** raises a ticket about it, with the invoice in the subject.

An invoice from a recurring invoice with no autopay offers it: with a card already saved, they pick it and **Turn On Autopay**; without one, **Set Up Autopay** takes them to add a card. Either way, what's already past due from that recurring invoice can be paid at the same time. See [Offering autopay to the client](/billing/recurring-invoices#offer-autopay). When autopay is on but the invoice is past its due date, it says autopay won't pay it.

![An invoice in the portal](portal-invoice.webp "An invoice, with what's due and a button to pay it")

## Paying

When you've connected a payment provider, **Pay Invoices** - on Home, Invoices and Statement - lists everything still owed, ticked. They untick any they're not paying now, and pay the rest as **one card payment**, with a saved card or a new one on the secure payment page.

![Pay invoices](portal-pay.webp "Pay invoices: tick what to pay, and pay it in one go")

The payment is recorded on each invoice in ITFlow straight away, and they get a receipt. See [Taking payments](/billing/payments#online-payments).

When you have [clients pay the card fee](/admin/payment-providers#card-fee), **Pay Invoices** shows it under what the invoices come to, with the total to pay, and follows as they tick and untick. The payment page, the invoice's **Pay** button and the page its link opens show it too. It goes on each invoice they pay as a **Card Fee** line.

![Pay invoices with the card fee](portal-pay-card-fee.webp "The card fee, shown before they pay and added to the total")

**Payments** lists everything they've paid - by card, check, transfer or autopay - each with its receipt.

## Statement

**Statement** shows what's owed and how late it is - current, 1-30, 31-60, 61-90 and over 90 days past due - with the invoices behind it. **Last 12 months** includes the paid ones too. **Download PDF** gives them the same statement you'd email.

![The client's statement](portal-statement.webp "Statement: what's owed, how late, and the invoices behind it")

## Quotes

**Quotes** has the ones waiting for an answer, the accepted ones, and all of them. A quote opens as it prints, with what it comes to - up front, and each month for the recurring part - how long it's good for, and **Accept and Sign** or **Decline**.

![A quote in the portal](portal-quote.webp "A quote, with Accept and Sign and Decline while it waits for an answer")

To accept, they sign it: their **Full name** and **Job title**, filled in from their contact, a signature they **Draw** or **Type**, and a tick that they've read it and accept it for their company. They can leave a note too - a PO number, or when to start. To decline, they can say what would change their mind. Either way you're told straight away - see [Quotes](/billing/quotes#what-the-client-sees).

![Accepting a quote](portal-quote-accept.webp "Accepting: a note, their name and job title, and their signature, drawn or typed")

Once accepted, the quote says who signed it and when, with their signature on it, and **Purchase order** lets them send you one. An expired quote says so, with **Ask for an Updated Quote**.

## Recurring invoices

**Recurring invoices** shows what you bill them each month, quarter or year, when the next invoice comes, and whether autopay pays it. Each opens to show what it covers.

## Contracts {#contracts}

**Billing > Contracts** lists the client's contracts: **To sign**, **In force** and **All**. A contract you've [sent them to sign](/billing/contract-signing) shows there and on their home page until it's signed. Drafts you haven't sent don't show.

![A contract in the portal](portal-contract.webp "A contract in the portal: the document, where it stands, and its term")

A contract opens as its document, with where it stands and its term alongside. One waiting for them has the signing panel - their name, job title and signature, drawn or typed - and one that's signed has the copy signed by both, to download as a PDF. A contract with [prepaid hours](/billing/prepaid-hours) shows the hours left, what runs out when, and the tickets they went on - or **Unlimited** for [unlimited support hours](/billing/prepaid-hours#unlimited).

## Cards and autopay

Under **Cards & Autopay**, they can save a card - entered on the payment provider's own page, so the card details never reach you - and remove it again.

![Cards and autopay](portal-cards.webp "Cards & autopay: their saved cards, and which recurring invoices pay themselves")

**Autopay** lists their recurring invoices. Picking a card for one means each invoice it makes is charged on its due date, with a receipt emailed every time. **Off - I'll pay each invoice** turns it off. When they pay the card fee, the page says so, and autopay adds it to each charge.

Autopay only charges invoices on their due date. So when something from a recurring invoice is already past due, they pick the card and press **Turn On**, with a box ticked to pay what's past due now too - see [What's past due](/billing/recurring-invoices#past-due). With autopay on, it names what's past due, with **Pay now**.

A saved card also lets your team use **Charge Saved Card** on an invoice, and shows on the client's recurring invoices in ITFlow - see [Recurring invoices](/billing/recurring-invoices#autopay).
