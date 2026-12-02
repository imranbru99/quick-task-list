# Snaplist

Snaplist is for tasks captured in under ten seconds, then either done or dropped.

![List of Quick Task List records in Snaplist](docs/screenshots/list.svg)

![New Snap form in Snaplist](docs/screenshots/form.svg)

![Pocket view of Snaplist](docs/screenshots/pocket.svg)

Snaplist is the Quick Task List for a person in Osaka. The only working list in the admin is **Snap**. Records live in `quick_tasks`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Snaplist when they need phrase written down before the day moves on. Snaplist is for tasks captured in under ten seconds, then either done or dropped. The city on the home page is Osaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Snap, and add a row. Each row is one quick task list entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Snaplist screens, not a shared mock. The list shows saved rows. The form shows a new snap entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Phrase, Minutes, Keep, Drop reason.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Phrase | `phrase` | string | free value |
| Minutes | `minutes_guess` | int | free value |
| Keep | `kept` | bool | free value |
| Drop reason | `dropped_reason` | text | free value |

- **Phrase** (`phrase`) is the string a person fills when they are working in Snaplist. On the Snap screen it is not optional decoration. Example: Phrase 1.
- **Minutes** (`minutes_guess`) is the int a person fills when they are working in Snaplist. On the Snap screen it is not optional decoration. Example: 3.
- **Keep** (`kept`) is the bool a person fills when they are working in Snaplist. On the Snap screen it is not optional decoration. Example: yes.
- **Drop reason** (`dropped_reason`) is the text a person fills when they are working in Snaplist. On the Snap screen it is not optional decoration. Example: Notes for drop reason on record 1..

## A worked week

| Phrase | Minutes | Keep | Drop reason |
| --- | --- | --- | --- |
| Phrase 1 | 3 | yes | Notes for drop reason on record 1. |
| Phrase 2 | 7 | no | Notes for drop reason on record 2. |
| Phrase 3 | 11 | yes | Notes for drop reason on record 3. |

Read the first row as a real entry a person in Osaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many snap rows exist.
3. Open **Snap**.
4. Create a row. Start with **Phrase**.
5. Fill Minutes, Keep, Drop reason.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Snaplist does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on quick task list.

## Road ahead

- Export the `quick_tasks` table when a person asks for their own copy.
- Remind Osaka users the day before a dated **Minutes** falls due.
- Let two people share one Snaplist login without overwriting each other's last edit.
- Add a quiet weekly email that lists open snap rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

