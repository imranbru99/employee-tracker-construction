<?php

namespace App\Filament\Books;

use App\Filament\Books\EmployeeTrackerConstructionRecordResource\Pages;
use App\Models\EmployeeTrackerConstructionRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EmployeeTrackerConstructionRecordResource extends Resource
{
    protected static ?string $model = EmployeeTrackerConstructionRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Employee Tracker Construction';

    protected static ?string $modelLabel = 'Employee Tracker Construction';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('job_code')->label('Job code')->required()->maxLength(180),
                Forms\Components\TextInput::make('site_name')->label('Site')->required()->maxLength(180),
                Forms\Components\TextInput::make('percent_done')->label('Percent done')->numeric(),
                Forms\Components\TextInput::make('quantity_count')->label('Quantity')->numeric(),
                Forms\Components\TextInput::make('money_amount')->label('Amount')->numeric(),
                Forms\Components\DatePicker::make('renewal_on')->label('Renewal'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('job_code')->label('Job code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('site_name')->label('Site')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('percent_done')->label('Percent done')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('quantity_count')->label('Quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('money_amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('renewal_on')->label('Renewal')->date()->sortable(),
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
