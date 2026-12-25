# داتک | گزارش بازدید و حفظ تاریخچهٔ کمپین

**[دموی زنده](https://masoud1369-commits.github.io/datak-campaign-analytics/)** · [English](README.md) · [نمای موبایل](screens/mobile.png) · [دانلود دمو](https://github.com/masoud1369-commits/datak-campaign-analytics/archive/HEAD.zip) · [سایر نمونه‌کارها](https://github.com/masoud1369-commits/project-portfolio/blob/HEAD/README.fa.md)

**Laravel · PHP** · [Laravel reporting route](laravel/routes.php) · [PHP preview](laravel/preview.php)

در این نمونهٔ مستقل، شناسهٔ صفحه همراه هر بازدید ذخیره می‌شود. مسیر Laravel بازه را اعتبارسنجی می‌کند و گزارش را به وقت تهران در قالب JSON یا CSV می‌دهد. رویداد تکراری یک بار شمرده می‌شود.

کل [سایت داتک](https://datak.ir/) و امکانات آن را ساختم. این مخزن به گزارش کمپین‌ها می‌پردازد. [دو بازی تحت وب داتک](https://datak.ir/game_club/) هم بخش دیگری از همین پروژه‌اند.

در گزارش‌گیری [داتک](https://datak.ir/) باید می‌شد دوشنبه صفحهٔ کمپین را عوض کرد و همچنان آمار یکشنبه را برای صفحهٔ قبلی گرفت. داشبورد گزارش داخلی است.

![داتک | گزارش بازدید و حفظ تاریخچهٔ کمپین](screens/desktop.png)

*تصویر از اجرای همین دموی مستقل با داده‌های ساختگی است. کد و اطلاعات سامانهٔ اصلی خصوصی است.*

## آنچه پیاده‌سازی کردم

در ماژول کمپین وردپرسی با **PHP**، شناسهٔ صفحه را هنگام ثبت رویداد به آن وصل کردم. تنظیم مقصد جدید از فیلترهای گزارش مستقل است. به این ترتیب تغییر مقصد، آمار گذشته را به صفحهٔ جدید نسبت نمی‌دهد.

گزارش شامل آمار روزانه، مخاطب یکتا و خروجی اکسل است. اگر یک نفر در دو روز مراجعه کند، در مجموع دو بازدید ولی در کل بازه فقط یک بازدیدکنندهٔ یکتا محسوب می‌شود.

در [PageReport.php](PageReport.php) اول صفحه و بازهٔ زمانی را بررسی می‌کنم و سپس شناسهٔ رویدادهای تکراری را کنار می‌گذارم. دو رویداد متفاوت از یک نفر یعنی دو بازدید و یک مخاطب. لحظهٔ پایان بازه را نمی‌شمارم تا نیمه‌شب در دو گزارش متوالی نیاید.

### معماری پروژه

```mermaid
flowchart LR
    Config[Tracking selection] --> Event[Visit with page ID]
    Event --> Log[Page history]
    Log --> Scope[Page and date range]
    Scope --> Totals[Daily and distinct counts]
    Scope --> Export[Spreadsheet]
```

## آزمایش نمونه

فایل ZIP را از حالت فشرده خارج کنید و [index.html](index.html) را در مرورگر باز کنید. دمو آفلاین است و با بارگذاری مجدد به حالت اول برمی‌گردد. «صفحهٔ قبلی» و بازهٔ ۱۴روزه را انتخاب کنید. خروجی CSV فقط شناسهٔ ۴۵ را دارد. با برگشت به صفحهٔ فعلی، آمار شناسهٔ ۷۲ را می‌بینید. خروجی نسخهٔ اصلی XLSX است.

با **PHP 8.2 به بالا** دستور `php demo.php` را اجرا کنید. [PageReport.php](PageReport.php) از شش ردیف، سه بازدید و دو مخاطب یکتا برمی‌گرداند؛ رویداد تکراری، صفحهٔ دیگر و زمان دقیق پایان بازه کنار می‌روند.

[کد مرورگر](app.js) · [شیوه‌نامه](style.css) · [مسعود معینی](https://github.com/masoud1369-commits)

## اجرای نمونهٔ مستقل

برای اجرای نمونهٔ مستقل با PHP 8.2 از ریشهٔ مخزن دستورهای زیر را بزنید. برای Laravel پوشهٔ `laravel` و فایل `PageReport.php` را در `examples/campaign/` قرار دهید. در `routes/web.php` عبارت `require base_path("examples/campaign/laravel/routes.php");` را اضافه کنید. نشانی `/campaign-demo/12?from=2026-01-01&days=3&format=csv` سه روز با ۰، ۲ و ۱ بازدید می‌دهد.

```sh
php laravel/preview.php
php laravel/preview.php --csv
```
