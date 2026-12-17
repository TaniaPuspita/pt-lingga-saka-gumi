<?php

namespace App\Services;

use App\Models\AboutMission;
use Illuminate\Support\Collection;

class AboutMissionService
{
    public function getForPublic(): Collection
    {
        return AboutMission::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function getForManagement(): Collection
    {
        return AboutMission::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function store(array $data): AboutMission
    {
        return AboutMission::query()->create($data);
    }

    public function update(AboutMission $mission, array $data): AboutMission
    {
        $mission->update($data);

        return $mission->refresh();
    }

    public function delete(AboutMission $mission): void
    {
        $mission->delete();
    }
}