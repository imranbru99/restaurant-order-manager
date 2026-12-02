<?php

namespace App\Filament\Books;

use App\Filament\Books\RestaurantOrderManagerRecordResource\Pages;
use App\Models\RestaurantOrderManagerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RestaurantOrderManagerRecordResource extends Resource
{
    protected static ?string $model = RestaurantOrderManagerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Restaurant Order Manager';

    protected static ?string $modelLabel = 'Restaurant Order Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('ticket_no')->label('Ticket')->required()->maxLength(180),
                Forms\Components\TextInput::make('table_code')->label('Table')->required()->maxLength(180),
                Forms\Components\TextInput::make('cover_count')->label('Covers')->numeric(),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\Textarea::make('condition_note')->label('Condition')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ticket_no')->label('Ticket')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('table_code')->label('Table')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cover_count')->label('Covers')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('condition_note')->label('Condition')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
