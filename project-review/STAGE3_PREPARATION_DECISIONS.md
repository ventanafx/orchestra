# STAGE3_PREPARATION_DECISIONS.md — технический анализ решений и уточнённый план сборки прототипа Москвы

**ЭТАП 3.0. Редакция 1.0. Дата: 17.12.2026.**

**Назначение:** проверить техническую реализуемость принятых решений, уточнить план сборки прототипа (по `PROTOTYPE_IMPLEMENTATION_MAP.md` ред. 1.0) и определить первое реализационное задание.

**Основание:** задание этапа 3.0; `ARCHITECTURE_SPEC.md` (2.1); `DESIGN_SYSTEM_SPEC.md` (1.0); `ROADMAP_COURIER_SITE.md`; `MOSCOW_PAGE_DRAFT.md` (1.2); `PROTOTYPE_IMPLEMENTATION_MAP.md` (1.0).

**Метод:** только чтение — файлы темы/плагинов, ACF-схема, `main.css`, `conversion.css`, `design-preview/design-system-preview.html`, БД через PHP (`wp-load`), HTTP-проверки. Никакие файлы, БД, настройки не изменялись.

**Обозначения:** **[Ф]** — проверено; **[Р]** — рекомендация; **[?]** — требует проверки на этапе реализации.

---

## 1. Принятые решения и их техническая интерпретация

| Решение | Техническая интерпретация | Что меняется |
|---|---|---|
| **1.1. 8A → ACF-поле** | Новое поле `city_local_requirements` типа `wysiwyg` в **существующей** группе `group_yk_city_local` (`inc/acf-schema.php`); ключ `field_yk_city_local_requirements`. Вывод — в partial `local.php` (секция `local`, блок 8A) как готовый HTML; пустое значение → 8A не выводится; при пустых 8A и 8B секция не выводится целиком. Отдельную группу не создаём. | +1 поле в ACF-схеме; данные Москвы; вывод в `local.php` |
| **1.2. H1** | Единая функция `yk_city_get_h1()` (в `inc/template-tags.php`): `h1_title` (если заполнен) → «Работа курьером в Яндекс Еде в {city_name_prepositional}» → «Работа курьером в Яндекс Еде в городе {post_title}». Для Москвы `city_name_prepositional = «Москве»` даёт ровно утверждённую формулировку «Работа курьером в Яндекс Еде в Москве»; `h1_title` можно не заполнять. В новом шаблоне `the_title()` как H1 не выводится; H1 — только в hero. `yk_city_wp_title` (`<title>`) — **не трогаем** (этап 5). | helper H1; новый `single-yc_city.php`; hero-partial |
| **1.3. CSS** | Все новые правила — только в существующий `assets/css/main.css` (доп. CSS-файлы не создаём). Опираемся на токены `--yk-*`, правила и разметку из DESIGN_SYSTEM_SPEC и `design-preview`. Разделение: (а) перенос базовых компонентов из preview; (б) написание секционных стилей по спеке. | правки `main.css`; `inc/assets.php` не меняется (main.css уже подключён) |
| **1.4. CTA** | `[yk_cta_button]` сейчас **не меняем**. Текущую фразу `.yk-cta-note` «Регистрация онлайн, первый слот уже на этой неделе» в прототипе не показываем как утверждённую: либо скрываем в зоне `.yk-scope`, либо ждём отдельной согласованной задачи на изменение шорткода. Готовим нейтральную подпись и inline SVG вместо 🚀 — как отдельную задачу, т.к. шорткод общий (5 страниц + 20 городов). | отдельная задача (позже); на этапе 3 — не менять `inc/affiliate.php` |
| **1.5. SEO** | В этапе 3 не меняем `yk_city_wp_title` (фильтр `<title>`), опцию Description, `yk_output_job_posting_schema`, `robots_txt`/noindex, canonical/OG/sitemap, `yk_city_breadcrumbs()`. Всё это — этап 5. | — (фиксация границ) |

---

## 2. Анализ реализации решений

### 2.1. ACF: добавление `city_local_requirements`

**Факт [Ф].** В `inc/acf-schema.php` четыре группы; группа `group_yk_city_local` («Город: Локальная информация», строки 248–368) содержит 10 полей в `'fields' => array(` (строка 261):
`city_features`, `popular_areas`, `transport_features`, `local_examples`, `local_faq_question_1/answer_1 … 3`. Location — `post_type == yc_city`; регистрация на `acf/init`; guard `function_exists('acf_add_local_field_group')`.

**Как добавить (точно):** вставить новый элемент массива в `'fields' => array(` той же группы — первым или последним. Рекомендуется **первым** (визуально 8A идёт до 8B). Существующие поля не трогаем; ключи/имена уникальны, новых групп не создаём.

```php
// В group_yk_city_local, первым элементом 'fields' => array( ... ):
array(
    'key'           => 'field_yk_city_local_requirements',
    'label'         => 'Особенности Москвы: основной текст (блок 8A)',
    'name'          => 'city_local_requirements',
    'type'          => 'wysiwyg',
    'instructions'  => 'Редакционный текст блока «Особенности работы курьером в Москве»: абзацы, списки, заголовки H2/H3. Не вставляйте H1. Если поле пустое — блок не выводится.',
    'required'      => 0,
    'default_value' => '',
    'tabs'          => 'all',
    'toolbar'       => 'full',
    'media_upload'  => 0,
    'delay'         => 0,
),
```

**Параметры WYSIWYG [Р]:**
- `type => 'wysiwyg'` — доступен в ACF Free (Pro не нужен).
- `tabs => 'all'` (вкладки «Визуально/Текст») — удобно для тонкой правки разметки; допустимо `'visual'`, если нужно ограничить.
- `toolbar => 'full'` — нужны заголовки H3/H2 (в «basic» их может не быть); ограничение «не использовать H1» — в инструкции поля и проверкой при вёрстке.
- `media_upload => 0` — не встраивать медиа в текст (проще для статического экспорта и дизайн-системы).
- `delay => 0` — без задержки инициализации редактора.
- `required => 0` — пустое значение допустимо (секция скрывается).

**Получение и вывод [Р]:**
- helper в `inc/template-tags.php`: `yk_city_local_requirements( $post_id )` — если `function_exists('get_field')`, `get_field('city_local_requirements', $post_id)`; иначе `''`.
- Проверка «пусто»: `trim( str_replace( "\xC2\xA0", ' ', wp_strip_all_tags( $value ) ) ) === ''` → не выводить ни обёртку, ни заголовок.
- Вывод: `echo wp_kses_post( $value );` (ACF для `wysiwyg` отдаёт HTML; не оборачивать повторно в `the_content`, чтобы не вызвать двойное форматирование — проверить на тестовом значении [?]).
- `esc_html` для HTML-поля не применять; `wp_kses_post` — достаточная страховка.

**Защита от пустой секции:** в `sections.php` проверка `yk_city_has_local_data( $post_id )`: истинно, если 8A не пуст ИЛИ заполнено хотя бы одно локальное поле/локальный FAQ; иначе секция `local` не выводится вообще (даже при `section_local = true`).

**Совместимость с другими городами:** у 19 городов поле пустое → `''` → 8A не выводится; ошибок нет (guard `function_exists`). При отключённом ACF helper возвращает `''`, 8B также пустая → секция не выводится.

**Проверка конфликтов [Ф]:** имя `city_local_requirements` и ключ `field_yk_city_local_requirements` в схеме **отсутствуют**; пересечений с `city_features` / `popular_areas` / `transport_features` / `local_examples` / `local_faq_*` нет. Смысловое разграничение: `city_local_requirements` — HTML-блок 8A (требования Москвы), остальные поля — списки/FAQ блока 8B; это стоит подчеркнуть в инструкциях полей.

**Дополнительно (небольшая правка в том же файле) [Р]:** у поля `h1_title` (group_yk_city_seo) инструкция сейчас говорит «Если пусто — будет использоваться стандартный заголовок записи» (строка 392). После внедрения helper'а fallback — формула шаблона; инструкцию стоит актуализировать («…используется заголовок по формуле шаблона»). Это текст, не структура.

### 2.2. H1: фактическая механика и единая логика

**Факт [Ф]:**
- `single-yc_city.php` (252 Б) содержит только `require get_stylesheet_directory() . '/page-templates/page-city.php';`.
- `page-templates/page-city.php`, строка 21: `<h1 class="entry-title"><?php the_title(); ?></h1>` — других H1 в шаблоне нет.
- HTTP `/rabota-kurerom/moskva/`: ровно **1** `<h1>` — `<h1 class="entry-title">Москва</h1>`. На архиве — 1 H1 (`yc-archive-title`), его не касаемся.
- ACF-поле `h1_title` (`field_yk_h1_title`, group_yk_city_seo, text) существует, у Москвы пусто.
- `yk_city_wp_title()` — фильтр `pre_get_document_title`: формирует `<title>` (не H1) и добавляет «— заработок от N ₽/час» из легаси-меты `yk_city_salary`. Это SEO-этап 5; в этапе 3 не трогаем.
- Единого helper'а H1 в теме нет.

**Предлагаемая единая логика (один helper) [Р]:**

```php
// inc/template-tags.php
function yk_city_get_h1( $post = null ) {
    $post = get_post( $post );
    if ( ! $post ) { return ''; }

    if ( function_exists( 'get_field' ) ) {
        $h1 = get_field( 'h1_title', $post->ID );
        if ( is_string( $h1 ) && '' !== trim( $h1 ) ) {
            return $h1; // ручное переопределение
        }
        $prep = get_field( 'city_name_prepositional', $post->ID );
        if ( is_string( $prep ) && '' !== trim( $prep ) ) {
            return sprintf( 'Работа курьером в Яндекс Еде в %s', trim( $prep ) );
        }
    }
    return sprintf( 'Работа курьером в Яндекс Еде в городе %s', get_the_title( $post ) );
}
```

- В hero-partial: `<h1 class="yk-hero__title"><?php echo esc_html( yk_city_get_h1() ); ?></h1>`.
- **Москва:** после заполнения `city_name_prepositional = «Москве»` формула даёт ровно «Работа курьером в Яндекс Еде в Москве» — совпадает с решением 1.2. `h1_title` можно оставить пустым (не дублировать текст в двух полях).
- **Другие города (ACF пуст):** fallback — «Работа курьером в Яндекс Еде в городе {post_title}» (не ломается, грамматически допустимо для публичного стиля). После массового заполнения предложного падежа формула автоматически даст «…в Казани» и т.п.
- **Если ACF отключён:** helper просто уходит в fallback по `post_title` — без фаталов.

**Как гарантируется отсутствие второго H1 [Р]:**
1. Новый `single-yc_city.php` (после переключения) **не подключает** `page-city.php` и **не вызывает** `the_title()` в `<h1>`; заголовок записи не выводится.
2. В hero-partial — единственный `<h1>`.
3. Kadence при кастомном `single-yc_city.php` свой заголовок записи не выводит (проверено: сейчас на странице один H1 — только из `page-city.php`).
4. Приёмка: `count(<h1>) === 1` на `/rabota-kurerom/moskva/`; в `page-city.php`-ветке для остальных городов поведение не меняется.
5. `yk_city_wp_title` (document `<title>`) и `h1_title` не конфликтуют с H1: первый — `<title>`, второй — вход helper'а. Параллельных механизмов H1 не создаём.

**Правка инструкции поля `h1_title` [Р]:** формулировка «Если пусто — будет использоваться стандартный заголовок записи» устаревает (fallback — формула). Актуализировать текст при правке `acf-schema.php` (см. §2.1).

### 2.3. CSS: что есть, что переносить, что писать

**Факты [Ф]:**
- `assets/css/main.css` (9 032 Б): **токены** `--yk-*` и **7 классов**: `.yk-scope`, `.yk-visually-hidden`, `.yk-container`, `.yk-container--wide`, `.yk-section`, `.yk-grid`, `.yk-stack`. Компонентов нет.
- `design-preview/design-system-preview.html` (46 807 симв.): автономный стенд, **72 уникальных `yk-` класса**; содержит базовые компоненты: `.yk-btn` (+`--primary/--secondary/--outline/--link/--lg`, `__arrow`), `.yk-cta/__note`, `.yk-card` (+`--accent/--info/--link/--row`), `.yk-badge` (+варианты), `.yk-chip` (+`--active`), `.yk-callout` (+`--info/--warn/--success/--note/--danger`), `.yk-list` (+`--bullets/--ordered/--sm`), `.yk-faq` (+`__item/__q/__a/__icon`), `.yk-section-head` (+`__eyebrow/__title/__lead`, `--center`, `--on-dark`), `.yk-icon` (+`--sm/--md/--lg`), поля ввода (`.yk-field/.yk-input/.yk-select/.yk-textarea`).
- **Секционных компонентов в preview нет** (0 вхождений): `.yk-hero`, `.yk-calc-section`, `.yk-formats`, `.yk-format-card`, `.yk-conditions`, `.yk-cond-panel`, `.yk-steps`, `.yk-audience`, `.yk-local`, `.yk-final`, `.yk-related`, `.yk-media`, `.yk-table`, `.yk-breadcrumbs`. Они описаны только в `DESIGN_SYSTEM_SPEC.md` §7.
- `assets/css/conversion.css` (9 379 Б): legacy-классы `.yc-*` (hero, tariffs, requirements, steps, FAQ-спойлер `.lc-*` — нет, `lc-*` не в conversion; FAQ-спойлер классов в conversion нет), `.yk-cta-wrap`, `.yk-cta-btn`, `.yk-cta-secondary`, `.yk-cta-icon`, `.yk-cta-arrow`, `.yk-cta-note`, `.yk-trigger`, `.yk-hero-triggers`, `.yk-breadcrumbs`, `.yk-calculator-wrap`, `.yk-calculator`, `.yk-calc-*` (старый калькулятор `[yk_city_calculator]`).
- `main.css` грузится **после** `conversion.css` (зависимость `yk-main-css` от `yk-conversion-css`).

**Таблица компонентов для прототипа:**

| Компонент | Есть в main.css | Есть образец в дизайн-системе | Классы и токены | Риск конфликта с legacy/калькулятором |
|---|---|---|---|---|
| Кнопки (primary/secondary/outline/link/disabled) | нет | да — preview `.yk-btn` + спека §7.1 | `.yk-btn` + `--primary/--secondary/--outline/--link/--lg`; `--yk-accent`, `--yk-accent-hover`, `--yk-ink`, `--yk-btn-h`, `--yk-radius`, `--yk-focus` | С legacy `.yk-cta-btn` не пересекается по имени. Но CTA в прототипе — вывод `[yk_cta_button]` (`.yk-cta-btn`), поэтому нужен **scoped bridge** (`.yk-scope .yk-cta-btn …`); глобально `.yk-cta-btn` не переопределять (5 страниц + 20 городов). `#calc-yandex-eda` не затрагивать |
| CTA-блок (обёртка, подпись) | нет | да — preview `.yk-cta`, `.yk-cta__note`; спека §7.1 | `.yk-cta`, `.yk-cta__note`; `--yk-ink-3`, `--yk-fs-sm` | Legacy: `.yk-cta-wrap`, `.yk-cta-btn`, `.yk-cta-note` (дефис, не `__`) — селекторы различать; одновременно в HTML будут оба варианта (шорткод + новый CTA при необходимости) |
| Чипы / бейджи | нет | да — preview `.yk-chip`, `.yk-badge` (+варианты); спека §7.15 | `.yk-chip` (+`--active`), `.yk-badge` (+`--accent/--muted/--success`); `--yk-accent-soft`, `--yk-border`, `--yk-radius-pill`, `--yk-ink-2` | Legacy `.yk-trigger`, `.yk-hero-triggers` — другое имя; конфликта нет. В старом шаблоне останутся `.yk-trigger` до замены |
| Карточки (инфо/акцентные) | нет | да — preview `.yk-card` (+`--accent/--info/--link/--row`, `__icon/__title/__text/__meta/__footer`); спека §7.4 `.yk-format-card` (только спека) | `.yk-card` (база) и `.yk-format-card` (+`--walk/--bike/--car`) по спеке; `--yk-surface`, `--yk-border`, `--yk-radius`, `--yk-pad-card`, `--yk-shadow-sm` | С `.yc-tariff-card`, `.yc-req-card` не пересекается. Разметка старая остаётся на 19 городах (canary) — визуальной коллизии нет |
| Панели условий | нет | только спека §7.5 (`.yk-cond-panel`, `__title`, `__list`; `--accent`) | `.yk-conditions__grid`, `.yk-cond-panel` (можно базировать на `.yk-card`); `--yk-bg-alt`, `--yk-border`, `--yk-success` | Конфликтов нет |
| Списки | нет | да — preview `.yk-list` (`--bullets`, `--ordered`, `--sm`, `__item`, `__icon`) | `.yk-list` + модификаторы; `--yk-ink-2`, `--yk-gap-block` | Конфликтов нет |
| Блоки шагов | нет | только спека §7.6 (`.yk-steps`, `.yk-step`, `__num/__title/__text`, опц. `__time`) | `.yk-steps` (ol), `.yk-step`; `--yk-accent`, `--yk-radius-pill`, `--yk-ink` | Legacy `.yc-step*` — другое имя; коллизий нет |

| FAQ (`<details>`) | нет | да — preview `.yk-faq` (`__item/__q/__a/__icon`, `--plus/--minus`); спека §7.9 | `.yk-faq__item` (рамка, `[open]` → `--yk-accent`), `.yk-faq__q` (summary), `.yk-faq__a`; `--yk-surface`, `--yk-border`, `--yk-radius` | Legacy-спойлер в `page-city.php` — другие классы (`.lc-spoiler*`), пересечений нет; JS не требуется. Часть FAQ (локальные пары) — из ACF |
| Плашки/уведомления | нет | да — preview `.yk-callout` (`--info/--warn/--success/--note/--danger`, `__icon/__title/__text`); спека §7.13 | `.yk-callout` + модификаторы; статусные токены (`--yk-info*`, `--yk-warn*`, `--yk-success*`, `--yk-accent-soft`, `--yk-accent-ink`) | Конфликтов нет |
| Заголовок секции | нет | да — preview `.yk-section-head` (`__eyebrow/__title/__lead`, `--center`, `--on-dark`); спека §7.16 | `.yk-section-head`; типографические токены `--yk-fs-h2`, `--yk-fs-eyebrow`, `--yk-ink-3` | Конфликтов нет |
| Заглушка медиа | нет | только спека §7.17 (в preview — нет) | `.yk-media` (+`--hero/--16x9/--square`, `__img`); `--yk-bg-alt`, `--yk-border`, `--yk-radius`, `--yk-radius-lg` | Конфликтов нет (проверить, что класс `.yk-media` нигде не занят) |
| Финальный CTA | нет | только спека §7.10 (в preview — нет) | `.yk-final`, `.yk-final__panel`, `__lead`, `__disclaimer`; `--yk-dark`, `--yk-ink-inverse`, `--yk-ink-inverse-2`, `--yk-radius-lg` | Legacy `.yc-final-box`/`.yc-final-*` — другое имя; на 19 городах остаётся legacy-разметка — визуальной коллизии нет |
| Хлебные крошки | нет | только спека §7.12 | `.yk-breadcrumbs` (+`__list`); `--yk-ink-3`, `--yk-ink-2` | **Внимание:** `.yk-breadcrumbs` и `.yk-breadcrumbs a` уже есть в `conversion.css`; `main.css` грузится позже → переопределит равные по специфичности правила. Существующая разметка `yk_city_breadcrumbs()` — упрощённая (`nav.yk-breadcrumbs` + ссылки, без `ol/__list`). На этапе 3 допустимо: (а) аккуратно переопределить под текущую разметку, либо (б) не трогать крошки (не приоритет прототипа). Механизм крошек по решению 1.5 — этап 5 |
| Hero, calc-section, formats, conditions, steps-section, audience, local, related | нет | только спека §7.2–7.11 (в preview — нет) | `.yk-hero…`, `.yk-calc-section`, `.yk-calc-shell`, `.yk-formats`, `.yk-format-card`, `.yk-conditions`, `.yk-cond-panel`, `.yk-steps-section`, `.yk-steps`, `.yk-audience`, `.yk-aud-tile`, `.yk-local`, `.yk-final`, `.yk-related`, `.yk-chips` | Новые имена; не путать `.yk-calc-section`/`.yk-calc-shell` с legacy `.yk-calculator*`/`.yk-calc-*` (старый калькулятор в `conversion.css`) — селекторы не смешивать; внутренности `#calc-yandex-eda` не стилизовать |

**Вывод по §2.3 [Р]:**
1. **Перенести из `design-preview` в `main.css`** (базовые, проверенные образцы): `.yk-btn` (с модификаторами), `.yk-cta`/`.yk-cta__note`, `.yk-badge`, `.yk-chip`, `.yk-callout` (с модификаторами), `.yk-card`, `.yk-list`, `.yk-faq`, `.yk-section-head`, `.yk-icon` (по необходимости). Формы (`.yk-field/.yk-input/…`) в прототипе не нужны — можно не переносить.
2. **Написать по `DESIGN_SYSTEM_SPEC.md` §7.2–7.12** (образцов в preview нет): `.yk-hero…`, `.yk-calc-section/.yk-calc-shell/.yk-calc-note`, `.yk-formats/.yk-format-card`, `.yk-conditions/.yk-cond-panel`, `.yk-steps-section/.yk-steps`, `.yk-audience/.yk-aud-tile`, `.yk-local`, `.yk-final`, `.yk-related`. `.yk-media` — обязательно (заглушки hero/медиа).
3. **Не копировать вслепую:** в preview есть собственный `:root`-набор — при переносе использовать уже существующие токены `main.css` (не дублировать переменные); не переносить `body`-стили и разметку стенда; сверять имена классов с каталогом §7 (в спеке — `__` BEM, у legacy — дефисы).
4. **Совместимость с калькулятором:** новых правил внутри `#calc-yandex-eda` не создавать; селекторы `.yk-calc-section`/`.yk-calc-shell` не пересекаются с legacy `.yk-calc-*` (старый калькулятор) и не затрагивают инлайн-стили плагина.
5. **`.yk-cta-btn` (legacy CTA-шорткода):** в прототипе кнопки `[yk_cta_button]` уже выводят `.yk-cta-btn`; чтобы они выглядели по новой палитре, добавить **scoped bridge** внутри `.yk-scope` (например, `.yk-scope .yk-cta-btn { … }`), не меняя глобальные правила для `.yk-cta-btn` (иначе изменится вид CTA на всех 5 общих страницах).

### 2.4. CTA: фактический код и предлагаемые изменения

**Факт [Ф] (`inc/affiliate.php`, `yk_cta_button_shortcode`, строки 210–251):**
- Атрибуты: `text` (default «Устроиться курьером в Яндекс Еду»), `color` (default `primary`), `size` (default `large`).
- Обёртка: `<div class="yk-cta-wrap yk-cta-{size}">`.
- Активная ссылка: `<a href="…" class="yk-cta-btn yk-cta-{color}" target="_blank" rel="nofollow sponsored noopener" data-event="affiliate_click">` + `<span class="yk-cta-icon">🚀</span>` + текст + `<span class="yk-cta-arrow">→</span>`.
- Неактивная: `<span class="yk-cta-btn yk-cta-{color} yk-cta-btn--disabled" aria-disabled="true">` + те же три части (без `<a>`/`href`).
- **Всегда** после условий выводится `<div class="yk-cta-note">Регистрация онлайн, первый слот уже на этой неделе</div>`.
- URL: `yk_get_affiliate_url()` (только опция `yk_workle_url`); пусто → неактивный `span`.
- Стили `.yk-cta-*` — в `conversion.css` (legacy), грузится на всех страницах.

**Где используется (влияние изменения шорткода) [Ф]:**
- `[yk_cta_button]` в `post_content`: страницы **8** (home), **9** (kak-ustroit-sya), **10** (dokumenty), **11** (transport), **12** (zarplata) + 5 ревизий (46–50).
- `page-templates/page-city.php` (legacy-шаблон всех городов): **5 вызовов** `[yk_cta_button]` × 20 городов.
- `[yk_city_calculator]` (legacy, не используется в контенте) тоже вызывает `[yk_cta_button]`.
- **Итого:** изменение подписи/иконки затронет 5 общих страниц и все 20 городских страниц — только отдельной согласованной задачей.

**Предложения [Р]:**

1. **Нейтральная подпись `.yk-cta-note`** (вместо неподтверждённого обещания):
   - основной вариант: **«Переход на страницу партнёрской программы»** — согласуется с текстом черновика 1.2 (блок 6/10: «Кнопка ведёт на страницу партнёрской программы, где заполняется заявка»), без сроков и гарантий;
   - альтернативы: «Партнёрская ссылка · регистрация на стороне партнёрской программы»; «Партнёрский переход».
   - Никаких «первый слот уже на этой неделе», «онлайн за 5 минут», «без опыта» и т.п.
2. **SVG вместо 🚀:** inline-SVG (без библиотек/CDN), `currentColor`, декоративная:
   ```html
   <span class="yk-cta-icon" aria-hidden="true">
     <svg width="20" height="20" viewBox="0 0 24 24" fill="none" focusable="false" aria-hidden="true">
       <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round"/>
     </svg>
   </span>
   ```
   - Заменяет эмодзи в обеих ветках (активная/неактивная).
   - Стрелку `→` (`.yk-cta-arrow`) можно оставить текстовой (не эмодзи) — замена на SVG-arrow опциональна (этап 4).
   - CSS: в новых правилах предусмотреть `.yk-cta-icon svg { width:20px; height:20px; display:block; }` (legacy `.yk-cta-icon { font-size:20px }` на svg не влияет критично).
3. **Сохранение централизованного механизма:** менять только разметку/текст внутри `yk_cta_button_shortcode`; `yk_get_affiliate_url()` и опцию `yk_workle_url` не трогать; новые источники ссылки не вводить.
4. **Сохранение неактивного состояния:** ветка «URL пуст» остаётся `<span … aria-disabled="true">` без `<a>`/`href`; после замены иконки проверить, что в HTML нет `<a>` при пустом URL.
5. **Отдельная задача + проверка регресса:** после изменения — проверить страницы 8–12 и все 20 городов (наличие CTA, отсутствие `href="#"`, активна только при валидном URL через фильтр в памяти).

**На время прототипа (без изменения шорткода) [Р]:** скрыть `.yk-cta-note` внутри `.yk-scope` (`display:none`) — тогда в прототипе Москвы не будет неподтверждённой фразы; на остальных страницах (legacy) текст останется до отдельной задачи. После согласованной CTA-задачи — убрать скрытие и показать новую подпись.

### 2.5. Пересмотр последовательности из `PROTOTYPE_IMPLEMENTATION_MAP.md` §12

В карте было 9 шагов. Что проверено и что уточняется [Ф/Р]:

| Что в §12 карты | Замечание | Как исправить |
|---|---|---|
| Шаг 1 — заполнить ACF-данные | После принятия решения к данным добавляется `city_local_requirements`; поле ещё не создано | Сначала **создать поле** (правка `acf-schema.php`), затем заполнять значения. Шаг разделить на два: 3-01 (схема) и 3-02 (данные) |
| Шаг 2 — каркас секций и «тонкий» single | В плане нет helper'а H1 (`yk_city_get_h1`) и проверки «есть ли данные для local»; прямое переключение `single-yc_city.php` затронет **все 20 городов**, пока партиалы ещё не готовы | helper'ы вынести в отдельный шаг 3-03 (без изменения вывода). Переключение `single` делать **canary-образом**: новый рендер — только для Москвы, остальные 19 — legacy; переключение — после готовности партиалов (отдельный шаг 3-05) |
| Шаг 3 — партиалы 1,3,4,5,6,7,10 | В плане не сказано, что `id="calc"`/`id="steps"` задаются в партиалах; `content-zone.php` создаётся только в шаге 6 | id задать сразу в партиалах `calculator.php` (`#calc`) и `steps.php` (`#steps`). `content-zone.php` можно создать в том же шаге 3-04 (пустой вывод при пустом `post_content`) |
| Шаг 4 — калькулятор | Всё верно; важно: предупреждение — строго до `[yandex_calc]`; CTA плагина и `yk_cta_button` неактивны | без изменений; проверить отсутствие «₽/час» в тексте и порядок в HTML |
| Шаг 5 — FAQ | Ок; локальные пары ACF — пустые | без изменений |
| Шаг 6 — контент-зона 6b | Не сказано про контекст `the_content()` (глобальный `$post`); порядок — после steps, до audience | уточнить: в `content-zone.php` использовать `the_content()` в контексте текущего `$post` (цикл/`setup_postdata` не нужен при singular, но проверить); блоки — только статические |
| Шаг 7 — 8A/8B | Ранее зависел от решения по 8A; теперь решение принято (`city_local_requirements`) | Распределить: поле — 3-01; заполнение — 3-02; вывод `local.php` (8A + 8B + скрытие при пустых данных) — 3-04; отдельный «шаг 7» как решение больше не нужен |
| Шаг 8 — CSS-компоненты | Один большой шаг; в preview нет секционных классов | Разделить на 3-06 (базовые из preview: btn/cta/badge/chip/callout/card/list/faq/section-head/icon) и 3-07 (секционные по спеке + scoped bridge `.yk-cta-btn`) |
| Шаг 9 — приёмочная проверка | Ок; не хватало явной проверки «19 городов не изменились / 200» | Включить в приёмку и в canary-шаг |
| (отсутствовал) | Изменение CTA-подписи/иконки | Вынести в **отдельную задачу 3-09** (по согласованию; затрагивает 5 страниц + 20 городов) |
| (отсутствовал) | Проверка helper'ов до переключения | В 3-03 — проверка через WP-CLI/PHP: H1 для Москвы и для города без ACF |
| (общее) | Риск «сломать 20 городов» | Canary-переключение (только Москва) + сохранение `page-templates/page-city.php` без изменений до приёмки |

**Прочие проверки плана:**
- **Пропущенных зависимостей** после уточнений не остаётся: ACF-поле → данные → helper'ы → партиалы/секции → canary-переключение → CSS → контент-зона → CTA (отдельно) → приёмка.
- **Повторяющихся действий** нет (шаги 3-04 и 3-05 разделены: «файлы» и «включение»).
- **Противоречий с ARCHITECTURE_SPEC:** нет — порядок секций §6.1, гибрид (PHP-секции + ACF + Kadence в `post_content`), `post_content` — только статические блоки, CTA через шорткод; `single` — тонкий каркас.
- **Преждевременных изменений** не будет: title/Description/JobPosting/noindex/крошки/`yk_city_wp_title` — не трогаем (этап 5); legacy-файлы не удаляем; `inc/affiliate.php` не меняем (кроме отдельной задачи 3-09).

---

## 3. Файлы, которые потребуется изменить на следующих этапах

| Файл / объект | Изменение | Задача |
|---|---|---|
| `inc/acf-schema.php` | В `group_yk_city_local` первым полем — `city_local_requirements` (wysiwyg, ключ `field_yk_city_local_requirements`); актуализировать инструкцию `h1_title` | 3-01 |
| БД: поля ACF Москвы (ID 13) | `city_name_prepositional` = «Москве»; `city_intro` = лид из черновика (блок 1); `city_local_requirements` = HTML текста 8A (из черновика 1.2); `h1_title` — пусто; `city_data_verified` — false; переключатели — true | 3-02 |
| `inc/template-tags.php` | Реализовать: `yk_city_field()`, `yk_city_prepositional()`, `yk_city_get_h1()`, `yk_parse_lines()`, `yk_city_local_requirements()`, `yk_city_has_local_data()` | 3-03 |
| `functions.php` | Только добавить `require_once` для `inc/template-tags.php` и `inc/sections.php` (легаси-хуки/фильтры не трогать) | 3-03 / 3-04 |
| `inc/sections.php` | Реестр секций, фиксированный порядок (ARCHITECTURE §6.1), проверка `section_*` (ACF-безопасно, default 1), условия вывода (`content_zone` — не пуст; `local` — есть 8A или 8B), `yk_render_city_sections()` | 3-04 |
| `template-parts/city/hero.php` | H1 через `yk_city_get_h1()` (`<h1 class="yk-hero__title">`), eyebrow, лид (`city_intro`), чипы, кнопки-якоря `#calc`/`#steps`, `.yk-media` заглушка или `city_hero_image` | 3-04 |
| `template-parts/city/calculator.php` | Предупреждение **до** `[yandex_calc city="Москва"]`; «Как считается»; «Что не входит в расчёт»; «От чего зависит расчёт»; источник ставок; дисклеймер; CTA + мобильный дубль; `id="calc"` | 3-04 |
| `template-parts/city/formats.php` | 3 карточки + скидки + ссылка на `#calc` (тексты черновика 1.2; без числовых ставок) | 3-04 |
| `template-parts/city/how-work.php` | 4 шага + подпись + определение слота | 3-04 |
| `template-parts/city/conditions.php` | 5 H3-панелей + Callout «Перед стартом» | 3-04 |
| `template-parts/city/steps.php` | 4 шага + callout + CTA `[yk_cta_button text="Оставить заявку" size="large"]`; `id="steps"` | 3-04 |
| `template-parts/city/audience.php` | H3 «Подработка…», H3 «Другие ситуации», 5 сценариев, блок «Скорее не подойдёт» | 3-04 |
| `template-parts/city/local.php` | 8A: `yk_city_local_requirements()` (если не пуст); 8B: поля `city_features`, `popular_areas`, `transport_features`, `local_examples`, локальные FAQ (если заполнены); пустые не выводить | 3-04 |
| `template-parts/city/faq.php` | Общий массив 11 вопросов + локальные пары; `<details>/<summary>` | 3-04 |
| `template-parts/city/final-cta.php` | H2, текст, `[yk_cta_button text="Оставить заявку" size="large"]`, дисклеймер | 3-04 |
| `template-parts/city/content-zone.php` | **Новый файл** (отсутствует): `the_content()` для `post_content` (Kadence Blocks) | 3-04 |
| `single-yc_city.php` | Canary-переключение: для Москвы — новый поток (`get_header` → `yk_city_breadcrumbs()` → `yk_render_city_sections()` → `get_footer`), для остальных 19 — прежний `require page-city.php` | 3-05 |
| `assets/css/main.css` | Перенос базовых компонентов из `design-preview` (`yk-btn`, `yk-cta`, `yk-badge`, `yk-chip`, `yk-callout`, `yk-card`, `yk-list`, `yk-faq`, `yk-section-head`, `yk-icon`); затем секционные стили по спеке; scoped bridge `.yk-scope .yk-cta-btn`; `.yk-cta-icon svg`; временное скрытие `.yk-scope .yk-cta-note` | 3-06 / 3-07 |
| БД: `post_content` Москвы | Наполнить блоками Kadence (текст 6b из черновика 1.2; только статические блоки; CTA — Shortcode) | 3-08 |
| `inc/affiliate.php` | **Отдельная согласуемая задача:** текст `.yk-cta-note` → нейтральный; 🚀 → inline SVG | 3-09 |
| **Не менять** | `page-templates/page-city.php`, `archive-yc_city.php`, `includes/content-pages.php`, `inc/post-types.php`, `inc/assets.php`, `inc/{setup,calculator,seo}.php`, `page-templates/page-calculator.php`, `conversion.css`, `calculator.js`, `main.js`, плагины, Rank Math/SEO-опции, `tools/*` | — |

---

## 4. Риски и способы их предотвращения

| ID | Риск | Как предотвращаем | Проверка |
|---|---|---|---|
| R-01 | Замена `single-yc_city.php` «для всех» ломает 19 городов (у них нет ACF-данных и контента) | Canary: новый рендер только для Москвы; `page-city.php` не трогаем; остальные 19 работают как прежде | 20 городов → 200; на 19 — прежний HTML (наличие `yc-hero`/легаси-классов); Москва — новый |
| R-02 | Второй H1 (например, `the_title()` в шаблоне или заголовок Kadence) | Новый шаблон не вызывает `the_title()`; H1 — только в hero-partial; Kadence заголовок не выводит (проверено — сейчас один H1 из `page-city.php`) | `count(<h1>) === 1` на Москве; текст H1 = утверждённый |
| R-03 | Пустые ACF-поля у Москвы/других городов ломают вывод | Все чтения — через helper с `function_exists('get_field')` и `''`-fallback; H1 — формула/`post_title` | Москва: H1 верный; город без ACF: fallback-формула, страница 200 |
| R-04 | ACF деактивирован/отсутствует | `function_exists` в helper'ах и в `acf-schema.php`; секции работают на дефолтах (переключатели = true), 8A/8B скрыты | Проверка кода/логики; отсутствие фаталов |
| R-05 | WYSIWYG-контент 8A содержит H1/скрипты/битые теги | Инструкция «не вставлять H1»; вывод `wp_kses_post()`; проверка HTML | `grep '<h1'` в значении 8A — пусто; вывод без script |
| R-06 | Пустая секция 8A/8B выводится «пустой рамкой» | `yk_city_has_local_data()`: нет 8A и нет 8B → секция `local` не выводится; отдельный блок 8A — только при непустом поле; 8B — при непустых списках | Проверка с пустыми полями (сейчас) — блока нет; после заполнения 8A — есть |
| R-07 | Конфликт CSS: `.yk-breadcrumbs` уже в `conversion.css`; `.yk-cta-*` legacy; `.yk-calc-*` старого калькулятора | Не трогать `#calc-yandex-eda`; scoped bridge `.yk-scope .yk-cta-btn`; `.yk-calc-section`/`.yk-calc-shell` — новые имена; `.yk-breadcrumbs` — либо аккуратно переопределить под текущую разметку, либо не трогать | Визуальная проверка; grep селекторов; отсутствие `!important` |
| R-08 | Изменение `[yk_cta_button]` затронет все страницы (5 страниц + 20 городов) | Отдельная задача (3-09) с проверкой всех затронутых страниц; до неё — не редактировать `inc/affiliate.php`, скрывать `.yk-cta-note` в `.yk-scope` | После задачи — все 20 городов и 5 страниц: CTA на месте, при пустом URL — `<span>` без `href` |
| R-09 | `the_content()` в `content-zone.php` вне контекста / двойная фильтрация | Вызывать в контексте текущего `$post`; не оборачивать в `apply_filters('the_content')`; проверить вывод | Блоки 6b видны; нет H1 в контенте; CTA — из Shortcode |
| R-10 | Случайно задеть SEO (`yk_city_wp_title`, JobPosting, Description, noindex) при правках `functions.php` | В `functions.php` только `require_once`; правки — в новых модулях; список запрещённого — §3 | Diff: нет изменений в SEO-функциях; `pre_get_document_title` и JSON-LD на месте |
| R-11 | Правка `acf-schema.php` ломает существующие поля | Вставляем новый элемент массива, не меняя существующие; ключи уникальны; проверка `acf_get_field_groups/acf_get_fields` | 4 группы / 25 полей; старые 24 на месте; значения Москвы сохранились |
| R-12 | Opcache/кэш после редактирования PHP/CSS | Проверка синтаксиса (`php -l`), жёсткое обновление, проверка ответа HTTP; при необходимости — сброс кэша/opcache | HTTP 200 и актуальная разметка |
| R-13 | Случайное удаление legacy до готовности нового шаблона | Legacy-файлы не трогаем; удаление — отдельным этапом после приёмки | Diff файлов |

---

## 5. Уточнённая последовательность сборки (небольшие задачи)

> Каждая задача — самостоятельная, с проверкой и возможностью отката (git/LC-снимок/бэкап файла). Порядок обязателен: каждая следующая опирается на предыдущую.

### 3-01. ACF: поле `city_local_requirements`
- **Что:** в `group_yk_city_local` первым элементом `fields` добавить поле (см. §2.1); актуализировать инструкцию `h1_title` (опционально).
- **Файлы:** `inc/acf-schema.php` (только этот).
- **Зависимости:** нет.
- **Проверка:** `php -l`; `acf_get_field_groups(['post_type'=>'yc_city'])` — 4 группы; `acf_get_fields('group_yk_city_local')` — 11 полей (10 старых + новое); в админке города поле видно; фронт не изменился (legacy-шаблон его не читает).
- **Откат:** убрать добавленный элемент массива.

### 3-02. Данные ACF для Москвы
- **Что:** через админку/CLI заполнить у Москвы (ID 13): `city_name_prepositional` = «Москве»; `city_intro` = лид из черновика (блок 1: «Три формата доставки — пеший, на велосипеде или самокате, на автомобиле. Посчитайте ориентировочный доход за условные 4 недели и посмотрите, что нужно, чтобы начать.»); `city_local_requirements` = HTML блока 8A из черновика 1.2 (H2 + H3 + абзацы/списки; без H1). `h1_title` — пусто; `city_data_verified` — false; переключатели — true.
- **Файлы:** нет (данные БД).
- **Зависимости:** 3-01.
- **Проверка:** `get_fields(13)` содержит значения; поле 8A — непустое, без `<h1`; фронт Москвы пока прежний (legacy).
- **Откат:** вернуть пустые значения (сохранить исходные в отчёте).

### 3-03. Helpers в `inc/template-tags.php`
- **Что:** `yk_city_field( $name, $post_id = null, $default = '' )` (безопасное чтение ACF), `yk_city_prepositional( $post_id )`, `yk_city_get_h1( $post_id )` (см. §2.2), `yk_parse_lines( $text )`, `yk_city_local_requirements( $post_id )`, `yk_city_has_local_data( $post_id )`. Подключить `require_once` в `functions.php`.
- **Файлы:** `inc/template-tags.php`, `functions.php` (1 строка).
- **Зависимости:** 3-01 (для проверки поля), 3-02 (для данных Москвы).
- **Проверка:** `php -l`; CLI-вызовы: `yk_city_get_h1(13)` → «Работа курьером в Яндекс Еде в Москве»; `yk_city_get_h1(<город без ACF>)` → fallback; `yk_city_has_local_data(13)` → `true` (8A заполнен); `yk_city_local_requirements(13)` начинается с `<h2`; HTTP страницы 200, разметка не менялась (helper'ы ещё не используются шаблоном).
- **Откат:** удалить функции и строку `require_once`.

### 3-04. Партиалы и реестр секций (файлы, без переключения вывода)
- **Что:** реализовать `inc/sections.php` (порядок: hero → calculator → formats → how_work → conditions → steps → content_zone → audience → local → faq → final_cta; переключатели `section_*` с default 1; `content_zone` — если `post_content` не пуст; `local` — если `yk_city_has_local_data()`); реализовать 11 partials (`hero`, `calculator`, `formats`, `how-work`, `conditions`, `steps`, `audience`, `local`, `faq`, `final-cta`, новый `content-zone`). Тексты — из черновика 1.2; в `calculator.php` — предупреждение до `[yandex_calc]`, `id="calc"`; в `steps.php` — `id="steps"`; H1 — только в hero.
- **Файлы:** `inc/sections.php`, `functions.php` (+require_once), 11 файлов `template-parts/city/*.php`.
- **Зависимости:** 3-03.
- **Проверка:** `php -l`; CLI-рендер каждого partial для Москвы с `setup_postdata` (непустой вывод, ожидаемые H2/маркеры, в hero — ровно один `<h1>`); текущий сайт не изменился (single ещё legacy; `sections.php` подключён, но не вызывается).
- **Откат:** вернуть partials-заглушки / убрать require.

### 3-05. Canary-включение нового шаблона для Москвы
- **Что:** `single-yc_city.php`: если текущий `yc_city` — Москва (`$post->post_name === 'moskva'`), выводить новый поток: `get_header()` → `yk_city_breadcrumbs()` → `<main class="site-main"><div class="yk-scope">…` → `yk_render_city_sections( $post )` → `get_footer()`; иначе — прежний `require page-templates/page-city.php`.
- **Файлы:** `single-yc_city.php` (единственный).
- **Зависимости:** 3-04.
- **Проверка:** Москва 200 + новый порядок секций (11), `count(<h1>) === 1` и текст = «Работа курьером в Яндекс Еде в Москве», `#calc`/`#steps` в HTML, предупреждение до `#calc-yandex-eda`, CTA неактивны; остальные 19 городов — 200 и прежняя разметка (`yc-hero`); PHP error.log без новых ошибок.
- **Откат:** одна правка — вернуть `require page-city.php`.

### 3-06. CSS: базовые компоненты из `design-preview` → `main.css`
- **Что:** перенести из preview (сверяя с токенами `main.css`): `.yk-btn` (+моды), `.yk-cta`/`.yk-cta__note`, `.yk-badge`, `.yk-chip`, `.yk-callout` (+моды), `.yk-card` (+моды), `.yk-list` (+моды), `.yk-faq`, `.yk-section-head`, `.yk-icon` (по необходимости). Токены `:root` не дублировать (уже в `main.css`). Формы (`.yk-field` и т.п.) не переносить — в прототипе форм нет.
- **Файлы:** `assets/css/main.css` (один).
- **Зависимости:** нет (можно до/после 3-05; для визуальной проверки — после).
- **Проверка:** CSS-синтаксис (парсер/браузер), `main.css` 200, отсутствие `!important`; на legacy-страницах ничего не изменилось (классы новые не используются); `#calc-yandex-eda` не затронут.

### 3-07. CSS: секционные стили по `DESIGN_SYSTEM_SPEC` + bridge
- **Что:** `.yk-hero…`, `.yk-calc-section/.yk-calc-shell/.yk-calc-note`, `.yk-formats/.yk-format-card`, `.yk-conditions/.yk-cond-panel`, `.yk-steps-section/.yk-steps`, `.yk-audience/.yk-aud-tile`, `.yk-local`, `.yk-final`, `.yk-related`, `.yk-media`; при необходимости — актуализировать `.yk-breadcrumbs` (не ломая legacy); **scoped bridge** для CTA-шорткода: `.yk-scope .yk-cta-btn {…}`, `.yk-scope .yk-cta-icon svg {width:20px;height:20px;display:block}`; временно `.yk-scope .yk-cta-note { display:none; }` до задачи 3-09.
- **Файлы:** `assets/css/main.css` (один).
- **Зависимости:** 3-05 (разметка), 3-06.
- **Проверка:** визуально desktop/mobile (320/768/1024/1280), отсутствие горизонтального скролла, контраст по спеке; CTA-кнопки в прототипе стилизованы, но вне `.yk-scope` вид CTA не изменился; `#calc-yandex-eda` внутренности не затронуты; grep: нет `!important`, нет селекторов внутри `#calc-yandex-eda`.

### 3-08. Контент-зона 6b (Kadence Blocks)
- **Что:** наполнить `post_content` Москвы блоками Kadence (Row Layout + Column, Advanced Heading, Info Box/List Item, Shortcode для CTA, если нужен) текстом блока 6b из черновика 1.2: «Самозанятость, служба или парк», «Стабильный доход», «Слоты новичка», «Как проверить расчёт», объединённый чек-лист. Только статические блоки; H1 не использовать; CTA — только `[yk_cta_button]` в блоке Shortcode.
- **Файлы:** БД (`post_content` Москвы); `content-zone.php` уже создан в 3-04.
- **Зависимости:** 3-05 (вывод уже включён).
- **Проверка:** блок 6b появляется между «Как начать» и «Кому подойдёт»; в HTML — `kb-row-layout`/`kb-...` классы; нет `<h1>` в контенте; при пустом `post_content` (другой город) секция не выводится; CSS/JS Kadence Blocks подключаются.
- **Откат:** сохранить пустой `post_content`/бэкап записи.

### 3-09. CTA: нейтральная подпись + SVG (ОТДЕЛЬНАЯ согласуемая задача)
- **Что:** в `inc/affiliate.php`, `yk_cta_button_shortcode`: заменить текст `.yk-cta-note` на согласованный нейтральный (предложение — «Переход на страницу партнёрской программы»); заменить `<span class="yk-cta-icon">🚀</span>` на inline-SVG (стрелка, `aria-hidden="true"`, `currentColor`) в обеих ветках; убрать временное скрытие `.yk-scope .yk-cta-note` из CSS (3-07) и при необходимости добавить `.yk-cta-icon svg`-правило.
- **Файлы:** `inc/affiliate.php` (+ правка в `main.css` по скрытию/иконке).
- **Зависимости:** отдельное решение владельца; можно выполнять до/после 3-10.
- **Проверка:** страницы 8–12 и все 20 городов: CTA на месте; текст нейтральный; 🚀 отсутствует; при пустом URL — `<span … aria-disabled="true">` без `<a>`/`href`; при валидном URL (фильтр `yk_affiliate_url` в памяти) — `<a href rel="nofollow sponsored noopener" target="_blank">`.
- **Откат:** вернуть прежний текст/иконку.

### 3-10. Приёмочная проверка прототипа (в объёме ЭТАПА 3)
- **Что:** сводный чек-лист (см. §7) + отчёт; решение о раскатке на остальные 19 городов — отдельно (не в 3-10).
- **Файлы:** без изменений.
- **Зависимости:** 3-01…3-08 (3-09 — если согласована).
- **Проверка:** все пункты §7; фиксация в отчёте этапа.

---

## 6. Рекомендуемое первое реализационное задание

### Задача 3-01 — Добавить ACF-поле `city_local_requirements` (WYSIWYG) в группу «Город: Локальная информация»

**Почему именно она первая [Р]:**
- минимальный риск: добавляется одно поле в локальную ACF-группу; фронт не меняется (legacy-шаблон поле не читает), существующие поля и данные не затрагиваются;
- разблокирует всё остальное: 3-02 (заполнение 8A), 3-03 (helper `yk_city_local_requirements()`), 3-04 (`local.php`);
- легко откатывается (один файл, одна вставка).

**Что сделать:**
1. Сделать резервную копию `inc/acf-schema.php` (например, `%TEMP%`/бэкап-папка; в проект лишних файлов не класть).
2. В `group_yk_city_local` (строки 248–368), в массиве `'fields' => array(` (строка 261), **первым элементом** вставить блок поля:

```php
array(
    'key'           => 'field_yk_city_local_requirements',
    'label'         => 'Особенности Москвы: основной текст (блок 8A)',
    'name'          => 'city_local_requirements',
    'type'          => 'wysiwyg',
    'instructions'  => 'Редакционный текст блока «Особенности работы курьером в Москве»: абзацы, списки, заголовки H2/H3. Не вставляйте H1. Если поле пустое — блок не выводится.',
    'required'      => 0,
    'default_value' => '',
    'tabs'          => 'all',
    'toolbar'       => 'full',
    'media_upload'  => 0,
    'delay'         => 0,
),
```

3. (Опционально, в этом же файле) актуализировать инструкцию поля `h1_title` (строка 392): «…Если пусто — используется заголовок по формуле шаблона (см. шаблон города)». Структуру/ключ/тип поля не менять.
4. Ничего больше не менять: другие группы, `location`, `acf/init`, guard — как есть.

**Ожидаемый результат:** в админке города в группе «Город: Локальная информация» появилось поле WYSIWYG; фронтенд и данные не изменились.

---

## 7. Проверки после первого задания

| № | Проверка | Как | Ожидаемо |
|---|---|---|---|
| 1 | Синтаксис PHP | `php -l inc/acf-schema.php` | No syntax errors |
| 2 | Структура ACF не сломана | `acf_get_field_groups(['post_type'=>'yc_city'])` | 4 группы: `group_yk_city_main`, `group_yk_city_sections`, `group_yk_city_local`, `group_yk_city_seo` |
| 3 | Поля группы local | `acf_get_fields('group_yk_city_local')` | 11 полей: новое `city_local_requirements` (key `field_yk_city_local_requirements`, type `wysiwyg`) + прежние 10 без изменений (имена/типы/ключи) |
| 4 | Значение нового поля у Москвы | `get_field('city_local_requirements', 13)` | пусто (`false`/`''`) — фронт не меняется |
| 5 | Существующие данные не изменились | сравнить `get_fields(13)` до/после | прежние 24 значения те же (пустые/`true`/`false`) |
| 6 | Админка | открыть редактор города в админке | поле отображается с визуальным редактором, инструкция видна |
| 7 | Страница Москвы | `curl`/браузер → `/rabota-kurerom/moskva/` | 200; HTML не изменился по структуре (legacy-разметка, 1 H1 «Москва», `yc-hero` на месте) |
| 8 | Остальные города | HTTP-проверка всех 20 URL | 20/20 → 200 |
| 9 | Логи | `logs/php/error.log` (хвост) | нет новых ошибок, связанных с темой/ACF |
| 10 | Периметр изменений | diff/по датам изменения файлов | изменён только `inc/acf-schema.php` (и бэкап вне проекта); БД/настройки не тронуты |

**Откат:** вернуть `inc/acf-schema.php` из резервной копии; БД не затрагивалась (ACF local fields не создают записей в БД до сохранения значений; при желании — проверить `acf-field-group`/`acf-field` = 0).

---

## 8. Вопросы, требующие дополнительного решения владельца

1. **CTA-задача (3-09):** утвердить нейтральную подпись `.yk-cta-note` (предложение: «Переход на страницу партнёрской программы»; альтернативы — §2.4) и замену 🚀 на inline-SVG; подтвердить, что изменение общего шорткода (затрагивает 5 общих страниц + 20 городов) выполняется отдельной задачей. До неё — скрывать `.yk-cta-note` в `.yk-scope`?
2. **Canary-подход:** подтвердить, что на время прототипа новый шаблон применяется только к Москве (остальные 19 городов — на прежнем `page-city.php`), а переключение остальных — после приёмки (отдельным решением).
3. **H1-fallback для городов без `city_name_prepositional`:** утвердить формулу «Работа курьером в Яндекс Еде в городе {post_title}» (или предложить другой вариант). Для Москвы формула «Работа курьером в Яндекс Еде в {предложный}» даёт утверждённый H1 при `city_name_prepositional = «Москве»`.
4. **8A в WYSIWYG:** подтвердить, что заголовок H2 «Особенности работы курьером в Москве» хранится прямо в поле `city_local_requirements` (шаблон свой H2 не добавляет) и что `media_upload = 0` (без вставки изображений в текст) — приемлемо.
5. **Скрытие `.yk-cta-note` в прототипе:** подтвердить временное `display:none` внутри `.yk-scope` до CTA-задачи (чтобы в прототипе не было неподтверждённой фразы «первый слот уже на этой неделе»).

*Остальные решения (8A-поле, H1-формула для Москвы, CSS в main.css, запрет изменений SEO, нейтральная CTA) уже приняты в задании этапа 3.0 и вопросов не требуют.*

---

**Статус:** технический анализ решений и уточнённый план подготовлены (ред. 1.0). Файлы проекта и БД не изменялись; реализация не начиналась.
