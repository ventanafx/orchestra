# STAGE3_04_5_8_1_AUDIENCE_IMPLEMENTATION_REPORT.md — реализация partial `audience.php`

- **Этап:** 3-04.5.8.1
- **Дата/время:** 18.12.2026, ~23:35 (локальное)
- **Изменённый файл:** `wp-content/themes/kadence-child/template-parts/city/audience.php` (единственный) — заглушка 231 Б / 12 строк → **6 304 Б / 117 строк** (mtime 23:27:55).
- **Итог:** секция №8 «Кому подойдёт» реализована по решениям Q1–Q10; PHP lint — OK; stub-тесты: **47/47 PASS**. CSS не менялся; секция к frontend не подключалась.
- **Ограничения:** реальный WordPress-рендер не выполнялся (реестр не подключён; `single-yc_city.php` → legacy); стили `.yk-audience*`/`.yk-list*`/`.yk-section-head` в `main.css` отсутствуют (CSS-этап).

---

## 1. Точный список изменений

Изменён **один файл** — `template-parts/city/audience.php` (был заглушкой):

| Что | Было | Стало |
|---|---|---|
| Файл | 231 Б, 12 строк: PHPDoc «placeholder» + `if ( ! defined( 'ABSPATH' ) ) exit;` | 6 304 Б, 117 строк: контракт D-3 + статический контент блока 7 + разметка |
| Контракт | — | `defined('ABSPATH') || exit;`; `$args['post']` (`is_array`, `isset`, `instanceof WP_Post`), `post_type === 'yc_city'`, иначе `return` |
| Текст | — | H2, интро, 2 группы H3, 5 сценариев (H4 + текст), H3 «Скорее не подойдёт, если…» + список из 4 пунктов |
| Разметка | — | `section.yk-section.yk-audience` → `.yk-container` → `.yk-section-head` → `<h3>` (группы) + `.yk-audience__grid` → `.yk-aud-tile` (`h4.yk-aud-tile__title`, `p.yk-aud-tile__text`) ×5 → `<h3>` + `ul.yk-list.yk-list--bullets` (`li.yk-list__item`) ×4 |
| Экранирование | — | весь текст — `esc_html()`; иных динамических значений нет |
| ACF/БД/реестр | — | не используются/не изменялись |

**Не менялись:** другие partial'ы, `inc/*`, `functions.php`, `assets/*` (CSS/JS), `page-templates/*`, `single-yc_city.php`, плагин, ACF, БД, настройки WordPress.

### 1.1 Текстовые правки относительно черновика (по согласованным решениям)
| Место черновика | Черновик 1.2 | В реализации | Основание |
|---|---|---|---|
| Сценарий 1, стр. 420 | «…какие слоты доступны **в Москве**, и как меняется расчёт…» | «…какие слоты доступны **в вашем городе**, и как меняется расчёт…» | **Q1** |
| Сценарий 5, стр. 427 | «Сравните формат «авто» с другими **в разделе «Форматы доставки»** и в калькуляторе.» | «Сравните формат «авто» с другими форматами и посмотрите расчёт в калькуляторе.» | **Q6** — явная отсылка к разделу «Форматы доставки» заменена нейтральной (раздел может быть выключен) |

Остальные формулировки — дословно из черновика 1.2 (H2 — 414, интро — 416, H3 — 418/423, сценарии 2–4, 1 (кроме «в Москве»), 4 пункта списка — 429–433).

> Примечание по Q6: упоминания «в калькуляторе» (420, 426, 427) оставлены как текст (не ссылки) — это название инструмента, а не раздела; условная PHP-логика не добавлялась. Если владелец пожелает нейтрализовать и их — правка одной строки на сценарий.

---

## 2. Итоговая HTML-структура

Фактический фрагмент вывода (stub-рендер, Москва; отступы — как в шаблоне):

```html
<section class="yk-section yk-audience">
    <div class="yk-container">

        <div class="yk-section-head">
            <h2 class="yk-section-head__title">Кому может подойти работа курьером</h2>
            <p class="yk-section-head__lead">Это не тест на пригодность — просто вопросы, которые помогают понять, стоит ли пробовать.</p>
        </div>

        <h3>Подработка для студентов и совмещение с учёбой</h3>
        <div class="yk-audience__grid">
            <div class="yk-aud-tile">
                <h4 class="yk-aud-tile__title">Ищете подработку во время учёбы?</h4>
                <p class="yk-aud-tile__text">Посмотрите, какие слоты доступны в вашем городе, и как меняется расчёт в калькуляторе при нескольких часах; возможность совмещения уточните в правилах сервиса.</p>
            </div>
            <div class="yk-aud-tile">
                <h4 class="yk-aud-tile__title">Нужна подработка к основной работе?</h4>
                <p class="yk-aud-tile__text">Оцените, сколько часов в неделю реально готовы выделить, и посмотрите, как это отражается в расчёте; доступность слотов проверьте у сервиса.</p>
            </div>
        </div>

        <h3>Другие ситуации</h3>
        <div class="yk-audience__grid">
            <div class="yk-aud-tile">
                <h4 class="yk-aud-tile__title">Нет опыта в доставке?</h4>
                <p class="yk-aud-tile__text">Уточните в правилах сервиса, есть ли требования к опыту и предусмотрено ли обучение: на официальной странице сервиса упоминаются короткое обучение и быстрый старт.</p>
            </div>
            <div class="yk-aud-tile">
                <h4 class="yk-aud-tile__title">Ищете основную занятость?</h4>
                <p class="yk-aud-tile__text">В калькуляторе можно посмотреть расчёт за условные 4 недели при выбранном количестве часов; условия и доступность слотов — по правилам сервиса.</p>
            </div>
            <div class="yk-aud-tile">
                <h4 class="yk-aud-tile__title">Есть автомобиль?</h4>
                <p class="yk-aud-tile__text">Сравните формат «авто» с другими форматами и посмотрите расчёт в калькуляторе.</p>
            </div>
        </div>

        <h3>Скорее не подойдёт, если…</h3>
        <ul class="yk-list yk-list--bullets">
            <li class="yk-list__item">нужен гарантированный доход;</li>
            <li class="yk-list__item">не готовы к работе на улице и к физической нагрузке, в том числе в плохую погоду;</li>
            <li class="yk-list__item">мало времени на оформление: регистрация, проверка данных, обучение;</li>
            <li class="yk-list__item">не подходит зависимость дохода от загруженности смены.</li>
        </ul>

    </div>
</section>
```

Использованные классы (все — из дизайн-системы/сложившейся практики): `yk-section`, `yk-audience`, `yk-container`, `yk-section-head`, `yk-section-head__title`, `yk-section-head__lead`, `yk-audience__grid`, `yk-aud-tile`, `yk-aud-tile__title`, `yk-aud-tile__text`, `yk-list`, `yk-list--bullets`, `yk-list__item`. Новых классов нет; `__icon` не используется (Q2).

---

## 3. Соответствие решениям Q1–Q10

| Решение | Как выполнено |
|---|---|
| **Q1** | «в Москве» → «в вашем городе» (сценарий 1). Строка «Москв» в выводе отсутствует (проверено тестом) — одинаковый вывод для Москвы и Казани |
| **Q2** | Иконки не используются; элементов `__icon`/`.yk-icon` в разметке нет (тест) |
| **Q3** | Блок «Скорее не подойдёт, если…» — `<h3>` + `ul.yk-list.yk-list--bullets` с 4 × `li.yk-list__item` |
| **Q4** | H2 — заголовок секции (`.yk-section-head__title`); H3 — 2 заголовка групп + H3 «Скорее не подойдёт, если…»; H4 — заголовки 5 сценариев (`h4.yk-aud-tile__title`); H1 отсутствует |
| **Q5** | CTA, кнопок, ссылок нет: `<a `, `href=`, `yk-cta`, `yk-btn` — 0 вхождений (тест) |
| **Q6** | Ссылок нет; сценарий 5: отсылка «в разделе «Форматы доставки»» заменена на «с другими форматами и посмотрите расчёт в калькуляторе»; условной PHP-логики нет; упоминания «в калькуляторе» оставлены текстом (примечание §1.1) |
| **Q7** | Возраст 18+ не добавлен; `18+`/`16+` в выводе отсутствуют (тест) |
| **Q8** | C06, B02–B05, D01–D04 и др. факты реестра, отсутствующие в утверждённом тексте, не добавлялись |
| **Q9** | Класс секции: `yk-section yk-audience` (ровно 1 раз) |
| **Q10** | Секция — жизненные ситуации; конкретные вопросы условий (опыт/медкнижка и т.п.) не дублируют FAQ (ответы FAQ — отдельно) |

Дополнительно: «без опыта», «свободный график», «вечерние смены», медицинские формулировки (`медиц`, `здоров`), «в разделе» — отсутствуют (тесты). Слово «гарантир…» встречается ровно 1 раз — в пункте «нужен гарантированный доход;» (перенесённый текст черновика, не обещание).

---

## 4. Результаты тестирования

### 4.1 PHP lint
```
No syntax errors detected in C:\Users\user\Local Sites\ya-kurier\app\public\wp-content\themes\kadence-child\template-parts\city\audience.php
```

### 4.2 Stub-тесты (без WordPress)
Метод: `%TEMP%\yk3581_t.php` — без загрузки WordPress; заглушки `ABSPATH`, `WP_Post` (ID, post_type), `esc_html()`. Проверялись два поста: «Москва» (ID 13) и «Казань» (ID 19); невалидные варианты `$args`. БД/ACF не затрагивались.
**Итог: 47/47 PASS.**

| Группа | Проверки | Результат |
|---|---|---|
| Контракт | нет `$args`; пустой массив; `stdClass`; `WP_Post` с `post_type = page` | ✔ пустой вывод (4/4) |
| Каркас | `class="yk-section yk-audience"` ×1; `yk-container` ×1; `yk-section-head` ×1; вывод непустой | ✔ |
| Заголовки | `<h2>` ×1 + текст «Кому может подойти работа курьером»; интро; `<h1>` — 0; `<h3>` ×3 (2 группы + «Скорее не подойдёт, если…»); `<h4>` ×5 и все 5 заголовков сценариев | ✔ |
| Сценарии | `yk-audience__grid` ×2; `yk-aud-tile` ×5; `yk-aud-tile__title` ×5; `yk-aud-tile__text` ×5 | ✔ |
| Ограничения | `yk-list yk-list--bullets` ×1; `yk-list__item` ×4; все 4 текста пунктов на месте | ✔ |
| Запрещённое | ` id="` — 0; `<a ` / `href=` — 0; `yk-cta`/`yk-btn` — 0; `yk-icon`/`__icon` — 0; двойное экранирование (`&lt;`, `&quot;`) — 0 | ✔ |
| География | «Москв» — 0; есть «в вашем городе»; вывод для Москвы и Казани идентичен | ✔ |
| Запрещённые утверждения | `18+`/`16+` — 0; «без опыта» — 0; «свободный график»/«вечерние смены» — 0; `медиц`/`здоров` — 0; «Форматы доставки»/«в разделе» — 0; «гарантир» ровно 1 (в пункте «нужен гарантированный доход;») | ✔ |
| Порядок | группа 1 → сценарии 1–2 → «Другие ситуации» → «Скорее не подойдёт…» (по `strpos`) | ✔ |

### 4.3 Лог (47/47)
```
PASS  non-empty output
PASS  section class once
PASS  container once
PASS  section-head once
PASS  one h2
PASS  h2 text
PASS  lead present
PASS  no h1
PASS  three h3
PASS  h3 group 1
PASS  h3 group 2
PASS  h3 limits
PASS  five h4
PASS  h4 title 1 … h4 title 5
PASS  two grids
PASS  five tiles
PASS  five tile titles
PASS  five tile texts
PASS  one list
PASS  four list items
PASS  limit item 1 … limit item 4
PASS  no id attrs
PASS  no links
PASS  no CTA
PASS  no icons
PASS  no double escaping
PASS  no Moscow mention
PASS  neutral city wording
PASS  no formats section ref
PASS  no 18+/16+
PASS  no bez opyta
PASS  no free schedule/w evening
PASS  no medical wording
PASS  garantirovanny only once (in limits)
PASS  order: group1 < tiles < group2 < limits
PASS  static output identical for Kazan
PASS  invalid: no args -> empty
PASS  invalid: empty array -> empty
PASS  invalid: stdClass -> empty
PASS  invalid: page post -> empty
SUMMARY pass=47 fail=0
```

---

## 5. Отсутствующие CSS-селекторы (для отдельного CSS-этапа)

Проверено по `assets/css/main.css` (содержит только TOKENS/BASE/LAYOUT):

| Селектор | В `main.css` |
|---|---|
| `.yk-section` | **есть** |
| `.yk-container` | **есть** |
| `.yk-section-head`, `.yk-section-head__title`, `.yk-section-head__lead` | отсутствуют |
| `.yk-audience` | отсутствует |
| `.yk-audience__grid` | отсутствует |
| `.yk-aud-tile`, `.yk-aud-tile__title`, `.yk-aud-tile__text` | отсутствуют |
| `.yk-list`, `.yk-list--bullets`, `.yk-list__item` | отсутствуют |

Также отсутствуют в `design-preview` (grep `yk-aud` — 0). Требуемые по `DESIGN_SYSTEM_SPEC` §7.7: `.yk-audience__grid` (1 → 2 колонки @560), `.yk-aud-tile` — компактные плитки без рамки на `--yk-bg-alt`; `.yk-list--bullets` — из базовых компонентов preview (строки 280–283), использован и в `calculator.php`. CSS в этом этапе **не менялся**.

---

## 6. Ограничения проверок

1. **Реальный WordPress-рендер не выполнялся**: секция не подключена к реестру (`inc/sections.php` не подключён в `functions.php:32–36`), `single-yc_city.php` → legacy `page-templates/page-city.php`. Проверка — только изолированный stub.
2. **Реальный `esc_html()`/WordPress-контекст** не проверялись (в stub — `htmlspecialchars`).
3. **Визуальное отображение** невозможно: CSS-классы секции в `main.css` отсутствуют (см. §5).
4. **Реестр/переключатель `section_audience`** в рантайме: функция `yk_city_section_is_enabled` отсутствует; в БД Москва = 1, остальные 19 — default ON (по данным аудита 3-04.5.8.0; в этом этапе не перепроверялось заново).
5. **Редакционная приёмка текста** — за владельцем (в т.ч. формулировка сценария 5 после Q6-замены).

---

## 7. Подтверждение: изменён только `audience.php` и отчёт

- **Изменён 1 PHP-файл:** `template-parts/city/audience.php` (231 Б / 12 строк → 6 304 Б / 117 строк; mtime 23:27:55).
- Проверка по mtime за 20 минут: в `kadence-child` изменён только `audience.php`; `inc/*`, `functions.php`, другие partial'ы, `assets/*`, `page-templates/*` — без изменений; плагин `kurier-calculator` — без изменений.
- ACF, БД, `post_content`, настройки WordPress — не изменялись; реестр не подключался; секция к шаблону не подключалась.
- Создан отчёт: `Референс\STAGE3_04_5_8_1_AUDIENCE_IMPLEMENTATION_REPORT.md`; временные файлы (`%TEMP%\yk3581_*`) удалены (резервная копия «до» оставлена).

---

## 8. Изменённые файлы

| Файл | Статус |
|---|---|
| `wp-content/themes/kadence-child/template-parts/city/audience.php` | реализован — 6 304 Б, 117 строк |
| `Референс\STAGE3_04_5_8_1_AUDIENCE_IMPLEMENTATION_REPORT.md` | создан (этот отчёт) |

**Останавливаюсь.** Секция к frontend не подключалась; CSS не менялся; следующие этапы не начинались.


