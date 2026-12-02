# Clientnote

Clientnote is a note on a customer that the next person should read before they call.

![List of Customer Notes records in Clientnote](docs/screenshots/list.svg)

![New Notes form in Clientnote](docs/screenshots/form.svg)

![Pocket view of Clientnote](docs/screenshots/pocket.svg)

Clientnote is the Customer Notes for a person in Kampala. The only working list in the admin is **Notes**. Records live in `client_notes`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Clientnote when they need customer written down before the day moves on. Clientnote is a note on a customer that the next person should read before they call. The city on the home page is Kampala because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Notes, and add a row. Each row is one customer notes entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Clientnote screens, not a shared mock. The list shows saved rows. The form shows a new notes entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Customer, Note, Wrote, Read before calling.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Customer | `customer` | string | free value |
| Note | `note` | text | free value |
| Wrote | `wrote_on` | date | free value |
| Read before calling | `warn` | bool | free value |

- **Customer** (`customer`) is the string a person fills when they are working in Clientnote. On the Notes screen it is not optional decoration. Example: Customer 1.
- **Note** (`note`) is the text a person fills when they are working in Clientnote. On the Notes screen it is not optional decoration. Example: Notes for note on record 1..
- **Wrote** (`wrote_on`) is the date a person fills when they are working in Clientnote. On the Notes screen it is not optional decoration. Example: 2026-12-02.
- **Read before calling** (`warn`) is the bool a person fills when they are working in Clientnote. On the Notes screen it is not optional decoration. Example: yes.

## A worked week

| Customer | Note | Wrote | Read before calling |
| --- | --- | --- | --- |
| Customer 1 | Notes for note on record 1. | 2026-12-02 | yes |
| Customer 2 | Notes for note on record 2. | 2026-12-03 | no |
| Customer 3 | Notes for note on record 3. | 2026-12-04 | yes |

Read the first row as a real entry a person in Kampala would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many notes rows exist.
3. Open **Notes**.
4. Create a row. Start with **Customer**.
5. Fill Note, Wrote, Read before calling.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Clientnote does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on customer notes.

## Road ahead

- Export the `client_notes` table when a person asks for their own copy.
- Remind Kampala users the day before a dated **Note** falls due.
- Let two people share one Clientnote login without overwriting each other's last edit.
- Add a quiet weekly email that lists open notes rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

