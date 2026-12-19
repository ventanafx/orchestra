# STAGE I-1c — FORMATS: CONDITIONAL LOCAL LINKS — REPORT

**Дата:** 19.12.2026. **Решение:** D-7 (утверждено). **Режим:** ограниченная PHP-реализация — изменён только `template-parts/city/formats.php`; ACF/БД/настройки/CSS/JS/реестр/шаблоны не менялись.

---

## 1. Фактическая структура (важное наблюдение)

В `formats.php` **нет `href="#local"`** — московский блок (стр. 82–88 до правки) добавляет 5 **текстовых отсылок** к локальному разделу («в разделе «Особенности работы в Москве»…») в массивы `needs`/`limits` карточек. Единственный `href` в partial — `#calc` (стр. 133). Поэтому D-7 применён эквивалентно: гейт поставлен на весь московский блок (именно он создаёт ссылки-отсылки на Local).

- `$is_moscow` — `'moskva' === $city->post_name` (стр. 37, без изменений).
- `$local_available` — новый: `function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'local', $city );` — идиоматично повторяет `conditions.php:57`. По `inc/sections.php:181–193` `is_enabled()` = toggle ON **и** `has_data` (`yk_city_has_local_data`) — т.е. ровно «секция Local реально выводится».

### Исходное условие
```php
if ( $is_moscow ) {
    $cards[0]['needs'][]  = 'Требования к термосумке в Москве — …';
    … (5 присваиваний, стр. 83–87)
}
```

### Новое условие
```php
if ( $is_moscow && $local_available ) {
    … те же 5 присваиваний без изменений …
}
```

---

## 2. Точный diff

```diff
@@ после стр. 37
 $is_moscow = 'moskva' === $city->post_name;
+
+/* --- Availability of the local section (D-7; missing function = not available) - */
+
+$local_available = function_exists( 'yk_city_section_is_enabled' ) && yk_city_section_is_enabled( 'local', $city );

@@ стр. 86 (было 82)
-if ( $is_moscow ) {
+if ( $is_moscow && $local_available ) {
```

`Compare-Object` backup ↔ current: добавлены строка комментария, пустая строка, строка `$local_available`, изменено условие. Тексты, HTML, классы, ссылки, порядок — без изменений. Резервная копия: `_backup_stage_i1c_20261219\formats.php.bak`.

---

## 3. Тесты Local ON / OFF (изолированный рендер, без изменения БД/ACF)

Временный скрипт в `%TEMP%` (вне проекта), PHP 8.5.12 + `php.ini` сайта: bootstrap WordPress → `get_template_part('template-parts/city/formats', …, ['post'=>…])`.
- **ON**: подключается `inc/sections.php` (не подключён в теме) → реальные toggle/ACF-данные.
- **OFF**: вместо реестра — тестовый stub в процессе CLI (`yk_city_section_is_enabled()` → true только для `calculator`) → `local` недоступен; БД/ACF не тронуты.

| Сценарий | До правки | После правки | Вердикт |
|---|---|---|---|
| Москва (ID 13), Local **ON** | 5 отсылок, 5 589 Б | 5 отсылок, 5 589 Б, HTML **идентичен** | ✅ ссылки присутствуют, разметка не изменилась |
| Москва (ID 13), Local **OFF** | 5 отсылок, 5 589 Б (дефект) | **0** отсылок, 4 242 Б | ✅ ссылки отсутствуют |
| Казань (ID 19), real | 0 отсылок, 4 242 Б | 0 отсылок, 4 242 Б, HTML **идентичен** | ✅ московский блок отсутствует |

Diff OFF-рендера «до → после» (построчно): удалены **ровно 5 строк** `<li>…в разделе «Особенности работы в Москве»…</li>`, других изменений HTML нет. Калькуляторная ссылка `#calc` и прочая разметка Formats идентичны.

---

## 4. Проверки

| Проверка | Результат |
|---|---|
| `php -l formats.php` (PHP 8.5.12) | ✅ No syntax errors |
| Diff | ✅ только условие локального блока (см. §2) |
| Москва ON | ✅ 5 отсылок, HTML идентичен «до» |
| Москва OFF | ✅ 0 отсылок (было 5) |
| Казань | ✅ 0 отсылок, HTML идентичен |
| Остальная разметка Formats | ✅ без изменений (ON и Казань — побайтно идентичны) |
| HTTP Москва / главная | ✅ 200 / 200 |
| Другие partials/настройки | ✅ не изменялись (mtime-контроль: изменён только `formats.php`; `logs/php/error.log` — только известный Startup warning `php_imagick.dll` от CLI) |

---

## 5. SHA-256 и размеры

| | Размер | SHA-256 |
|---|---|---|
| `formats.php` до | 7 537 Б | `80934989AC1970CDA68A66A2B0F5D88FFD8FBB5E963B15D9CDA91E163F9E4A54` |
| `formats.php` после | 7 765 Б (+228) | `24348FCDB003D50939810EB6F77EE01EC3EF0C042A8FFF67F5085AFC6033123D` |

---

## 6. Список изменённых файлов

- `app/public/wp-content/themes/kadence-child/template-parts/city/formats.php` — добавлено вычисление `$local_available`, условие московского блока стало `$is_moscow && $local_available`.
- Создан отчёт `Референс/STAGE_I-1C_FORMATS_LOCAL_LINKS_REPORT.md`; бэкап — `_backup_stage_i1c_20261219\formats.php.bak`; временные `%TEMP%\yk_i1c_*` (вне проекта).
- **Не изменялись:** `conditions.php`, `local.php`, прочие partials, CSS/JS, `functions.php`, `inc/sections.php`, шаблоны, плагин, ACF, Rank Math, БД, настройки WP.

---

## 7. Ограничения тестирования

- Live-страницы пока на legacy-шаблоне (partials не подключены) — проверка выполнена изолированным рендером partial; окончательно подтвердить на live после I-4.
- Сценарий Local OFF проверен через тестовый stub функции в процессе CLI (реальные ACF-значения Москвы и БД не менялись); в реальной эксплуатации OFF достигается выключением `section_local` или отсутствием локальных данных.
- `conditions.php` уже содержал аналогичный гейт `$local_available` (стр. 57, 115) — правки не требовались.

## 8. Вердикт

**ВЫПОЛНЕНО** (D-7) в разрешённом объёме; проверки зелёные. Остановка: этап I-2 и последующие не выполнялись.
