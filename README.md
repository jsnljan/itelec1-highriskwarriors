# IT-ELEC 1 Final Project: Repair Shop Ticket and Status Tracking System

**Group name:** highriskwarriors
**Members:** Remoto, John Jesnel A. (project lead and integrator), Fabrigas, Charles Jenson O. (database and backend developer), Pantaleon, Laurence Johnvel J. (frontend and Blade developer), Mompar, Danilo M. JR. (QA and documentation)

A Laravel and MySQL web system for a local cellphone and computer repair shop. Customers can see the shop's services and price ranges, submit a repair request, and track their repair with a reference number. Staff can manage the services catalog and update the status of repair tickets.

## The problem it solves

Before, every repair was written on a paper slip, and customers had to call or visit the shop just to ask if their device was ready. Slips got lost, and the shop could not easily see pending repairs. This system gives each drop-off a reference number, lets customers check the status online, and lets staff update statuses in one place.

## Features (requirements R1 to R7)

| Req. | What we built |
|------|---------------|
| R1 | Laravel connected to MySQL through `.env`; 6 tables created by migrations; one-to-many between `categories` and `services`; seeder with 12 services |
| R2 | One Blade layout with header, navbar, footer, and flash components reused on every page; responsive down to phone width |
| R3 | Home, About, Services (search and category filter), Contact Us (validated form saved to the database) |
| R4 | Repair request form; saving uses `DB::transaction()` to write `repair_tickets`, `ticket_items`, and `status_logs` together; status page shows the saved ticket |
| R5 | `/admin` CRUD for services with validation and a delete confirmation; ticket status updates |
| R6 | JSON endpoint `GET /api/services` |
| R7 | Flash messages after every save; session remembers the customer name and last reference number; output escaped with `{{ }}`; CSRF token on every form; no raw SQL from user input; `.env` is never committed |

## Setup

Requirements: PHP 8.2 or newer, Composer, Git, and MySQL (for example through XAMPP).

1. Clone the repository:
   `git clone https://github.com/jsnljan/itelec1-highriskwarriors`
   (use the current repository link if it was renamed)
2. Go into the project folder and run `composer install`.
3. Copy `.env.example` to `.env`, then run `php artisan key:generate`.
4. Start MySQL (XAMPP) and create an empty database, for example `repair_shop`, in phpMyAdmin.
5. In `.env` set: `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=repair_shop`, `DB_USERNAME=root`, `DB_PASSWORD=` (blank on default XAMPP). Also set `APP_NAME="Your Shop Name"`.
6. Run `php artisan migrate:fresh --seed`.
7. Run `php artisan serve` and open http://127.0.0.1:8000.

Never commit `.env`. Only `.env.example` is committed, and it contains no passwords.

## Pages and routes

| URL | Purpose |
|-----|---------|
| `/` | Home with popular services |
| `/about` | About the shop |
| `/services` | Services catalog with search and category filter |
| `/repair` | Repair request form |
| `/track` | Look up a repair by reference number |
| `/tickets/{reference}` | Status page for one ticket |
| `/contact` | Contact Us form |
| `/admin/services` | Manage services (create, list, edit, delete) |
| `/admin/tickets` | Update the status of repair tickets |
| `/api/services` | JSON catalog |

## Known issues

- The `/admin` pages have no login yet, so anyone who knows the URL can open them.
- [Add anything else that does not work yet, or delete this line.]

## Milestone tags

`m1`, `m2`, `m3`, `m4`, `m5`, and `final`.
