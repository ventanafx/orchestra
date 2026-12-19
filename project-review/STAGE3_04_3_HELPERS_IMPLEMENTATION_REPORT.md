# STAGE3_04_3_HELPERS_IMPLEMENTATION_REPORT.md — отчёт о реализации helper-функций системы секций

**Этап:** 3-04.3 — helper-функции для системы городских секций.
**Дата:** 18.12.2026.
**Изменённый файл:** только `wp-content/themes/kadence-child/inc/template-tags.php` (2 287 → 14 133 Б).
**Созданный файл:** этот отчёт.
Код шаблонов, ACF-схема и значения, БД, CSS/JS, `functions.php`, `inc/sections.php`, partials, настройки WordPress, плагины и проектные документы — **не изменялись**.

---

## 1. Инвентаризация: функции и поля

Типы полей проверены по `inc/acf-schema.php` (редакция после этапа 3-01, 25 полей):

| Поле ACF | Тип | Как читается |
|---|---|---|
| `h1_title`, `city_name_prepositional`, `local_faq_question_1..3` | text | `yk_city_field()` / `yk_city_get_h1()` |
| `city_intro`, `city_features`, `popular_areas`, `transport_features`, `local_examples`, `local_faq_answer_1..3` | textarea (строка, `new_lines=''`) | `yk_city_field()` (+ `yk_city_lines()` для списков) |
| `city_local_requirements` | wysiwyg (HTML) | `yk_city_field_html()` |
| `section_*` (9 полей) | true_false (`default_value=1`) | `yk_city_field_bool()` |
| `city_hero_image` | image (`return_format=array`) | `yk_city_field()` (возвращает массив как есть) |
| `city_data_verified` | true_false | `yk_city_field_bool()` (не выводится, N-19) |

Все списки города (`city_features` и др.) — **textarea-строки** с одним пунктом на строку; массивов среди списочных полей в схеме нет. `yk_city_lines()` всё же принимает и массив скаляров — на случай будущих полей, без изменения поведения для строк.

| Функция | Назначение | Поля | Возврат | ACF отсутствует |
|---|---|---|---|---|
| `yk_city_post_id()` (новая, внутренняя) | ID из `ID`/`WP_Post`/`null` | — | `int` (0 при ошибке) | не зависит |
| `yk_city_field()` (новая) | безопасное чтение значения | любые скалярные/массивные (`city_intro`, `city_hero_image`, …) | `mixed` (значение или `$default`) | `$default` |
| `yk_city_field_bool()` (новая) | булево чтение (`true_false`) | `section_*`, `city_data_verified` | `bool` | `(bool) $default` (по умолчанию `true`) |
| `yk_city_field_html()` (новая) | HTML только для разрешённых полей + `wp_kses_post()` | `city_local_requirements` | `string` (готовый к выводу HTML или `''`) | `''` |
| `yk_city_lines()` (новая) | парсер списка строк | значения textarea-полей | `string[]` | не зависит от ACF |
| `yk_city_common_faq()` (новая) | общий FAQ (механизм) | — | `array<int, array{q,a}>` (сейчас `[]`) | `[]` |
| `yk_city_local_faq()` (новая) | локальные пары FAQ города | `local_faq_question_N`, `local_faq_answer_N` (N=1..3) | `array<int, array{q,a}>` | `[]` |
| `yk_city_has_content()` (новая) | есть ли `post_content` (6b) | `post_content` | `bool` | работает (WP) |
| `yk_city_has_local_data()` (новая) | есть ли данные для `local` (8A или 8B) | `city_local_requirements`, `city_features`, `popular_areas`, `transport_features`, `local_examples` | `bool` | `false` |
| `yk_city_has_faq()` (новая) | есть ли хоть один вопрос (общий или локальный) | `yk_city_common_faq()`, `yk_city_local_faq()` | `bool` | `false` |
| `yk_city_get_h1()` (существующая) | H1 города | `h1_title`, `city_name_prepositional` | `string` | fallback по `post_title` |

**Сознательно не создавались:**
- `yk_city_prepositional()` — не нужна: H1 уже покрыт `yk_city_get_h1()`; при необходимости тексты возьмут `yk_city_field('city_name_prepositional')`;
- хелперы ставок — данные калькулятора не в ACF (источник — плагин), вне этого этапа;
- `yk_parse_lines()` / `yk_city_parse_lines()` из §12 решений — заменены именем `yk_city_lines()` по заданию этапа 3-04.3 (см. §7 «Ограничения»).

**Замечание по дрейфу документов:** расхождений кода после этапа 3-04.2 не обнаружено (файлы и ACF не менялись).

---

## 2. Сигнатуры и поведение (точные)

### `yk_city_post_id( $post = null )` → `int`
`get_post( $post )`; если `WP_Post` — `(int) ID`, иначе `0`. `null` → текущий пост. Внутренний хелпер.

### `yk_city_field( $name, $post = null, $default = '' )` → `mixed`
- не строка/пустое имя → `$default`;
- нет поста, `get_field()` недоступна → `$default`;
- `get_field()` вернул `null` или `false` → `$default`;
- строка → `trim()`, пустая → `$default`;
- пустой массив → `$default`;
- иначе значение **как есть** (массивы, числа, bool не конвертируются). HTML не выводит и не экранирует.

### `yk_city_field_bool( $name, $post = null, $default = true )` → `bool`
- не строка/пустое имя → `(bool) $default`;
- нет поста, `get_field()` недоступна, значение `null` → `(bool) $default` (**по умолчанию `true`** — переключатели включены без ACF);
- строка: `''`, `'0'`, `'false'`, `'no'`, `'off'` → `false`; `'1'`, `'true'`, `'yes'`, `'on'` → `true`;
- остальное (в т.ч. явный `false`, `0`) → `(bool) $value`. Явно выключенный переключатель **не** заменяется значением по умолчанию.

### `yk_city_field_html( $name, $post = null )` → `string`
- разрешённые поля — allow-list через фильтр `yk_city_html_fields` (по умолчанию `array( 'city_local_requirements' )`); для любого другого имени → `''` (обычные текстовые поля HTML не выводят);
- нет поста / `get_field()` / `wp_kses_post()` → `''`;
- значение не строка / пустое → `''`;
- иначе `wp_kses_post( trim( $value ) )` — строка безопасна для непосредственного `echo` (повторное `esc_html` не нужно).

### `yk_city_lines( $text )` → `string[]`
- строка: нормализация `\r\n`/`\r` → `\n`, `explode`, `trim`, удаление пустых;
- массив: берутся только скалярные (строка/число) элементы, `trim`, пустые отбрасываются; вложенные массивы/null пропускаются;
- `null`, число, объект → `[]`; HTML не выводится, содержимое (кроме trim) не переписывается.

### `yk_city_common_faq()` → `array<int, array{q: string, a: string}>`
Сейчас возвращает `[]` — состав общего FAQ не утверждён (C8 / §7 Q3 / O-1 в `STAGE3_04_2_ARCHITECTURE_DECISIONS.md`). Вопросы не придумываются; наполнение — после отдельного согласования.

### `yk_city_local_faq( $post = null )` → `array<int, array{q: string, a: string}>`
Пары `local_faq_question_N` / `local_faq_answer_N` (N = 1..3 по схеме ACF). Пара включается только при непустых **обоих** значениях. Общий FAQ сюда не подмешивается. Нет поста/ACF → `[]`.

### `yk_city_has_content( $post = null )` → `bool`
`get_post() instanceof WP_Post && trim( $post->post_content ) !== ''`.

### `yk_city_has_local_data( $post = null )` → `bool`
`true`, если `yk_city_field_html( 'city_local_requirements' )` не пусто **или** хотя бы один из списков `city_features`, `popular_areas`, `transport_features`, `local_examples` даёт непустой `yk_city_lines()`. Локальный FAQ не учитывается (он относится к `faq`, по решениям 3-04.2 §5).

### `yk_city_has_faq( $post = null )` → `bool`
`! empty( yk_city_common_faq() ) || ! empty( yk_city_local_faq( $post ) )`.

---

## 3. Правила обработки отсутствующих данных (итог)

| Ситуация | `field()` | `field_bool()` | `field_html()` | `lines()` | `local_faq()` | `has_*` |
|---|---|---|---|---|---|---|
| ACF отключён | `$default` | `(bool) $default` (true) | `''` | по входу | `[]` | `false` (кроме `has_content` — WP) |
| Поле отсутствует / `null` | `$default` | `(bool) $default` | `''` | `[]` | `[]` | `false` |
| `''` | `$default` | `false` | `''` | `[]` | `[]` | `false` |
| Пустой массив | `$default` | — | `''` | `[]` | — | `false` |
| Явный `false` / `0` | — (для булевых — `field_bool`) | `false` | — | — | — | — |
| Несуществующий ID | `$default` | `(bool) $default` | `''` | по входу | `[]` | `false` |
| Некорректное имя поля | `$default` | `(bool) $default` | `''` | — | — | — |


---

## 4. Результаты тестирования

Все тесты — read-only для БД: значения для проверок подставлялись фильтрами ACF в памяти процесса (`acf/format_value/...`, `acf/load_value/...` + `acf_flush_value_cache()`); в БД ничего не записывалось.

| № | Проверка | Результат |
|---|---|---|
| 1 | `php -l inc/template-tags.php` | **No syntax errors detected** |
| 2 | Существование функций | 11/11 `yes`: `yk_city_get_h1`, `yk_city_post_id`, `yk_city_field`, `yk_city_field_bool`, `yk_city_field_html`, `yk_city_lines`, `yk_city_common_faq`, `yk_city_local_faq`, `yk_city_has_content`, `yk_city_has_local_data`, `yk_city_has_faq` |
| 3 | Корректный ID (Москва 13) | `yk_city_field_html('city_local_requirements', 13)` → 6 657 символов, начинается с `<h2>Особенности работы…`; `has_local_data(13)=true`; `has_content(13)=false`; `has_faq(13)=false`; `local_faq(13)` → 0; `common_faq()` → 0; `yk_city_get_h1(13)` → «Работа курьером в Яндекс Еде — Москва» |
| 4 | Казань (19) | `has_local_data(19)=false`; `yk_city_get_h1(19)` → «Работа курьером в Яндекс Еде — Казань» |
| 5 | Несуществующий ID 999999 | `yk_city_field('city_intro', 999999, 'DEF')` → `DEF`; `yk_city_field_html('city_local_requirements', 999999)` → `''` |
| 6 | Пустые поля | `yk_city_field('city_name_prepositional', 13, 'DEF')` → `DEF`; `yk_city_field('no_such_field', 13, 'DEF')` → `DEF`; `yk_city_field_bool('no_such_toggle', 13)` → `true`; `yk_city_field_html('city_intro', 13)` (неразрешённое поле) → `''` |
| 7 | ACF отключён (изолированный запуск без WP/ACF; заглушки `get_post`/`get_the_title`/`apply_filters`/`wp_kses_post`) | `get_field exists: no`; `field` → `DEF`; `field_bool` → `true` (default) и `false` при `$default=false`; `field_html` → `''`; `local_faq` → 0; `common_faq` → 0; `has_local_data/has_content/has_faq` → `false`; `lines` → 2; `yk_city_get_h1(10)` → «Работа курьером в Яндекс Еде — Тест»; **fatal/warnings нет** |
| 8 | Матрица `field_bool`: `true, false, 1, 0, '1', '0', null, '', 'true', 'false'` | **10/10 OK** (`true→true, false→false, 1→true, 0→false, '1'→true, '0'→false, null→true (default), ''→false, 'true'→true, 'false'→false`) |
| 9 | Санитизация WYSIWYG: `<h2>Title</h2><script>alert(1)</script><p onclick="x">ok</p><a href="javascript:alert(1)">l</a>` | → `<h2>Title</h2><p>ok</p><a href="alert(1)">l</a>` — `<script>` и `onclick` удалены, `javascript:`-протокол снят (`wp_kses_post`) |
| 10 | Локальный FAQ (подставлено: q1+a1, q2 без a2, a3 без q3) | 1 пара: «Вопрос раз => Ответ раз»; `has_faq(13)=true` при наличии пары; `has_faq(19)=false` |
| 11 | Списки (`yk_city_lines`) | строка `"a\r\nb\r\n\r\n  c  \n\n"` → 3 (`a|b|c`); массив `[' x ', '', 5, null, ['nested']]` → 2 (`x|5`); `null`, `123`, `''` → `[]` |
| 12 | Массив из ACF (`city_hero_image`) | `yk_city_field()` возвращает `array` как есть (`url=…`) |
| 13 | `has_local_data(19)` с подставленным `city_features` (`load_value`-фильтр) | `true` (через `load_value`: ACF не применяет `format_value` к `null`-значению — особенность теста, не кода) |
| 14 | `yk_city_get_h1()` | Код функции не изменялся; `h1(13)` и `h1(19)` — прежние значения; fallback в изолированном тесте работает |
| 15 | HTTP контрольных городов | `moskva`, `kazan`, `sankt-peterburg`, `tolyatti` — **200** |
| 16 | HTML «до/после» | После нормализации только `datePosted`/`validThrough` в JSON-LD: **IDENTICAL** для всех 4 городов (moskva 150 269/150 269, kazan 150 245/150 245, sankt-peterburg 150 476/150 476, tolyatti 150 303/150 303) |
| 17 | Логи PHP | Новых не-imagick записей нет (последняя — 17.12.2026 17:50 UTC, до этапа); только штатные imagick-предупреждения Local |
| 18 | ACF-данные | `get_fields(13)` — 25 полей; непустые: 9 переключателей (`true`) + `city_local_requirements`; ничего не изменено |


---

## 5. Подтверждение неизменности HTML

- Контрольные города: Москва, Казань, Санкт-Петербург, Тольятти.
- Снято «до» (до правки `template-tags.php`) и «после», сравнение побайтово после нормализации динамических `datePosted`/`validThrough` в JSON-LD.
- Результат: **HTML идентичен** — новые хелперы не используются ни одним шаблоном, вывод сайта не изменился.
- `yk_city_get_h1()` не менялась; текущий H1 Москвы остался «Работа курьером в Яндекс Еде — Москва».

---

## 6. Точный список изменённых файлов

| Файл | Изменение |
|---|---|
| `wp-content/themes/kadence-child/inc/template-tags.php` | шапка-docblock обновлена (статус подключения, перечень этапа); добавлены `yk_city_post_id()`, `yk_city_field()`, `yk_city_field_bool()`, `yk_city_field_html()`, `yk_city_lines()`, `yk_city_common_faq()`, `yk_city_local_faq()`, `yk_city_has_content()`, `yk_city_has_local_data()`, `yk_city_has_faq()`. Код `yk_city_get_h1()` не изменялся. Размер 2 287 → 14 133 Б |
| `Референс/STAGE3_04_3_HELPERS_IMPLEMENTATION_REPORT.md` | этот отчёт (новый файл) |

Другие файлы не изменялись (mtime: `page-city.php` 17.12 23:39, `functions.php` 17.12 23:15, `inc/acf-schema.php` 17.12 21:51, `assets/css/main.css` 17.12 00:01 — прежние).

---

## 7. Ограничения и вопросы

1. **Общий FAQ пуст** (`yk_city_common_faq()` → `[]`) — состав не утверждён (C8; O-1 в `STAGE3_04_2_ARCHITECTURE_DECISIONS.md`). Нужно решение владельца по списку вопросов; до этого `faq`-секция не выводится (локальные пары также пусты).
2. **Имя парсера строк:** в решениях 3-04.2 упоминался `yk_parse_lines()`/`yk_city_parse_lines()`, по заданию этапа 3 реализовано `yk_city_lines()`. В реестре/partials использовать `yk_city_lines()` (алиас не добавлялся).
3. **`yk_city_prepositional()` не создавалась** — H1 покрыт `yk_city_get_h1()`, отдельный геттер не требуется.
4. **Allow-list HTML-полей** — фильтр `yk_city_html_fields` (по умолчанию только `city_local_requirements`). При появлении новых WYSIWYG-полей их нужно добавить в список (кодом или фильтром).
5. **`yk_city_field()` возвращает массивы как есть** — для `city_hero_image` (array) вызывающий код обязан проверить ключи (`isset`) и экранировать `url`/`alt`.
6. **Кэш ACF в рамках запроса:** повторные `get_field()` по одному полю/посту могут отдавать кэшированное значение; тесты с фильтрами требуют `acf_flush_value_cache()` (учтено).
7. **`has_local_data()` не учитывает локальный FAQ** — по решениям 3-04.2 (§5): локальные пары относятся к секции `faq` (`yk_city_has_faq()`).
8. Секция `local` у Москвы теперь определяется как «есть данные» (`true`), но **вывод на фронт не подключён** — следующий этап (реестр секций/partials).

---

**Статус:** этап 3-04.3 выполнен. Реестр секций, partial-файлы, переключение шаблона и CSS не реализовывались. Останавливаюсь и жду отдельного разрешения.

