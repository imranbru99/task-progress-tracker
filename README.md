# Percentask

Percentask tracks a task as a percent, a last update, and what moved the number.

![List of Task Progress Tracker records in Percentask](docs/screenshots/list.svg)

![New Progress form in Percentask](docs/screenshots/form.svg)

![Pocket view of Percentask](docs/screenshots/pocket.svg)

Percentask is the Task Progress Tracker for a person in Lisbon. The only working list in the admin is **Progress**. Records live in `progress_tasks`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Percentask when they need task written down before the day moves on. Percentask tracks a task as a percent, a last update, and what moved the number. The city on the home page is Lisbon because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Progress, and add a row. Each row is one task progress tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Percentask screens, not a shared mock. The list shows saved rows. The form shows a new progress entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Task, Percent, Updated, What moved it.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Task | `task` | string | free value |
| Percent | `percent` | int | free value |
| Updated | `updated_on` | date | free value |
| What moved it | `moved` | text | free value |

- **Task** (`task`) is the string a person fills when they are working in Percentask. On the Progress screen it is not optional decoration. Example: Task 1.
- **Percent** (`percent`) is the int a person fills when they are working in Percentask. On the Progress screen it is not optional decoration. Example: 3.
- **Updated** (`updated_on`) is the date a person fills when they are working in Percentask. On the Progress screen it is not optional decoration. Example: 2026-12-02.
- **What moved it** (`moved`) is the text a person fills when they are working in Percentask. On the Progress screen it is not optional decoration. Example: Notes for what moved it on record 1..

## A worked week

| Task | Percent | Updated | What moved it |
| --- | --- | --- | --- |
| Task 1 | 3 | 2026-12-02 | Notes for what moved it on record 1. |
| Task 2 | 7 | 2026-12-03 | Notes for what moved it on record 2. |
| Task 3 | 11 | 2026-12-04 | Notes for what moved it on record 3. |

Read the first row as a real entry a person in Lisbon would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many progress rows exist.
3. Open **Progress**.
4. Create a row. Start with **Task**.
5. Fill Percent, Updated, What moved it.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Percentask does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on task progress tracker.

## Road ahead

- Export the `progress_tasks` table when a person asks for their own copy.
- Remind Lisbon users the day before a dated **Percent** falls due.
- Let two people share one Percentask login without overwriting each other's last edit.
- Add a quiet weekly email that lists open progress rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

