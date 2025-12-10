<?php
namespace App\Filament\Resources;
use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms; use Filament\Tables; use Filament\Resources\Resource;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Orders';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([]); // editing orders via custom pages if needed
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')->sortable(),
            Tables\Columns\TextColumn::make('user.email')->label('Customer')->searchable(),
            Tables\Columns\TextColumn::make('total')->money('usd'),
            Tables\Columns\TextColumn::make('status')->sortable(),
            Tables\Columns\TextColumn::make('payment_status')->sortable(),
            Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
        ])->filters([])->actions([Tables\Actions\ViewAction::make(), Tables\Actions\EditAction::make()])->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index'=>Pages\ListOrders::route('/'), 'view'=>Pages\ViewOrder::route('/{record}'), 'edit'=>Pages\EditOrder::route('/{record}/edit')];
    }
}
