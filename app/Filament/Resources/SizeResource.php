<?php
namespace App\Filament\Resources;
use App\Filament\Resources\SizeResource\Pages;
use App\Models\Size;
use Filament\Forms; use Filament\Tables; use Filament\Resources\Resource; use Filament\Forms\Components\TextInput;

class SizeResource extends Resource
{
    protected static ?string $model = Size::class;
    protected static ?string $navigationIcon = 'heroicon-o-ruler';
    protected static ?string $navigationLabel = 'Sizes';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([ TextInput::make('label')->required() ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([Tables\Columns\TextColumn::make('id')->sortable(), Tables\Columns\TextColumn::make('label')->searchable(), Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable()])->actions([Tables\Actions\EditAction::make()])->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index'=>Pages\ListSizes::route('/'), 'create'=>Pages\CreateSize::route('/create'), 'edit'=>Pages\EditSize::route('/{record}/edit')];
    }
}
