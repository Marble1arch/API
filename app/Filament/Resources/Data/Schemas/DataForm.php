<?php

namespace App\Filament\Resources\Data\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;

class DataForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('picturename')
                    ->required(),
                TextInput::make('description')
                    ->required(),
                FileUpload::make('img')
                    ->disk('public')
                    ->visibility('public')
                    ->required(),
                    TextInput::make('price')
                    ->required(),
            ]);
    }
}
