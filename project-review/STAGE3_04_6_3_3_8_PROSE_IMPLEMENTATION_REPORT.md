# STAGE 3-04.6.3.3.8 — PROSE CSS: отчёт о реализации

**Дата:** 19.12.2026. **Область:** только `assets/css/main.css` (`kadence-child`). **Реализовано:** `4.9 PROSE` (16 правил, 25 селекторных строк) в разделе `4. COMPONENTS`.

---

## 1. Состояние `main.css` до и после

| Параметр | До | После |
|---|---|---|
| Размер | 25 927 Б | 29 462 Б (+3 535) |
| Строк | 804 | 922 (+118) |
| SHA-256 (первые 16) | `941CD7F745135DDC` | `2EFB03D3234BA530` |
| Разделы | … · 4 COMPONENTS (4.1–4.8) · 5 MOTION | то же + **4.9 PROSE** |
| Токены `--yk-*` | 87 / 91 | 87 / 91 — без изменений |
| `@media`-блоков | 6 | 6 |

Эталон «до»: `%TEMP%\yk36338_main_before.css` (25 927 Б, SHA `941CD7F745135DDC`).

## 2. Точный diff

1. **Баннер (стр. 4):** `Stage 3-04.6.3.3.7: COMPONENTS — CTA bridge` → `Stage 3-04.6.3.3.8: COMPONENTS — prose`.
2. **Вставка `4.9. PROSE` (стр. 785–902, 118 строк)** — между концом `4.8 CTA BRIDGE` и заголовком `5. MOTION`.

Ключевые правила (в файле — с комментариями; здесь сжато):

```css
.yk-scope .yk-content > p { margin: 0 0 1em; max-width: var(--yk-measure); overflow-wrap: break-word; }

.yk-scope .yk-content > h2 { margin: 1.5em 0 .5em; font-size: var(--yk-fs-h2); line-height: var(--yk-lh-h2);
  letter-spacing: var(--yk-tr-h2); font-weight: var(--yk-fw-extra); color: var(--yk-ink); text-wrap: balance; overflow-wrap: break-word; }
.yk-scope .yk-content > h3 { margin: 1.25em 0 .5em; font-size: var(--yk-fs-h3); line-height: var(--yk-lh-h3);
  font-weight: var(--yk-fw-bold); color: var(--yk-ink); text-wrap: balance; overflow-wrap: break-word; }
.yk-scope .yk-content > h2:first-child,
.yk-scope .yk-content > h3:first-child { margin-top: 0; }

.yk-scope .yk-content > p a,
.yk-scope .yk-content > ul > li a,
.yk-scope .yk-content > ol > li a { color: var(--yk-info); text-decoration: underline; text-underline-offset: 3px; overflow-wrap: anywhere; }
.yk-scope .yk-content > p a:hover,
.yk-scope .yk-content > ul > li a:hover,
.yk-scope .yk-content > ol > li a:hover { color: var(--yk-ink); }

.yk-scope .yk-content > ul,
.yk-scope .yk-content > ol { margin: 0 0 1em; padding-left: 1.25em; }
.yk-scope .yk-content > ul { list-style: disc; }
.yk-scope .yk-content > ol { list-style: decimal; }
.yk-scope .yk-content > ul > li,
.yk-scope .yk-content > ol > li { margin-bottom: 6px; color: var(--yk-ink); font-size: var(--yk-fs-body);
  line-height: var(--yk-lh-body); overflow-wrap: break-word; }
.yk-scope .yk-content > ul > li::marker,
.yk-scope .yk-content > ol > li::marker { color: var(--yk-ink-3); }

.yk-scope .yk-content > table { width: 100%; margin: 0 0 1em; border-collapse: collapse; }
.yk-scope .yk-content > table th,
.yk-scope .yk-content > table td { padding: 8px 10px; border: 1px solid var(--yk-border); text-align: left;
  vertical-align: top; overflow-wrap: break-word; }
.yk-scope .yk-content > table th { background: var(--yk-bg-alt); font-weight: var(--yk-fw-bold); }

.yk-scope .yk-content > figure { margin: 0 0 1em; max-width: none; }
.yk-scope .yk-content > figure figcaption { margin-top: 6px; font-size: var(--yk-fs-xs);
  line-height: var(--yk-lh-xs); color: var(--yk-ink-3); }
```

**Итого:** 118 добавленных строк + 1 заменённая (баннер). Обратная сборка: файл без блока 4.9 и со строкой баннера 3.3.7 **побайтно равен исходному** (25 739 = 25 739 символов).

## 3. Фактические элементы и блоки контента

**Цепочка вывода** (`content-zone.php:179–185`): `section.yk-section.yk-content-zone` → `.yk-container` → `div.yk-content` → `the_content()`. Секция не добавляет собственных заголовка/CTA/обёрток; при пустом `post_content` partial завершается без вывода (`:61`, `:175–177`).

**Фактический контент сейчас:** REST-проверка (`/wp-json/wp/v2/yc_city?per_page=100&_fields=id,slug,content`) — **20 городов, non-empty content = 0** → секция контент-зоны на сайте сейчас **не выводится** ни у одного города.

**Планируемый материал** (Москва, `MOSCOW_PAGE_DRAFT.md`, «Блок 6b. Контент-зона», стр. 340–406; `MOSCOW_CONTENT_MAP.md`:185): H2 («Разбор: форматы сотрудничества…»), несколько H3, абзацы `<p>`, маркированные списки `<ul><li>`, текстовые отсылки к разделам; «при необходимости 1 мягкая CTA через `[yk_cta_button]`». Таблиц, цитат и изображений в черновике блока 6b нет; DS §6.4 дополнительно называет `figure` и `table` (полная ширина контейнера) и правило `table { width:100%; border-collapse: collapse }`.

| Элемент | В блоке 6b (факт/план) | В DS §6.4 | Реализовано |
|---|---|---|---|
| `p` | да | да (`max-width: --yk-measure`) | да |
| `h2` | да | да | да |
| `h3` | да | да | да |
| `ul > li` | да | да (`li`) | да (нативные маркеры) |
| `ol > li` | нет (в блоке 7, не 6b) | да (`li`) | да (универсально, Gutenberg) |
| `a` | возможны отсылки | не оговорено | да (внутри `p`/`li`) |
| `table` | нет | да | да |
| `figure` (+`figcaption`) | нет | да (`figure` — полная ширина) | да |
| `blockquote` | нет | нет | **нет** (см. §7) |
| `h4+` | нет | `h2/h3` | **нет** (см. §7) |
| `.kb-*` / `.kadence-*` | планируются блоки | «не стилизуем» | не затрагиваются |

---

## 4. Добавленные CSS-селекторы (16 правил)

| # | Селектор | Строка | Назначение |
|---|---|---|---|
| 1 | `.yk-scope .yk-content > p` | 797 | отступ `1em`, `max-width: --yk-measure`, перенос длинных слов |
| 2 | `.yk-scope .yk-content > h2` | 803 | `--yk-fs-h2/lh-h2/tr-h2`, `--yk-fw-extra`, `--yk-ink`, `balance`, отступы `1.5em 0 .5em` |
| 3 | `.yk-scope .yk-content > h3` | 814 | `--yk-fs-h3/lh-h3`, `--yk-fw-bold`, `--yk-ink`, `balance`, отступы `1.25em 0 .5em` |
| 4 | `… > h2:first-child, … > h3:first-child` | 824–825 | убрать верхний отступ первого заголовка |
| 5 | `… > p a, … > ul > li a, … > ol > li a` | 830–832 | ссылки: `--yk-info`, подчёркивание, `overflow-wrap: anywhere` |
| 6 | те же `… a:hover` | 839–841 | hover ссылок → `--yk-ink` |
| 7 | `… > ul, … > ol` | 846–847 | отступы `0 0 1em`, `padding-left: 1.25em` |
| 8 | `… > ul` | 852 | `list-style: disc` |
| 9 | `… > ol` | 853 | `list-style: decimal` |
| 10 | `… > ul > li, … > ol > li` | 855–856 | `margin-bottom: 6px`, `--yk-fs-body/lh-body`, `--yk-ink`, перенос слов |
| 11 | `… > ul > li::marker, … > ol > li::marker` | 864–865 | цвет маркера `--yk-ink-3` |
| 12 | `… > table` | 870 | `width: 100%`, `border-collapse: collapse`, `margin: 0 0 1em` (DS §6.4) |
| 13 | `… > table th, … > table td` | 876–877 | `padding: 8px 10px`, `1px solid --yk-border`, left/top, перенос слов |
| 14 | `… > table th` | 885 | фон `--yk-bg-alt`, `--yk-fw-bold` |
| 15 | `… > figure` | 891 | `margin: 0 0 1em`, `max-width: none` (полная ширина, DS §6.4) |
| 16 | `… > figure figcaption` | 896 | `--yk-fs-xs`, `--yk-lh-xs`, `--yk-ink-3`, `margin-top: 6px` |

Все 25 селекторных строк начинаются с `.yk-scope .yk-content`.

## 5. Применённые токены

`--yk-measure`, `--yk-fs-h2`, `--yk-lh-h2`, `--yk-tr-h2`, `--yk-fw-extra`, `--yk-fs-h3`, `--yk-lh-h3`, `--yk-fw-bold`, `--yk-ink`, `--yk-info`, `--yk-fs-body`, `--yk-lh-body`, `--yk-ink-3`, `--yk-border`, `--yk-bg-alt`, `--yk-fs-xs`, `--yk-lh-xs`.
Новых токенов нет; значения не менялись (87/87, 0 отличий).
Литералы: `1em`, `1.5em`, `0.5em`, `1.25em`, `6px`, `3px`, `8px 10px`, `1px` (отступы/геометрия, токенов нет).

## 6. Адаптивное поведение

- **Абзацы:** `max-width: var(--yk-measure)` (68ch) ограничивает длину строки; на узких экранах ширина по контейнеру.
- **Заголовки:** `clamp`-токены (`--yk-fs-h2` 24→34; `--yk-fs-h3` 19→23), `text-wrap: balance`.
- **Длинные слова/ссылки:** `overflow-wrap: break-word` на `p`, `h2`, `h3`, `li`, `th`, `td`; `overflow-wrap: anywhere` на ссылках — не рвёт вёрстку.
- **Таблицы:** `width: 100%`, `border-collapse`, перенос в ячейках; фиксированной ширины нет → нет горизонтального скролла от самих правил.
- **Figure:** полная ширина контейнера (`max-width: none`), изображение наследует `max-width:100%; height:auto` из BASE (`.yk-scope img`).

## 7. Возможные конфликты с Gutenberg / Kadence

- **Только прямые дети** (`>` от `.yk-content`): обёртки блоков `.kb-*`, `.kadence-*` (например `.kb-row-layout-wrap`) и их внутренние `p/h2/li` **не матчатся** → блоки Kadence не переопределяются (DS §6.4; §6.2 п.4), `.kb-row-layout-wrap` остаётся на всю ширину.
- **Ссылки** стилизуются только внутри `> p` / `> ul > li` / `> ol > li` — кнопки/ссылки блоков (`.kb-btn*` и пр.) не затронуты.
- **Специфичность:** `.yk-scope .yk-content > p` = (0,2,1) — перекрывает базовые `p` Kadence (0,0,1) и `.entry-content p` (0,1,1), но ниже типовых классовых правил блоков; `:where()` не использован, т.к. требуется буквальный префикс `.yk-scope .yk-content` (см. O-4.9-1).
- **Классы `.wp-block-*`** не стилизуются (в DS §6.4 не описаны, в текущем контенте не подтверждены).
- **Если шорткод `[yk_cta_button]`** вставлен отдельным блоком — его стилизует 4.8 BRIDGE; крайний случай — шорткод внутри `<p>` (не типично), тогда `> p a` может повлиять на цвет ссылки CTA (зафиксировано).
- **Калькулятор:** контент-зона не содержит `#calc-yandex-eda`; правила её не затрагивают.

---

## 8. Результаты проверок (раздел «Проверки» задания)

| # | Проверка | Результат |
|---|---|---|
| 1 | Соответствие CSS фактической разметке | **OK** — селекторы повторяют контракт DS §6.4 и состав блока 6b; фактический `post_content` городов пуст (REST: 20/0), секция не выводится; ничего «гипотетического» сверх DS не добавлено |
| 2 | Отсутствие конфликтов с реализованными компонентами | **OK** — только прямые дети `.yk-content`; `.yk-list`, `.yk-callout`, `.yk-steps`, `.yk-media`, `.yk-cta`, `.kb-*` не затрагиваются |
| 3 | Отсутствие дублирующих селекторов | **OK** — `.yk-content` в файле до этапа не встречался (0) |
| 4 | Корректность CSS-синтаксиса | **OK** — Node: глубина 0, `{}` 97/97, 402 декларации, 6 `@media`, пустых блоков 0, `;;` 0 |
| 5 | Все новые селекторы ограничены `.yk-scope .yk-content` | **OK** — 25/25 селекторных строк с этим префиксом (программная проверка: BAD_PREFIX = 0) |
| 6 | Нет глобальных селекторов и `!important` | **OK** — элементных селекторов вне `.yk-content` нет; `!important` — 1 вхождение, комментарий баннера (стр. 15) |
| 7 | Токены не изменены | **OK** — 87 до / 87 после, 0 отличий |
| 8 | Предыдущие разделы сохранены побайтно | **OK** — без блока 4.9 и строки баннера файл совпадает с исходным (25 739 = 25 739) |
| 9 | MOTION не изменён и остаётся последним | **OK** — `5. MOTION` стр. 903–905, `@media` стр. 912, файл заканчивается `}` (стр. 920) |
| 10 | Изменён только разрешённый файл | **OK** — скан mtime: только `assets/css/main.css` (29 462 Б, 16:05:56); эталон «до» и probe-скрипт — в `%TEMP%`; PHP/JS/DS/preview/плагин/ACF/БД/настройки не тронуты |
| 11 | HTTP-проверки | **OK** — `main.css` → 200 (29 462 Б), содержит `.yk-scope .yk-content > p`, `> h2`, `> table`, `5. MOTION`; главная, `/rabota-kurerom/`, `/rabota-kurerom/moskva/` → 200 |

## 9. Открытые вопросы и ограничения

- **O-4.9-1 (специфичность).** DS §6.2 п.8 рекомендует `:where(.yk-content) p` (нулевая специфичность класса); по требованию этапа префикс `.yk-scope .yk-content` оставлен буквальным → (0,2,1). Блоки защищены комбинатором `>` (внутренние элементы `.kb-*` не матчатся). Если при визуальной проверке понадобится «прозрачная» типографика внутри блоков — обернуть `.yk-content` в `:where()` отдельным решением.
- **O-4.9-2 (`blockquote`).** В DS §6.4 и блоке 6b цитат нет → правило не добавлялось (по требованию «не добавляй для гипотетических блоков»). Если редакция введёт цитаты — отдельный шаг.
- **O-4.9-3 (`h4+`).** DS называет только `h2/h3`; в блоке 6b — H2/H3. `h4` в контенте не стилизован.
- **O-4.9-4 (вертикальные отступы).** `1em` между абзацами, `1.5em/.5em` у H2, `1.25em/.5em` у H3 — литералы (в DS не зафиксированы); проверить визуально.
- **O-4.9-5 (цвет ссылок).** `--yk-info`, hover `--yk-ink` — в DS не зафиксировано (выбрано из палитры); подтвердить визуально.
- **O-4.9-6 (широкие таблицы).** Простые таблицы контента получают `width:100%` без обёртки-скролла; для заведомо широких таблиц предусмотрен компонент `.yk-table-scroll`/`.yk-table` (DS §7.14, задел) — рекомендация редактору.
- **O-4.9-7 (`figure`/`figcaption`).** Реализованы по DS §6.4 (полная ширина); в текущем контенте отсутствуют.
- **Сейчас контент-зона не выводится** (все 20 `post_content` пусты) — визуальная проверка возможна только после наполнения контента и интеграции `.yk-scope`.
- Кэш: версия `yk-main-css` в `inc/assets.php` осталась `0.1.0` — локально жёсткая перезагрузка.

## 10. Изменённые файлы

| Файл | Изменение |
|---|---|
| `app\public\wp-content\themes\kadence-child\assets\css\main.css` | баннер этапа + вставка `4.9 PROSE` (стр. 785–902) |
| `Референс\STAGE3_04_6_3_3_8_PROSE_IMPLEMENTATION_REPORT.md` | создан этот отчёт |

Временный probe-скрипт `%TEMP%\yk36338_probe.php` — вне проекта. Других изменений в проекте нет.

## 11. Итоговый вердикт

**Готово.** Реализован `4.9 PROSE` (16 правил) для прямых детей `.yk-content`: абзацы (measure 68ch), H2/H3, ссылки, `ul`/`ol` с нативными маркерами, `table`, `figure`/`figcaption`; всё под `.yk-scope .yk-content`; блоки Kadence и другие компоненты не затронуты; токены, предыдущие разделы и MOTION не изменены; MOTION последний. Все 11 проверок выполнены.

**Остановка:** другие этапы не начинались. Жду проверки отчёта и отдельного разрешения.