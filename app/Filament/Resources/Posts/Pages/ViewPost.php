<?php

namespace App\Filament\Resources\Posts\Pages;

use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use App\Filament\Resources\Posts\PostResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPost extends ViewRecord
{
    protected static string $resource = PostResource::class;

    protected string $view = 'filaments.views.article-detail';

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make('Edit Post'),
            DeleteAction::make('Delete Post'),

        ];
    }
}
