<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SandhyaBellResource\Pages;
use App\Models\SandhyaBell;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SandhyaBellResource extends Resource
{
    protected static ?string $model = SandhyaBell::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Sandhya';

    protected static ?string $modelLabel = 'Hindu Prayer Reminder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('prayer_name')->label('Prayer')->required()->maxLength(180),
                Forms\Components\DatePicker::make('kept_on')->label('Kept'),
                Forms\Components\TextInput::make('place_name')->label('Place')->required()->maxLength(180),
                Forms\Components\Toggle::make('lamp_lit')->label('Lamp lit'),
                Forms\Components\Select::make('watch')->label('Watch')->options(['dawn' => 'Dawn', 'noon' => 'Noon', 'dusk' => 'Dusk'])->required(),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('prayer_name')->label('Prayer')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('kept_on')->label('Kept')->date()->sortable(),
                Tables\Columns\TextColumn::make('place_name')->label('Place')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('lamp_lit')->label('Lamp lit')->boolean(),
                Tables\Columns\TextColumn::make('watch')->label('Watch')->badge()->searchable(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
