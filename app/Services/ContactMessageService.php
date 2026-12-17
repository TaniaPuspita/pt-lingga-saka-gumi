<?php

namespace App\Services;

use App\Models\ContactMessage;

class ContactMessageService
{
    public function store(array $data): ContactMessage
    {
        return ContactMessage::query()->create($data);
    }
}