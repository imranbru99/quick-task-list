<?php

namespace App\Filament\Desk;

use App\Filament\Desk\QuickTaskResource\Pages;
use App\Models\QuickTask;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuickTaskResource extends Resource
{
    protected static ?string $model = QuickTask::class;

    protected static ?string $navigationIcon = 'heroicon-o-bolt';

    protected static ?string $navigationLabel = 'Snap';

    protected static ?string $modelLabel = 'Quick Task List';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('phrase')->label('Phrase')->required()->maxLength(180),
                Forms\Components\TextInput::make('minutes_guess')->label('Minutes')->numeric(),
                Forms\Components\Toggle::make('kept')->label('Keep'),
                Forms\Components\Textarea::make('dropped_reason')->label('Drop reason')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('phrase')->label('Phrase')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minutes_guess')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('kept')->label('Keep')->boolean(),
                Tables\Columns\TextColumn::make('dropped_reason')->label('Drop reason')->limit(40)->toggleable(),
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
