<?php

namespace App\Filament\Desk;

use App\Filament\Desk\HealthNoteResource\Pages;
use App\Models\HealthNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HealthNoteResource extends Resource
{
    protected static ?string $model = HealthNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationLabel = 'Health';

    protected static ?string $modelLabel = 'Health Journal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\TextInput::make('symptom')->label('Symptom')->required()->maxLength(180),
                Forms\Components\Textarea::make('felt')->label('How it felt')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('private')->label('Private'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('symptom')->label('Symptom')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('felt')->label('How it felt')->limit(40)->toggleable(),
                Tables\Columns\IconColumn::make('private')->label('Private')->boolean(),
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
