<?php

namespace App\Filament\Resources\Categories\Pages;

use Filament\Schemas\Schema;
use App\Filament\Resources\Categories\CategoryResource;
use App\Models\Category;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\EditRecord;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
            ->required()
            ->maxLength(50),
            TextInput::make('slug')
            ->unique(Category::class, 'slug', ignoreRecord: true)
            ->required()
        ]);
    }
}
