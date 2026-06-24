# Planet Book Project Documentation

## Complete System Architecture
Planet Book is rebuilt as a PHP 8 MVC application for Apache/XAMPP. `public/index.php` is the front controller, `app/Core` provides routing, database access, session security, CSRF, validation, uploads, and rendering, controllers own module workflows, and MySQL stores normalized business data. The interface uses Bootstrap 5, custom CSS, and Chart.js for analytics.

## Software Requirement Specification
Users can register, login, manage profile details, buy books, maintain a wish list, read purchased/free PDFs online, save reading progress, bookmark pages, review books, join book discussions, sell second-hand books, message authors, follow authors, support authors, register for events, and view purchase/reading history.

Authors can register, login, manage profile details, publish books, upload cover/PDF files, edit submitted books, manage published books, view reviews, reply to readers, and track followers and patronage support.

Administrators can login, moderate books and reviews, manage users/authors/orders/events, view analytics for users/authors/books/orders/revenue, inspect popular books/authors, and maintain website settings.

## ER Diagram Description
`users`, `authors`, and `admins` are independent account tables. `authors` publish many `books`; `books` belong to optional `categories`. `users` create `reviews`, `carts`, `orders`, `seller_books`, `reading_history`, `bookmarks`, `author_followers`, `patronage_support`, and `event_registrations`. `conversations` connect one user and one author, while `messages` belong to a conversation. `orders` contain many `order_items`. `events` optionally belong to an author.

## Data Flow Diagram Description
Authentication validates credentials against role-specific account tables, then creates a secure session. Catalog browsing reads books, categories, authors, and reviews. Checkout transforms active cart items into an order and invoice number. Reading updates progress and bookmarks. Messaging writes conversation records and message records. Admin moderation changes book/review status, which controls public visibility.

## Database Schema
Use [database/planet_book_schema.sql](database/planet_book_schema.sql). It includes all required tables, foreign keys, indexes, constraints, and seed data.

Demo login password for seeded reader, author, and admin accounts: `password`.

## Folder Structure
`app/Core` contains framework helpers. `app/Controllers` contains module controllers. `app/Models` contains database repository access. `app/Views/layouts` contains shared layout. `app/Views/pages` contains screens. `public` contains the web entry point and assets. `database` contains the schema. `storage/uploads` contains profile images, covers, and PDFs.

## Testing Requirements
Unit testing should cover validators, CSRF token generation, repository insert/update behavior, and upload rejection rules. Integration testing should cover registration, login, book publishing, moderation, cart checkout, review submission, messaging, event registration, and reader progress. UI testing should cover mobile and desktop page flows. Performance testing should inspect catalog search, dashboard analytics, and checkout queries with indexed data. Compatibility testing should cover Chrome, Edge, Firefox, Android mobile, and tablet layouts.

## Development Roadmap
Phase 1: import schema, confirm XAMPP config, and verify seeded role logins. Phase 2: test all reader, author, and admin workflows. Phase 3: connect real email delivery for verification and password reset. Phase 4: add payment gateway integration. Phase 5: add AI recommendations, ML analytics, audiobooks, video content, and richer multimedia book formats.
