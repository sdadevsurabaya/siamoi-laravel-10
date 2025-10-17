<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 2000 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[OP.GG](https://op.gg)**
- **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
- **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


```
siamoi-laravel-10
├─ .editorconfig
├─ app
│  ├─ Console
│  │  └─ Kernel.php
│  ├─ Exceptions
│  │  └─ Handler.php
│  ├─ Http
│  │  ├─ Controllers
│  │  │  ├─ AdminController.php
│  │  │  ├─ AuditController.php
│  │  │  ├─ AuthController.php
│  │  │  ├─ Controller.php
│  │  │  ├─ MasterController.php
│  │  │  ├─ MenuController.php
│  │  │  ├─ ReportController.php
│  │  │  ├─ routes_api_snippet.php
│  │  │  ├─ SewaController.php
│  │  │  ├─ TrademarkController.php
│  │  │  ├─ TransaksiController.php
│  │  │  └─ UserController.php
│  │  ├─ Kernel.php
│  │  └─ Middleware
│  │     ├─ Authenticate.php
│  │     ├─ EncryptCookies.php
│  │     ├─ EnsureMenuAccess.php
│  │     ├─ PreventRequestsDuringMaintenance.php
│  │     ├─ RedirectIfAuthenticated.php
│  │     ├─ TrimStrings.php
│  │     ├─ TrustHosts.php
│  │     ├─ TrustProxies.php
│  │     ├─ ValidateSignature.php
│  │     └─ VerifyCsrfToken.php
│  ├─ Models
│  │  ├─ AsetHistory.php
│  │  ├─ AsetHistorySewa.php
│  │  ├─ AttachmentsDataAset.php
│  │  ├─ AttachmentsFinance.php
│  │  ├─ AttachmentsMutasi.php
│  │  ├─ AttachmentsServices.php
│  │  ├─ DataAset.php
│  │  ├─ DataAsetSewa.php
│  │  ├─ DataPartsAset.php
│  │  ├─ GroupJenisAset.php
│  │  ├─ HeaderTLegalitas.php
│  │  ├─ HeaderTLog.php
│  │  ├─ HeaderTPermintaan.php
│  │  ├─ JenisAset.php
│  │  ├─ LogUserLogin.php
│  │  ├─ MasterCompany.php
│  │  ├─ MasterLokasi.php
│  │  ├─ MasterMerek.php
│  │  ├─ MasterStatus.php
│  │  ├─ MasterStatusTrademark.php
│  │  ├─ MasterVendor.php
│  │  ├─ ScheduleAset.php
│  │  ├─ ScheduleDataAsuransi.php
│  │  ├─ SingleDataAsuransi.php
│  │  ├─ TmpImportKadaluarsa.php
│  │  ├─ TmpImportPermintaan.php
│  │  ├─ TransFinance.php
│  │  ├─ TransMutasi.php
│  │  ├─ TransNotes.php
│  │  ├─ TransServices.php
│  │  ├─ UrbanPostcode.php
│  │  ├─ User.php
│  │  ├─ UserAccessMenu.php
│  │  ├─ UserMenu.php
│  │  ├─ UserRole.php
│  │  ├─ UserSubMenu.php
│  │  └─ UserToken.php
│  └─ Providers
│     ├─ AppServiceProvider.php
│     ├─ AuthServiceProvider.php
│     ├─ BroadcastServiceProvider.php
│     ├─ EventServiceProvider.php
│     └─ RouteServiceProvider.php
├─ artisan
├─ bootstrap
│  ├─ app.php
│  └─ cache
│     ├─ pacC21C.tmp
│     ├─ pacD0DD.tmp
│     ├─ packages.php
│     └─ services.php
├─ composer.json
├─ composer.lock
├─ config
│  ├─ app.php
│  ├─ auth.php
│  ├─ broadcasting.php
│  ├─ cache.php
│  ├─ cors.php
│  ├─ database.php
│  ├─ filesystems.php
│  ├─ hashing.php
│  ├─ logging.php
│  ├─ mail.php
│  ├─ queue.php
│  ├─ sanctum.php
│  ├─ services.php
│  ├─ session.php
│  └─ view.php
├─ database
│  ├─ factories
│  │  └─ UserFactory.php
│  ├─ migrations
│  │  ├─ 2014_10_12_000000_create_users_table.php
│  │  ├─ 2014_10_12_100000_create_password_reset_tokens_table.php
│  │  ├─ 2019_08_19_000000_create_failed_jobs_table.php
│  │  └─ 2019_12_14_000001_create_personal_access_tokens_table.php
│  └─ seeders
│     └─ DatabaseSeeder.php
├─ package.json
├─ phpunit.xml
├─ README.md
├─ resources
│  ├─ css
│  │  └─ app.css
│  ├─ js
│  │  ├─ app.js
│  │  └─ bootstrap.js
│  └─ views
│     ├─ admin
│     │  ├─ index.blade.php
│     │  ├─ role.blade.php
│     │  ├─ roleaccess.blade.php
│     │  └─ schedule.blade.php
│     ├─ auth
│     │  └─ login.blade.php
│     ├─ layout
│     │  └─ admin
│     │     ├─ app.blade.php
│     │     └─ partials
│     │        ├─ footer.blade.php
│     │        ├─ logout-modal.blade.php
│     │        ├─ scripts.blade.php
│     │        ├─ sidebar.blade.php
│     │        └─ topbar.blade.php
│     ├─ master
│     │  ├─ company_view.blade.php
│     │  └─ data_aset_view.blade.php
│     ├─ menu
│     │  ├─ index.blade.php
│     │  └─ submenu.blade.php
│     ├─ user
│     │  ├─ index.blade.php
│     │  └─ manage.blade.php
│     └─ welcome.blade.php
├─ routes
│  ├─ api.php
│  ├─ channels.php
│  ├─ console.php
│  └─ web.php
├─ storage
│  ├─ app
│  ├─ framework
│  │  ├─ cache
│  │  │  └─ data
│  │  │     ├─ c0
│  │  │     │  └─ 71
│  │  │     │     └─ c071422490d526a8aada046adf3a9c9fa0593468
│  │  │     └─ ec
│  │  │        └─ c4
│  │  │           └─ ecc49f49f4da6b940dcde13f0571e79c299871e6
│  │  ├─ sessions
│  │  │  ├─ EtzcIA0s2HASV5KBk92Uh20TfzrUuVCvVW5dn3Ft
│  │  │  └─ hT55TOK7Z9z52Xhs0GBOkCNYTfpiiHxTMUu6MpaY
│  │  ├─ testing
│  │  └─ views
│  │     ├─ 0776f23f1db3683103efe1809b63d57d.php
│  │     ├─ 0c09ff3360efc88c6dc0091100404419.php
│  │     ├─ 18be999ec667494b0e182015e1655a0c.php
│  │     ├─ 4e2715d8258a3392230a8844c14b793f.php
│  │     ├─ 4f58e80cd1c37b6840dfbb7cf6df747d.php
│  │     ├─ 7a69e8929e0f4847302613f520014395.php
│  │     ├─ a51495d69fbaffc2d658fecbb5a4af40.php
│  │     ├─ b111087f66c581d9de29d6d3cbe60f05.php
│  │     ├─ be65b3fee1982d0d5316d5e02609909e.php
│  │     ├─ df26fea43f35e96d13cc5d207d92c7ab.php
│  │     └─ f43080196a3be407620bebcabad6e4bd.php
│  └─ logs
│     └─ laravel.log
├─ tests
│  ├─ CreatesApplication.php
│  ├─ Feature
│  │  └─ ExampleTest.php
│  ├─ TestCase.php
│  └─ Unit
│     └─ ExampleTest.php
└─ vite.config.js

```