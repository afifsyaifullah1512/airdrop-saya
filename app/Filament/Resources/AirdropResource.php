<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AirdropResource\Pages;
use App\Filament\Resources\AirdropResource\RelationManagers;
use App\Models\Airdrop;
use App\Models\Wallet;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Support\Enums\FontWeight;

class AirdropResource extends Resource
{
    protected static ?string $model = Airdrop::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    protected static ?string $navigationLabel = 'My Airdrops';

    protected static ?string $modelLabel = 'Airdrop';

    protected static ?string $pluralModelLabel = 'Airdrops';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Project Information')
                    ->schema([
                        TextInput::make('project_name')
                            ->label('Project Name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g., LayerZero, Arbitrum, etc.'),

                        Textarea::make('description')
                            ->label('Project Description')
                            ->rows(3)
                            ->placeholder('Brief description of the project...'),

                        FileUpload::make('project_image')
                            ->label('Project Logo/Image')
                            ->image()
                            ->directory('project-images')
                            ->disk('public')
                            ->visibility('public')
                            ->imageEditor()
                            ->maxSize(2048)
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp'])
                            ->downloadable()
                            ->previewable()
                            ->openable(),
                    ]),

                Forms\Components\Section::make('Social Links')
                    ->schema([
                        TextInput::make('website_link')
                            ->label('Website')
                            ->url()
                            ->placeholder('https://project.com'),

                        TextInput::make('twitter_link')
                            ->label('Twitter/X')
                            ->url()
                            ->placeholder('https://twitter.com/project'),

                        TextInput::make('discord_link')
                            ->label('Discord')
                            ->url()
                            ->placeholder('https://discord.gg/project'),

                        TextInput::make('telegram_link')
                            ->label('Telegram')
                            ->url()
                            ->placeholder('https://t.me/project'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Airdrop Details')
                    ->schema([
                        Select::make('wallet_id')
                            ->label('Associated Wallet')
                            ->options(function () {
                                return Wallet::where('user_id', auth()->id())
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->placeholder('Select a wallet (optional)')
                            ->searchable(),

                        Select::make('status')
                            ->label('Status')
                            ->options(Airdrop::getStatusOptions())
                            ->required()
                            ->default('active'),

                        DatePicker::make('start_date')
                            ->label('Start Date'),

                        DatePicker::make('end_date')
                            ->label('End Date'),

                        TextInput::make('expected_reward')
                            ->label('Expected Reward')
                            ->numeric()
                            ->step(0.00000001)
                            ->placeholder('0.00'),

                        TextInput::make('reward_token')
                            ->label('Reward Token')
                            ->placeholder('e.g., ETH, SOL, USDC'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Requirements & Tasks')
                    ->schema([
                        Textarea::make('requirements')
                            ->label('Requirements')
                            ->rows(4)
                            ->placeholder('What are the requirements to participate?'),

                        Textarea::make('tasks_completed')
                            ->label('Tasks Completed')
                            ->rows(4)
                            ->placeholder('List the tasks you have completed...'),

                        Textarea::make('notes')
                            ->label('Additional Notes')
                            ->rows(3)
                            ->placeholder('Any additional notes or observations...'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('project_image')
                    ->label('Logo')
                    ->size(40)
                    ->circular()
                    ->disk('public')
                    ->visibility('public')
                    ->defaultImageUrl('/images/default-project.png'),

                TextColumn::make('project_name')
                    ->label('Project')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'active',
                        'primary' => 'completed', 
                        'danger' => 'cancelled',
                        'warning' => 'pending',
                    ]),

                TextColumn::make('wallet.name')
                    ->label('Wallet')
                    ->badge()
                    ->color('gray')
                    ->default('No wallet'),

                TextColumn::make('expected_reward')
                    ->label('Expected Reward')
                    ->formatStateUsing(function ($state, $record) {
                        if (!$state) return '-';
                        return number_format($state, 8) . ' ' . ($record->reward_token ?? '');
                    }),

                TextColumn::make('end_date')
                    ->label('End Date')
                    ->date()
                    ->sortable()
                    ->color(function ($state) {
                        if (!$state) return null;
                        $daysLeft = now()->diffInDays($state, false);
                        if ($daysLeft < 0) return 'danger';
                        if ($daysLeft <= 7) return 'warning';
                        return 'success';
                    })
                    ->formatStateUsing(function ($state) {
                        if (!$state) return '-';
                        $daysLeft = now()->diffInDays($state, false);
                        if ($daysLeft < 0) return 'Expired';
                        if ($daysLeft == 0) return 'Today';
                        return $daysLeft . ' days left';
                    }),

                TextColumn::make('created_at')
                    ->label('Added')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(Airdrop::getStatusOptions()),

                Tables\Filters\SelectFilter::make('wallet_id')
                    ->label('Wallet')
                    ->options(function () {
                        return Wallet::where('user_id', auth()->id())
                            ->pluck('name', 'id')
                            ->toArray();
                    }),

                Tables\Filters\Filter::make('active_only')
                    ->label('Active Only')
                    ->query(fn (Builder $query): Builder => $query->where('status', 'active')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('open_website')
                    ->label('Website')
                    ->icon('heroicon-o-globe-alt')
                    ->url(fn (Airdrop $record): string => $record->website_link ?? '#')
                    ->openUrlInNewTab()
                    ->visible(fn (Airdrop $record): bool => !empty($record->website_link)),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
    
    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAirdrops::route('/'),
            'create' => Pages\CreateAirdrop::route('/create'),
            'edit' => Pages\EditAirdrop::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }
}
