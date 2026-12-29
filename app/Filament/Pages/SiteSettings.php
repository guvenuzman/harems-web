<?php

namespace App\Filament\Pages;

use App\Filament\Support\Translatable;
use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * Site genelindeki ayarlar. Her üst seviye anahtar (contact, social, home…) settings tablosunda tek satırdır.
 *
 * @property-read Schema $form
 */
class SiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Site ayarları';

    protected static ?string $title = 'Site ayarları';

    protected static string|UnitEnum|null $navigationGroup = 'Ayarlar';

    protected static ?int $navigationSort = 100;

    /** Formda yönetilen ayar anahtarları. */
    public const KEYS = ['contact', 'social', 'forms', 'home', 'stats', 'video', 'seo'];

    public ?array $data = [];

    public function mount(): void
    {
        $values = [];
        foreach (self::KEYS as $key) {
            $values[$key] = Setting::get($key, []);
        }
        $this->form->fill($values);
    }

    public function form(Schema $schema): Schema
    {
        $isHarems = config('site.brand') === 'harems';

        return $schema->statePath('data')->components([
            Tabs::make('Ayarlar')->persistTabInQueryString()->tabs([
                Tab::make('İletişim')->icon(Heroicon::OutlinedPhone)->schema([
                    Section::make()->columns(2)->schema([
                        TextInput::make('contact.phone')->label('Telefon')->tel()->placeholder('(0242) 321 48 35'),
                        TextInput::make('contact.whatsapp')->label('WhatsApp (ülke koduyla, boşluksuz)')->placeholder('905548829717')
                            ->regex('/^[0-9]{10,15}$/'),
                        TextInput::make('contact.email')->label('E-posta')->email(),
                        TextInput::make('contact.maps_url')->label('Google Haritalar bağlantısı')->url(),
                        Textarea::make('contact.address')->label('Adres')->rows(2)->columnSpanFull(),
                    ]),
                    Translatable::tabs(fn (string $l) => [
                        TextInput::make("contact.hours.$l")->label('Çalışma saatleri')->placeholder('Pzt–Cum 08:30–18:00'),
                    ], 'Çalışma saatleri'),
                ]),
                Tab::make('Sosyal medya')->icon(Heroicon::OutlinedShare)->schema([
                    Section::make()->columns(2)->schema([
                        TextInput::make('social.instagram')->label('Instagram')->url()
                            ->placeholder('https://www.instagram.com/haremskozmetik/')
                            ->helperText('Boş bırakılırsa bağlantı sitede gösterilmez. Kayıt yoksa varsayılan adres kullanılır.'),
                        TextInput::make('social.facebook')->label('Facebook')->url()
                            ->placeholder('https://www.facebook.com/harotkozmetik')
                            ->helperText('Harot Kozmetik ile aynı Facebook sayfası.'),
                        TextInput::make('social.youtube')->label('YouTube')->url(),
                        TextInput::make('social.linkedin')->label('LinkedIn')->url(),
                        TextInput::make('social.tiktok')->label('TikTok')->url(),
                        TextInput::make('social.x')->label('X (Twitter)')->url(),
                    ]),
                ]),
                Tab::make('Formlar')->icon(Heroicon::OutlinedEnvelope)->schema([
                    Section::make()->schema([
                        TextInput::make('forms.recipient')->label('Başvuruların gideceği e-posta')->email()
                            ->helperText('Boş bırakılırsa '.config('site.form_recipient').' kullanılır.'),
                        TextInput::make('forms.cc')->label('Bilgi (CC) adresi')->email(),
                    ]),
                    Translatable::tabs(fn (string $l) => [
                        Textarea::make("forms.kvkk_text.$l")->label('KVKK onay metni (formun altında)')->rows(3),
                        Textarea::make("forms.thanks.$l")->label('Gönderim sonrası teşekkür mesajı')->rows(2),
                    ], 'Form metinleri'),
                ]),
                Tab::make('Ana sayfa')->icon(Heroicon::OutlinedHome)->schema([
                    FileUpload::make('home.hero_image')->label('Tek hero görseli (slayt yoksa)')->disk('uploads')->directory('home')->image()->maxSize(4096)
                        ->helperText('Slayt eklenirse bu görsel kullanılmaz. Hiçbiri yoksa mağazadan alınan 4 slayt gösterilir.'),
                    Repeater::make('home.hero_slides')->label('Hero slaytları')->maxItems(12)->reorderable()->collapsible()
                        ->helperText('Boş bırakılırsa ana sayfadaki 8 kampanya slaytı kullanılır. Görsel kırpılmadan, tamamı görünecek şekilde gösterilir.')
                        ->schema([
                            FileUpload::make('image')->label('Görsel')->disk('uploads')->directory('home')->image()->required()->maxSize(8192),
                            TextInput::make('url')->label('Bağlantı')->url()->placeholder('https://www.haremsstore.com/'),
                            TextInput::make('alt')->label('Görsel açıklaması')->maxLength(140),
                        ]),
                    Translatable::tabs(fn (string $l) => [
                        TextInput::make("home.eyebrow.$l")->label('Üst etiket'),
                        Textarea::make("home.title.$l")->label('Ana başlık')->rows(2),
                        Textarea::make("home.lead.$l")->label('Açıklama')->rows(3),
                        TextInput::make("home.cta.$l")->label('Ana buton yazısı'),
                        Textarea::make("home.about.$l")->label('Hakkımızda özeti')->rows(4),
                    ], 'Ana sayfa metinleri'),
                ]),
                Tab::make('Rakamlar')->icon(Heroicon::OutlinedChartBar)->schema([
                    Repeater::make('stats.items')->label('Ana sayfadaki rakamlar')
                        ->helperText('Kapasite, alan, ülke sayısı gibi. Değeri bilinmeyen rakamı eklemeyin.')
                        ->reorderable()->collapsible()->maxItems(6)
                        ->itemLabel(fn (array $state) => trim(($state['value'] ?? '').' '.($state['label']['tr'] ?? '')))
                        ->schema([
                            TextInput::make('value')->label('Değer')->placeholder('1995')->required(),
                            Translatable::tabs(fn (string $l) => [
                                TextInput::make("label.$l")->label('Açıklama')->required(Translatable::required($l)),
                            ], 'Açıklama'),
                        ]),
                ]),
                Tab::make('Üretim videosu')->icon(Heroicon::OutlinedFilm)->schema([
                    Section::make()->columns(2)->schema([
                        FileUpload::make('video.mp4')->label('Video dosyası (MP4, dikey 9:16)')->disk('uploads')->directory('video')
                            ->acceptedFileTypes(['video/mp4'])->maxSize(51200)
                            ->helperText('Dosya yüklenirse sitede bu kullanılır; yoksa YouTube bağlantısı.'),
                        FileUpload::make('video.poster')->label('Kapak görseli')->disk('uploads')->directory('video')->image()->maxSize(2048),
                        TextInput::make('video.youtube')->label('YouTube bağlantısı')->url()->columnSpanFull(),
                    ]),
                ]),
                Tab::make('SEO')->icon(Heroicon::OutlinedMagnifyingGlass)->schema([
                    FileUpload::make('seo.og_image')->label('Paylaşım görseli (1200×630)')->disk('uploads')->directory('seo')->image()->maxSize(2048),
                    Translatable::tabs(fn (string $l) => [
                        TextInput::make("seo.title.$l")->label('Varsayılan sayfa başlığı')->maxLength(70),
                        Textarea::make("seo.description.$l")->label('Varsayılan açıklama')->rows(2)->maxLength(170),
                    ], 'SEO metinleri'),
                ]),
            ])->columnSpanFull(),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Kaydet')->submit('save')->keyBindings(['mod+s']),
                    ])->sticky(),
                ]),
        ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach (self::KEYS as $key) {
            Setting::put($key, $state[$key] ?? []);
        }

        Notification::make()->success()->title('Ayarlar kaydedildi')->send();
    }
}
