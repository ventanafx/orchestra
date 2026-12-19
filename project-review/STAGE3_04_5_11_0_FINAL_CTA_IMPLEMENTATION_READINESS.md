# STAGE 3-04.5.11.0 — READ-ONLY аудит готовности секции `final_cta`

**Режим:** только чтение (файлы, `php -l`, read-only `wp-load.php` в CLI). Дата: 19.12.2026.
**Объект:** `template-parts/city/final-cta.php` (11-я секция реестра), legacy-CTA, `[yk_cta_button]`, affiliate-хелперы, документация.

---

## 1. Краткое резюме

**Вердикт: `READY WITH DECISIONS`.**

Технически всё готово:
- `inc/affiliate.php` реализует единственный источник ссылки `yk_workle_url` (`yk_get_affiliate_url()`, `yk_is_affiliate_ready()`) и `[yk_cta_button]`, который при пустом URL выводит **неактивный `<span>` без `href`** (проверено в runtime);
- `[yk_cta_button]` доступен (`shortcode_exists=yes`), `yk_get_affiliate_url() = ''`, `yk_is_affiliate_ready() = no` — сейчас кнопка неактивна;
- D-1 соблюдён в реестре: `final_cta` имеет `has_data = null` (`inc/sections.php:61`), toggle `section_final_cta` у Москвы = 1 (мета), у Казани = 1 (по умолчанию);
- определена разметка: `DESIGN_SYSTEM_SPEC.md` §7.10 — `.yk-section.yk-final` → `.yk-final__panel` → `h2`, `.yk-final__lead`, кнопка (`.yk-btn--primary` или `.yk-cta`), `.yk-final__disclaimer`.

Нужны решения по контенту до реализации (не блокируют код, но без них нельзя зафиксировать тексты):
- **GD-1** — заголовок H2 для не-Москвы (в черновике только «в Москве», а `city_name_prepositional` пуст у всех городов: `''` у 13 и 19);
- **GD-2** — финальный текст дисклеймера (в черновике помечен `[ПРОВЕРИТЬ]` — «согласовать с владельцем»);
- **GD-3** — формулировка лид-текста при пустом URL (фраза «Кнопка ведёт на страницу партнёрской программы…» при неактивной кнопке создаёт ложное впечатление — противоречит D-1);
- **GD-4** — обёртка кнопки: `[yk_cta_button]` в `<div class="yk-cta">` (как в `steps.php:166–168`) vs `.yk-btn--primary` напрямую (DS допускает оба);
- **GD-5** — глобальный CTA O-6 (`🚀` и `.yk-cta-note` «Регистрация онлайн, первый слот уже на этой неделе» в `inc/affiliate.php:235,241,243,246`) — по `STAGE3_04_2` (H, стр. 335) решено убрать; в partial не решается.

---

## 2. Состояние текущего partial

`[К]` `template-parts/city/final-cta.php` — **222 Б**, заглушка:
```
<?php
/**
 * City page section placeholder: Final CTA.
 * Not used yet; will be implemented in the city template/sections stage.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
```
- `php -l` — OK;
- в реестре (`inc/sections.php:61`): `'final_cta' => array( 'order' => 11, 'label' => 'Финальный CTA', 'partial' => 'final-cta', 'toggle' => 'section_final_cta', 'has_data' => null )`;
- функция `yk_city_section_has_final_cta()` (`inc/sections.php:212–228`) определена, но не используется (по D-1);
- `inc/sections.php` не подключён → в runtime секция не рендерится (§6); на страницах — legacy-блок (§3).

---

## 3. Анализ legacy CTA

`[К]` `page-templates/page-city.php:228–238` (сейчас выводится на всех 20 страницах — `[HTTP]` в 3-04.6.0):

```html
<!-- Финальная CTA -->
<section class="yc-final-cta">
    <div class="yc-section-inner">
        <div class="yc-final-box">
            <h2 class="yc-final-title">отовы начать зарабатывать?</h2>
            <p class="yc-final-desc">ервые заказы можно выполнить уже через несколько дней после подачи заявки.</p>
            <?php echo do_shortcode( '[yk_cta_button text="ерейти к регистрации курьером" size="large"]' ); ?>
            <p class="yc-final-disclaimer">* ы являемся партнёром сервиса Яндекс да. ознаграждение выплачивается партнёру за привлечённого курьера.</p>
        </div>
    </div>
</section>
```

| Элемент | Факт |
|---|---|
| Тексты | **повреждены** (потеряны первые буквы): «отовы…», «ервые…», «ерейти…», «ы являемся… Яндекс да. ознаграждение…» |
| Классы | `.yc-final-cta`, `.yc-section-inner`, `.yc-final-box`, `.yc-final-title`, `.yc-final-desc`, `.yc-final-disclaimer` — стилей нет (`DESIGN_SYSTEM_SPEC.md:90`: «…стилей нет»); тёмной плашки нет |
| Кнопка | `[yk_cta_button text="Перейти к регистрации курьером" size="large"]` (искажено) |
| Дисклеймер | битый; смысл — «Мы являемся партнёром сервиса Яндекс Еда. Вознаграждение выплачивается партнёру за привлечённого курьера.» |
| Данные | город не используется (текст не зависит от города) |

`[К]` Утверждённый черновик блока 10 (`MOSCOW_PAGE_DRAFT.md:556–574`, ред. 1.2):
- H2: `Рассматриваете работу курьером в Москве?`;
- Текст: `Если присмотрелись к формату и условиям — оставьте заявку. Кнопка ведёт на страницу партнёрской программы, где заполняется заявка; решение о сотрудничестве принимает сервис и партнёр.`;
- Кнопка: `[yk_cta_button text="Оставить заявку" size="large"]` (на мобильных — на всю ширину; при пустом `yk_workle_url` кнопка неактивна);
- Дисклеймер: `Мы — независимый партнёрский проект. Переход осуществляется по партнёрской ссылке; решение о сотрудничестве принимает сервис. Расчёт в калькуляторе ориентировочный и не является офертой.`;
- `[ФАКТЫ]` — тексты шаблонные `[Р]`; ссылка — настройка `yk_workle_url`; дисклеймеры — структура;
- `[ПРОВЕРИТЬ]` — «Текст дисклеймера согласовать с владельцем (формулировка партнёрской оговорки); блок на тёмной плашке `.yk-final`»;
- Статус: «готов к редактуре».

## 4. Анализ `[yk_cta_button]`

`[К]` `inc/affiliate.php:210–251` (`yk_cta_button_shortcode`), регистрация — `add_shortcode( 'yk_cta_button', … )` (251).

| Параметр / элемент | Факт |
|---|---|
| Атрибуты | `text` (default «Устроиться курьером в Яндекс Еду»), `color` (default `primary`), `size` (default `large`) — `shortcode_atts` (211–219), обратная совместимость |
| Экранирование | `text` → `esc_html`, `color`/`size` → `esc_attr` (221–223); URL → `esc_url` (230) |
| Источник ссылки | `yk_get_affiliate_url()` (224) |
| Активное состояние | `<a href="…" class="yk-cta-btn yk-cta-{color}" target="_blank" rel="nofollow sponsored noopener" data-event="affiliate_click">` + иконка `🚀` + текст + стрелка `→` (230–238) |
| Пустой/невалидный URL | `<span class="yk-cta-btn yk-cta-{color} yk-cta-btn--disabled" aria-disabled="true">` — **без `<a>`, без `href`** (240–244); `#` не используется |
| Обёртка | `<div class="yk-cta-wrap yk-cta-{size}">` (228) |
| Подпись | `<div class="yk-cta-note">Регистрация онлайн, первый слот уже на этой неделе</div>` (246) — выводится **всегда**, в т. ч. при неактивной кнопке |
| Иконка | `🚀` (235, 241, 243) — не из дизайн-системы; см. O-6 (GD-5) |

`[К]` Как используют другие partials:
- `steps.php:126–133, 165–169` — `do_shortcode( '[yk_cta_button text="Оставить заявку" size="large"]' )` с проверкой `shortcode_exists` и «защита от нераскрытого шорткода», вывод внутри `<div class="yk-cta">…</div>`; при пустом результате блок не выводится;
- `calculator.php:47–53, 116–120` — тот же паттерн, `text="Оставить заявку"`, вывод внутри `<div class="yk-cta yk-calc-mobile-cta">`;
- `content-zone.php` — CTA только в контенте (`ARCHITECTURE_SPEC.md:295`: `[yk_cta_button]` — единственный способ CTA в контенте).

---

## 5. Анализ affiliate helper-функций

`[К]` `inc/affiliate.php`:

| Функция | Строки | Поведение |
|---|---|---|
| `yk_ensure_workle_url_option()` | 23–28 | Создаёт пустую опцию `yk_workle_url` (`add_option`, `autoload=no`) на `init` (5) |
| `yk_is_valid_workle_url( $url )` | 36–55 | Строка → `FILTER_VALIDATE_URL`, схема только `http/https`, наличие `host` |
| `yk_sanitize_workle_url( $value )` | 66–78 | Пустое разрешено; невалидное не сохраняется (остаётся прежнее валидное + `add_settings_error`); валидное → `esc_url_raw` |
| `yk_register_affiliate_settings()` | 83–109 | `register_setting('yk_affiliate_settings','yk_workle_url', …)`; экран «Настройки → Партнёрская программа» |
| `yk_get_affiliate_url()` | 173–190 | Единственный источник: `get_option('yk_workle_url')` → валидация → `esc_url_raw` → фильтр `yk_affiliate_url` (к уже валидному значению, с повторной валидацией) → строка или `''` |
| `yk_is_affiliate_ready()` | 197–199 | `'' !== yk_get_affiliate_url()` |
| `yk_cta_button_shortcode()` | 210–251 | см. §4 |

Нет fallback на `YK_AFFILIATE_LINK`, `kc_cta_link` или плейсхолдеры (`inc/affiliate.php:5–7, 167–169`). `YK_AFFILIATE_LINK` (`functions.php:42`) остаётся только в JobPosting-схеме (вне темы этого аудита).

---

## 6. Результаты WordPress-проверок Москвы и Казани

`[WP]` read-only `wp-load.php` (CLI, Local `php.ini`, без записи):

```
workle_option=''        affiliate_url=''        affiliate_ready=no
cta_len=479  has_a=no  has_span=yes  disabled=yes  href=no
cta_head= <div class="yk-cta-wrap yk-cta-large"> <span class="yk-cta-btn yk-cta-primary yk-cta-btn--disabled" aria-disabled="true"> <span class="yk-cta-icon">🚀</span> Оставить заявку …
== moskva (13) ==
  title=Москва   prep=''   h1_title=''
  section_final_cta=1 (raw meta='1')   subtitle='Работа курьером в Яндекс Еде в городе Москва: …'   salary='445'
== kazan (19) ==
  title=Казань   prep=''   h1_title=''
  section_final_cta=1 (raw meta='')   subtitle='…в городе Казань: …'   salary='362'
```

Выводы:
- **партнёрская ссылка не задана**: `yk_workle_url` = `''`, `yk_get_affiliate_url()` = `''`, `yk_is_affiliate_ready()` = `no`;
- **`[yk_cta_button]` сейчас безопасен**: на странице будет неактивный `<span>` (классы `yk-cta-btn yk-cta-primary yk-cta-btn--disabled`, `aria-disabled="true"`), `<a>` и `href` отсутствуют; `#`/`YOUR_AFFILIATE_LINK` не выводятся;
- **`section_final_cta`** = 1 у обоих городов (у Москвы — мета `'1'`, у Казани — значение по умолчанию `true`); при подключённом реестре секция будет доступна;
- **данные для заголовка**: `post_title` = «Москва» / «Казань»; `city_name_prepositional` — **пуст у обоих** (`''`); `h1_title` — пуст; `yk_city_subtitle` и `yk_city_salary` заполнены (но для финального CTA не требуются);
- реестр в runtime не загружен (`yk_city_section_is_enabled` отсутствует — см. 3-04.6.0), поэтому проверка «секция в составе страницы» невозможна без интеграционного этапа.

## 7. Проверка D-1 и других решений

| Решение | Источник | Требование | Факт / план |
|---|---|---|---|
| **D-1** | `STAGE3_04_4_2_..._FINAL.md:23–35` | Доступность `final_cta` не зависит от URL; при включённом toggle секция выводится; URL пуст → кнопка неактивна (`<span class="yk-cta-btn yk-cta-btn--disabled" aria-disabled="true">`, без `<a>`/`href`); выключенный toggle → секции нет | `[К]` реестр: `has_data = null` (строка 61), `yk_city_section_has_final_cta()` сохранена и не используется; `[WP]` `[yk_cta_button]` при `''` выдаёт именно такой `<span>`; `section_final_cta` = 1 у обоих городов. **В partial не нужно проверять toggle или URL для показа секции** |
| `ARCHITECTURE_SPEC.md:210` | §6.2 п. 9 | `final-cta.php`: `yk_get_affiliate_url()`; пусто → неактивная кнопка; при наличии — `rel="nofollow sponsored noopener"`, `target="_blank"` | Реализуется через `[yk_cta_button]` (он вызывает `yk_get_affiliate_url()` и формирует эти атрибуты — §4); прямой вызов helper'а в partial не требуется |
| `ARCHITECTURE_SPEC.md:295–299` | §9 | CTA — только `[yk_cta_button]`; при пустом URL — неактивный `<span>`; никогда `#`; оговорка о партнёрской модели — у финального CTA | Соблюдается |
| `STAGE3_04_2_ARCHITECTURE_DECISIONS.md:240` | Таблица секций | Финальный CTA: черновик блок 10; ACF `section_final_cta`; тексты PHP; `[yk_cta_button text="Оставить заявку" size="large"]`; `final-cta.php`; тёмная плашка `.yk-final`; CTA неактивна при пустом `yk_workle_url` | Реализация: тексты — статические строки PHP; кнопка — шорткод |
| `STAGE3_04_2:264` | Масштабирование | «текст-шаблон, дисклеймер»; «название города (в тексте)» | Заголовок — шаблон с городом; но `city_name_prepositional` пуст → нужен способ подстановки (GD-1) |
| `STAGE3_04_2:391` (O-6) | Открытые вопросы | CTA-подпись/иконка: убрать неподтверждённую фразу и 🚀; нейтральный `.yk-cta-note` + inline SVG (задача 3-09) | **Не выполнено**: `inc/affiliate.php:235,241,243` (🚀), `:246` (фраза). Влияет на вид кнопки в финальном CTA; решается вне partial (GD-5) |
| `STAGE3_04_1_SECTIONS_ARCHITECTURE_AUDIT.md:199,262` | Аудит секций | Финал: тёмная плашка `.yk-final`: H2, текст, CTA `size="large"`, дисклеймер | Совпадает с планом §8 |
| `MOSCOW_PAGE_STRUCTURE_PROPOSAL.md:257` | Блок 10 | Тёмная контрастная плашка `.yk-final`, кнопка на всю ширину на мобильных | CSS-этап |
| RD-5 (аналогия, FAQ) | `STAGE3_04_5_10_2_1` | partial не проверяет свой toggle — это делает реестр | Для `final_cta` — то же: `section_final_cta` в partial не проверяется |
| `MOSCOW_PAGE_DRAFT.md:572` | Блок 10 | `[ПРОВЕРИТЬ]`: текст дисклеймера согласовать с владельцем; блок на тёмной плашке `.yk-final` | Дисклеймер требует подтверждения (GD-2) |

---

## 8. Предлагаемый HTML-контракт

По `DESIGN_SYSTEM_SPEC.md` §7.10 (стр. 437–440):

```
.yk-section.yk-final
  └─ .yk-container
       └─ .yk-final__panel
            ├─ h2
            ├─ .yk-final__lead        (p)
            ├─ .yk-cta                (обёртка под шорткод; внутри — .yk-cta-wrap/.yk-cta-btn)
            └─ .yk-final__disclaimer  (p)
```

```html
<section class="yk-section yk-final">
    <div class="yk-container">
        <div class="yk-final__panel">
            <h2>…</h2>
            <p class="yk-final__lead">…</p>
            <div class="yk-cta">
                <!-- вывод [yk_cta_button text="Оставить заявку" size="large"] -->
            </div>
            <p class="yk-final__disclaimer">…</p>
        </div>
    </div>
</section>
```

- классы — только согласованные: `.yk-section`, `.yk-container`, `.yk-final`, `.yk-final__panel`, `.yk-final__lead`, `.yk-cta`, `.yk-final__disclaimer`;
- `h2` — без дополнительного класса (DS §7.10 перечисляет `h2`, `.yk-final__lead`, кнопку, `.yk-final__disclaimer`; CSS-этап может стилизовать `h2` внутри `.yk-final__panel`);
- H1 нет; второй H2 нет; `id` нет; ссылок в partial нет (кнопка — шорткод); `<svg>` в partial нет; JS нет;
- если `[yk_cta_button]` недоступен/вернул пустую строку — обёртка `.yk-cta` **не выводится**, но заголовок, лид и дисклеймер остаются (секция не исчезает — D-1);
- мобильная ширина кнопки, цвета плашки и `:focus-visible` — на CSS-этапе (§10).

## 9. Предлагаемый PHP-контракт (псевдокод; реализация — следующим этапом)

```php
defined( 'ABSPATH' ) || exit;

$city = null;
if ( isset( $args ) && is_array( $args ) && isset( $args['post'] ) && $args['post'] instanceof WP_Post ) {
    $city = $args['post'];
}
if ( ! $city || ! isset( $city->post_type ) || 'yc_city' !== $city->post_type ) {
    return;
}

/* Тексты (зависят от GD-1/GD-2/GD-3): статические строки PHP */
$heading    = '…';
$lead       = '…';
$disclaimer = '…';

/* Кнопка — только через существующий шорткод (без прямых ссылок и ACF) */
$cta_html = '';
if ( function_exists( 'shortcode_exists' ) && shortcode_exists( 'yk_cta_button' ) ) {
    $cta_html = do_shortcode( '[yk_cta_button text="Оставить заявку" size="large"]' );
}
if ( ! is_string( $cta_html ) || '' === trim( $cta_html ) || false !== strpos( $cta_html, '[yk_cta_button' ) ) {
    $cta_html = '';
}

/* Разметка: section.yk-section.yk-final → .yk-container → .yk-final__panel → h2,
   .yk-final__lead, [ .yk-cta → $cta_html ] (если не пусто), .yk-final__disclaimer.
   Вывод: esc_html() для текстов; $cta_html — phpcs:ignore OutputNotEscaped
   (его строит и экранирует шорткод). */
```

| Требование | Как соблюдается |
|---|---|
| Город только из `$args['post']` | guard как в `local.php:39–47` / `faq.php:38–46` |
| `WP_Post` + `post_type === 'yc_city'` | проверка в guard; иначе `return` без вывода |
| `ABSPATH` | `defined( 'ABSPATH' ) || exit;` |
| Без SQL / прямых ACF | запросов нет; ACF не используется (тексты статические; при GD-1 = подстановка города — `$city->post_title` или `yk_city_field( 'city_name_prepositional', $city->ID )`) |
| Существующие helper'ы | `shortcode_exists`, `do_shortcode`; при подстановке города — `get_the_title( $city )` / `yk_city_field()`; `yk_get_affiliate_url()` напрямую не требуется (шорткод) |
| Без глобального `$post` | не используется и не изменяется |
| Экранирование | `esc_html( $heading )`, `esc_html( $lead )`, `esc_html( $disclaimer )`; `$cta_html` — как в `steps.php:167` (phpcs-комментарий) |
| Пустой URL | шорткод сам выводит неактивный `<span>` (§4); partial ссылок не формирует |
| `section_final_cta` | не проверяется — это делает реестр (`sections.php:188–190`); по D-1 секция выводится при toggle on независимо от URL |
| Без новых функций/хуков/ACF/полей | перечень не расширяется |

---

## 10. CSS-зависимости

`[К]` В `main.css`/`conversion.css`/`style.css` **0 вхождений `yk-final`**; класса `.yk-cta` (обёртка) нет; в `conversion.css` есть только legacy `.yk-cta-wrap`, `.yk-cta-btn`, `.yk-cta-secondary`, `.yk-cta-icon`, `.yk-cta-arrow`, `.yk-cta-note`; `.yk-cta-large/medium/small` и `.yk-cta-btn--disabled` — без стилей (`DESIGN_SYSTEM_SPEC.md:99–100`).

Что потребуется (CSS-этап 3-07, отдельно, не в этом partial):
- `.yk-final`, `.yk-final__panel` — тёмная плашка (`--yk-dark`), радиус `--yk-radius-lg`, padding clamp, текст `--yk-ink-inverse` (DS §7.10; токены в `main.css` есть);
- `.yk-final__lead`, `.yk-final__disclaimer` (`--yk-ink-inverse-2`), стили `h2` внутри панели;
- `.yk-cta` и bridge для шорткода CTA (DS §7.1: `--primary`/disabled, `:focus-visible`; `DESIGN_SYSTEM_SPEC.md:386` — scoped bridge `.yk-cta-btn`);
- мобильные: кнопка на всю ширину, padding 24px, заголовок 24px (DS стр. 502; proposal:257).

Без CSS секция выведется как неоформленный текст (как и остальные секции — 3-04.6.0: 65/68 классов без стилей).

## 11. Риски и нерешённые вопросы

| ID | Вопрос / риск | Факт | Варианты | Рекомендация |
|---|---|---|---|---|
| **GD-1** | Заголовок H2 для не-Москвы | Черновик блока 10: «Рассматриваете работу курьером **в Москве**?» (`MOSCOW_PAGE_DRAFT.md:562`); `city_name_prepositional` = `''` у Москвы и Казани (`[WP]`); `post_title` = «Москва»/«Казань»; `STAGE3_04_2:264` — «название города (в тексте)»; `MOSCOW_CONTENT_BRIEF.md:479` — «заголовок-шаблон с подстановкой города» | (A) «Рассматриваете работу курьером?» — без города; (B) «Рассматриваете работу курьером в вашем городе?» (как в `audience.php` Q1); (C) «Рассматриваете работу курьером в городе {post_title}?» — как fallback калькулятора (`calculator.php:60–62`); (D) для Москвы «…в Москве?», для остальных — (A)/(B) | **(C)** — соответствует «подстановке города» и не зависит от пустого `prepositional`; либо (B) — стилистически нейтральнее |
| **GD-2** | Текст дисклеймера | Черновик блока 10: «Мы — независимый партнёрский проект. Переход осуществляется по партнёрской ссылке; решение о сотрудничестве принимает сервис. Расчёт в калькуляторе ориентировочный и не является офертой.» + пометка `[ПРОВЕРИТЬ]` (`MOSCOW_PAGE_DRAFT.md:568,572`) | (A) утвердить дословно; (B) оставить только партнёрскую часть (первые 2 предложения), т. к. третье дублирует дисклеймер калькулятора (`calculator.php:98`); (C) свой текст | **(A)** — дословно как в черновике (подтверждение владельца) |
| **GD-3** | Лид-текст при пустом URL | Черновик: «…оставьте заявку. **Кнопка ведёт на страницу партнёрской программы**, где заполняется заявка; решение о сотрудничестве принимает сервис и партнёр.» При пустом `yk_workle_url` кнопка неактивна (`[WP]`) → фраза «Кнопка ведёт…» ложна, что противоречит D-1 («нельзя создавать ложное впечатление, что регистрация доступна») | (A) нейтральный лид без упоминания кнопки: «Если присмотрелись к формату и условиям — оставьте заявку. Заявка заполняется на стороне партнёрской программы; решение о сотрудничестве принимает сервис и партнёр.» (близко к `MOSCOW_PAGE_STRUCTURE_PROPOSAL.md:256` и `MOSCOW_CONTENT_BRIEF.md:340`: «Заявка заполняется на стороне партнёрской программы»); (B) условный текст: при `yk_is_affiliate_ready()` — как в черновике, иначе — нейтральный | **(A)** — один текст для обоих состояний, не нарушает D-1 |
| **GD-4** | Обёртка кнопки | DS §7.10: «`.yk-btn--primary` (или `.yk-cta`)»; `steps.php:166` — `<div class="yk-cta">` вокруг шорткода; `calculator.php:117` — `.yk-cta yk-calc-mobile-cta` | (A) `[yk_cta_button]` + `<div class="yk-cta">`; (B) `.yk-btn--primary` напрямую | **(A)** — единый источник CTA/логики (пустой URL, `rel`, `target`) |
| **GD-5** | O-6: 🚀 и `.yk-cta-note` | `inc/affiliate.php:235,241,243` — `🚀`; `:246` — «Регистрация онлайн, первый слот уже на этой неделе»; по `STAGE3_04_2:335,357` решено убрать/заменить (задача 3-09) | (A) оставить до этапа 3-09; (B) выполнить O-6 до реализации финала | **(A)** — не блокирует final-cta; отметить в плане |
| **GD-6** | `data-event` | `inc/affiliate.php:234` — `affiliate_click`; `ARCHITECTURE_SPEC.md:297` — `workle_outbound_click` / `registration_click` | (A) оставить `affiliate_click`; (B) привести к спеке при настройке аналитики | отдельное решение (вне final-cta) |
| **R-1** | CSS `.yk-final*` отсутствует | §10 | — | CSS-этап 3-07; до него блок неоформлен |
| **R-2** | Двойной вывод при параллельном наличии legacy | `page-city.php:228–238` (`.yc-final-cta`) + новый реестр | — | Переключение атомарное (см. 3-04.6.0) |
| **R-3** | Реестр не подключён | `yk_city_section_is_enabled` = `no` (3-04.6.0) | — | Проверка секции «в странице» — после интеграционного этапа |
| **R-4** | `city_name_prepositional` пуст | `[WP]` `''` у 13 и 19 | — | Учтено в GD-1 |

## 12. Точный план реализации

1. **Зафиксировать решения** GD-1, GD-2, GD-3, GD-4 (GD-5/GD-6 — отдельно; не блокируют).
2. **`template-parts/city/final-cta.php`** — заменить заглушку (222 Б → реализация):
   - guard `ABSPATH` + `$args['post']` (`WP_Post`, `yc_city`) — как в `faq.php:38–46`;
   - тексты: `$heading` (по GD-1), `$lead` (по GD-3), `$disclaimer` (по GD-2);
   - `$cta_html` через `do_shortcode( '[yk_cta_button text="Оставить заявку" size="large"]' )` с проверкой `shortcode_exists` и защитой от нераскрытого шорткода;
   - разметка: `section.yk-section.yk-final` → `.yk-container` → `.yk-final__panel` → `h2`, `.yk-final__lead`, (`.yk-cta` → `$cta_html`, только если не пусто), `.yk-final__disclaimer`;
   - `section_final_cta` не проверяется (D-1, реестр); ссылок/ACF/SQL/глобального `$post` нет;
   - экранирование: тексты — `esc_html()`; `$cta_html` — phpcs-комментарий (как `steps.php:167`).
3. **Проверки:**
   - `php -l`;
   - stub-тесты: контракт (нет `$args`, не `WP_Post`, `post_type` ≠ `yc_city` → пустой вывод); нормальный рендер (1 `<h2>`, 1 `.yk-final__panel`, 1 `.yk-final__lead`, 1 `.yk-final__disclaimer`, `.yk-cta` + вывод шорткода); шорткод недоступен → без `.yk-cta`, но секция не пустая; город не влияет на корректность подстановки (GD-1);
   - реальный read-only рендер (`wp-load.php`): Москва (13) и Казань (19) — заголовок по GD-1, наличие неактивного `<span class="yk-cta-btn … yk-cta-btn--disabled" aria-disabled="true">`, отсутствие `<a>`/`href`, отсутствие `YOUR_AFFILIATE_LINK` и `#`;
   - регрессия: другие partials не затронуты; `inc/affiliate.php`, `inc/sections.php`, `functions.php` не меняются.
4. **Не входит в этап реализации final-cta:** CSS `.yk-final*`/`.yk-cta` (3-07), O-6/🚀/note (3-09), аналитика `data-event`, подключение реестра и переключение шаблона (интеграционный этап, 3-04.6.x), удаление legacy `.yc-final-cta` (вместе с переключением).

---

## 13. Итоговый вердикт

**`READY WITH DECISIONS`** — техническая база и контракт готовы; реализация возможна после подтверждения **GD-1…GD-4** (содержание: заголовок, лид, дисклеймер, обёртка кнопки). Решения **D-1** и связанные (`ARCHITECTURE_SPEC.md:210,295–299`; `STAGE3_04_2:240`) соблюдены; `[yk_cta_button]` при пустом URL безопасен (неактивный `<span>` без `href`).

Не блокируют реализацию: отсутствие CSS (R-1), подключение реестра (R-3), O-6 (GD-5), `data-event` (GD-6), параллельный legacy (R-2 — решается атомарным переключением).

---

## Проверенные файлы

`template-parts/city/final-cta.php`, `page-templates/page-city.php` (228–238), `functions.php` (42, 46–110, 116–169, 191–203), `inc/affiliate.php` (целиком), `inc/sections.php` (50–62, 170–194, 212–228), `inc/template-tags.php` (helper'ы), `template-parts/city/steps.php` (126–133, 165–169), `template-parts/city/calculator.php` (36–53, 100, 116–120), `template-parts/city/hero.php` (74, 86, 105–108), `template-parts/city/faq.php` (guard), `assets/css/main.css`, `assets/css/conversion.css`, `style.css`, документы: `DESIGN_SYSTEM_SPEC.md` (§1.5, §7.1, §7.10, §7.11, §? 502), `ARCHITECTURE_SPEC.md` (103, 167, 193, 210, 295–299), `STAGE3_04_2_ARCHITECTURE_DECISIONS.md` (240, 264, 335, 357, 391), `STAGE3_04_4_2_ARCHITECTURE_DECISIONS_FINAL.md` (23–35), `STAGE3_04_1_SECTIONS_ARCHITECTURE_AUDIT.md` (199, 262), `STAGE3_04_6_0_CITY_PAGE_INTEGRATION_READINESS.md`, `MOSCOW_PAGE_DRAFT.md` (556–574), `MOSCOW_PAGE_STRUCTURE_PROPOSAL.md` (252–260), `MOSCOW_CONTENT_BRIEF.md` (337–345, 479, 515), `MOSCOW_CONTENT_MAP.md` (260–267).

**Итог:** аудит выполнен в режиме READ-ONLY; файлы проекта не изменялись; временный скрипт `wp-load` в `%TEMP%` удалён; создан только этот отчёт.





