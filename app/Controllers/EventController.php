<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Models\Repository;

class EventController extends Controller
{
    private Repository $repo;

    public function __construct()
    {
        $this->repo = new Repository();
    }

    public function index(): void
    {
        $userId = auth_check('user') ? $this->currentId() : 0;
        $events = $this->repo->query('SELECT e.*, a.name author_name, COUNT(er.id) registered_count, MAX(CASE WHEN er.user_id=:user_id THEN 1 ELSE 0 END) is_registered FROM events e LEFT JOIN authors a ON a.id=e.author_id LEFT JOIN event_registrations er ON er.event_id=e.id GROUP BY e.id ORDER BY e.starts_at', ['user_id' => $userId]);
        $this->view('events', compact('events'));
    }

    public function registerForm(int $id): void
    {
        $this->requireRole('user');
        $event = $this->eventWithRegistrationStatus($id);
        if (!$event) {
            Response::flash('danger', 'This event is no longer available.');
            Response::redirect('/events');
        }
        $this->view('event_register', compact('event'));
    }

    public function register(int $id): void
    {
        $this->requireRole('user');
        $event = $this->eventWithRegistrationStatus($id);
        if (!$event) {
            Response::flash('danger', 'This event is no longer available.');
            Response::redirect('/events');
        }
        if ((int) ($event['is_registered'] ?? 0) === 1) {
            Response::flash('info', 'You are already registered for this event.');
            Response::redirect('/events/register/' . $id);
        }
        if ((int) $event['registered'] >= (int) $event['capacity']) {
            Response::flash('warning', 'This event is already full.');
            Response::redirect('/events');
        }
        $this->repo->execute('INSERT IGNORE INTO event_registrations (event_id,user_id) VALUES (:event_id,:user_id)', ['event_id' => $id, 'user_id' => $this->currentId()]);
        Response::flash('success', 'Registration confirmed. Your seat is booked.');
        Response::redirect('/events/register/' . $id);
    }

    private function eventWithRegistrationStatus(int $id): ?array
    {
        return $this->repo->one('SELECT e.*, a.name author_name, COUNT(er.id) registered, MAX(CASE WHEN er.user_id=:user_id THEN 1 ELSE 0 END) is_registered FROM events e LEFT JOIN authors a ON a.id=e.author_id LEFT JOIN event_registrations er ON er.event_id=e.id WHERE e.id=:id GROUP BY e.id', [
            'id' => $id,
            'user_id' => $this->currentId(),
        ]);
    }
}
