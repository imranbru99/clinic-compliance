<?php

namespace App\Filament\Books;

use App\Filament\Books\ClinicCompliancePartyResource\Pages;
use App\Models\ClinicComplianceParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClinicCompliancePartyResource extends Resource
{
    protected static ?string $model = ClinicComplianceParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Clinic Compliance';

    protected static ?string $modelLabel = 'Accounts · Clinic Compliance';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('patient_name')->label('Patient')->required()->maxLength(180),
                Forms\Components\TextInput::make('chart_no')->label('Chart')->required()->maxLength(180),
                Forms\Components\TextInput::make('visit_count')->label('Visits')->numeric(),
                Forms\Components\TextInput::make('balance_due')->label('Balance')->numeric(),
                Forms\Components\Textarea::make('account_note')->label('Account note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('handler_name')->label('Handler')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('patient_name')->label('Patient')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('chart_no')->label('Chart')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('visit_count')->label('Visits')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('balance_due')->label('Balance')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('account_note')->label('Account note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('handler_name')->label('Handler')->searchable()->sortable(),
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
