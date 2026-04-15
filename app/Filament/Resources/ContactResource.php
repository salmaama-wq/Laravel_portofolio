<?php

namespace App\Filament\Resources;

use App\Models\Contact;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Database\Eloquent\Builder;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static ?string $navigationIcon = 'heroicon-o-phone';
    protected static ?string $navigationLabel = 'Contacts';
    protected static ?string $navigationGroup = 'Portofolio Management';
    protected static ?string $pluralLabel = 'Contacts';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([

            // ✅ TAMBAHAN (FIX ERROR DATABASE)
            TextInput::make('name')
                ->required()
                ->maxLength(255)
                ->placeholder('Nama kontak'),

            Select::make('user_id')
                ->relationship('user', 'name')
                ->required()
                ->searchable()
                ->preload(),

            Select::make('contact_type')
                ->options([
                    'email' => 'Email',
                    'phone' => 'Phone',
                    'whatsapp' => 'WhatsApp',
                    'linkedin' => 'LinkedIn',
                    'github' => 'GitHub',
                ])
                ->required()
                ->native(false),

            TextInput::make('contact_value')
                ->required()
                ->tel()
                ->maxLength(255)
                ->helperText('Gunakan format: 628xxxx atau +628xxxx tanpa spasi')
                ->placeholder(fn ($get) => match ($get('contact_type')) {
                    'email' => 'example@gmail.com',
                    'phone' => '08123456789',
                    'whatsapp' => '628123456789',
                    'linkedin' => 'https://linkedin.com/in/username',
                    'github' => 'https://github.com/username',
                    default => 'Input value',
                })
                ->rule(fn ($get) => match ($get('contact_type')) {
                    'email' => 'email',
                    'phone', 'whatsapp' => ['regex:/^\+?[0-9]{10,15}$/'],
                    default => 'string',
                }),

            Toggle::make('is_public')
                ->label('Public')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Contact::query()->with('user'))
            ->columns([
                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('contact_type')
                    ->badge()
                    ->colors([
                        'primary' => 'email',
                        'success' => 'whatsapp',
                        'info' => 'linkedin',
                        'gray' => 'github',
                        'warning' => 'phone',
                    ])
                    ->searchable(),

                TextColumn::make('contact_value')
                    ->searchable()
                    ->copyable()
                    ->limit(30),

                IconColumn::make('is_public')
                    ->boolean()
                    ->label('Public'),

                TextColumn::make('created_at')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_public')
                    ->label('Public Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\ContactResource\Pages\ListContacts::route('/'),
            'create' => \App\Filament\Resources\ContactResource\Pages\CreateContact::route('/create'),
            'edit' => \App\Filament\Resources\ContactResource\Pages\EditContact::route('/{record}/edit'),
        ];
    }
}