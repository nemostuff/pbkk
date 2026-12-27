<?php

namespace App\Controllers;

use App\Models\EventCatalog;
use CodeIgniter\Exceptions\PageNotFoundException;

class EventController extends PortalController
{
    public function terms()
    {
        return view('frontend/terms', ['title' => 'Ketentuan dan Privasi Demo']);
    }

    public function home()
    {
        $catalog = new EventCatalog();
        $upcoming = $catalog->publicEvents()->where('e.event_date >=', date('Y-m-d'))->orderBy('e.event_date')->get(6)->getResultArray();
        $popular = $catalog->publicEvents()->where('e.event_date >=', date('Y-m-d'))
            ->having('verified_sales >', 0)->orderBy('verified_sales', 'DESC')->get(3)->getResultArray();
        return view('frontend/catalog', [
            'title' => 'Beranda', 'home' => true, 'events' => $upcoming,
            'categories' => $catalog->publicCategories(), 'popular' => $popular,
            'query' => [], 'pager' => null,
        ]);
    }

    public function index()
    {
        $catalog = new EventCatalog();
        $builder = $catalog->publicEvents()->where('e.event_date >=', date('Y-m-d'));
        $query = [];
        foreach (['q', 'category', 'location', 'date', 'price', 'sort'] as $key) {
            $query[$key] = $this->get($key);
        }
        if ($query['q'] !== '') {
            $builder->like('e.event_name', $query['q']);
        }
        if (ctype_digit($query['category'])) {
            $builder->where('e.category_id', $query['category']);
        }
        if ($query['location'] !== '') {
            $builder->groupStart()->like('e.venue', $query['location'])->orLike('e.address', $query['location'])->groupEnd();
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/D', $query['date'])) {
            $builder->where('e.event_date', $query['date']);
        }
        if (ctype_digit($query['price'])) {
            $catalog->filterPrice($builder, (int) $query['price']);
        }
        if ($query['sort'] === 'price') {
            $builder->orderBy('starting_price IS NULL', '', false)->orderBy('starting_price', 'ASC');
        } elseif ($query['sort'] === 'popular') {
            $builder->orderBy('verified_sales', 'DESC');
        }
        $builder->orderBy('e.event_date', 'ASC')->orderBy('e.id', 'ASC');
        $total = (clone $builder)->countAllResults(false);
        $page = max(1, min((int) $this->get('page'), (int) ceil($total / 9)));
        return view('frontend/catalog', [
            'title' => 'Jelajahi Event', 'home' => false, 'categories' => $catalog->publicCategories(), 'query' => $query,
            'events' => $builder->get(9, ($page - 1) * 9)->getResultArray(),
            'pager' => service('pager')->makeLinks($page, 9, $total),
        ]);
    }

    public function show(string $slug)
    {
        $catalog = new EventCatalog();
        $event = $catalog->publicEvents()->where('e.slug', $slug)->get()->getRowArray()
            ?? throw PageNotFoundException::forPageNotFound();
        return view('frontend/event', [
            'title' => $event['event_name'], 'event' => $event, 'tickets' => $catalog->tickets((int) $event['id']),
        ]);
    }
}
