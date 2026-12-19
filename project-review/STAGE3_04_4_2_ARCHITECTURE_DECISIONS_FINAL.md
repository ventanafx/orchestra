# STAGE3_04_4_2_ARCHITECTURE_DECISIONS_FINAL.md — окончательные архитектурные решения по реестру секций

**Этап:** 3-04.4.2 — фиксация решений D-1…D-5 и точечная корректировка реестра.
**Дата:** 18.12.2026.
**Статус:** решения владельца зафиксированы; выполнена одна точечная правка `inc/sections.php` (строка 61, согласно D-1). Partial-файлы не создавались; модуль не подключался; прочие файлы, ACF, БД и настройки WordPress не изменялись.

---

## 1. Основание и статус проверки 3-04.4.1

- Проверка `Референс/STAGE3_04_4_1_ARCHITECTURE_VERIFICATION.md` (34 733 Б, 276 строк) завершена в режиме read-only; итоговая категория — **C**: единственное кодовое расхождение с архитектурой — гейт секции `final_cta` по партнёрскому URL.
- Подтверждённые факты проверки:
  - контракт передачи `$args['post']` работает (WP 7.2; `get_template_part()` → `locate_template(..., $args)` → `load_template(..., $args)`, `$args` доступен в partial); реестр передаёт `array( 'post' => WP_Post )`;
  - `[yk_cta_button]` при пустом `yk_workle_url` выводит неактивный `<span aria-disabled="true">` без `<a>`/`href` (`inc/affiliate.php:240`);
  - `shortcode_exists('yandex_calc')` — достаточный критерий допуска калькулятора (шорткод зарегистрирован, `get_cities()` с фоллбэком, все 20 городов есть в данных плагина);
  - `has_data = null` для `formats`, `how_work`, `conditions`, `steps`, `audience`, `hero` — корректно;
  - точка входа `yk_render_city_sections()` совпадает с `ARCHITECTURE_SPEC.md` §6.2 (стр. 199).

---

## 2. Решения D-1…D-5 (окончательно)

### D-1. Финальная CTA — вариант A (принято)

Доступность секции `final_cta` **не зависит** от наличия партнёрского URL. Требуемое поведение:

| Состояние | Результат |
|---|---|
| `section_final_cta` включён, Workle URL заполнен | Секция отображается, кнопка активна |
| `section_final_cta` включён, Workle URL пуст | Секция отображается, кнопка **неактивна** (`<span class="yk-cta-btn yk-cta-btn--disabled" aria-disabled="true">`, без `<a>`/`href` — уже реализовано в `inc/affiliate.php`) |
| `section_final_cta` выключен | Секция не отображается |

Основание: `ARCHITECTURE_SPEC.md` §6.2 п. 9 (стр. 210: «пусто → неактивная кнопка») и `MOSCOW_PAGE_DRAFT.md` блок 10 (стр. 566). Единое поведение CTA для `steps` и `final_cta`.

Изменения в коде: только запись `final_cta` в реестре (`inc/sections.php`, строка 61) — `has_data` → `null`. Функция `yk_city_section_has_final_cta()` **сохранена без изменений** (может использоваться в partial при необходимости); механизм `[yk_cta_button]` и `inc/affiliate.php` не изменялись.

### D-2. Якоря (правило для будущих partial)

- ссылки `#calc` выводятся только при доступности секции `calculator`;
- ссылки `#steps` — только при доступности секции `steps`;
- проверка: `yk_city_section_is_enabled( $key, $city )` (с `function_exists`-guard);
- `calculator.php` гарантирует ровно один `id="calc"`, `steps.php` — ровно один `id="steps"`;
- правило распространяется на все внутренние ссылки страницы (включая `formats.php` → `#calc`);
- если целевая секция недоступна — ссылка **не выводится** (без выдуманных замен).

### D-3. Контракт partial-файлов

1. `$args['post']` — единственный источник объекта города.
2. Ожидаемый объект — `WP_Post` с `post_type = yc_city`.
3. В начале partial — проверка `ABSPATH` и корректности `$args['post']` (`isset` + `instanceof WP_Post`, иначе `return`).
4. Глобальный `$post` не используется как самостоятельный источник данных о городе.
5. ACF читается с явной передачей ID города (`yk_city_field*( $name, $city->ID )`).
6. H1 — только через `yk_city_get_h1( $city )` (единственный `<h1>` в `hero.php`).
7. Для `content-zone.php`, если потребуется `the_content()`: сохранить прежнее состояние глобального `$post`; установить контекст `$city`; вызвать `setup_postdata( $city )`; вывести содержимое; корректно восстановить исходный глобальный контекст и состояние WordPress после выполнения. **Не считать без проверки, что одного `wp_reset_postdata()` достаточно** для восстановления произвольного предыдущего `$post` (пример корректного восстановления: сохранить `$prev = isset( $GLOBALS['post'] ) ? $GLOBALS['post'] : null;` → установить/`setup_postdata` → вывод → `wp_reset_postdata()` → вернуть `$GLOBALS['post'] = $prev;` и при необходимости повторно `setup_postdata( $prev )`).

Реализация контракта — на этапе partial-файлов; сейчас только зафиксировано.

### D-4. Имена функций (окончательный API)

| Назначение | Окончательное имя |
|---|---|
| Реестр секций | `yk_city_get_sections()` |
| Одна запись реестра | `yk_city_get_section( $key )` |
| Проверка переключателя ACF | `yk_city_section_toggle_is_on( $toggle, $post = null )` |
| Проверка наличия данных | `yk_city_section_has_data( $key, $post = null )` |
| Доступность секции (toggle + data) | `yk_city_section_is_enabled( $key, $post = null )` |
| Точка входа рендера | `yk_render_city_sections( $post = null )` |

Имена из §6.4–6.5 `STAGE3_04_2_ARCHITECTURE_DECISIONS.md` (`yk_city_sections_registry`, `yk_city_section_enabled`, `yk_city_render_section`) считать **устаревшими формулировками**. Функции не переименовываются, алиасы не создаются, сигнатуры не меняются. Публичные data-callbacks: `yk_city_section_has_calculator()`, `yk_city_section_has_final_cta()` (последняя сохраняется, в реестре больше не подключена).

### D-5. Московский шаг КИС «АРТ»

- информация о КИС «АРТ» показывается только на странице Москвы;
- для остальных городов московское требование не выводится;
- общая последовательность шагов регистрации/начала работы остаётся логичной;
- альтернативные требования/процедуры для других городов не придумываются;
- если потребуется заменить московский шаг общим содержанием — использовать только подтверждённый материал проекта; при его отсутствии текст согласуется отдельно.

Реализация — на этапе partial (`steps.php`), контент сейчас не меняется.

---

## 3. Точный объём изменения `inc/sections.php`

Файл: `wp-content/themes/kadence-child/inc/sections.php` (11 837 → 11 810 Б; строк 289 → 289). Изменена **ровно одна строка — 61**:

**До:**
```php
'final_cta'    => array( 'order' => 11, 'label' => 'Финальный CTA',         'partial' => 'final-cta',    'toggle' => 'section_final_cta',  'has_data' => 'yk_city_section_has_final_cta' ),
```
**После:**
```php
'final_cta'    => array( 'order' => 11, 'label' => 'Финальный CTA',         'partial' => 'final-cta',    'toggle' => 'section_final_cta',  'has_data' => null ),
```

- `toggle` (`section_final_cta`), `partial`, `order`, `label` — без изменений;
- записи остальных 10 секций — без изменений (проверено сравнением снимка файла до/после: diff = только строка 61);
- функция `yk_city_section_has_final_cta()` сохранена и не изменена (строки 211–229);
- `inc/affiliate.php`, `inc/template-tags.php`, `functions.php`, шаблоны, ACF-схема, БД, настройки — не изменялись.

---

## 4. Проверки и результаты

| № | Проверка | Результат |
|---|---|---|
| 1 | `php -l inc/sections.php` | No syntax errors detected |
| 2 | `final_cta.has_data` | `NULL` (`final_cta has_data=NULL`, `toggle='section_final_cta'`) |
| 3 | Управление переключателем | матрица ниже — корректна |
| 4 | `yk_city_section_has_final_cta()` | функция существует; поведение не изменено: пустой URL → `false`, URL задан → `true` |
| 5 | Остальные 10 записей | `has_data`: hero `null`, calculator `yk_city_section_has_calculator`, formats `null`, how_work `null`, conditions `null`, steps `null`, content_zone `yk_city_has_content`, audience `null`, local `yk_city_has_local_data`, faq `yk_city_has_faq` — без изменений |
| 6 | Прочие файлы | не изменялись (mtime: `template-tags.php` 18.12 0:52, `page-city.php` 17.12 23:39, `functions.php` 17.12 23:15, `acf-schema.php` 17.12 21:51, `main.css` 17.12 0:01) |
| 7 | HTTP | Москва — 200, Казань — 200 |
| 8 | HTML | идентичен этапу 3-04.4 (`IDENTICAL` для Москвы и Казани, после нормализации `datePosted`/`validThrough`) |
| 9 | Логи PHP | новых не-imagick записей нет (последняя — 17.12.2026 22:17 UTC, диагностика этапа 3-04.4.1) |

### Матрица `final_cta` (изолированные тесты, без записи в БД)

| Сценарий | Метод | `is_enabled('final_cta', 13)` |
|---|---|---|
| Переключатель включён (default), Workle URL пуст | по умолчанию | **`true`** |
| Переключатель включён, Workle URL задан | `pre_option_yk_workle_url` в памяти (снят после теста) | **`true`** (при этом `yk_city_section_has_final_cta()` → `true`) |
| Переключатель выключен, Workle URL задан | `acf/pre_load_metadata` `'0'` + `acf_flush_value_cache` (снято после теста) | **`false`** |
| Возврат к дефолту (URL пуст) | фильтры удалены | **`true`** |

### Контроль других секций (после правки)

- `calculator`: Москва `true`, Казань `true`;
- `content_zone`: `false` (обе);
- `local`: Москва `true`, Казань `false`;
- `faq`: `false` (обе);
- рендер-порядок: Москва — `hero, calculator, formats, how-work, conditions, steps, audience, local, final-cta` (9 вызовов); Казань — без `local`, с `final-cta` (8 вызовов); вывод partials — 0 байт (заглушки пустые).

---

## 5. Что остаётся за пределами текущего этапа

- Создание/редактирование partial-файлов (`template-parts/city/*`, включая `content-zone.php`) — **не выполнялось**;
- подключение `inc/sections.php` в `functions.php` — **не выполнялось**;
- изменение `single-yc_city.php` / `page-templates/page-city.php` — **не выполнялось**;
- перенос CSS, правки шаблонов, ACF-схемы/значений, БД, настроек WordPress — **не выполнялось**;
- реализация правил D-2, D-3, D-5 — на этапе partials; D-4 — только зафиксировано.

---

## 6. Статус

Решения D-1…D-5 зафиксированы; расхождение реализации реестра с `ARCHITECTURE_SPEC.md` §6.2 п. 9 устранено одной строкой в `inc/sections.php`. Реестр готов к использованию на этапе создания partial-файлов (после отдельного разрешения на этап 3-04.5).

