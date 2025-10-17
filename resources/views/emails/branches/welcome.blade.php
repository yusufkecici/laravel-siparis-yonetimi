<x-mail::message>
# Sipariş Yönetim Sistemine Hoş Geldiniz!

Merhaba **{{ $user->name }}**,

Yönetim panelimize şubeniz için bir hesap başarıyla oluşturulmuştur. Aşağıdaki bilgileri kullanarak sisteme giriş yapabilirsiniz.

**E-posta Adresiniz:** {{ $user->email }}
**Şifreniz:** {{ $password }}

Giriş yaptıktan sonra şifrenizi profil sayfanızdan değiştirmenizi öneririz.

<x-mail::button :url="route('login')">
Sisteme Giriş Yap
</x-mail::button>

Teşekkürler,
<br>
{{ config('app.name') }}
</x-mail::message>