# STAGE I-2 — SECTIONS REGISTRY INCLUDE — REPORT

**Дата:** 19.12.2026. **Режим:** подготовительный — подключён только `inc/sections.php` в `functions.php`. Новый шаблон не создавался, `yk_render_city_sections()` не вызывался; БД/ACF/шаблоны/partials/CSS/JS/плагины не менялись.

---

## 1. Состояние до изменения (READ-ONLY проверки)

- **`functions.php`:** 13 402 Б, 296 строк, SHA-256 `60D09F8D6B501EB77AD4E951788C08EDEBC24210F8798493DF5FDE33819AC776`. Подключения модулей — стр. 32–36: `post-types.php`, `assets.php`, `acf-schema.php`, `affiliate.php`, `template-tags.php`. `sections.php` **нигде не подключался** (поиск по всей теме: 0 вхождений `require/include` с `sections.php`).
- **`inc/sections.php`:** существует — 11 810 Б, SHA-256 `861894711ED07D8B6B072BE4069F87F545A394C47D25E96878D1C95900748647`; только объявления функций в `function_exists`-guard'ах (верхний уровень: `ABSPATH`-guard + 5 guard-блоков), **побочных эффектов/хуков нет**.
- **Зависимости файла и доступность к точке подключения:**
  - `yk_city_field_bool()` — `inc/template-tags.php:158` (подключается стр. 36) ✔;
  - `yk_get_affiliate_url()` — `inc/affiliate.php:173` (стр. 35) ✔;
  - callback'и `has_data`: `yk_city_has_content` / `yk_city_has_local_data` / `yk_city_has_faq` — `inc/template-tags.php:353/370/399` ✔; вызовы через `call_user_func` с `function_exists`-guard (отсутствие хелпера не даёт fatal);
  - прочие перекрёстные вызовы — внутренние функции самого `sections.php`.
- **Расхождений с аудитом `STAGE3_04_6_4_0` нет:** безопасная точка — `functions.php` после строки 36 (`require_once …/inc/template-tags.php;`), до блока SHORTCODES. К этому моменту доступны все зависимости реестра.

---

## 2. Изменение

`functions.php`, добавлена одна строка после стр. 36:

```diff
@@ строки 36–38
 require_once get_stylesheet_directory() . '/inc/template-tags.php';
+require_once get_stylesheet_directory() . '/inc/sections.php';
 
 /* ============================================================================
    SHORTCODES
```

- `Compare-Object` backup ↔ current: добавлена **ровно 1 строка**; иных изменений нет.
- `inc/sections.php` не изменялся (SHA-256 совпадает).
- Резервная копия: `_backup_stage_i2_20261219\functions.php.bak`.

---

## 3. Результаты проверок

| # | Проверка | Результат |
|---|---|---|
| 1 | `php -l functions.php` (PHP 8.5.12) | ✅ No syntax errors |
| 2 | Функции реестра доступны (CLI bootstrap WordPress) | ✅ `yk_city_get_sections=yes`, `yk_city_get_section=yes`, `yk_city_section_toggle_is_on=yes`, `yk_city_section_has_data=yes`, `yk_city_section_is_enabled=yes`, `yk_render_city_sections=yes` |
| 3 | Реестр корректен | 11 секций, порядок: `hero > calculator > formats > how_work > conditions > steps > content_zone > audience > local > faq > final_cta` |
| 4 | Повторное подключение | ✅ `require_once` дважды — ok; plain `include` (без once) — ok, функции защищены `function_exists`-guard'ами, повторного объявления/fatal нет |
| 5 | HTTP 200 | ✅ главная — 200; `/rabota-kurerom/moskva/` — 200; `/rabota-kurerom/kazan/` — 200 |
| 6 | PHP error log | ✅ новых ошибок/предупреждений темы нет; после правки — только известный `PHP Startup: php_imagick.dll` (от CLI) |
| 7 | HTML до/после | ✅ **побайтно идентичен**: главная 145 793 Б, Москва 153 162 Б, Казань 153 138 Б (`identical_to_before=True`) |
| 8 | Шаблоны не переключены | ✅ `single-yc_city.php` (SHA `3D4AD868…`), `page-city.php` (SHA `6397EAD8…`) без изменений; `page-city-sections.php` отсутствует |

**Read-only наблюдение (для I-4):** при текущих данных `yk_city_section_is_enabled()` для Москвы (ID 13) даёт 10 активных секций: `hero, calculator, formats, how_work, conditions, steps, audience, local, faq, final_cta` (`content_zone` скрыт — `post_content` пуст). `yk_render_city_sections()` **не вызывался**.

---

## 4. SHA-256 `functions.php`

| | Размер | SHA-256 |
|---|---|---|
| до | 13 402 Б | `60D09F8D6B501EB77AD4E951788C08EDEBC24210F8798493DF5FDE33819AC776` |
| после | 13 465 Б (+63) | `9E7FF9C1CF04DA06F1A36E53D43EAA65D4082A7D4C316BE14179EA4140DB233E` |

---

## 5. Изменённые файлы

- `app/public/wp-content/themes/kadence-child/functions.php` — одна строка `require_once` (стр. 37).
- Созданы: отчёт `Референс/STAGE_I-2_SECTIONS_REGISTRY_INCLUDE_REPORT.md`; резервная копия `_backup_stage_i2_20261219\functions.php.bak`; временные `%TEMP%\yk_i2_*` (вне проекта).
- **Не изменялись:** `inc/sections.php`, `single-yc_city.php`, `page-templates/*`, partials, CSS/JS, `inc/*`, плагин `kurier-calculator`, ACF, Rank Math, БД, настройки WordPress, SEO/метаданные/заголовки.

## 6. Ограничения

- Проверка функций выполнена в изолированном CLI-процессе с `php.ini` сайта (без веб-запроса); веб-страницы проверены HTTP (200, HTML идентичен).
- `yk_render_city_sections()` намеренно не вызывается — визуальный эффект появится только после I-4 (переключение шаблона).

## 7. Вердикт

**ВЫПОЛНЕНО** в разрешённом объёме. Остановка: этап I-3 и последующие не выполнялись.
