# STAGE3_04_4_SECTIONS_REGISTRY_REPORT.md — отчёт о реализации реестра секций городской страницы

**Этап:** 3-04.4 — реализация реестра секций городской страницы.
**Дата:** 18.12.2026.
**Изменённый файл:** `wp-content/themes/kadence-child/inc/sections.php` (446 → 11 837 Б).
**Созданный файл:** этот отчёт.
Модуль **не подключён** в `functions.php` и **не вызывается** из шаблонов; partial-файлы не создавались; `template-tags.php`, `acf-schema.php`, `page-city.php`, `single-yc_city.php`, CSS/JS, ACF, БД, настройки WordPress и документы **не изменялись**.

---

## 1. Реализованные функции (`inc/sections.php`)

Все функции — с `function_exists()`-guard; файл — с `ABSPATH`-guard.

| Функция | Назначение |
|---|---|
| `yk_city_get_sections()` | Возвращает фиксированный реестр 11 секций: ключ → `order`, `label`, `partial`, `toggle`, `has_data`. Сортировка по `order`, статический кэш. |
| `yk_city_get_section( $key )` | Одна запись реестра по стабильному ключу или `null` (неизвестный ключ, не-строка, пустая строка). |
| `yk_city_section_toggle_is_on( $toggle, $post = null )` | Проверка ACF-переключателя: нет переключателя → `true`; есть `yk_city_field_bool()` → он (ACF-safe, default ON); иначе fallback на `get_field()` с тем же правилом (отсутствие значения / ACF → `true`); без ACF → `true`. |
| `yk_city_section_has_data( $key, $post = null )` | `has_data = null` → `true` (статическая секция); callback отсутствует → `false`; иначе `(bool)` результата callback. |
| `yk_city_section_is_enabled( $key, $post = null )` | `toggle ON AND has_data`. Неизвестный ключ → `false`. |
| `yk_city_section_has_calculator( $post = null )` | Data-callback калькулятора: `function_exists('shortcode_exists') && shortcode_exists('yandex_calc')`. |
| `yk_city_section_has_final_cta( $post = null )` | Data-callback финального CTA: `yk_get_affiliate_url()` существует и возвращает непустую строку (реальный URL; fallback-источников нет). |
| `yk_render_city_sections( $post = null )` | Рендер-вход (пока не вызывается): `get_post()` → проверка `post_type === 'yc_city'` → цикл по реестру → для включённых секций `get_template_part( 'template-parts/city/{partial}', null, array( 'post' => $post ) )`; отсутствующий partial пропускается безопасно (`locate_template()` → `''` → `continue`). |

---

## 2. Точный реестр 11 секций

Порядок фиксированный (ARCHITECTURE_SPEC §6.1), поле `sections_order` не создаётся. Двенадцатой секции нет.

| № | Ключ | label | Partial | ACF-переключатель | Проверка данных (`has_data`) |
|---|---|---|---|---|---|
| 1 | `hero` | Hero | `hero` | — (нет; всегда) | — (статическая) |
| 2 | `calculator` | Калькулятор | `calculator` | `section_calculator` | `yk_city_section_has_calculator` |
| 3 | `formats` | Форматы доставки | `formats` | `section_formats` | — |
| 4 | `how_work` | Как устроена работа | `how-work` | `section_how_work` | — |
| 5 | `conditions` | Условия и требования | `conditions` | `section_conditions` | — |
| 6 | `steps` | Как начать | `steps` | `section_steps` | — |
| 7 | `content_zone` | Контент-зона | `content-zone` | — (нет; по данным) | `yk_city_has_content` |
| 8 | `audience` | Кому подойдёт | `audience` | `section_audience` | — |
| 9 | `local` | Локальные особенности | `local` | `section_local` | `yk_city_has_local_data` |
| 10 | `faq` | FAQ | `faq` | `section_faq` | `yk_city_has_faq` |
| 11 | `final_cta` | Финальный CTA | `final-cta` | `section_final_cta` | `yk_city_section_has_final_cta` |

---

## 3. Соответствие ACF-переключателей фактической схеме

Проверено по `acf_get_fields( 'group_yk_city_sections' )`: **9 переключателей**, все 9 используются реестром, «лишних»/неиспользуемых полей-переключателей нет.

| Секция | Переключатель | Поле в схеме |
|---|---|---|
| calculator | `section_calculator` | есть |
| formats | `section_formats` | есть |
| how_work | `section_how_work` | есть |
| conditions | `section_conditions` | есть |
| steps | `section_steps` | есть |
| audience | `section_audience` | есть |
| local | `section_local` | есть |
| faq | `section_faq` | есть |
| final_cta | `section_final_cta` | есть |

`hero` и `content_zone` — без переключателя: hero всегда; content_zone — по непустому `post_content` (ARCHITECTURE §6.1, §6.2).

---

## 4. Callbacks наличия данных

| Секция | Callback | Что проверяет | Где определён |
|---|---|---|---|
| calculator | `yk_city_section_has_calculator` | `shortcode_exists('yandex_calc')` (плагин калькулятора активен, шорткод зарегистрирован). Плагин и шорткод не меняются | `inc/sections.php` |
| content_zone | `yk_city_has_content` | `trim( $post->post_content ) !== ''` | `inc/template-tags.php` (этап 3-04.3) |
| local | `yk_city_has_local_data` | 8A (`city_local_requirements` через `yk_city_field_html`) или хотя бы один список 8B (`city_features`, `popular_areas`, `transport_features`, `local_examples` через `yk_city_lines`). Локальный FAQ не учитывается | `inc/template-tags.php` |
| faq | `yk_city_has_faq` | `! empty( yk_city_common_faq() ) || ! empty( yk_city_local_faq( $post ) )` | `inc/template-tags.php` |
| final_cta | `yk_city_section_has_final_cta` | `function_exists('yk_get_affiliate_url') && '' !== yk_get_affiliate_url()` — только реальный URL, без fallback | `inc/sections.php` |

Статические секции (`formats`, `how_work`, `conditions`, `steps`, `audience`, а также `hero`) имеют `has_data = null`: их текст/разметка — в partial/PHP и существует всегда, отдельной проверки данных не требуется.

---

## 5. Логика доступности секции

`yk_city_section_is_enabled( $key, $post )` = `toggle ON AND has_data`:

- выключенный переключатель всегда запрещает вывод (даже если данные есть);
- включённый переключатель не гарантирует вывод при отсутствии данных;
- при недоступности ACF переключатель считается включённым (default ON), ACF-данные пустые;
- при отсутствии helper-функции секция не вызывает fatal: `has_data`-callback отсутствует → `false`; переключатель при отсутствии `yk_city_field_bool()` проверяется через `get_field()`, при отсутствии и его → `true`;
- пустые строки и пустые массивы не считаются данными (через `(bool)` callback'ов и логику хелперов);
- FAQ доступен только при наличии хотя бы одной корректной пары (локальные пары включаются только при непустых `q` и `a`);
- `local` учитывает только локальные данные (8A/8B), не подменяя их общими сведениями.

---

## 6. Особые случаи

- **Hero:** без переключателя и без `has_data`; eyebrow/чипы/кнопки-якоря/медиа-заглушка — статические (PHP), H1 — `yk_city_get_h1()` с fallback; секция полноценна независимо от заполнения ACF.
- **Calculator:** гейт по факту регистрации шорткода `[yandex_calc]`; плагин и шорткод не изменялись.
- **Local:** проверяются только локальные данные (8A/8B); у Москвы `local` доступен (заполнено 8A), у Казани — нет.
- **FAQ:** используется `yk_city_has_faq()` с проверкой `function_exists` внутри `yk_city_section_has_data()`; при пустых общем и локальном наборах секция не выводится.
- **Content-zone:** при пустом `post_content` `has_data = false` → пустой блок не создаётся; при отсутствующем файле `content-zone.php` секция безопасно пропускается (`locate_template`).
- **Final CTA:** гейт по реальному URL (`yk_workle_url` через `yk_get_affiliate_url()`); при пустой настройке секция недоступна (неактивная ссылка не считается CTA).
- **Невалидный пост:** `yk_render_city_sections()` возвращает управление без вывода (нет поста / `post_type !== 'yc_city'`).


---

## 7. Результаты тестирования

Все тесты — без записи в БД (симуляции через фильтры ACF/WP в памяти процесса; изолированные запуски без WP).

| № | Проверка | Результат |
|---|---|---|
| 1 | `php -l inc/sections.php` | **No syntax errors detected** |
| 2 | Состав реестра | ровно **11** секций |
| 3 | Фиксированный порядок | **YES**: `hero, calculator, formats, how_work, conditions, steps, content_zone, audience, local, faq, final_cta` |
| 4 | Соответствие переключателей схеме | 9/9 найдены в `group_yk_city_sections`; «плохих» — 0; неиспользуемых переключателей — 0 |
| 5 | Наличие callbacks | 5/5 (`yk_city_section_has_calculator`, `yk_city_has_content`, `yk_city_has_local_data`, `yk_city_has_faq`, `yk_city_section_has_final_cta`) |
| 6 | Доступность, Москва (13) | enabled: hero, calculator, formats, how_work, conditions, steps, audience, local (8/11); off: content_zone (нет `post_content`), faq (нет вопросов), final_cta (URL пуст) |
| 7 | Доступность, Казань (19) | enabled: hero, calculator, formats, how_work, conditions, steps, audience (7/11); `local` off (8A/8B пусты) |
| 8 | Переключатель off | симуляция `section_calculator='0'` (фильтр `acf/pre_load_metadata` + сброс кэша) → `toggle=false`, `enabled=false` |
| 9 | CTA URL | симуляция `pre_option_yk_workle_url` → `final_cta enabled=true`; после снятия → `false` |
| 10 | Пустые данные | `content_zone`, `faq`, `local` (Казань) → disabled; пустой вывод не создаётся |
| 11 | Отсутствующий partial | подставной `post_content` включает `content_zone`; файл `content-zone.php` отсутствует → пропущен (`content-zone skipped=YES`), fatal/warnings нет, вывод 0 байт |
| 12 | Порядок и состав вызовов partials | Москва: `hero,calculator,formats,how-work,conditions,steps,audience,local`; Казань: `hero,calculator,formats,how-work,conditions,steps,audience`; вывод — 0 байт (partials-заглушки пустые) |
| 13 | Невалидный пост / не город | `999999` → вывод 0; страница ID 8 (`post_type=page`) → 0 вызовов |
| 14 | Недоступные helper'ы и ACF (изолированный запуск) | toggle → `true`; `has_data('hero')` → `true`; `local`/`content_zone` (callbacks отсутствуют) → `false`; `calculator` без `shortcode_exists` → `false`; `final_cta` без `yk_get_affiliate_url` → `false`; `is_enabled('hero')` → `true`; `render` без `get_template_part` → «no fatal, output len=0»; неизвестный ключ → `false`/`null` |
| 15 | Fallback переключателя без `yk_city_field_bool` | изолированно: `get_field` возвращает `false` → `false`; `null` → `true` |
| 16 | Повторное подключение файла | `require` дважды → без fatal, реестр 11 |
| 17 | Автоподключение | при обычной загрузке WordPress `yk_city_get_sections`/`yk_render_city_sections` **не определены** (модуль не подключён) |
| 18 | HTTP контрольных городов | `moskva`, `kazan`, `sankt-peterburg`, `tolyatti` — **200** |
| 19 | Логи PHP | после правки новых ошибок нет (2 записи от 17.12 22:17 UTC — от диагностического теста этапа 3-04.3.1, не от `sections.php`) |

---

## 8. Подтверждение неизменности frontend

- Контрольные города: Москва, Казань, Санкт-Петербург, Тольятти.
- HTML снят «до» (до правки `sections.php`) и «после»; сравнение побайтово после нормализации динамических `datePosted`/`validThrough` в JSON-LD → **IDENTICAL** для всех 4 городов.
- `functions.php`, шаблоны, partials, CSS/JS, ACF и БД не изменялись; модуль не подключён.

---

## 9. Список изменённых файлов

| Файл | Изменение |
|---|---|
| `wp-content/themes/kadence-child/inc/sections.php` | Заготовка заменена на реестр секций и функции доступности/рендера (446 → 11 837 Б) |
| `Референс/STAGE3_04_4_SECTIONS_REGISTRY_REPORT.md` | этот отчёт (новый файл) |

---

## 10. Замечания и открытые вопросы

1. **Имена функций** отличаются от §6.4–6.5 `STAGE3_04_2_ARCHITECTURE_DECISIONS.md` (`yk_city_sections_registry` / `yk_city_section_enabled` / `yk_city_render_section`): реализованы имена из задания этапа 3-04.4 (`yk_city_get_sections`, `yk_city_get_section`, `yk_city_section_is_enabled`, `yk_city_section_has_data`, `yk_render_city_sections`, `yk_city_section_toggle_is_on`). Алиасы не создавались — при подключении использовать эти имена.
2. `final_cta` не выводится, пока `yk_workle_url` пуст (по решению этапа: неактивная кнопка не считается CTA). После заполнения URL секция включится автоматически.
3. `hero` не имеет `has_data`/переключателя: лид, чипы, кнопки-якоря и медиа-заглушка статические (PHP), H1 — helper с fallback.
4. `steps` содержит CTA-шорткод, но не гейтится по URL: его содержание (шаги, callout) самодостаточно; гейт по URL применён только к `final_cta`.
5. `faq` пуст до утверждения состава общего FAQ (C8 / O-1 в решениях 3-04.2); после наполнения `yk_city_common_faq()` секция заработает без изменений реестра.
6. `yk_city_section_toggle_is_on()` использует `yk_city_field_bool()` (этап 3-04.3); если helper окажется недоступен, есть fallback на `get_field()`; если недоступен и он — переключатель считается включённым.

---

**Статус:** этап 3-04.4 выполнен. Partial-файлы не создавались, модуль не подключался, шаблоны не менялись; система рендеринга не подключена.

