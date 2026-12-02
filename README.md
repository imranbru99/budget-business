# Bizbudget

Bizbudget sets a department cap for a month and the actual spend.

![List of Budget Business records in Bizbudget](docs/screenshots/list.svg)

![New Budget form in Bizbudget](docs/screenshots/form.svg)

![Pocket view of Bizbudget](docs/screenshots/pocket.svg)

Bizbudget is the Budget Business for a person in Osaka. The only working list in the admin is **Budget**. Records live in `biz_budgets`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Bizbudget when they need department written down before the day moves on. Bizbudget sets a department cap for a month and the actual spend. The city on the home page is Osaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Budget, and add a row. Each row is one budget business entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Bizbudget screens, not a shared mock. The list shows saved rows. The form shows a new budget entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Department, Month, Cap, Actual.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Department | `department` | string | free value |
| Month | `month` | string | free value |
| Cap | `cap` | decimal | free value |
| Actual | `actual` | decimal | free value |

- **Department** (`department`) is the string a person fills when they are working in Bizbudget. On the Budget screen it is not optional decoration. Example: Department 1.
- **Month** (`month`) is the string a person fills when they are working in Bizbudget. On the Budget screen it is not optional decoration. Example: Month 1.
- **Cap** (`cap`) is the decimal a person fills when they are working in Bizbudget. On the Budget screen it is not optional decoration. Example: 18.50.
- **Actual** (`actual`) is the decimal a person fills when they are working in Bizbudget. On the Budget screen it is not optional decoration. Example: 18.50.

## Sample entries

| Department | Month | Cap | Actual |
| --- | --- | --- | --- |
| Department 1 | Month 1 | 18.50 | 18.50 |
| Department 2 | Month 2 | 36.50 | 36.50 |
| Department 3 | Month 3 | 54.50 | 54.50 |

Read the first row as a real entry a person in Osaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many budget rows exist.
3. Open **Budget**.
4. Create a row. Start with **Department**.
5. Fill Month, Cap, Actual.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Bizbudget does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on budget business.

## Later

- Export the `biz_budgets` table when a person asks for their own copy.
- Remind Osaka users the day before a dated **Month** falls due.
- Let two people share one Bizbudget login without overwriting each other's last edit.
- Add a quiet weekly email that lists open budget rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

