<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WalletResource\Pages;
use App\Filament\Resources\WalletResource\RelationManagers;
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
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Grid;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\BadgeColumn;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;

class WalletResource extends Resource
{
    protected static ?string $model = Wallet::class;

    protected static ?string $navigationIcon = 'heroicon-o-wallet';

    protected static ?string $navigationLabel = 'My Wallets';

    protected static ?string $modelLabel = 'Wallet';

    protected static ?string $pluralModelLabel = 'Wallets';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Wallet Creation Method')
                    ->schema([
                        Radio::make('creation_method')
                            ->label('How do you want to add this wallet?')
                            ->options([
                                'manual' => '✍️ Manual Entry - I only have the wallet address',
                                'import' => '📥 Import Existing - I have private key or mnemonic phrase',
                                'generate' => '🎲 Generate New - Create a brand new wallet automatically'
                            ])
                            ->descriptions([
                                'manual' => 'Add wallet by address only (watch-only mode)',
                                'import' => 'Import with full control using existing keys',
                                'generate' => 'Create new wallet with full security features'
                            ])
                            ->default('manual')
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state === 'generate') {
                                    $set('is_generated', true);
                                } else {
                                    $set('is_generated', false);
                                    $set('address', '');
                                    $set('private_key', '');
                                    $set('mnemonic_phrase', '');
                                }
                                
                                // Clear import data when switching methods
                                if ($state !== 'import') {
                                    $set('import_data', '');
                                }
                            }),
                    ])
                    ->description('Choose how you want to add this wallet to your portfolio'),

                Forms\Components\Section::make('Wallet Information')
                    ->schema([
                        TextInput::make('name')
                            ->label('Wallet Name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g., My Main Wallet'),

                        Select::make('type')
                            ->label('Wallet Type')
                            ->options(Wallet::getTypeOptions())
                            ->required()
                            ->default('EVM')
                            ->reactive(),

                        Forms\Components\Group::make([
                            TextInput::make('address')
                                ->label('Wallet Address')
                                ->required()
                                ->maxLength(255)
                                ->placeholder('0x... or wallet address')
                                ->visible(fn (callable $get) => $get('creation_method') === 'manual'),

                            Forms\Components\Placeholder::make('generate_info')
                                ->label('🎲 Generate New Wallet')
                                ->content('A brand new, cryptographically secure wallet will be generated automatically with:
• 24-word mnemonic phrase (BIP39)
• Private key and public address
• Compatible with MetaMask (ETH) and Phantom (SOL)
• Full security features enabled')
                                ->visible(fn (callable $get) => $get('creation_method') === 'generate'),

                            Textarea::make('import_data')
                                ->label('Import Data')
                                ->required()
                                ->rows(4)
                                ->placeholder('Enter either:
• Ethereum Private Key: 0x followed by 64 hex characters
• Solana Private Key: Base58 string (e.g., 5RA4zQzpxG7sNu2ush...)
• Mnemonic Phrase: 12 or 24 words separated by spaces')
                                ->helperText('🔐 Supports both Ethereum (hex) and Solana (Base58) private key formats.')
                                ->visible(fn (callable $get) => $get('creation_method') === 'import')
                                ->rules([
                                    function () {
                                        return function (string $attribute, $value, \Closure $fail) {
                                            $value = trim($value);
                                            
                                            // Check if it's an Ethereum private key (hex format)
                                            if (preg_match('/^0x[a-fA-F0-9]{64}$/', $value)) {
                                                return; // Valid Ethereum private key
                                            }
                                            
                                            // Check if it's an Ethereum private key without 0x prefix
                                            if (preg_match('/^[a-fA-F0-9]{64}$/', $value)) {
                                                return; // Valid Ethereum private key without 0x
                                            }
                                            
                                            // Check if it's a Solana private key (Base58 format, ~87-88 chars)
                                            if (preg_match('/^[1-9A-HJ-NP-Za-km-z]{80,90}$/', $value)) {
                                                return; // Valid Solana Base58 private key
                                            }
                                            
                                            // Check if it's a mnemonic phrase
                                            $words = explode(' ', $value);
                                            $wordCount = count($words);
                                            
                                            if ($wordCount === 12 || $wordCount === 24) {
                                                return; // Valid mnemonic
                                            }
                                            
                                            $fail('The import data must be either a valid private key (64 hex characters) or a mnemonic phrase (12 or 24 words).');
                                        };
                                    },
                                ]),
                        ]),

                        Toggle::make('is_generated')
                            ->label('Generated by App')
                            ->default(false)
                            ->disabled()
                            ->helperText('Automatically set based on creation method'),
                    ]),

                Forms\Components\Section::make('Security Information')
                    ->schema([
                        Textarea::make('private_key')
                            ->label('Private Key (Optional)')
                            ->rows(3)
                            ->placeholder('Will be encrypted when saved')
                            ->helperText('⚠️ This will be encrypted. Only add if you want to store it securely.')
                            ->visible(fn (callable $get) => $get('creation_method') === 'manual'),

                        Forms\Components\Group::make([
                            Textarea::make('private_key')
                                ->label('Generated Private Key')
                                ->rows(3)
                                ->disabled()
                                ->helperText('⚠️ This will be encrypted when saved. Copy it to a safe place!'),
                            
                            Textarea::make('mnemonic_phrase')
                                ->label('Generated Mnemonic Phrase')
                                ->rows(3)
                                ->disabled()
                                ->helperText('⚠️ Save these words in a safe place! You can use them to recover your wallet.'),
                        ])->visible(fn (callable $get) => $get('creation_method') === 'generate'),

                        Textarea::make('mnemonic_phrase')
                            ->label('Mnemonic Phrase (Optional)')
                            ->rows(3)
                            ->placeholder('12 or 24 word mnemonic phrase')
                            ->helperText('⚠️ This will be encrypted. Only add if you want to store it securely.')
                            ->visible(fn (callable $get) => $get('creation_method') === 'manual'),
                    ])
                    ->collapsible()
                    ->collapsed(),

                Forms\Components\Section::make('Additional Notes')
                    ->schema([
                        Textarea::make('notes')
                            ->label('Notes')
                            ->rows(3)
                            ->placeholder('Any additional notes about this wallet...'),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Wallet Name')
                    ->searchable()
                    ->sortable(),

                BadgeColumn::make('type')
                    ->label('Type')
                    ->colors([
                        'primary' => 'EVM',
                        'success' => 'SOL',
                        'warning' => 'ALL',
                    ]),

                TextColumn::make('address')
                    ->label('Address')
                    ->limit(20)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        return $state;
                    })
                    ->copyable()
                    ->copyMessage('Address copied!')
                    ->copyMessageDuration(1500),

                ToggleColumn::make('is_generated')
                    ->label('App Generated')
                    ->disabled(),

                TextColumn::make('airdrops_count')
                    ->label('Used in Airdrops')
                    ->counts('airdrops')
                    ->badge(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options(Wallet::getTypeOptions()),

                Tables\Filters\TernaryFilter::make('is_generated')
                    ->label('Generated by App'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                
                Action::make('view_security')
                    ->label('Lihat Info Keamanan')
                    ->icon('heroicon-o-shield-check')
                    ->color('warning')
                    ->form([
                        Forms\Components\TextInput::make('pin')
                            ->label('Masukkan PIN untuk mengakses informasi keamanan')
                            ->password()
                            ->required()
                            ->maxLength(6)
                            ->placeholder('******')
                            ->helperText('⚠️ Gunakan PIN yang sudah Anda set saat registrasi')
                            ->autofocus(),
                    ])
                    ->action(function (array $data, Wallet $record) {
                        // Debug PIN
                        \Log::info('PIN entered: ' . $data['pin']);
                        
                        // Get user's actual PIN
                        $user = auth()->user();
                        $expectedPin = $user->pin; // User's actual PIN
                        
                        if ($data['pin'] !== $expectedPin) {
                            Notification::make()
                                ->title('PIN Salah')
                                ->body("PIN yang Anda masukkan salah. Gunakan PIN yang sudah Anda set.")
                                ->danger()
                                ->send();
                            return;
                        }

                        // If PIN is correct, show success
                        Notification::make()
                            ->title('PIN Berhasil ✅')
                            ->body('Sekarang klik tombol "🔓 Tampilkan Data" untuk melihat informasi keamanan')
                            ->success()
                            ->send();
                    })
                    ->modalWidth('md'),

                Action::make('show_security_info')
                    ->label('🔓 Tampilkan Data')
                    ->icon('heroicon-o-eye')
                    ->color('danger')
                    ->modalContent(function (Wallet $record) {
                        try {
                            // Debug record data
                            \Log::info('Wallet record: ', $record->toArray());
                            
                            // Use model decrypt methods for consistent decryption
                            $mnemonic = $record->getDecryptedMnemonic() ?? $record->getDecryptedMnemonicPhrase() ?? 'N/A';
                            $evmPrivateKey = $record->getDecryptedEvmPrivateKey() ?? $record->getDecryptedPrivateKey() ?? 'N/A';
                            $solanaPrivateKey = $record->getDecryptedSolanaPrivateKey() ?? 'N/A';
                            
                            return view('filament.security-info-content', [
                                'mnemonic' => $mnemonic,
                                'evm_private_key' => $evmPrivateKey,
                                'solana_private_key' => $solanaPrivateKey,
                                'wallet_type' => $record->type,
                            ]);
                            
                        } catch (\Exception $e) {
                            \Log::error('Security info error: ' . $e->getMessage());
                            return view('filament.security-error', ['error' => $e->getMessage()]);
                        }
                    })
                    ->modalWidth('7xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->requiresConfirmation()
                    ->modalDescription('⚠️ PERINGATAN: Data ini sangat sensitif!'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('🆕 Create Wallet')
                    ->icon('heroicon-o-plus')
                    ->color('primary'),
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
            'index' => Pages\ListWallets::route('/'),
            'create' => Pages\CreateWallet::route('/create'),
            'edit' => Pages\EditWallet::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }
}
