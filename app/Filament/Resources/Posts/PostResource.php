<?php

namespace App\Filament\Resources\Posts;

use Filament\Schemas\Schema;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ViewPost;
use AmidEsfahani\FilamentTinyEditor\TinyEditor;
use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use App\Models\Tag;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class PostResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = Post::class;

    protected static ?string $slug = 'posts';

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-newspaper';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->maxLength(100)
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn($state, callable $set) => $set('slug', Str::slug($state))),

                TextInput::make('excerpt')
                    ->maxLength(60)
                    ->nullable(),

                TinyEditor::make('content')
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory(
                        fn (): string => 'user-' . auth('web')->user()->id . '/post-content-images'
                    )
                    ->fileAttachmentsVisibility('public')
                    ->resize('both')
                    ->disableGrammarly()
                    ->columnSpanFull()
                    ->required(),

                Repeater::make('references')
                    ->label('Daftar referensinya')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->label('Judul Referensi'),
                        TextInput::make('url')
                            ->nullable()
                            ->label('URL Referensi')
                            ->url(),
                    ])->columnSpanFull()
                    ->addActionLabel('Tambah Referensi')
                    ->collapsible()
                    ->collapsed(),

                FileUpload::make('thumbnail')
                    ->acceptedFileTypes(['jpg', 'jpeg', 'png', 'gif'])
                    ->disk('public')
                    ->directory('user-' . auth('web')->user()->id . '/post-content-images/thumbnail')
                    ->nullable()
                    ->image(),

                TextInput::make('user_id')
                    ->hidden()
                    ->required(),

                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->required(),

                TagsInput::make('tags')
                    ->label('Tags')
                    ->suggestions(Tag::all()->pluck('name')->all())

            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
            'view' => ViewPost::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with(['user', 'category']);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'slug', 'user.name', 'category.name'];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        $details = [];

        if ($record->user) {
            $details['User'] = $record->user->name;
        }

        if ($record->category) {
            $details['Category'] = $record->category->name;
        }

        return $details;
    }

    public static function getPermissionPrefixes(): array
    {
        return [
            "view-any",
            "delete-any",
            "force-delete-any",
            "restore-any",
            "view",
            "create",
            "edit",
            "delete",
            "trash",
            "restore",
            "forceDelete",
            "publish",
        ];
    }
}
