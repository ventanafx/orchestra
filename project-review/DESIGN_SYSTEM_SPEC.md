# DESIGN_SYSTEM_SPEC.md — дизайн-система ya-kurier

**Этап 6 (аудит и проектирование). Редакция 1.0 → 1.1 (синхронизация 3-04.6.1.1).**
Рабочие документы проекта: `ARCHITECTURE_SPEC.md` (ред. 2.1), `ROADMAP_COURIER_SITE.md`.
Статус: спецификация подготовлена; **код, CSS, PHP, ACF, калькулятор, настройки и БД не изменялись**.

**Обновление 3-04.6.1.1 (19.12.2026):** §6–§8 синхронизированы с фактической HTML-разметкой 11 partials `template-parts/city/*.php` (аудит `STAGE3_04_6_1_DESIGN_SYSTEM_SYNC_AUDIT.md`, решения Q1–Q14). §1–§5 — исторический снимок этапа 6 (аудит существующих стилей на тот момент) и не переписывались. **CSS секций и компонентов ещё не реализован:** описанные ниже классы существуют в PHP-разметке (часть — только в `design-preview`), см. §6.1.

---

## 1. Аудит существующих стилей и файлов (фактическое состояние)

### 1.1 Файлы темы, имеющие отношение к оформлению

| Файл | Размер | Факт |
|---|---|---|
| `style.css` | 1069 Б (13 строк) | Только заголовок темы WordPress. **CSS-правил нет.** Подключается через хэндл `chld_thm_cfg_child` (блок Child Theme Configurator в `functions.php`) |
| `assets/css/conversion.css` | 9379 Б (463 строки) | **Единственный файл с реальными правилами.** Хэндл `yk-conversion-css`, подключается на всех страницах |
| `assets/css/main.css` | 273 Б | Заготовка этапа 2: только комментарий, **правил нет.** Хэндл `yk-main-css`, зависит от `yk-conversion-css` (загружается после) |
| `assets/js/calculator.js` | 2557 Б | Легаси-скрипт собственного калькулятора (для шорткода `[yk_city_calculator]`). Плагинным калькулятором `[yandex_calc]` **не используется**, но всё ещё подключается на всех страницах (`yk-calculator-js`, footer) |
| `assets/js/main.js` | 206 Б | Заготовка этапа 2: комментарий, кода нет. Хэндл `yk-main-js`, footer |
| `inc/assets.php` | 1359 Б | `yk_enqueue_assets()` на `wp_enqueue_scripts`: `yk-conversion-css` → `yk-main-css` (deps) → `yk-calculator-js` → `yk-main-js`. Подключён в `functions.php` |
| `inc/setup.php`, `inc/sections.php`, `inc/template-tags.php` | 444/446/378 Б | Пустые заготовки (PHPDoc + ABSPATH). **Не подключены** |
| `inc/acf-schema.php`, `inc/affiliate.php`, `inc/post-types.php` | 22169/8270/3476 Б | Подключены; к оформлению не относятся: ACF-поля (4 группы, 24 поля), Workle-CTA (`[yk_cta_button]`), CPT/таксономия |
| `template-parts/city/*.php` (10 файлов) | 216–240 Б | Пустые заглушки секций. **Не используются** текущим выводом |
| `single-yc_city.php` | 252 Б | Делегирует рендер в `page-templates/page-city.php` |
| `page-templates/page-city.php` | 16633 Б | **Действующий шаблон города** (весь вывод секций зашит в PHP) |
| `page-templates/page-calculator.php` | 4341 Б | Шаблон страницы «Зарплата» |
| `archive-yc_city.php` | 3403 Б | Действующий шаблон архива `/rabota-kurerom/` |
| `includes/content-pages.php` | 24702 Б | Хранит контент страниц (HTML-строки) для автогенерации/обновления; в БД уже сохранён |

Удаления/перемещения файлов на этапе реализации дизайна не планируются без отдельного согласования.

### 1.2 Что реально подключается на городской странице (проверено HTTP)

Внешние `<link rel="stylesheet">` в порядке вывода (10 шт.):

1. `kadence-global-css` — `themes/kadence/assets/css/global.min.css`
2. `kadence-header-css`
3. `kadence-content-css`
4. `kadence-footer-css`
5. `kadence-rankmath-css`
6. `chld_thm_cfg_child-css` — `kadence-child/style.css`
7. `yk-conversion-css` — `assets/css/conversion.css`
8. `yk-main-css` — `assets/css/main.css`
9. `kadence-related-posts-css`
10. `kad-splide-css` (`kadence-splide.min.css`)

Инлайн-стили: `wp-block-library-inline-css`, `classic-theme-styles-inline-css`, `global-styles-inline-css`, `kadence-global-inline-css` (переменные `--global-*`), `kadence-blocks-global-variables-inline-css`, `kadence_blocks_palette_css`, `wp-emoji-styles-inline-css`, `wp-img-auto-sizes-contain-inline-css`.
Плагин калькулятора выводит **инлайн** `<style>` (внутри контента, ограничен `#calc-yandex-eda`).

`body`-классы города: `yc_city-template-default single single-yc_city postid-13 … wp-theme-kadence wp-child-theme-kadence-child … content-title-style-normal content-width-normal content-style-boxed content-vertical-padding-show non-transparent-header mobile-non-transparent-header`.

### 1.3 Фактические настройки Kadence (значения по умолчанию, кастомайзер не настроен)

Переменные `--global-*` из `kadence-global-inline-css`:

| Переменная | Значение |
|---|---|
| `--global-palette1` (акцент/ссылки/кнопки) | `#2B6CB0` (синий) |
| `--global-palette2` | `#215387` |
| `--global-palette3` (заголовки) | `#1A202C` |
| `--global-palette4` | `#2D3748` |
| `--global-palette5` | `#4A5568` |
| `--global-palette6` | `#718096` |
| `--global-palette7` | `#EDF2F7` |
| `--global-palette8` | `#F7FAFC` |
| `--global-palette9` (белый) | `#ffffff` |
| `--global-body-font-family` | системный стек (`-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, …`) |
| `--global-heading-font-family` | `inherit` |
| `--global-content-width` | `1290px` |
| `--global-content-narrow-width` | `842px` |
| `--global-content-edge-padding` | `1.5rem` |
| `--global-content-boxed-padding` | `2rem` |

Следствие: **базовая палитра сайта сейчас синяя** (`#2B6CB0`), фон страницы — белый (`palette9`), типографика — системный шрифт. Это расходится с выбранным направлением (кремовый/жёлтый/графит). См. §10 и §12.


### 1.4 Что уже есть в `conversion.css` (инвентарь правил)

Покрытые классы:

- CTA: `.yk-cta-wrap`, `.yk-cta-btn`, `.yk-cta-btn:hover`, `.yk-cta-btn.yk-cta-secondary`, `.yk-cta-icon`, `.yk-cta-arrow`, `.yk-cta-note`
- Триггеры: `.yk-hero-triggers`, `.yk-trigger`
- Hero (город/главная): `.yc-hero` (в т.ч. `display:flex` ≥768), `.yc-hero-content h2.yc-hero-heading`, `.yc-hero-description`, `.yc-hero-actions`, `.yc-hero-image`
- Контейнер/заголовки секций: `.yc-section-inner` (max-width 1080px, padding 0 20px), `.yc-section-title` (margin 48px 0 28px, по центру), `.yc-subtitle`
- Тарифы: `.yc-tariff-grid`, `.yc-tariff-card` (+`--stable`, `--dynamic`, `:hover`), `.yc-tariff-title`, `.yc-tariff-desc`, `.yc-tariff-price`, `.yc-tariff-value`, `.yc-tariff-unit`
- Требования: `.yc-requirements-grid`, `.yc-req-card`, `.yc-req-icon`, `.yc-req-title`, `.yc-req-list`, `.yc-req-list li::before`
- Шаги: `.yc-steps-grid`, `.yc-step`, `.yc-step-number`, `.yc-step-title`, `.yc-step-desc`, `.yc-step-cta`
- Легаси-калькулятор (не используется): `.yk-calculator-wrap`, `.yk-calculator`, `.yk-calc-*`
- Связанные города: `.yc-related-grid`, `.yc-related-item`, `:hover`
- Финальный CTA: `.yc-final-box`, `.yc-final-title`, `.yc-final-desc`, `.yc-final-disclaimer`
- Хлебные крошки: `.yk-breadcrumbs`, `.yk-breadcrumbs a`

Ключевые свойства: жёлтый `#FFD700`, синий `#1a73e8`, **белый текст на жёлтом**, карточки `#fff` / `border #e5e5e5` / radius 12px, hover `translateY(-4px)` + тень, `.yc-hero` с `linear-gradient(135deg, #FFFAF5, #FFF7E6)`. Медиа-запросы: только `min-width:768px` (герой, тарифы, требования, шаги, легаси-калькулятор).

### 1.5 Классы, используемые в разметке, но БЕЗ каких-либо правил (пробелы)

| Классы | Где используются | Состояние |
|---|---|---|
| `.yk-cta-btn--disabled` | `inc/affiliate.php:240` (неактивная CTA `<span aria-disabled="true">`) | **Стиля нет** — неактивная кнопка выглядит как активная (жёлтая, белый текст, `cursor:pointer`, hover-сдвиг) |
| `.yk-cta-large`, `.yk-cta-medium`, `.yk-cta-small` | `inc/affiliate.php:228` (обёртка `.yk-cta-wrap`) | Стиля нет — размеры кнопок не реализованы |
| `.yc-archive`, `.yc-archive-header`, `.yc-archive-title`, `.yc-archive-subtitle`, `.yc-archive-content`, `.yc-archive-cta`, `.yc-region-block`, `.yc-region-title` | `archive-yc_city.php` | **Стиля нет** — архив без оформления (кроме `.yc-section-inner` и `.yc-related-*`) |
| `.yc-home-lead`, `.yc-home-h1`, `.yc-home-why`, `.yc-home-cities`, `.yc-home-steps`, `.yc-home-faq`, `.yc-hero-home` | главная (`post_content` ID 8) | Стиля нет |
| `.lc-spoiler`, `.lc-spoiler__items`, `.lc-spoiler-item`, `__header`, `__title`, `__text` | FAQ в `page-city.php` и главной | **Стиля нет нигде** (ни в теме, ни в плагинах). Плюс текст частично испорчен (потеряны первые буквы: «асто задаваемые вопросы») |
| `.yk-sc` | обёртка шорткодов в контенте страниц | Стиля нет |
| `.yc-calculator-page`, `.yc-calc-intro` | `page-templates/page-calculator.php`, контент «Зарплата» | Стиля нет |

### 1.6 Собственные стили калькулятора (НЕ трогать)

Плагин `kurier-calculator` выводит инлайн-CSS, **полностью изолированный идентификатором `#calc-yandex-eda`** (ID-селекторы перекрывают классовые правила темы):

- Переменные внутри `#calc-yandex-eda`: `--fs-title:36px`, `--fs-label:18px`, `--fs-income:90px`, `--fs-explan:14px`, `--fs-dropdown-options:16px`, `--border-radius:20px`, `--color-bg:#fff`, `--color-text:#230F0A`, `--color-surface:#F5F0EB`, `--color-white:#FFFAF5`, `--color-accent:#FFDE40`; `max-width:920px; margin:0 auto`.
- Шрифты: `'YS Text'`, `'YS Geo'` (файлы не подключены → фактически `'Helvetica Neue', Arial, sans-serif`).
- Блоки: `.calculator__wrapper` (grid `1fr 1fr`, areas `"income btns" "income sliders" "income ref"`), `.income_text_container` (фон `--color-surface`, radius 48px), `#income` (90px), `.dropdown__*`, `.transport-button`, слайдеры, `.refferal-*`, `.note-text`.
- CTA: `.income_text_container .calc-btn` — height 60px, padding 0 48px, radius 60px, фон `--color-accent`, тёмный текст; hover `scale(1.03)`; **при `max-width:820px` — `display:none`** (на мобильных CTA калькулятора скрыт).
- Брейкпоинты плагина: `max-width:820px` и `max-width:480px`.
- `.calc-btn--disabled` — **отдельных правил нет** (наследует вид активной кнопки).
- Имена классов плагина: `calc-btn`, `calc-btn--disabled`, `calc-url`, `calc-yandex-eda` (других нет).

### 1.7 Выводы аудита

1. Реальная стилизация сайта сейчас = `conversion.css` (жёлтый `#FFD700` + синий `#1a73e8`, карточки-«коробки», центрирование) + дефолтная синяя палитра Kadence + инлайн-стили калькулятора.
2. `main.css` и `main.js` — пустые заготовки, готовые стать единым местом новой системы.
3. Часть разметки (архив, главная, FAQ) не оформлена; у неактивных CTA и «размеров» кнопок нет стилей.
4. Калькулятор изолирован ID-селектором — наши токены и классы не могут с ним конфликтовать, если не использовать `#calc-yandex-eda` и не переопределять `--color-*`/`--fs-*` (у нас префикс `--yk-*`).

---

## 2. Концепция визуального направления

**Девиз:** «светлая редакционная витрина с жёлтой кнопкой действия».

- **Фон:** тёплый кремовый (`#FDF7EC`), чередование с более тёплым «песочным» (`#F7EFE1`) для разграничения секций без рамок и теней.
- **Акцент:** жёлтый `#FFD84D` — только для главного действия и ключевых маркеров (цифры шагов, активный таб, маркер списка). Не заливать жёлтым большие площади.
- **Текст:** графит `#1F1B18` для заголовков и основных абзацев; вторичный `#453E38`; приглушённый `#6E655C`.
- **Контрастные блоки:** графитовая плашка (`#201C19`, светлый текст `#FFF9EF`) — только финальный CTA и (по желанию) «шапка» ключевой цифры. Не более 1–2 тёмных блоков на экран.
- **Композиция:** редакционная, не «плиточная». Секции чередуются по ритму: двухколоночный hero (текст + CSS-иллюстрация), широкая карточка калькулятора, горизонтальная лента шагов, двухколоночный «условия + документы», тёмная финальная плашка. Однотипные сетки карточек — точечно (форматы, аудитория), не во всех секциях.
- **Карточки:** белая/кремовая поверхность, тонкая рамка `1px`, радиус **14px** (не «капсулы»), без постоянной тени; тень только на hover/focus (и то лёгкая). Внутри — левое выравнивание, крупные заголовки, аккуратные списки.
- **Типографика как главный носитель стиля:** крупные плотные заголовки (800), короткие лиды, надзаголовки-«eyebrow» прописными с разрядкой, нумерация секций.
- **Чего избегаем:** градиентов (в т.ч. текущий hero-градиент), больших скруглений (48px/60px — только калькулятор, это его собственный стиль), множественных теней, «плавающих» декоративных кругов и волн, анимаций-появлений, эмодзи как основы иконографики в новых секциях (в существующем контенте эмодзи остаются до контент-этапа).
- **Отличимость от Яндекса:** не используем логотипы/фирменные шрифты/фирменные паттерны; жёлтый — собственный токен (`#FFD84D`), а не брендовый; в футере и у CTA — дисклеймер о партнёрской модели (уже есть в шаблоне города, перенесём в компонент).

---

## 3. Палитра (токены `--yk-*`, HEX и назначение)

Все цвета — CSS-переменные в `:root` в начале `main.css`. Префикс `--yk-` исключает пересечения с `--global-*` (Kadence) и `--color-*` (калькулятор).

### 3.1 Поверхности и фон

| Токен | HEX | Назначение |
|---|---|---|
| `--yk-bg` | `#FDF7EC` | Основной фон страницы (кремовый) |
| `--yk-bg-alt` | `#F7EFE1` | Дополнительный фон: чередующиеся секции, шапка таблицы, «песочные» панели |
| `--yk-surface` | `#FFFFFF` | Карточки, поля ввода, всплывающие панели |
| `--yk-surface-tint` | `#FFFDF7` | Тонированная карточка (hero-иллюстрация, карточка с акцентом) |
| `--yk-accent-soft` | `#FFF3C4` | Мягкая жёлтая подложка: бейджи, плашки-триггеры, подсветка активного пункта |
| `--yk-dark` | `#201C19` | Тёмная контрастная плашка (финальный CTA, «цифра-блок») |
| `--yk-dark-2` | `#2B2521` | Второй уровень тёмной поверхности (внутренние карточки на тёмном) |

### 3.2 Текст

| Токен | HEX | Назначение |
|---|---|---|
| `--yk-ink` | `#1F1B18` | Заголовки, основной текст |
| `--yk-ink-2` | `#453E38` | Вторичный текст (абзацы описаний, списки) |
| `--yk-ink-3` | `#6E655C` | Подписи, мета, дисклеймеры |
| `--yk-ink-inverse` | `#FFF9EF` | Текст на тёмном/жёлтом |
| `--yk-ink-inverse-2` | `#CDBFAF` | Вторичный текст на тёмном |

### 3.3 Акцент и состояния

| Токен | HEX | Назначение |
|---|---|---|
| `--yk-accent` | `#FFD84D` | Главная CTA-кнопка **с тёмным текстом** (`--yk-ink`), активные маркеры, цифры шагов |
| `--yk-accent-hover` | `#F0C22F` | Hover главной кнопки / активного элемента |
| `--yk-accent-press` | `#DDAE1C` | Active/pressed |
| `--yk-accent-ink` | `#5A4200` | Текст на мягкой жёлтой подложке (`--yk-accent-soft`) |
| `--yk-success` / `-bg` / `-border` | `#1F7A44` / `#E7F4EA` / `#B9DEC4` | Успех, «✓»-маркеры преимуществ |
| `--yk-info` / `-bg` / `-border` | `#1C4E80` / `#E9F1FA` / `#BCD3EA` | Информационная плашка |
| `--yk-warn` / `-bg` / `-border` | `#8A5A00` / `#FFF4DE` / `#F1D08C` | Предупреждение / примечание |
| `--yk-danger` / `-bg` / `-border` | `#B3261E` / `#FDECEA` / `#F3C1BC` | Ошибка/важное ограничение |
| `--yk-disabled-bg` | `#EDE4D6` | Неактивная кнопка (CTA без Workle URL) |
| `--yk-disabled-ink` | `#9C9083` | Текст неактивной кнопки |
| `--yk-disabled-border` | `#DCCFBB` | Рамка неактивной кнопки |
| `--yk-focus` | `#1F6FE0` | Только кольцо `:focus-visible` (2px, offset 2px) — доступность |

### 3.4 Границы, тени, радиусы, тайминги

| Токен | Значение | Назначение |
|---|---|---|
| `--yk-border` | `#E6D9C3` | Базовая рамка карточек, разделители (`1px`) |
| `--yk-border-strong` | `#CFBEA3` | Рамка активных элементов, hover карточек |
| `--yk-shadow-sm` | `0 1px 2px rgba(31,27,24,.05), 0 1px 1px rgba(31,27,24,.04)` | Лёгкая тень (navbar-чипы, таблицы) |
| `--yk-shadow-md` | `0 8px 22px rgba(31,27,24,.08)` | Только hover карточек/открытый аккордеон |
| `--yk-radius-sm` | `8px` | Поля, мелкие бейджи |
| `--yk-radius` | `14px` | Карточки, панели |
| `--yk-radius-lg` | `20px` | Крупные обёртки секций |
| `--yk-radius-pill` | `999px` | Чипы/бейджи/переключатели — **не** кнопки |
| `--yk-ease` | `.18s ease` | Единый тайминг hover/focus (без анимаций появления) |

### 3.5 Проверка контраста (WCAG 2.1 AA)

| Комбинация | Ориентировочно | Вывод |
|---|---|---|
| `--yk-ink` на `--yk-bg` | ≈15:1 | ок |
| `--yk-ink-2` на `--yk-bg` | ≈10:1 | ок |
| `--yk-ink-3` на `--yk-bg` | ≈5.5:1 | ок для текста 14px+ |
| `--yk-ink` на `--yk-accent` | ≈11:1 | ок (CTA) |
| `--yk-accent-ink` на `--yk-accent-soft` | ≈7:1 | ок |
| `--yk-ink-inverse` на `--yk-dark` | ≈15:1 | ок |
| `--yk-ink-inverse-2` на `--yk-dark` | ≈9:1 | ок |
| **Текущая** белая на `#FFD700` (`conversion.css`) | ≈1.5:1 | **не соответствует** — будет исправлено в реализации (§11, шаг 2) |
| `--yk-disabled-ink` на `--yk-disabled-bg` | ≈2.4:1 | допустимо: disabled исключён из требований контраста; дополнительно — `aria-disabled="true"` и отсутствие `<a>` |


---

## 4. Типографическая система

### 4.1 Шрифты: выбор и обоснование

**Рекомендация: один семейный шрифт `Golos Text` (self-hosted woff2), веса 400 / 500 / 700 / 800.**

- Golos Text (Paratype, OFL 1.1) — русскоязычный гротеск с хорошей плотностью кириллицы, высокой высотой строчных, спокойными пропорциями; один шрифт на весь сайт = меньше запросов и целостность.
- Подключение: `assets/fonts/golos-text/*.woff2` (cyrillic + latin subsets), `@font-face` в `main.css`, `font-display: swap`; предзагрузка только 2 файлов (400, 800) через `<link rel="preload">` из `inc/assets.php`. **Без внешних CDN.**
- Объём: ориентировочно 4 файла × ~25–35 КБ (woff2, cyrillic/latin) — принимаемо; файлы копируются Simply Static вместе с темой.

Оценка альтернатив:

| Шрифт | Плюсы | Минусы | Вердикт |
|---|---|---|---|
| **Golos Text** | Создан под русский текст, отличная кириллица, плотная вёрстка заголовков, OFL, статические веса до 800 | Меньше «дисплейного» блеска на латинице; нет курсивов (не нужны) | **Основной** |
| Inter | Отличный UI/body, нейтральный, качественная кириллица, OFL | Очень распространён (визуально «безликий»), для крупных заголовков требует больше разрядки | Альтернатива для body; запасной в стеке |
| Montserrat | Геометричный, выразительные заголовки, есть кириллица | Широкие знаки → длинные русские заголовки занимают больше строк; крайне популярен («шаблонный» вид); латиница доминирует в метриках | Не выбираем основным; допустим как акцент только при смене концепции |
| Onest | Современный русский, аккуратная кириллица | Меньше проработанных весов/поддержки | Не выбираем |
| Системный стек | 0 запросов, нативно | Разный вид в Windows/macOS/Android, нельзя строить узнаваемость | **Fallback** |

Итоговые переменные:

```css
--yk-font: "Golos Text", "Inter", -apple-system, BlinkMacSystemFont,
           "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
```

Цифры (доход, тарифы, «₽/час»): `font-variant-numeric: tabular-nums; font-feature-settings: "tnum" 1;` — чтобы значения не «прыгали» в калькуляторе и таблицах.

### 4.2 Шкала размеров и интерлиньяжа

Размеры — через `clamp()`, мобильный минимум → десктопный максимум (соответствует `min-width`-подходу в существующем CSS).

| Роль | Токен | Значение (mobile → desktop) | LH | Вес | Tracking |
|---|---|---|---|---|---|
| H1 (герой города/страницы) | `--yk-fs-h1` | `clamp(2rem, 1.55rem + 2.2vw, 3.25rem)` (32→52px) | 1.08 | 800 | −0.02em |
| H2 (заголовок секции) | `--yk-fs-h2` | `clamp(1.5rem, 1.3rem + 1vw, 2.125rem)` (24→34px) | 1.18 | 800 | −0.01em |
| H3 (карточка/подсекция) | `--yk-fs-h3` | `clamp(1.1875rem, 1.1rem + .45vw, 1.4375rem)` (19→23px) | 1.28 | 700 | 0 |
| H4 (мелкий заголовок) | `--yk-fs-h4` | `1.0625rem`→`1.1875rem` (17→19px) | 1.35 | 700 | 0 |
| Lead (лид под H1) | `--yk-fs-lead` | `1.0625rem`→`1.1875rem` (17→19px) | 1.6 | 400/500 | 0 |
| Body | `--yk-fs-body` | `1rem`→`1.0625rem` (16→17px) | 1.65 | 400 | 0 |
| Small (подписи, списки-ноты) | `--yk-fs-sm` | `0.875rem` (14px) | 1.5 | 500 | 0 |
| Caption/meta | `--yk-fs-xs` | `0.8125rem` (13px) | 1.45 | 500 | +0.01em |
| Eyebrow (надзаголовок) | `--yk-fs-eyebrow` | `0.78125rem` (12.5px) | 1.3 | 700 | 0.08em, uppercase |

Правила:
- Внутри одного блока не более 3 размеров; шаг шкалы соблюдать.
- Максимальная длина строки основного текста: `--yk-measure: 68ch` (≈ 700–760px при 17px).
- Заголовки — `text-wrap: balance` (прогрессивно); абзацы — `text-wrap: pretty`.
- Курсив не используем как смысловой приём (Golos без italic); `<em>` стилизуем цветом/насыщенностью.
- Внутри контентной зоны (`the_content`, Kadence Blocks) — не переопределять размеры блоков, только общая гарнитура через унаследованные свойства; для прозы — `:where()`-правила (§6.4).

---

## 5. Сетка и размеры

### 5.1 Контейнеры

| Токен | Значение | Назначение |
|---|---|---|
| `--yk-container` | `1140px` | Базовый контейнер контента (max-width) |
| `--yk-container-wide` | `1240px` | Широкие блоки (hero, калькуляторная секция, тёмная плашка) |
| `--yk-measure` | `68ch` | Текстовая колонка прозы внутри контейнера |
| `--yk-gutter` | `20px` (mobile) → `32px` (≥1024) | Внутренние боковые отступы контейнера |

Примечание: вложенность в Kadence (`--global-content-width:1290px`, `boxed-padding:2rem`, `edge-padding:1.5rem`) даёт «коробку» уже; `--yk-container` 1140px гарантированно в неё помещается. В новых шаблонах контейнер размечаем как `<div class="yk-container">`; легаси `.yc-section-inner` (1080px) остаётся до переверстки.

### 5.2 Вертикальный ритм

| Токен | Значение | Назначение |
|---|---|---|
| `--yk-section-py` | `clamp(40px, 6vw, 76px)` | Верх/низ секции |
| `--yk-gap-block` | `clamp(24px, 3vw, 40px)` | Между блоками внутри секции |
| `--yk-gap-card` | `20px` (mobile) → `24px` | Между карточками в сетке |
| `--yk-pad-card` | `20px` (mobile) → `28px` | Внутренние отступы карточки |
| `--yk-head-mb` | `clamp(20px, 2.4vw, 32px)` | Отступ заголовка секции до контента |

### 5.3 Сетка и карточки

- 12-колоночная логическая сетка через CSS Grid; для повторяющихся карточек — `grid-template-columns: repeat(auto-fit, minmax(min(100%, var(--yk-col, 260px)), 1fr))` (без жёстких брейкпоинтов, где возможно).
- Явные брейкпоинты (mobile-first, `min-width`):

| Токен | Значение | Что меняется |
|---|---|---|
| `--yk-bp-sm` | `560px` | Карточки 2 в ряд (форматы/аудитория), таблицы начинают «дышать», hero-кнопки перестают быть 100% |
| `--yk-bp-md` | `768px` | Hero в 2 колонки, условия 2×2, пошаговая лента, секции получают широкие поля |
| `--yk-bp-lg` | `1024px` | Форматы 3 в ряд, hero-медиа увеличивается, gutter 32px |
| `--yk-bp-xl` | `1280px` | Только увеличение внешних полей; контейнер не растягивается |

Размеры компонентов: кнопки — min-height 48px (mobile) / 52px (desktop), крупная CTA — 56–60px; чипы — 32–36px; поля ввода — 48px; иконки-маркеры — 20–24px.


---

## 6. Архитектура CSS

### 6.1 Решение: один файл `assets/css/main.css` с внутренними разделами

Отказ от дробления на `tokens/base/components/city/site.css` (упоминались в `ARCHITECTURE_SPEC.md §10`):
- меньше HTTP-запросов и проще для Simply Static;
- фактический объём системы — ориентировочно 900–1300 строк (в пределах удобного чтения одного файла);
- конфликт спецификаций зафиксирован в §12 (п.1). При превышении ~1500 строк допускается разделить позже без изменения имён классов.

Разделы `main.css` (строгий порядок, комментарии-«баннеры»):

```css
/* 1. TOKENS        — :root, только --yk-* переменные */
/* 2. FONTS         — @font-face Golos Text (локальные woff2) */
/* 3. BASE          — .yk-scope (box-sizing), база типографики скопа, focus-visible, visually-hidden */
/* 4. LAYOUT        — .yk-container, .yk-container--wide, .yk-section, .yk-grid, .yk-stack */
/* 5. COMPONENTS    — .yk-btn, .yk-chip, .yk-badge, .yk-card, .yk-callout, .yk-table, .yk-faq,
                      .yk-breadcrumbs, .yk-section-head, .yk-media, .yk-steps, .yk-list */
/* 6. SECTIONS      — .yk-hero, .yk-calc-section, .yk-formats, .yk-how-work, .yk-conditions,
                      .yk-steps-section, .yk-content-zone, .yk-audience, .yk-local, .yk-faq-section,
                      .yk-final, .yk-related */
/* 7. CONTENT ZONE  — .yk-content (правила для the_content / Kadence Blocks, низкая специфичность) */
/* 8. BRIDGE        — временные правила для существующих классов (только по согласованию, §11) */
```

**Статус `.yk-scope` (решение Q9):** общая обёртка `.yk-scope` вокруг вывода секций будет добавлена на этапе новой точки входа страницы (интеграция, 3-04.6.x). В текущих partials `template-parts/city/*.php` `.yk-scope` **не используется** (0 вхождений). До появления обёртки BASE-правила `main.css`, привязанные к `.yk-scope` (box-sizing, focus-visible — `main.css:170–213`), на новых секциях не действуют.

### 6.2 Правила, защищающие от конфликтов

1. **Префикс классов:** новые правила — только `.yk-*`. Легаси `.yc-*` и `.lc-spoiler` не переопределяются в `main.css`, пока шаблоны их используют (кроме этапа миграции).
2. **Никаких «голых» селекторов:** запрещены `body`, `h1…h6`, `p`, `a`, `ul`, `table`, `img`, `button`, `input`, `*` вне ограниченного контекста. Все правила — `.yk-…` и `.yk-…__child`.
   **Исключение (решение Q10, утверждено):** для элементов фактической разметки без собственных классов разрешены **контекстные селекторы** внутри конкретного компонента — например `.yk-calc-shell h3`, `.yk-local h3`, `.yk-final__panel h2`, `.yk-audience h3`, `.yk-format-card h4`, `.yk-how-work p`. Глобальные правила `h2/h3/h4/p/ul/li` вне компонента запрещены (затронут Kadence, Gutenberg и внешний контент).
3. **Никаких `!important`.** Если нужно перекрыть Kadence/легаси — повышаем специфичность предком (`.yk-scope .yk-btn`), а не `!important`.
4. **Не трогать `#calc-yandex-eda`** и его внутренние классы (`.calculator__wrapper`, `.income_text_container`, `.calc-btn` и др.), не переопределять его `--color-*`, `--fs-*`, `--border-radius`. Допустимо оформлять только родительскую секцию (`.yk-calc-section`).
5. **`box-sizing`** применяем только внутри `.yk-scope, .yk-scope *, .yk-scope *::before, .yk-scope *::after`.
6. **CSS-переменные** — только в `:root` (одни на сайт); токены цвета/шрифта в медиа-запросах не переопределяем.
7. **Не использовать `@layer`** (Kadence слоёв не использует; выгоды мало, риск несовместимости выше).
8. **`:where()`** — для прозы/потомков, чтобы не перебивать разметку блоков (`:where(.yk-content) p { … }`).
9. **Порядок медиа-запросов:** mobile-first, `min-width`, внутри блока каждого компонента; отдельно `@media (prefers-reduced-motion: reduce)`.
10. **Печать** (`@media print`) — не реализуем до появления потребности.
11. Разрешённые CSS-возможности: `clamp()`, `aspect-ratio`, `:focus-visible`, `text-wrap: balance`, `:where()`, `<details>` — широко поддерживаются, JS не требуется.
12. JS не обязателен для отображения/функциональности: FAQ — `<details>`; `main.js` — только прогрессивные улучшения без зависимостей.
13. **`.yk-scope` (решение Q9):** общая обёртка `.yk-scope` будет добавлена вокруг вывода секций на этапе новой точки входа страницы (интеграция 3-04.6.x). В текущих partials её нет; правила BASE, привязанные к `.yk-scope`, до этого не применяются.
14. **Списки (решение Q11):** списки с `li.yk-list__item` (`.yk-list`) и списки с обычными `<li>` (`.yk-cond-panel__list > li`, `.yk-format-card__list > li`) стилизуются раздельными контекстными селекторами; PHP-разметка пока не унифицируется.
15. **Вложенные секции (решение Q12):** `<section class="yk-cond-panel">` внутри `.yk-conditions` (у каждой панели есть `h3`) оставляются как есть.
16. **Визуальные номера шагов (решение Q13):** `span.yk-step__num` дублирует нумерацию `<ol>`; добавить `aria-hidden="true"` — отдельная будущая правка PHP (в текущей разметке атрибута нет).

### 6.3 Загрузка и версионирование

- `inc/assets.php`: сохранить текущие хэндлы и порядок (`yk-conversion-css` → `yk-main-css`; `yk-calculator-js`; `yk-main-js`, footer). В админке стили не подключаем.
- Версионирование: позже заменить строковые версии на `filemtime()` (например, `'0.2.0-' . filemtime(…)`) — исключит устаревшие кэши на Netlify.
- Условная загрузка: `main.css` грузится везде (общие компоненты); при желании позже — условно по шаблонам.
- Шрифты: `@font-face` в `main.css` (раздел FONTS), `preload` 400/800 через `wp_head` (модуль `assets.php`), файлы — `assets/fonts/`.

### 6.4 Контент-зона (`post_content`, Kadence Blocks)

- Цепочка content-zone (фактическая разметка `template-parts/city/content-zone.php`): `section.yk-section.yk-content-zone` → `.yk-container` → `div.yk-content` → `the_content()`. Класс секции — `.yk-content-zone` (добавлен в списки §6.1); собственного заголовка/CTA секция не добавляет.
- Правила прозы: `:where(.yk-content) > p`, `li`, `h2/h3` — только размеры/отступы; блоки Kadence (`.kb-*`, `.kadence-*`) не стилизуем.
- `max-width: var(--yk-measure)` для абзацев; `figure`, `table`, `.kb-row-layout-wrap` — на всю ширину контейнера.
- Таблицы в контенте: `:where(.yk-content) table { width:100%; border-collapse: collapse; }`; при явном классе — `.yk-table`.


---

## 7. Каталог компонентов (новые классы; PHP-вёрстка — в следующих этапах)

> **Синхронизация 3-04.6.1.1:** разделы §7.1–§7.18 приведены в соответствие с **фактической HTML-разметкой** 11 partials `template-parts/city/*.php`. Классы, которые остаются только в документации/плане, помечены как **«задел / не используется в текущих partials»** (Q14) и не обязательны для первой реализации CSS. Подраздел §7.20 добавляет общий компонент `.yk-list`.

Все компоненты «глупые»: без JS, данные получают из ACF/массивов темы. Модификаторы — по BEM (`--primary`, `__title`).

### 7.1 Кнопки и CTA — `.yk-btn`, `.yk-cta`

`.yk-btn` + модификаторы: `--primary` (жёлтая, тёмный текст), `--dark` (графит, светлый текст), `--outline` (прозрачная, рамка `--yk-border-strong`), `--link` (текстовая со стрелкой); размеры `--sm/--md/--lg`; состояния `:hover`, `:active`, `:focus-visible`, `[aria-disabled="true"]`.

```html
<div class="yk-cta">
  <a class="yk-btn yk-btn--primary yk-btn--lg" href="…" target="_blank"
     rel="nofollow sponsored noopener" data-event="affiliate_click">Оставить заявку</a>
  <p class="yk-cta__note">Партнёрская ссылка · регистрация онлайн</p>
</div>
```

Неактивное состояние (Workle URL пуст): вместо `<a>` — `<span class="yk-btn yk-btn--primary yk-btn--lg" aria-disabled="true">…</span>` (без `href`); стиль disabled из токенов, `cursor: not-allowed`, без hover.

**Совместимость:** существующий `[yk_cta_button]` выводит `.yk-cta-wrap` / `.yk-cta-btn` / `.yk-cta-*` (см. `inc/affiliate.php`). В разделе BRIDGE — правила для `.yk-cta-btn` (токены новой палитры, тёмный текст на жёлтом), `.yk-cta-btn--disabled`, размеры `.yk-cta-large/medium/small`, `.yk-cta-secondary` (графит). Классы не переименовываем — правка шорткода не требуется.

**Фактическая разметка шорткода (синхронизация 3-04.6.1.1, `inc/affiliate.php:210–251`):**
- обёртка: `<div class="yk-cta-wrap yk-cta-{size}">` (size: `large|medium|small`, default `large`);
- активный URL: `<a href="…" class="yk-cta-btn yk-cta-{color}" target="_blank" rel="nofollow sponsored noopener" data-event="affiliate_click">` + `<span class="yk-cta-icon">🚀</span>` + текст + `<span class="yk-cta-arrow">→</span>`;
- пустой/невалидный URL: `<span class="yk-cta-btn yk-cta-{color} yk-cta-btn--disabled" aria-disabled="true">` — без `<a>`, без `href` (D-1);
- подпись: `<div class="yk-cta-note">Регистрация онлайн, первый слот уже на этой неделе</div>` — **выводится всегда**.
- **Канон подписи (решение Q8):** используется `.yk-cta-note` (класс шорткода); класс `.yk-cta__note` из примера выше в текущей реализации **не используется** (задел). Логика шорткода не переименовывается.
- **Обёртка `.yk-cta`:** шорткод её не выводит; секции `calculator` (mobile CTA), `steps`, `final_cta` оборачивают его сами: `<div class="yk-cta">…</div>`.
- **Иконка `🚀` и подпись** — по O-6/GD-5 запланированы к замене (нейтральный `.yk-cta-note` + inline SVG); в текущем коде присутствуют. Отдельная задача, не входит в синхронизацию документации.
- `.yk-btn--dark`, `.yk-btn--sm`, `.yk-btn--md` — **задел / не используется в текущих partials**; фактически используются `yk-btn--primary`, `yk-btn--outline`, `yk-btn--link`, `yk-btn--lg` (hero, formats).

### 7.2 Hero города — `.yk-hero`

`.yk-hero > .yk-container > .yk-hero__grid` → `__body` (`.yk-hero__eyebrow`, `h1.yk-hero__title`, `.yk-hero__lead`, `.yk-hero__actions`, `.yk-hero__chips`) + `__media` (`.yk-media.yk-media--hero`). Класс `__meta` **не используется** в текущей реализации (задел, решение Q6).
Варианты: `--city` (2 колонки 58/42 ≥768) — используется (`yk-hero--city`); `--home` (шире, с иллюстрацией) — задел.
Фактическая разметка (`hero.php:82–122`): `section.yk-hero.yk-hero--city` (без `.yk-section`) → `.yk-container` → `.yk-hero__grid` → `.yk-hero__body` (`p.yk-hero__eyebrow`, `h1.yk-hero__title` через `yk_city_get_h1`, `p.yk-hero__lead` при непустом `city_intro`, `div.yk-hero__chips > span.yk-chip`, `div.yk-hero__actions` — скрывается, если недоступны и `calculator`, и `steps`: `a.yk-btn.yk-btn--primary.yk-btn--lg[href="#calc"]` и `a.yk-btn.yk-btn--outline.yk-btn--lg[href="#steps"]`) + `div.yk-hero__media` (см. §7.17).
Данные: `h1_title` / `city_name_prepositional`, `city_intro`, `city_data_verified`, `city_hero_image`, Workle-CTA (в hero — только якорные кнопки `#calc`/`#steps`, без прямой партнёрской ссылки).
Где: верх страницы города, главная.

### 7.3 Блок калькулятора — `.yk-calc-section`

Фактическая разметка (`calculator.php:100–151`): `<section class="yk-section yk-calc-section" id="calc">` → `.yk-container.yk-container--wide` → `div.yk-section-head` (`h2.yk-section-head__title` + `p.yk-section-head__lead`) → `div.yk-calc-shell`:
1. `div.yk-callout.yk-callout--warn > div.yk-callout__text` — предупреждение о реферальной надбавке (выводится до шорткода);
2. шорткод `[yandex_calc city="…"]` (вывод плагина, `#calc-yandex-eda`);
3. `div.yk-cta.yk-calc-mobile-cta` — дублирующая CTA (условно: если доступен шорткод `yk_cta_button`; на `≤820px` CTA плагина скрыта);
4. пять информационных `<h3>` (без собственных классов; допустимы контекстные селекторы `.yk-calc-shell h3`) с текстами и `ul.yk-list.yk-list--bullets > li.yk-list__item` (3 списка) / `<p>`;
5. `p.yk-calc-note` — дисклеймер (в конце `.yk-calc-shell`).

`id="calc"` — якорь-цель (ссылки из hero/formats — только при доступности секции).
**Внутренности плагина не стилизуются.** `.yk-calc-shell` — оболочка вокруг всего содержимого; фон `--yk-surface-tint`, рамка, radius `--yk-radius-lg`, padding clamp — контракт для CSS-этапа (в `main.css` пока не реализовано).

### 7.4 Карточки форматов — `.yk-formats`

Фактическая разметка (`formats.php:98–137`): `<section class="yk-section yk-formats">` → `.yk-container` → `.yk-section-head` (`h2` + `p.yk-section-head__lead`) → `div.yk-formats__grid` (1 → 2 @560 → 3 @1024) → 3 × `<article class="yk-format-card yk-format-card--walk|bike|car">`:
- `h3.yk-format-card__title`;
- `<p>` — описание формата;
- `<h4>Что нужно</h4>` → `ul.yk-format-card__list > li` (у `li` классов нет);
- `<h4>Ограничения</h4>` → `ul.yk-format-card__list > li`.

После сетки: `<p>` (примечание о скидках); при `$calc_enabled` — `<p>` (пояснение) и `<p><a class="yk-btn yk-btn--link" href="#calc">Посчитать доход в калькуляторе</a></p>`.

Классы `__icon` и `__rate` из прежней редакции **не используются** в текущей реализации (исключены, решение Q2).
Данные: статичный массив темы + условные московские дополнения (тексты без отдельных классов). Где: город (`formats`).

### 7.5 Условия/требования — `.yk-conditions`

Фактическая разметка (`conditions.php:148–175`): `<section class="yk-section yk-conditions" id="conditions">` → `.yk-container` → `.yk-section-head` (`h2` + `lead`) → `div.yk-conditions__grid` (1 → 2 @768) → `<section class="yk-cond-panel">` (5 панелей; вложенные `section` оставлены — решение Q12): `h3.yk-cond-panel__title` + `ul.yk-cond-panel__list > li` (у `li` классов нет; маркер «✓» цвета `--yk-success` — на CSS-этапе через `::before`).
После сетки — `div.yk-callout` (`p.yk-callout__title` + `p.yk-callout__text`).

Модификатор `--accent` из прежней редакции **не используется** (исключён, решение Q3).
Данные: статичный массив темы + условные московские пункты (`$is_moscow`) и отсылки по доступности `steps`/`content_zone`/`local`. Где: город (`conditions`).

### 7.6 Как начать — `.yk-steps-section`

**Общий компонент шагов (`ol.yk-steps > li.yk-step`)** — используется в двух секциях: `steps` (`.yk-steps-section`, №6) и `how_work` (`.yk-how-work`, №4).

Фактическая разметка (`steps.php:134–172`): `<section class="yk-section yk-steps-section" id="steps">` → `.yk-container` → `.yk-section-head` (`h2` + `lead`) → `<ol class="yk-steps">` → `<li class="yk-step">`: `<span class="yk-step__num">` (номер; по решению Q13 получит `aria-hidden="true"` отдельной правкой), `h3.yk-step__title`, `p.yk-step__text`; у московского шага (КИС «АРТ») внутри `li` — `ul.yk-list.yk-list--bullets > li.yk-list__item`. После списка: `div.yk-callout > p.yk-callout__text`; `div.yk-cta` (шорткод `[yk_cta_button]`, выводится только если шорткод отдал разметку).
Вертикальная лента (номер слева) на мобильных → 3 колонки с соединительной линией ≥960 (CSS-этап). `__time` — задел, в текущей разметке не используется.
Данные: статичный массив темы (Москва — 4 шага, остальные — 3). Где: город (`steps`), главная.

#### 7.6.1 Секция «Как устроена работа» — `.yk-how-work` (№4, `how-work.php:74–92`)

Использует тот же компонент шагов:
`<section class="yk-section yk-how-work">` → `.yk-container` → `.yk-section-head` (`h2` + `lead`) → `<ol class="yk-steps">` → `<li class="yk-step">` (`span.yk-step__num`, `h3.yk-step__title`, `p.yk-step__text`) → после списка `<p>` (примечание; без класса — контекстный селектор `.yk-how-work p`). CTA и аккордеонов в секции нет.

### 7.7 Кому подходит — `.yk-audience`

Фактическая разметка (`audience.php:88–116`): `<section class="yk-section yk-audience">` → `.yk-container` → `.yk-section-head` (`h2` + `lead`) → `<h3>` (заголовок группы, без класса) → `div.yk-audience__grid` (1 → 2 @560) → `div.yk-aud-tile` (`h4.yk-aud-tile__title`, `p.yk-aud-tile__text`); затем `<h3>` («Скорее не подойдёт…», без класса) → `ul.yk-list.yk-list--bullets > li.yk-list__item`.

Иконок нет: `__icon` из прежней редакции **не используется** (решение Q2 этапа audience + Q4 синхронизации). Компактные плитки без рамки на `--yk-bg-alt` — контракт для CSS-этапа.
Данные: статичный массив. Где: город (`audience`).


### 7.8 Локальная информация — `.yk-local`

Фактическая разметка (`local.php:86–105`): `<section class="yk-section yk-local">` → `.yk-container` → содержимое одного из двух вариантов:
- **Вариант A — HTML 8A из ACF** (`city_local_requirements`, WYSIWYG, `wp_kses_post`): выводится как есть — `h2/h3/p/ul/li` **без собственных классов** (заголовки задаёт редактор); стилизация — контекстными селекторами внутри `.yk-local` (`.yk-local h2`, `.yk-local h3`, `.yk-local ul`, `.yk-local li`). Если 8A заполнено — собственный `<h2>` секции не выводится.
- **Вариант B — fallback по 8B** (8A пусто): собственный `<h2>` (без класса; «Особенности работы курьером в вашем городе») + на каждое непустое поле — `<h3>` (метка поля, без класса) + `ul.yk-list.yk-list--bullets > li.yk-list__item`.

Поля 8B (порядок фиксирован): `city_features`, `popular_areas`, `transport_features`, `local_examples` (по строкам). Пустое поле → блок не выводится; если пусты и 8A, и все 8B — partial не выводит ничего (секция также скрывается реестром через `yk_city_has_local_data`).
`.yk-section-head` в секции **не используется**; `local_faq_*` (пары ACF) выводятся в FAQ, не здесь; `city_data_verified` не выводится.

Классы `.yk-local__grid`, `.yk-local__block`, `.yk-local__fact`, `.yk-local-faq` из прежней редакции **не используются** в текущей реализации (исключены решениями Q3/Q4/Q5 аудита 3-04.5.9.0 + Q5 синхронизации; колонки «факты» нет).
Данные: ACF `city_local_requirements` (8A), `city_features`, `popular_areas`, `transport_features`, `local_examples` (8B). Где: город (`local`; Москва — 8A, остальные — пусто → секция скрыта).

### 7.9 FAQ — `.yk-faq` (нативный `<details>`, без JS)

Фактическая разметка (`faq.php:98–110`): `<section class="yk-section yk-faq-section">` → `.yk-container` → `div.yk-section-head` (`h2.yk-section-head__title` — «Частые вопросы») → `div.yk-faq` → элементы `details.yk-faq__item`:

```html
<details class="yk-faq__item">
  <summary class="yk-faq__q"><span>Текст вопроса</span></summary>
  <div class="yk-faq__a"><p>Текст ответа</p></div>
</details>
```

- `<span>` внутри `summary` — утверждено (RD-4); вопрос не является заголовком (H3 не используется).
- `div.yk-faq` — контейнер списка (flex-колонка в `design-preview`; в `main.css` стилей пока нет).
- `.yk-faq__item` (рамка, radius, `--yk-surface`), `[open]` — рамка `--yk-accent`; маркер «+ / −» — псевдоэлемент (RD-2), SVG не используется — контракт для CSS-этапа.
- Ответ — `nl2br( esc_html() )` внутри `<p>`.

Данные: общий массив темы (7 вопросов Q1–Q7 из `yk_city_common_faq()`) + Q8 только для Москвы (`post_name === 'moskva'`, в `faq.php`, RD-1) + локальные пары ACF (`yk_city_local_faq`, через FAQ); пустой список → ранний `return`. Дедупликация не выполняется (RD-3). Где: город (`faq`), главная.

### 7.10 Финальный CTA — `.yk-final`

Фактическая разметка (`final-cta.php:64–81`): `<section class="yk-section yk-final">` → `.yk-container` → `div.yk-final__panel`:
- `<h2>` (без класса; «Рассматриваете работу курьером в вашем городе?»);
- `<p class="yk-final__lead">`;
- `div.yk-cta` → вывод `[yk_cta_button text="Оставить заявку" size="large"]` (`.yk-cta-wrap.yk-cta-large` → `.yk-cta-btn…`; при пустом `yk_workle_url` — `span.yk-cta-btn.yk-cta-btn--disabled[aria-disabled="true"]` без `<a>`/`href`; см. §7.1);
- `<p class="yk-final__disclaimer">`.

Кнопка — именно шорткод в `.yk-cta` (не `.yk-btn--primary` из прежней редакции). `.yk-final__panel` — фон `--yk-dark`, radius `--yk-radius-lg`, padding clamp, текст `--yk-ink-inverse`; `.yk-final__disclaimer` — `--yk-ink-inverse-2` (контракт для CSS-этапа).
Секция доступна по toggle `section_final_cta` (`has_data = null`, решение D-1): при пустом URL секция не скрывается, кнопка неактивна.
Данные: статические тексты PHP (GD-1…GD-3), Workle-ссылка (через шорткод). Где: город (`final_cta`), общие страницы.

### 7.11 Перелинковка «Курьеры также ищут» — `.yk-related`, `.yk-chips`

`.yk-section.yk-related` → `.yk-chips` из `<a class="yk-chip">` (пилюля, рамка, hover — `--yk-accent-soft`). Данные: массив ссылок. Где: низ города, архив.

### 7.12 Хлебные крошки — `.yk-breadcrumbs`

`<nav aria-label="Хлебные крошки" class="yk-breadcrumbs"><ol class="yk-breadcrumbs__list">…</ol></nav>`; разделитель `::after` («/»), последний пункт `aria-current="page"` цветом `--yk-ink-3`. Совместимость: существующая `yk_city_breadcrumbs()` выводит `.yk-breadcrumbs` — стилизуем их напрямую, разметку обновим при переверстке шаблона. Где: город, архив, страницы.

### 7.13 Плашки — `.yk-callout`

Фактическое использование (`calculator.php:110–112`, `steps.php:161–163`, `conditions.php:172–175`):
- `calculator` — `div.yk-callout.yk-callout--warn > div.yk-callout__text` (только `__text`);
- `steps` — `div.yk-callout > p.yk-callout__text` (без модификатора, только `__text`);
- `conditions` — `div.yk-callout > p.yk-callout__title + p.yk-callout__text`.

Иконок нет: `.yk-callout__icon` — **задел / не используется**. `__title` — необязателен; элемент — `<p>`. Модификаторы `--info`, `--success`, `--note` — задел (фактически используется только `--warn`); `--yk-accent-soft` + `--yk-accent-ink` — контракт для CSS-этапа.
Где: дисклеймер партнёрки, примечания к данным, предупреждения.

### 7.14 Таблицы — `.yk-table`

Обёртка `.yk-table-scroll` (`overflow-x:auto`, `-webkit-overflow-scrolling:touch`, `tabindex="0"`, `role="region"`, `aria-label`) → `table.yk-table`: `thead th` — фон `--yk-bg-alt`, нижняя рамка `--yk-border-strong`, `caption` сверху, `th[scope]`; без зебры — горизонтальные разделители. На ≤640 — горизонтальный свайп; «стэк»-вариант `.yk-table--stack` (см. §8). Где: сравнение форматов, страница «Зарплата», общие страницы.

### 7.15 Бейджи и чипы — `.yk-badge`, `.yk-chip`

`.yk-badge` (`--accent`, `--muted`, `--success`) — **задел / не используется в текущих partials**.
`.yk-chip` — **допускает оба варианта (решение Q7):** `<span class="yk-chip">` для статического элемента (фактически — hero-триггеры, `hero.php:98`) и `<a class="yk-chip" href="…">` для ссылки (перелинковка/архив, план); не кнопка. Hover/focus — только для варианта-ссылки (`a.yk-chip`). Где: hero-триггеры (сейчас), карточки, перелинковка (план).

### 7.16 Заголовок секции — `.yk-section-head`

Фактическая разметка: `<div class="yk-section-head">` → `h2.yk-section-head__title` + `p.yk-section-head__lead`.
**Где фактически используется (7 из 11 секций):** `calculator`, `formats`, `how_work`, `conditions`, `steps`, `audience`, `faq`. Не используется: `hero` (свой H1), `local` (свой `<h2>` / HTML 8A), `content_zone` (собственных заголовков нет), `final_cta` (`<h2>` в `.yk-final__panel`).
`.yk-section-head__eyebrow`, варианты `--center`, `--row` — **задел / не используется в текущих partials** (Q14).

### 7.17 Заглушка медиа — `.yk-media`

Фактическая разметка (hero, `hero.php:114–121`): `div.yk-hero__media` → либо `div.yk-media.yk-media--hero > img.yk-media__img` (src/alt; width/height при наличии), либо заглушка `<div class="yk-media yk-media--hero" aria-hidden="true">Изображение города</div>` — подпись декоративная и скрыта от assistive-технологий (осознанное решение, зафиксировано).

`.yk-media` (`aspect-ratio: 16/10`; фактически используется вариант `--hero`; `--16x9`, `--square` — задел), фон `--yk-bg-alt`, рамка `1px dashed --yk-border`, radius `--yk-radius`, подпись по центру (`--yk-ink-3`, 13px) — контракт для CSS-этапа. `<img class="yk-media__img">` — `object-fit:cover`, `width/height` из ACF-массива. Где: hero (карточки — задел).

### 7.18 Переключатель транспорта

Не создаём: «пеший/вело/авто» внутри калькулятора — часть плагина (`.transport-button`), не трогаем. В секции форматов — только информационные карточки (не дублируют интерактив).

### 7.19 Матрица «компонент → где используется → данные»

| Компонент | Город | Главная | Архив | Страницы | Данные |
|---|---|---|---|---|---|
| `.yk-hero` | ✔ | ✔ | — | — | ACF/массив |
| `.yk-calc-section` | ✔ | ✔ | — | ✔ («Зарплата») | шорткод |
| `.yk-formats` | ✔ | — | — | — | ставки/текст |
| `.yk-how-work` | ✔ | — | — | — | статичный массив |
| `.yk-conditions` | ✔ | — | — | — | статичный массив |
| `.yk-steps-section` | ✔ | ✔ | — | — | статичный массив |
| `.yk-content-zone` | ✔ | — | — | — | `post_content` (Gutenberg/Kadence Blocks) |
| `.yk-audience` | ✔ | — | — | — | статичный массив |
| `.yk-local` | ✔ | — | — | — | ACF |
| `.yk-faq` | ✔ | ✔ | — | — | массив + ACF |
| `.yk-final` | ✔ | ✔ | ✔ | ✔ | шаблон/Workle |
| `.yk-related` | ✔ | ✔ | ✔ | — | массив |
| `.yk-breadcrumbs` | ✔ | — | ✔ | ✔ | навигация |
| `.yk-table` | — | — | — | ✔ | данные таблиц |
| `.yk-callout` | ✔ | ✔ | — | ✔ | текст |
| `.yk-list` | ✔ | — | — | ✔ (в контенте) | статичный массив / ACF |

### 7.20 Общий компонент списков — `.yk-list`

Общий маркированный список, используемый в 4 секциях: `calculator` (3 списка: «Как читать результат», «Что не входит в расчёт», «От чего зависит результат»), `steps` (список внутри московского шага), `audience` (блок «Скорее не подойдёт…»), `local` (8B-блоки в варианте B). В `content_zone` допустим как класс контента.

Фактическая разметка: `<ul class="yk-list yk-list--bullets">` → `<li class="yk-list__item">…</li>`.
- Используемые классы: `.yk-list`, `.yk-list--bullets`, `.yk-list__item` (есть в `design-preview`; в проектном CSS пока не реализованы).
- `--ordered`, `--sm` (из `design-preview`) — **задел / не используется в текущих partials**.
- В `conditions` (`.yk-cond-panel__list`) и `formats` (`.yk-format-card__list`) списки — собственные классы с обычными `<li>` (без `.yk-list__item`); стилизуются раздельно контекстными селекторами (решение Q11): `.yk-cond-panel__list li`, `.yk-format-card__list li`.
- Нумерованный список шагов — отдельный компонент `ol.yk-steps` (§7.6), не `.yk-list`.

---

## 8. Адаптивные правила

Не только уменьшение размеров: **меняется компоновка**.

| Брейкпоинт | Диапазон | Поведение |
|---|---|---|
| Mobile | ≤559px | Контейнер: padding 20px. **Hero:** одна колонка: eyebrow → H1 (32px) → лид (17px) → CTA на всю ширину (`width:100%`, 52–56px) → чипы в 2 строки → медиа-заглушка под текстом (16/10). **Калькулятор:** плагин сам переключается на 1 колонку (`≤820px`); CTA плагина скрыт → под ним показываем `.yk-calc-mobile-cta` на всю ширину. **Карточки форматов:** 1 в столбец. **Условия:** 1 колонка, панели с разделителями. **Шаги:** вертикальная лента: номер слева (44px), текст справа; соединительная линия тонкая. **Аудитория:** 1 колонка. **Локальные данные:** 8A-HTML из ACF или 8B-блоки без колонки «факты» (§7.8). **FAQ:** `summary` с переносом на 2 строки, padding 16px. **Финальный CTA:** padding 24px, кнопка на всю ширину, заголовок 24px. **Таблица:** горизонтальный свайп в `.yk-table-scroll` (видимая тень-подсказка у правого края); `.yk-table--stack` — строки как блоки с `data-label`. **Чипы:** горизонтальный перенос. **Заголовки секций:** 24px, лид 16px. Отступы секций: 40px. |
| Small | 560–767px | Карточки форматов/аудитории — 2 в ряд (`minmax(240px,1fr)`). Кнопки в hero — инлайн-группа (`flex-wrap`), ширина `auto`. Таблицы — свайп. Шаги — по-прежнему лента, но шире. |
| Medium | 768–1023px | **Hero:** 2 колонки (текст/медиа 58/42). **Условия:** 2×2 панели. **Шаги:** 3 колонки (лента с линией). Калькулятор: 2-колоночная сетка плагина (он переключается на ≤820px — на 768–820 может быть 1 колонка: ок). Финальный CTA: 2-колоночная компоновка (текст слева, кнопка справа) при ширине ≥840. Отступы секций: 56px. |
| Large | 1024–1279px | **Контейнер:** 1140px, gutter 32px. **Форматы:** 3 в ряд. **Главная:** сетка городов 3–4 колонки (чипы), блок «почему» — 3 колонки. Текстовые блоки: `--yk-measure` (68ch). Hero-медиа: 42% ширины, `aspect-ratio 4/3`. |
| XL | ≥1280px | Контейнер не растягивается (1140/1240px). Увеличиваются только внешние поля. Допустимо 4 колонки в сетке городов. |

Дополнительные правила:
- **Навигация (меню/шапка/подвал):** не переопределяем — это Kadence (header/footer builder). В дизайн-системе за меню отвечает только брейкпоинт Kadence; наши классы не трогают `.site-header`, `.mobile-navigation`.
- **Минимальная цель нажатия:** 44×44px (кнопки 48px+; чипы 36px высотой, но с padding зоны).
- **Горизонтальный скролл:** запрещён на всех брейкпоинтах (проверять 320px, 375px, 414px, 768px, 1024px, 1440px). Единственное исключение — `.yk-table-scroll`.
- **Изображения/медиа:** `max-width:100%; height:auto`; заглушки не «прыгают» — фиксированные `aspect-ratio`.
- **`prefers-reduced-motion`:** отключаем `transform`/`transition` у кнопок и карточек.

---

## 9. Рекомендации по реализации в Kadence Child

1. **Где писать:** только `assets/css/main.css` (разделы §6.1). `conversion.css` — не править в рамках шагов 1–4 (§11), затем вывести из употребления. `style.css` — не использовать для правил (только заголовок темы).
2. **Подключение:** уже есть в `inc/assets.php` (`yk-main-css` после `yk-conversion-css`; `yk-main-js` footer). Ничего не добавлять к хэндлам; при добавлении шрифтов — те же `assets.php` (preload через `wp_head`).
3. **Совместимость с шорткодами:** `[yk_cta_button]` выводит `.yk-cta-*` — стилизуем эти классы в бридже (тёмный текст на жёлтом, размеры, disabled) **не переименовывая** их; это единственная точка, где новый CSS касается существующей разметки, и она визуально улучшает и текущие страницы.
4. **Kadence:** не редактировать тему-родителя; не переопределять `--global-*`. Для шапки/подвала выбор: либо оставить дефолтную синюю палитру (диссонанс с кремовым контентом), либо на **отдельном согласованном шаге** поменять в кастомайзере Kadence: `palette1` → `#FFD84D`/`#2B6B4F` и т.д. В дизайн-системе зафиксировано: рекомендуется настроить глобальные цвета Kadence через Customizer (без правки кода) — конкретные значения в §12, вопрос D1.
5. **Kadence Blocks:** для редактируемых зон (`post_content`) блоки не переопределяем; вёрстка зоны — `yk-content` (прозрачная типографика). CTA в блоках — только шорткод `[yk_cta_button]` (как и раньше).
6. **ACF:** поля уже созданы (4 группы, 24 поля); дизайн-система использует их имена (`h1_title`, `city_intro`, `city_hero_image` (return: array), `city_data_verified`, `section_*`, `city_features`, `popular_areas`, `transport_features`, `local_examples`, `local_faq_question_1..3/answer_1..3`). Никаких новых полей не требуется.
7. **Шаблоны:** новые секции — `template-parts/city/*.php` c классами `.yk-*`; текущий `page-templates/page-city.php` заменяется постепенно (§11). `single-yc_city.php` станет «тонким» вызовом `yk_render_city_sections()`.
8. **Simply Static совместимость:** всё — локальные CSS/JS/шрифты; нет AJAX, нет серверных зависимостей в рендере секций; FAQ на `<details>`; `main.js` опционален; медиа-заглушки — чистый CSS (в экспорт не попадают «битые» пути). Внешние ссылки CTA приходят из `yk_get_affiliate_url()` на момент экспорта.
9. **Производительность:** не более одного `@font-face`-набора (4 файла), без иконочных шрифтов (SVG-инлайн или CSS-символы), без библиотек; CSS ориентировочно ≤40–50 КБ несжатого.
10. **Доступность:** контраст (таблица §3.5), `:focus-visible` (Kadence ставит класс `hide-focus-outline` на body — нашим компонентам задать собственный visible-focus), `aria-disabled`, один `<h1>`, `<nav aria-label>`, `summary` — нативный интерактив, `aria-label` на `.yk-table-scroll`.
11. **Правила контента для редактора:** в `main.css` не зашивать тексты; все тексты — ACF/массивы/шорткоды; в PHP — только разметка.
12. **Не менять** на шагах дизайна: `kurier-calculator.php` и его инлайн-CSS, `inc/affiliate.php` (кроме, при согласовании, ничего), `inc/acf-schema.php`, `functions.php` (кроме добавления `require_once` нового модуля, если появится), плагины, БД.


---

## 10. Риски и способы их избежать

| № | Риск | Причина | Мера |
|---|---|---|---|
| 1 | Смешение стилей при переходе | `conversion.css` (жёлтый `#FFD700`, синий `#1a73e8`, градиент hero, карточки 12px) остаётся на старых страницах | Новые классы `.yk-*`, постепенная замена шаблонов; легаси-правила не переопределяем, кроме CTA-бриджа |
| 2 | Конфликт с Kadence (палитра/шрифт) | Kadence глобально задаёт синий `palette1` и системный шрифт; ссылки/кнопки в шапке/подвале остаются синими | Не переопределять `--global-*`; согласованно настроить палитру/шрифт в Customizer (вопрос D1) |
| 3 | Низкий контраст CTA | Сейчас белый текст на `#FFD700` (≈1.5:1) | В новом стиле — тёмный текст на жёлтом; исправление в рамках CTA-бриджа (шаг 2 §11) |
| 4 | «Ложная» активность неактивной CTA | `.yk-cta-btn--disabled` и `.calc-btn--disabled` без стилей (`cursor:pointer`, hover-сдвиг) | Стили `[aria-disabled="true"]`, `cursor:not-allowed`, без hover; только CSS, разметка не меняется |
| 5 | Сломать калькулятор | Инлайн-CSS плагина с ID-селекторами и собственными переменными | Не использовать `#calc-yandex-eda`, не переопределять `--color-*`/`--fs-*`/`.calc-btn`; только секция-обёртка |
| 6 | Отсутствие CTA в калькуляторе на мобильных | Плагин скрывает `.calc-btn` при `≤820px` | Дублирующая CTA под калькулятором (`.yk-calc-mobile-cta`, только на узких экранах) — на шаге шаблонов |
| 7 | Двойные контейнеры/горизонтальный скролл | Kadence boxed-padding 2rem + `--yk-container` | Проверка на 320/375/768/1024/1440; контейнер ≤1140px, gutter снаружи не дублировать |
| 8 | Шрифты не загружены/битые пути | Локальные woff2 должны попасть в тему и экспорт | `font-display:swap`, системный fallback; проверка после Simply Static |
| 9 | CSS не применён после экспорта | Кэш/версии/пути | `filemtime()`-версии; проверка артефактов SS; никаких absolute URL в CSS |
| 10 | Непредсказуемость из-за глобальных стилей WP/KB | `global-styles-inline-css`, `kadence_blocks_*` | Только компонентные классы; `:where()` для прозы; не стилизовать `.kb-*` |
| 11 | Потеря читаемости при большом числе секций | 10 секций с разной вёрсткой | Ритм §2: не более 2 однотипных сеток подряд; чередование фонов `--yk-bg`/`--yk-bg-alt`; ограничение тёмных плашек |
| 12 | Доступность фокуса | `hide-focus-outline` у Kadence | Явный `:focus-visible` в наших компонентах |
| 13 | Несоответствие контента и дизайна | FAQ-текст испорчен, часть блоков не оформлена | Дизайн-этап не трогает текст; исправление текста — контент-этап; разметка FAQ переводится на `<details class="yk-faq__item">` при переверстке |
| 14 | Производительность при 186 страницах | Большие CSS/шрифты | Один CSS ≤50 КБ, 4 woff2, без JS-библиотек; Simply Static отдаёт статику |

---

## 11. Порядок будущей реализации (по согласованию, каждый шаг с проверкой)

| Шаг | Содержание | Файлы | Проверка |
|---|---|---|---|
| 1 | **Токены и база:** разделы TOKENS/FONTS/BASE/LAYOUT в `main.css` (только `:root`-переменные и скрытые примитивы, без визуальных изменений) | `assets/css/main.css` | `php -l` (не PHP), HTTP 200 на главной/архиве/20 городах, HTML и внешний вид не изменились (сравнение скриншотов/структуры), в CSS нет правил, влияющих на существующие классы |
| 2 | **CTA/кнопки/плашка/медиа-заглушка:** BRIDGE для `.yk-cta-btn` (тёмный текст на жёлтом, размеры `.yk-cta-large/medium/small`, `.yk-cta-secondary`), `[aria-disabled]`-стили, `.yk-btn`, `.yk-callout`, `.yk-media`, `.yk-badge/.yk-chip` | `assets/css/main.css` | Кнопки на главной/архиве/городах: контраст (≥4.5:1), hover без «прыжка» у disabled, `aria-disabled` выглядит неактивным; CTA-шорткод не менялся; калькулятор не затронут |
| 3 | **Типографика и заголовки секций, hero, breadcrumbs:** `.yk-section-head`, `.yk-hero`, `.yk-breadcrumbs`, `.yk-content`; подключение шрифтов (если одобрено D2) | `assets/css/main.css`, `assets/fonts/*`, `inc/assets.php` (preload) | 320–1440px без горизонтального скролла; один H1; читаемость; fallback при выключенном шрифте |
| 4 | **Секции городской страницы:** `template-parts/city/*` (hero, calculator, formats, how-work, conditions, steps, audience, local, faq, final-cta), `inc/sections.php` с переключателями `section_*`, `single-yc_city.php` → `yk_render_city_sections()`; старый `page-templates/page-city.php` остаётся резервом до сверки | PHP-модули темы + `main.css` | Москва: все 10 секций, переключатели работают, калькулятор стартует с города, CTA — по Workle-настройке, FAQ на `<details>`, перелинковка; 20/20 страниц 200; canonical/H1 не изменились; калькулятор и его 3 патча не тронуты; БД не менялась (кроме сохранения полей вручную) |
| 5 | **Архив и общие страницы:** `.yc-archive`/`.yc-region-*` → новые классы (hub-страница), главная и страницы на Kadence Blocks + `.yk-content`; приведение H1 к одному; `converted.css`-зависимость сокращается | шаблоны, контент страниц (отдельное согласование), `main.css` | Все страницы 200; визуальная целостность; sitemap/canonical; меню/калькулятор; в статике — ок |
| 6 | **Очистка:** удалить/вывести из обихода `conversion.css`, легаси `.yc-*`-правила, `calculator.js` и `[yk_city_calculator]`, `page-templates/page-city.php`/`page-calculator.php` (после замены), старые шаблоны; актуализировать `inc/assets.php` | тема, `functions.php` (по согласованию) | Регресс-прогон всех проверок; в HTML нет «мёртвых» CSS/JS; Simply Static (этап 9) |
| 7 | **Simply Static-проверка:** экспорт, локальная раздача статики, проверка шрифтов/медиа/CTA/калькулятора | по отдельному этапу | Артефакты без `ya-kurier.local`, шрифты и CSS на месте |

*Перед каждым шагом — бэкап; после — отчёт и остановка по правилам проекта.*


---

## 12. Противоречия и вопросы, требующие решения

### 12.1 Противоречия между текущим состоянием/документами и предлагаемой системой

1. **Файлы CSS.** `ARCHITECTURE_SPEC.md §10` предусматривала `tokens/base/components/city/site.css`, этап 2 создал `main.css`/`main.js`, а этот документ предлагает оставить один `main.css` с внутренними разделами (§6.1). Требуется подтверждение, что архитектура «один файл» — окончательная (или вернуться к дроблению позже).
2. **Глобальная палитра и шрифт Kadence** (синий `#2B6CB0`, системный шрифт) расходятся с выбранным направлением (кремовый/жёлтый/графит, Golos Text). Кодом Kadence-темы мы не управляем; если не менять настройки Customizer, шапка/подвал/ссылки останутся синими. См. вопрос D1.
3. **Контраст текущей CTA.** В `conversion.css` белый текст на `#FFD700` (≈1.5:1). Наша система требует тёмный текст. Исправление — изменение внешнего вида кнопок на существующих страницах; требует согласия (это часть шага 2 §11).
4. **Hero.** В `conversion.css` `.yc-hero` использует градиент и центрирование; новая система — плоский кремовый фон и левое выравнивание. Вид hero изменится при переходе на новые шаблоны.
5. **Контейнеры.** `conversion.css`: `.yc-section-inner` 1080px; Kadence: content-width 1290px; новая система: 1140/1240px. Три ширины в переходный период — зафиксировано, что новые секции используют `--yk-container`, старые — до миграции.
6. **FAQ-разметка.** В шаблоне города/главной используются классы `.lc-spoiler*` без каких-либо стилей и с испорченным текстом («асто задаваемые вопросы», «ожно ли…»). Новая система — `<details class="yk-faq__item">`. Исправление текста — за контент-этапом (не на дизайн-этапе).
7. **Неактивные CTA (`aria-disabled`).** В `inc/affiliate.php` и `kurier-calculator.php` уже выводится `<span aria-disabled="true">` без ссылки; CSS для него нет. Дизайн-система добавляет стили — это ожидаемое, а не новое поведение.
8. **Мобильная CTA калькулятора.** Плагин скрывает `.calc-btn` при `≤820px` (`display:none`). Дизайн-система предусматривает дублирующий CTA под калькулятором на узких экранах; текущее поведение плагина не меняется.
9. **Медиа.** `page-city.php` выводит `the_post_thumbnail()` (`has_post_thumbnail`) и `city_hero_image` (ACF) ещё не используется (фронтенд-вывод полей не реализован). Дизайн-система: заглушки CSS до появления фото; оба источника совместимы.
10. **Двойной H1 на главной** (`<h1 class="entry-title">` + `<h1 class="yc-home-h1">`) — зафиксировано ранее (SEO/шаблонный этап). Дизайн-система исходит из одного H1.
11. **`content-zone.php`** (упоминался в `ARCHITECTURE_SPEC.md §5/§6`) отсутствует в целевом списке файлов этапа 2 и не создан. Дизайн-система предполагает `.yk-content`-зону; файл `template-parts/city/content-zone.php` потребуется на шаге 4.

### 12.2 Вопросы на решение (до шага реализации)

- **D1.** Настраивать ли глобальные цвета/шрифт Kadence через Customizer (палитра под кремово-жёлтую систему, `Golos Text`), чтобы шапка/подвал/ссылки совпадали с контентом? (Рекомендуется «да»; это настройки темы, не код.)
- **D2.** Согласуется ли self-hosted шрифт `Golos Text` (4 файла woff2, ~150 КБ, OFL) против «только системный стек»?
- **D3.** Подтверждается ли «один `main.css`» (вместо дробления по §10 ARCHITECTURE_SPEC)?
- **D4.** Разрешить ли на шаге 2 (§11) изменение внешнего вида существующих кнопок `.yk-cta-btn` (тёмный текст на жёлтом, корректный disabled, размеры) — визуально изменит текущие страницы к лучшему?
- **D5.** Разрешить ли на шаге 4 замену FAQ-разметки `.lc-spoiler` на `<details class="yk-faq__item">` и (отдельно, в контент-этапе) исправление испорченных текстов?
- **D6.** Для шага 5: пересобирать ли главную и общие страницы на Kadence Blocks (тогда понадобится отдельное согласование правок контента), или сначала только стилизовать существующую разметку?
- **D7.** Нужен ли файл `template-parts/city/content-zone.php` (зона `post_content` в городском шаблоне) — подтвердить его создание на шаге 4.
- **D8.** Подтвердить, что `conversion.css` и легаси-классы удаляются только на шаге 6 после регресс-проверок.

---

## 13. Что НЕ делалось на этом этапе

- Файлы темы (PHP/CSS/JS), плагин калькулятора, `inc/*` — **не изменялись**.
- ACF, Rank Math, настройки WordPress, БД, контент — **не изменялись**.
- Новые файлы, кроме этого документа `DESIGN_SYSTEM_SPEC.md`, **не создавались**.
- Шаблоны, секции, шорткоды, изображения — **не добавлялись**.
- `ARCHITECTURE_SPEC.md` — **не редактировался**.

**Итог:** дизайн-система спроектирована (аудит → концепция → токены → типографика → сетка → CSS-архитектура → каталог компонентов → адаптивность → рекомендации → риски → порядок реализации). Реализация — только после согласования и с учётом решений D1–D8.

5. Конфликтов с Kadence по порядку загрузки нет: стили дочерней темы идут после `kadence-*` и `style.css`; правила `.yk-*` той же специфичности перекрывают. Глобальных селекторов (`body`, `h1`, `a`, `input`) в новой системе быть не должно.
