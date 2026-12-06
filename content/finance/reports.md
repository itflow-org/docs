---
title: Reports
description: Profit and loss, receivables, recurring revenue, client profitability, ticket and SLA performance, renewals, where your clients are and more - for any period, printable, and exportable as a PDF or CSV.
where: Tools > Reports
---

**Reports** gathers every report you can open, in groups, with a line on what each shows. Type in **Find a report** to jump to one.

![The reports page](fin-reports.webp "Reports: every report in its group, with what each one shows")

Every report works the same way: pick a period, narrow it to one client where that makes sense, then **Print** it, or **Export** it as a PDF or its tables as CSV. Each shows only what your role can see.

**Export > PDF** is the report as you see it - the figures, charts, map and tables with their colours - on Letter or A4 paper, in light colours even if you use dark mode. Tables come out with every row, not just the first few. It's the one to send to a client or your accountant.

## Finance

| Report | What it shows |
|---|---|
| **Profit & Loss** | Income against spending by month or quarter, with the margin and last year beside it |
| **Income** | Money received by category and month - invoice payments and other income |
| **Expenses** | Spending by category and month |
| **Budget vs Actual** | Plan what you'll spend each month by category, and see how the real spending compares |
| **Spend by Vendor** | Who you pay the most - and the vendors paid 600 or more, for 1099 forms |
| **Tax Collected** | Tax on sales by rate, invoiced or paid, with taxable, exempt and non-taxable sales and the tax paid on purchases |
| **Mileage** | Distance driven by agent and client, and what it comes to at your mileage rate |
| **Tax Package** | Everything your accountant asks for at year end, in one download - see [Tax package](/finance/tax-package) |

![The Profit & Loss report](fin-report-pl.webp "Profit & Loss: income, expenses and profit by month, with last year beside it")

**Profit & Loss** and **Tax Collected** go by month or quarter. On **Quarterly**, a card for each quarter takes the place of the chart: its income, expenses and net profit - or its taxable sales, tax collected and net tax - each with its change on the same quarter last year. The quarter under way says **So far** and is compared with last year's to the same date.

## Sales and billing

| Report | What it shows |
|---|---|
| **Receivables Aging** | What each client owes, split by how late it is |
| **Income by Client** | What each client paid in the period, against the period before |
| **Client Profitability** | Each client's income against the hours spent on them - your effective hourly rate |
| **Recurring Revenue** | Monthly and yearly recurring revenue by client and category |
| **Quotes Pipeline** | Open quotes, your win rate, and the value won and lost |
| **Inventory** | Stock on the shelf and what it's worth, what came in and went out, and what to reorder |
| **Unbilled Work** | Billable tickets that are done but not invoiced yet, with the time and value on them |
| **Time Detail by Client** | Every reply with time on it, by client and ticket, rounded to your billing increment |

### Client Profitability {#client-profitability}

**Client Profitability** sets what each client brings in against what they cost you. **Net** is their income less the expenses filed against them, and **Per hour** is net divided by the hours on their tickets - your effective hourly rate, against a target you can enter.

**Paid** and **Invoiced** decide what counts as income. **Paid**, the default, is money received in the period - payments and revenue, tax included. **Invoiced** is sales before tax, less discounts, on invoices dated in the period, plus revenue.

Once you've set what an hour of each agent costs, in [Admin > Users](/admin/users#labor-costs), the report goes further:

![Client Profitability with labour costs](fin-report-profitability.webp "Client Profitability: income and hours, then labour, parts, profit and break-even")

- **Labor cost** - the hours on each client's tickets at the cost of the agent who worked them, on the day they did. A warning marks hours by agents with no cost and no company default.
- **Parts cost** - what the products on their invoices in the period cost you, at each product's cost now.
- **Profit** - net less labour and parts. **Margin** is profit as a share of income.
- **Hours / month** and **Break-even h / month** - for clients on a flat monthly fee. Break-even is how many hours a month their recurring fee pays for, after their parts and direct costs, at the cost of the agents who work for them. **Over** marks a client taking more.

Along the top, the totals: labour, parts, profit and margin, how many clients are losing money, and how many are over break-even.

## Service desk

| Report | What it shows |
|---|---|
| **Ticket Overview** | Tickets opened and resolved, how fast, where they came from and when |
| **Open Ticket Aging** | Every open ticket by age, agent and client - the backlog, oldest first |
| **Tickets by Client** | Ticket volume, time worked and response times for each client |
| **Technician Performance** | Hours logged, billable share, utilization and tickets for each agent |
| **SLA Performance** | Response and resolution targets met, by month, priority and agent |
| **SLA by Client** | Response and resolution targets met for each client |
| **Customer Satisfaction** | How clients rated their closed tickets, by agent and client |
| **Ticket Templates** | How often each template is used, and the ones that aren't |
| **Canned Responses** | How often each canned response is used, by whom, and the ones that aren't |

## Clients and documentation

| Report | What it shows |
|---|---|
| **Client Review** | One client's quarter on a page - tickets, SLAs, assets, renewals and what to do next. Made to print for a business review. |
| **Renewals & Expirations** | Domains, certificates, licenses and warranties coming up for renewal, or already lapsed |
| **Asset Lifecycle** | How old the hardware is, its warranty and operating system support, and what's due for replacement |
| **Documentation Coverage** | What's documented for each client, and what's missing |
| **Geography** | Where your clients and their locations are, on a map - by country, then state or province and city |
| **Document Templates**, **License Templates**, **Vendor Templates** | How much each template is used, and which clients that should have one don't |
| **Credential Rotation** | Passwords that haven't changed in a while, oldest first |

**Geography** opens on your own country, shaded by how many clients - or locations - are in each place: the US state by state, Canada province by province, and any other country as a chart of its regions. Pick **All countries** for the world map. Click a state, or pick it at the top, to list its cities and every location in it. A client with locations in two states counts in both.

![The Geography report](fin-report-geography.webp "Geography: clients by state, darker for more")

**Incomplete addresses** counts the locations it couldn't place - no city, or a country, state or province it doesn't recognise - so you can fix them. A location with no country is counted in yours. The maps are part of ITFlow, so nothing is sent anywhere to draw them.

## Activity

**Audit Activity** shows what was done in ITFlow - changes, deletions, passwords looked at, exports and sign-ins - over time, out of hours, and by person, client and kind of record.

> [!TIP]
> **Client Review** is also on each client's **⋮** menu. Export it as a PDF, or print it, before a quarterly business review to walk the client through their quarter.
