<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ProgressTaskResource\Pages;
use App\Models\ProgressTask;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProgressTaskResource extends Resource
{
    protected static ?string $model = ProgressTask::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Progress';

    protected static ?string $modelLabel = 'Task Progress Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('task')->label('Task')->required()->maxLength(180),
                Forms\Components\TextInput::make('percent')->label('Percent')->numeric(),
                Forms\Components\DatePicker::make('updated_on')->label('Updated'),
                Forms\Components\Textarea::make('moved')->label('What moved it')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('task')->label('Task')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('percent')->label('Percent')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('updated_on')->label('Updated')->date()->sortable(),
                Tables\Columns\TextColumn::make('moved')->label('What moved it')->limit(40)->toggleable(),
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
