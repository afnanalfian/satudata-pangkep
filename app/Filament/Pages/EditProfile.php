<?php

namespace App\Filament\Pages;

use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data diri')->columns(2)->schema([
                FileUpload::make('avatar')->label('Foto profil')->image()->avatar()->imageEditor()->disk('public')->directory('avatar')->maxSize(2048)->columnSpanFull(),
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                TextInput::make('nip_nipppk')->label('NIP / NIPPPK')->maxLength(50)->unique(ignoreRecord: true),
                TextInput::make('jabatan')->label('Jabatan')->maxLength(255),
                TextInput::make('nomor_telepon')->label('Nomor telepon / WA')->tel()->maxLength(20),
                TextInput::make('opd')->label('Perangkat daerah')->disabled()->dehydrated(false)
                    ->formatStateUsing(fn () => auth()->user()->organization?->name ?? 'Semua perangkat daerah')
                    ->helperText('Peran: '.auth()->user()->role_label.'. Hubungi Super Admin untuk mengubah.'),
            ]),
            Section::make('Ganti kata sandi')->columns(2)->schema([
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
                $this->getCurrentPasswordFormComponent(),
            ]),
        ]);
    }
}
