<?php
namespace App\Filament\Resources;
use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms; use Filament\Tables; use Filament\Resources\Resource;
use Filament\Forms\Components\Card; use Filament\Forms\Components\TextInput; use Filament\Forms\Components\Textarea; use Filament\Forms\Components\Toggle; use Filament\Forms\Components\FileUpload; use Filament\Forms\Components\Select;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Products';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Card::make()->schema([
                TextInput::make('name')->required(),
                TextInput::make('sku'),
                Textarea::make('description'),
                TextInput::make('price')->numeric()->required(),
                Select::make('category_id')->relationship('category','name'),
                Toggle::make('is_active')->default(true),
                FileUpload::make('images')->multiple(),
            ])
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')->sortable(),
            Tables\Columns\TextColumn::make('name')->searchable()->limit(30),
            Tables\Columns\TextColumn::make('price')->money('usd'),
            Tables\Columns\BooleanColumn::make('is_active'),
            Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
        ])->actions([Tables\Actions\EditAction::make(), Tables\Actions\ViewAction::make()])->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index'=>Pages\ListProducts::route('/'), 'create'=>Pages\CreateProduct::route('/create'), 'edit'=>Pages\EditProduct::route('/{record}/edit')];
    }
}
