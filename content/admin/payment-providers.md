---
title: Payment providers
description: Let clients pay invoices by card - connect Stripe, choose where the money goes, record its fees, have clients pay the card fee, and manage saved cards and autopay.
where: Admin > Integrations > Payment Providers
access: Admins
---

A payment provider lets clients pay invoices by card - from the link in an invoice email or in the client portal - and lets them save a card for autopay. ITFlow works with Stripe.

![Payment providers](adm-payment-providers.webp "Payment providers: whether it's live or in test mode, where payments go, fees and saved cards")

The list shows each provider: whether it's on, **Live** or **Test** (as its keys say), the account its **Payments go into**, its **Card limit**, whether its **Fees** are recorded and whether clients pay the card fee, its **Saved cards** and how many pay by autopay, and its **Card payments** in the last 30 days.

## Connect Stripe

1. Click **New Provider**.
2. Switch it on - clients can pay invoices by card.
3. On **Keys**, paste the **Publishable key** and **Secret key** from Stripe's **Developers > API keys**. Use both test keys while you try it out, then both live keys. A restricted key works too, with the access the window lists.
4. On **Payments**, pick the account **Payments go into**. An account of its own, named for it - "Stripe" or "Merchant Settlement" - makes its payouts to your bank easy to match. See [Accounts](/finance/accounts).
5. Set a **Card limit** if you like: an invoice of that much or more can't be paid by card.
6. Switch on **Record its fees as expenses** to have its fee on each card payment recorded as an expense a few minutes after Stripe settles the payment, paid to the vendor and under the category you pick - Stripe, and Processing Fee, say. The Payment Provider Fees job in [Admin > Cron](/admin/maintenance#cron) does it every 15 minutes.
7. To have clients pay that fee instead of you, see [Clients pay the card fee](#card-fee).
8. Save it. **Check Connection** in its menu makes sure the keys work, and **Record Fees Now** records the fees without waiting for the job.

![Adding Stripe as a payment provider](adm-payment-provider-form.webp "Stripe: its Keys tab, then Payments - the account they go into, and its fees - and Card fee")

While the keys are test keys, ITFlow says so at the top of Settings - no real money moves.

## What it does

- Invoices get a **Pay Now** button, on their link and in the portal. Clients in the portal can pay several invoices in one card payment.
- Payments are recorded on the invoices straight away, with a receipt to the client and an email to whoever you set in [Invoices and billing](/admin/billing).
- Clients can save cards in the portal, and turn on autopay for their recurring invoices - or from an invoice's email, with no sign-in ([Offering autopay to the client](/billing/recurring-invoices#offer-autopay)).
- Your team can **Charge Saved Card** on an invoice.

See [Taking payments](/billing/payments) for how it looks to your team and clients.

## Clients pay the card fee {#card-fee}

Stripe takes a fee on every card payment. Switch on **Clients pay the card fee** and the client pays it instead of you: each card payment is made bigger by Stripe's fee on it, so the full invoice reaches you.

1. Click Stripe to edit it.
2. On **Card fee**, switch on **Clients pay the card fee**.
3. Enter what Stripe charges you on a card payment - the **Percent**, and the fixed part after **Plus** - such as 2.9% plus 0.30. Use your own account's rate.
4. Save it.

![Clients pay the card fee](adm-payment-provider-card-fee.webp "Card fee: clients paying Stripe's fee, at your account's rate")

The fee is the percent of everything charged, plus the fixed part. On a $100.00 invoice at 2.9% plus $0.30, the client pays $103.30 - Stripe's fee on $103.30 is $3.30, and $100.00 reaches you.

- It applies to every card payment: in the client portal, through an invoice's link, by autopay, and when your team uses **Charge Saved Card**.
- Clients see the fee before they pay - on **Pay Invoices** and the payment page in the portal, and on the page an invoice's link opens. **Cards & Autopay** in the portal says autopay adds it too.
- When the payment goes through, the fee goes on the invoice as a **Card Fee** line, with no tax, and the invoice is paid in full.
- One payment for several invoices has one fee, shared over them.
- With **Record its fees as expenses** on too, the card fee is income on the invoice and Stripe's fee an expense, so they cancel out in your books.
- **Refund Through Stripe** on the payment gives back the fee with the rest, and takes its Card Fee line off the invoice.
- A client who shouldn't pay it can be let off with **No card fee** on the Billing tab of their details - see [Clients](/clients/clients#billing-details).

> [!WARNING]
> Card surcharges have rules where you and your clients are. In the US, for one, the card networks cap them and don't allow them on debit cards, and some states limit them further. ITFlow adds the fee on every card, so check what applies to you before switching it on.

## Saved cards {#saved-cards}

**Saved Cards** lists every card clients have saved, with the client, the card and which recurring invoices it pays by autopay. Switching the provider off stops card payments and skips autopay, but keeps the cards.

A card is saved once per client, however often they enter it - setting autopay up on two recurring invoices with the same card, adding it again in the portal, or adding it with a new expiry from the reminder's link. ITFlow keeps the one saved card up to date and every recurring invoice it pays carries on with it. A card that was saved twice before this is merged into one overnight, keeping the copy that runs out last and moving the autopay to it.

A card expiring this month or next says **Soon**, and one that has run out says **Expired**. Under the date, **Notified** says your team was told it's running out - a month before, or in its month - and its client emailed a link to add their new card when they could be (the recurring invoice's **History** says whether they were), and **Checked** says when ITFlow last read it back from Stripe - each night for cards expiring soon or lately, since Stripe updates a card when the bank replaces it. See [When the card on autopay runs out](/billing/recurring-invoices#card-expiring).

> [!NOTE]
> Card details never reach ITFlow. Clients type them on Stripe's own page; ITFlow keeps only Stripe's reference to the card and a description such as "Visa ending 4242".
