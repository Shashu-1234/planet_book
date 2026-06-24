# Manual Test Plan

1. Import `database/planet_book_schema.sql` into MySQL.
2. Open `http://localhost/planet_book/public`.
3. Login as `reader@planetbook.test`, `author@planetbook.test`, and `admin@planetbook.test` using `password`.
4. As reader, browse shop, add a book to cart, checkout, read a book, save progress, create a review, send an author message, register for an event, follow and support an author, and create a second-hand listing.
5. As author, publish a book with image/PDF uploads, view reviews, delete a draft/published book, and reply in messages.
6. As admin, approve/reject books, approve/reject reviews, create events, and review analytics charts.
7. Resize browser to mobile, tablet, and desktop widths and confirm navigation, cards, dashboard panels, reader, and messaging views remain usable.
