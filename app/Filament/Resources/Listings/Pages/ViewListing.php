<?php

namespace App\Filament\Resources\Listings\Pages;

use App\Filament\Resources\Listings\ListingActions;
use App\Filament\Resources\Listings\ListingResource;
use Filament\Resources\Pages\ViewRecord;

class ViewListing extends ViewRecord
{
    protected static string $resource = ListingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ListingActions::approve(backToList: true),
            ListingActions::reject(backToList: true),
            ListingActions::toggleFeatured(backToList: true),
            ListingActions::toggleSold(backToList: true),
        ];
    }
}