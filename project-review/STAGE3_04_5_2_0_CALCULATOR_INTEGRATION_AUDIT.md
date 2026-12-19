# STAGE3_04_5_2_0_CALCULATOR_INTEGRATION_AUDIT.md — аудит интеграции калькулятора (read-only)

**Этап:** 3-04.5.2.0 — read-only аудит перед созданием `template-parts/city/calculator.php`.
**Дата:** 18.12.2026.
**Режим:** только чтение; PHP/CSS/JS, ACF, БД, настройки WordPress, код плагина и partials **не изменялись**; создан только этот отчёт.

**Среда:** сервисы Local (MySQL/nginx) на момент аудита остановлены — проверки с реальной БД/HTTP не выполнялись. Факты ниже взяты из кода плагина и темы, документов проекта, а также из сохранённого HTML страницы Москвы (снимок 17.12.2026, `yk344_before/moskva.html`, 150 313 символов) и ранее подтверждённых данных БД (17.12.2026: в `kc_cities_data` 186 городов; все 20 `post_title` найдены в списке).

---

## 1. Изученные файлы и документы

| Объект | Что использовано (строки) |
|---|---|
| `ARCHITECTURE_SPEC.md` (ред. 2.1) | §6.1 (стр. 182–195 — порядок секций), §6.2 п. 5 (стр. 202–206 — калькулятор), §6.3 (212–223), §7 (226–287), §10 (321–337) |
| `STAGE3_04_2_ARCHITECTURE_DECISIONS_FINAL.md` | §5 (реестр: `calculator` → `calculator.php`, `section_calculator`), §6.4–6.5 (API), §7 Q5 (CSS отдельно), §12 (порядок) |
| `STAGE3_04_4_2_ARCHITECTURE_DECISIONS_FINAL.md` | D-1 (final CTA), D-2 (якоря), D-3 (контракт `$args['post']`), D-4 (имена API) |
| `PROTOTYPE_IMPLEMENTATION_MAP.md` | §6 (калькулятор), §10 (таблица блоков: блок 2) |
| `inc/sections.php` | стр. 52 (запись `calculator`: `toggle` = `section_calculator`, `has_data` = `yk_city_section_has_calculator`), 207–209 (callback `shortcode_exists('yandex_calc')`), 242–286 (`yk_render_city_sections`), 181–193 (`is_enabled`) |
| `inc/template-tags.php` | хелперы данных (для partial не требуются: ACF в калькуляторе не используется) |
| `page-templates/page-city.php` | стр. 67–72: `<section class="yc-calc-section">`, `<h2 class="yc-section-title">Калькулятор дохода курьера в городе {название}</h2>`, `do_shortcode('[yandex_calc city="…"]')` — текущее размещение |
| `page-templates/page-calculator.php` | стр. 28: `do_shortcode('[yandex_calc]')` (страница «Зарплата», без `city` → Москва по умолчанию) |
| Плагин `kurier-calculator/kurier-calculator.php` | 100 177 Б, 1 458 строк: 34 (`init`), 47 (`add_shortcode`), 57–82 (`get_cities`), 85–91 (`get_cta_link`), 478–668 (`default_cities`, 186 городов), 669–1073 (`render_shortcode`), 891–1068 (inline JS), 1069 (закрытие контейнера) |
| `DESIGN_SYSTEM_SPEC.md` | §7.3 (стр. 395–398 — `.yk-calc-section`), §7.13 (450–452 — `.yk-callout`), §7.16 (462–464 — `.yk-section-head`), §6.2 п. 4 (341 — не трогать `#calc-yandex-eda`) |
| `MOSCOW_PAGE_DRAFT.md` (ред. 1.2) | §4 Блок 2 (стр. 124–171): H2, подзаголовок, предупреждение перед виджетом, методика, дисклеймер, CTA |
| `template-parts/city/calculator.php` | заглушка 227 Б (PHPDoc + `ABSPATH`-guard) |
| Снимок HTML Москвы (17.12.2026) | `id="calc-yandex-eda"` — 1, `id="calc"` — 0, `id="income"` — 1, `.calc-btn--disabled` — 1, активных `<a class="calc-btn"` — 0, `id="steps"` — 0 |

---

## 2. Реальный интерфейс шорткода `[yandex_calc]`

| Параметр | Факт (источник) |
|---|---|
| Регистрация | `add_shortcode('yandex_calc', [$this, 'render_shortcode'])` в `init()` плагина (стр. 47; вызов `add_action('init', [$this,'init'])` — стр. 34) |
| Атрибуты | **только `city`**: `shortcode_atts(['city' => 'Москва'], $atts, 'yandex_calc')` (стр. 670) |
| Значение `city` | название города **строкой**, точно совпадающее с полем `city` в данных (JS-сравнение строгое: `tableData[i].city === cityName`, стр. 956) |
| Пустое значение | `trim()` (стр. 671); если пусто → `'Москва'` (стр. 672) |
| Передача из `$args['post']` | да: `$city->post_title` (в legacy-шаблоне так и передаётся — `page-city.php` стр. 70) |
| Неизвестный город | `setCity(initialCity)` возвращает `false` (стр. 957–958); инициализация: `if (!initialCity \|\| !setCity(initialCity)) { setCity('Москва'); }` (стр. 1064) — **молчаливый откат на Москву**, без ошибок/предупреждений |
| Плагин отключён / шорткод не зарегистрирован | `shortcode_exists('yandex_calc')` → `false`; `do_shortcode('[yandex_calc …]')` вернёт **текст шорткода как есть** (стандартное поведение WP) — partial обязан проверять `shortcode_exists()` до вызова `do_shortcode()` (реестр уже проверяет это в `yk_city_section_has_calculator()`, стр. 207–209) |
| Возврат | строка (`ob_start()` … `return ob_get_clean();`, стр. 678, 1071) |
| Доп. условия | плагин не требует авторизации/прав; никаких других шорткодов/параметров рендер не принимает |

**Вывод:** интерфейс простой — один атрибут `city` (точное название города), пустой/неизвестный → Москва. Для partial контракт: `[yandex_calc city="{название города}"]`, название брать из `$args['post']->post_title`.

---

## 3. HTML-структура калькулятора

Шорткод выводит один корневой контейнер со встроенными `<style>` и `<script>` (строки плагина):

```
<div id="calc-yandex-eda">                 (680)
  <style> … </style>                       (681–803)
  <div class="calculator__wrapper">        (805)
    <div class="income_text_container">    (806)
      <span id="income">…</span>           (807; подпись «ваш доход в месяц:» — 808)
      <a class="calc-btn" …>стать курьером</a>          (810–812, если URL есть)
      либо <span class="calc-btn calc-btn--disabled" aria-disabled="true">…</span>  (813, если пуст)
    </div>
    <div class="calculator__top">          (815)
      <div class="dropdown" id="dropdown-city">         (817)
        <div class="dropdown__input" id="dropdown-city-input">   (818)
          <input id="dropdown-city-field" …>          (819)
        <div class="dropdown__options" id="dropdown-city-options"> (824)
      <div class="transport-buttons">      (829)
        <button class="transport-button auto active" data-table-id="auto">  (830)
        <button class="transport-button velo" data-table-id="velo">         (834)
        <button class="transport-button walk" data-table-id="walk">         (838)
    </div>
    <div class="calculator__sliders">      (845)
      <span id="day">6</span> (852), <span id="hour">8</span> (860)
    </div>
    <div class="refferal-block"> … </div>  (864–886)
  </div>
  <p class="note-text">* Расчёт приблизительный…</p>    (889)
  <script> … </script>                     (891–1068)
</div>                                     (1069)
```

**Реальные HTML `id` внутри виджета:** `calc-yandex-eda`, `income`, `dropdown-city`, `dropdown-city-input`, `dropdown-city-field`, `dropdown-city-options`, `day`, `hour`.
- Значения `auto`/`velo`/`walk` — это `data-table-id`, **не** `id` (проверено: поиск ` id="` даёт только перечисленные 8).
- **`id="calc"` внутри вывода плагина отсутствует** (проверено по коду и по снимку HTML Москвы: `id="calc"` → 0).

**Заголовка и описания внутри виджета нет:** в выводе только сам калькулятор и его `.note-text` (дисклеймер плагина). Заголовок секции, предупреждение и методика должны выводиться самим partial (по черновику блок 2).

**Текущее размещение на странице Москвы:** `page-templates/page-city.php` стр. 67–72 — `<section class="yc-calc-section">` → `<h2 class="yc-section-title">Калькулятор дохода курьера в городе …</h2>` → `do_shortcode('[yandex_calc city="…"]')`. Один экземпляр на странице (снимок 17.12: `id="calc-yandex-eda"` — 1).

---

## 4. CSS/JS-зависимости

| Аспект | Факт |
|---|---|
| Стили | **только inline**: `<style>` внутри `#calc-yandex-eda` (681–803); все селекторы scoped под `#calc-yandex-eda` (проверено: неscoped-селекторов — 0) |
| Скрипты | **только inline**: `<script>` внутри контейнера (891–1068), IIFE `(function(){…})();`, vanilla JS, без внешних библиотек и зависимостей от WP/jQuery |
| Enqueue | фронтовых `wp_enqueue_scripts/_style/_script` в плагине **нет** (хуки — только `admin_enqueue_scripts` и admin-страницы, стр. 49–53); ассеты на фронте не требуются |
| JS-привязка | `var root = document.getElementById('calc-yandex-eda')` (895); все запросы — `root.querySelector(...)` (904–918) → **на странице должен быть ровно один экземпляр**: при двух одинаковых id скрипт второго возьмёт первый контейнер |
| Порядок | скрипт расположен после разметки внутри контейнера → DOM к моменту выполнения готов |
| Шрифты | в CSS плагина `font-family: 'YS Text'/'YS Geo'` (напр. 688), внешне не загружаются → фактический fallback (Helvetica/Arial); на интеграцию не влияет |
| CTA плагина | активная `<a class="calc-btn" href=… target="_blank" rel="nofollow sponsored noopener">` (810–812) / неактивный `<span class="calc-btn calc-btn--disabled" aria-disabled="true">` (813) — состояния уже реализованы (этап 5) |
| Ограничение по CSS | `DESIGN_SYSTEM_SPEC.md` §6.2 п. 4 (стр. 341): **не переопределять** `#calc-yandex-eda` и его внутренние классы/переменные; допустимо оформлять только родительскую секцию (`.yk-calc-section`) |
| Собственный внешний контейнер | у шорткода один корневой `<div id="calc-yandex-eda">`; класса секции/обёртки у него нет — обёртку даёт partial |

**Вывод:** интеграция не требует подключения дополнительных JS/CSS; достаточно вызвать шорткод внутри своей секции. Стили/скрипты приходят вместе с разметкой (важно для статического экспорта — всё inline, без AJAX).


---

## 5. Источник данных городов

| Параметр | Факт (плагин) |
|---|---|
| Опция | `kc_cities_data` (`$option_name`, стр. 18) |
| `get_cities()` | стр. 57–82: берёт `default_cities()` (для карты `ref`), читает опцию (JSON-строка или массив); если опция непустая/валидная — возвращает её (дополняя `ref` из defaults, иначе `ref = 0`); если пусто/битая — возвращает `default_cities()` |
| `default_cities()` | стр. 478–668: **186 городов**, каждая запись `['city' => …, 'auto' => …, 'velo' => …, 'walk' => …, 'ref' => …]` |
| Фактическое состояние (17.12.2026) | в БД в `kc_cities_data` — **186 городов**; все 20 названий городов CPT `yc_city` (`post_title`) найдены в списке (расхождений 0) |
| Передача в JS | `wp_json_encode($cities)` → `var tableData = …` (стр. 893); `var initialCity = …` (стр. 894) |
| Выбор города | `setCity(cityName)`: перебор `tableData`, строгое сравнение `tableData[i].city === cityName` (стр. 954–959); при неудаче — `false`; инициализация — fallback на «Москва» (стр. 1064) |
| Расчёт (для контекста) | `base = ставка(формат) × часы × дни × 4` (стр. 934); `total = base + ref × count` (стр. 935–937); `referralCount = 1` по умолчанию (стр. 901); подпись «ваш доход в месяц» (стр. 808) — известное расхождение C-02 |

**Потенциальные проблемы при масштабировании на 186 городов:**
1. Сопоставление — **точное строковое** (`===`), без нормализации; `post_title` города обязан совпадать с `city` из данных плагина. Любое отличие (пробел, «ё/е», «г.», сокращение) → виджет **молча** покажет Москву.
2. Частичные совпадения/поиск по вводу влияют только на UI-поиск, но не на начальную установку города.
3. При импорте 186 городов (ЭТАП 8) нужна проверка соответствия `post_title` ↔ `city` (генерировать `post_title` из ключа плагина или проверять на импорте). Исправление — не в этом этапе.

---

## 6. Совместимость с CPT `yc_city`

- `post_title` города (`$city->post_title`) — подходящее значение для `city`: в текущем наборе все 20 совпадают с данными плагина (проверено 17.12.2026).
- Названия с пробелами/дефисами («Нижний Новгород», «Ростов-на-Дону», «Санкт-Петербург») работают — точное совпадение есть.
- **Краевой случай:** если `post_title` пуст — атрибут `city` получится пустым → плагин подставит «Москва» (стр. 670–672). Рекомендация: при пустом названии города partial ничего не выводит.
- **Краевой случай:** кавычки/спецсимволы в названии при передаче через `do_shortcode()` — атрибут нужно экранировать (`esc_attr()`), но при экранировании кавычек (`&quot;`) строка перестанет совпадать с ключом плагина; для реальных названий городов это не встречается — зафиксировать как ограничение.
- Контракт D-3: город берётся только из `$args['post']` (`WP_Post`, `post_type = yc_city`); глобальный `$post` не используется; ACF в этом partial не нужен.

---

## 7. Возможные конфликты ID и CSS

| Потенциальный конфликт | Факт | Мера |
|---|---|---|
| `id="calc"` | Плагин **не выводит** `id="calc"` (есть только `calc-yandex-eda` и внутренние id; снимок HTML: `id="calc"` — 0) | Partial может безопасно поставить `id="calc"` на внешний `<section>` ровно один раз (якорь hero/formats ведёт на `#calc`) |
| Повторный `id="calc"` | Внутри плагина его нет; в partial — один | Не дублировать `id="calc"` ни в обёртке, ни в других частях partial |
| Два экземпляра калькулятора | Все id плагина глобальны; JS берёт `document.getElementById('calc-yandex-eda')` (стр. 895) | Реестр выводит секцию один раз; **не вставлять** `[yandex_calc]` повторно (в т.ч. в `content_zone` 6b) |
| Внутренние id плагина (`income`, `day`, `hour`, `dropdown-city*`) | Уникальны при одном экземпляре | Не переиспользовать эти id в partial |
| CSS плагина | Все правила scoped под `#calc-yandex-eda`; enqueue нет | Не переопределять внутренности (DESIGN_SYSTEM §6.2 п. 4); стилизовать только `.yk-calc-section` и обёртки |
| Legacy-классы `.yk-calc-*` в `conversion.css` | Относятся к старому шорткоду `[yk_city_calculator]` (не используются) | В новом partial не использовать |
| Классы дизайн-системы | `.yk-calc-section`, `.yk-calc-shell`, `.yk-calc-note`, `.yk-cta.yk-calc-mobile-cta` (spec §7.3), `.yk-section-head` (§7.16), `.yk-callout` (§7.13), `.yk-list` (preview/§7.8) — **в `main.css` ещё не перенесены** | Разметку делать по spec; CSS — на этапах 3-06/3-07 |


---

## 8. Рекомендуемая структура будущего `calculator.php`

### 8.1. Контракт и данные (D-3)

```php
if ( ! defined( 'ABSPATH' ) ) { exit; }

$city = ( isset( $args['post'] ) && ( $args['post'] instanceof WP_Post ) ) ? $args['post'] : null;
if ( ! $city || ! isset( $city->post_type ) || 'yc_city' !== $city->post_type ) { return; }

$city_name = isset( $city->post_title ) ? trim( (string) $city->post_title ) : '';
if ( '' === $city_name ) { return; } // иначе плагин молча покажет Москву

if ( ! function_exists( 'shortcode_exists' ) || ! shortcode_exists( 'yandex_calc' ) ) { return; }
if ( ! function_exists( 'do_shortcode' ) ) { return; }
```
- город — только из `$args['post']`; глобальный `$post` не используется;
- ACF в partial не требуется (кроме, возможно, `city_name_prepositional` для H2 — см. §10 O-1);
- `do_shortcode` вызывается один раз; результат — строка плагина (inline `<style>` + HTML + `<script>`), выводится как есть (доверенный HTML плагина).

### 8.2. Разметка (классы — только из DESIGN_SYSTEM_SPEC)

Ориентир по §7.3 (стр. 395–398), §7.13 (450–452), §7.16 (462–464), §7.1 (372–386):

```html
<section class="yk-section yk-calc-section" id="calc">
  <div class="yk-container yk-container--wide">

    <div class="yk-section-head">
      <h2 class="yk-section-head__title">Калькулятор дохода курьера …</h2>
      <p class="yk-section-head__lead">Выберите формат, дни и часы — … (подзаголовок из черновика 1.2)</p>
    </div>

    <div class="yk-calc-shell">

      <!-- ПРЕДУПРЕЖДЕНИЕ — строго ДО виджета (черновик 1.2 / C-02) -->
      <div class="yk-callout yk-callout--warn">
        <div class="yk-callout__text">В текущей версии калькулятора итоговая сумма включает реферальную надбавку…</div>
      </div>

      <!-- виджет: один раз; своего id="calc" плагин не выводит -->
      <?php echo do_shortcode( '[yandex_calc city="' . esc_attr( $city_name ) . '"]' ); ?>

      <!-- мобильный дубль CTA (плагин скрывает .calc-btn при ≤820px) -->
      <div class="yk-cta yk-calc-mobile-cta">
        <?php echo do_shortcode( '[yk_cta_button text="Оставить заявку"]' ); ?>
      </div>

      <h3>Как считается</h3>
      <p>… (текст черновика 1.2) …</p>

      <h3>Что не входит в расчёт</h3>
      <ul class="yk-list yk-list--bullets">
        <li class="yk-list__item">чаевые;</li> …
      </ul>

      <h3>От чего зависит расчёт</h3>
      <ul class="yk-list yk-list--bullets">…</ul>

      <p>Ставки — из данных партнёрской программы (это не официально опубликованные тарифы сервиса).</p>

      <p class="yk-calc-note">Расчёт ориентировочный, не является гарантией фактического заработка…</p>
    </div>

  </div>
</section>
```

**Правила разметки:**
- `id="calc"` — **только** на внешнем `<section>` (один раз; плагин его не выводит);
- внешний контейнер — `.yk-section.yk-calc-section`; внутри — `.yk-container.yk-container--wide` (по §7.3);
- обёртка виджета — `.yk-calc-shell` (по §7.3); новых классов вокруг `#calc-yandex-eda` не придумывать;
- заголовок секции — `.yk-section-head` (`h2.yk-section-head__title`, `.yk-section-head__lead`), т.к. внутри плагина заголовка нет;
- предупреждение — `.yk-callout` (`--warn` или `--note` — §10 O-6), строго **до** шорткода;
- мобильный дубль — `.yk-cta.yk-calc-mobile-cta` (§7.3/§7.1) с `[yk_cta_button text="Оставить заявку"]`; шорткод сам выводит активную/неактивную кнопку;
- дисклеймер — `.yk-calc-note` (§7.3);
- списки — `.yk-list` / `.yk-list__item` (классы есть в preview; упомянут §7.8);
- тексты — только из черновика 1.2 (блок 2), статусы фактов сохранять; числа ставок в текст не выносить (N-13);
- CSS для `.yk-calc-section`/`.yk-callout`/`.yk-list`/`.yk-calc-note`/`.yk-calc-mobile-cta` в `main.css` ещё не перенесён (3-06/3-07) — только разметка.


---

## 9. Точные правила обработки ошибок и отсутствующих данных

| Ситуация | Поведение partial |
|---|---|
| Нет `$args` / `$args['post']` / не `WP_Post` / `post_type !== 'yc_city'` | `return` (без вывода и предупреждений) |
| `post_title` пуст | `return` — иначе плагин молча подставит «Москва» |
| `shortcode_exists` отсутствует или `yandex_calc` не зарегистрирован | `return`; реестр также проверяет это в `yk_city_section_has_calculator()` (стр. 207–209) — двойная защита; `do_shortcode` не вызывается (иначе WP выведет текст шорткода) |
| `do_shortcode()` вернул не строку/пустую строку | `return` (не выводить пустую секцию/обёртку) |
| `do_shortcode()` вернул строку с `[yandex_calc` | `return` (страховка: шорткод не выполнен) |
| Плагин отключён | секцию не выводит реестр (`has_data = shortcode_exists`); прямое включение partial также безопасно (guard выше) |
| Два экземпляра калькулятора | исключить: шорткод вызывается в partial один раз; не дублировать его в `content_zone` (6b) |
| `yk_workle_url` пуст | виджет выводится; CTA плагина — неактивный `<span class="calc-btn calc-btn--disabled">`; дубль — `[yk_cta_button]` → `<span class="yk-cta-btn yk-cta-btn--disabled">` (без `<a>`/`href`) |
| ACF недоступен | не влияет (ACF в partial не обязателен; если используется `city_name_prepositional` — только через `yk_city_field()` с fallback) |

---

## 10. Открытые вопросы и риски

| ID | Вопрос / риск | Комментарий |
|---|---|---|
| O-1 | **H2 секции и предложный падеж:** draft — «Калькулятор дохода курьера в Москве»; у Москвы `city_name_prepositional` пуст | Вариант: `yk_city_field('city_name_prepositional')` → «… в {предложный}», иначе нейтрально «Калькулятор дохода курьера в городе {Город}» (как в legacy). Требует решения/заполнения ACF (шаг данных) |
| O-2 | **C-02:** итог виджета = `base + ref` (стр. 935–937), подпись плагина «в месяц» (стр. 808), `referralCount = 1` (стр. 901) | Предупреждение перед виджетом обязательно (черновик 1.2). После доработки плагина — убрать предупреждение, вернуть «доход от доставки» (FAQ-09/36) |
| O-3 | **Два калькулятора на странице** | При добавлении `[yandex_calc]` в `content_zone` появятся дубли id и JS возьмёт первый контейнер. Проверять при наполнении 6b |
| O-4 | **Масштабирование 186 городов** | Точное строковое совпадение `post_title` ↔ `city`; неизвестный город → молча Москва (стр. 956, 1064). Нужна валидация на импорте (ЭТАП 8) |
| O-5 | **CSS не перенесён** | `.yk-calc-section`, `.yk-calc-shell`, `.yk-calc-note`, `.yk-calc-mobile-cta`, `.yk-callout`, `.yk-list` появятся в `main.css` только на 3-06/3-07; до этого секция без оформления |
| O-6 | **Модификатор плашки предупреждения** | `--warn` vs `--note` (§7.13) — выбрать при вёрстке; рекомендуется `--warn` |
| O-7 | **Двойной дисклеймер** | Плагин выводит свой `.note-text` («* Расчёт приблизительный…»), плюс в partial — `.yk-calc-note` из черновика. Дублирование; решить, оставлять ли оба (убрать `.note-text` нельзя — плагин не меняем) |
| O-8 | **Кавычки в названии города** | `esc_attr()` в атрибуте шорткода превратит `"` в `&quot;` → не совпадёт с ключом плагина; для реальных городов не встречается |
| O-9 | **D14 [ПР]** | Формулировка «из данных партнёрской программы (не официальные тарифы)» — осторожная, не усиливать до подтверждения |
| O-10 | **Доступность якоря** | Ссылки `#calc` из hero/formats выводятся только при `is_enabled('calculator')` (D-2); partial гарантирует единственный `id="calc"` |

---

## 11. Итоговая рекомендация

**Можно безопасно переходить к реализации `template-parts/city/calculator.php`.**

Условия реализации:
1. Контракт D-3 + guard'ы из §8.1/§9 (в т.ч. `shortcode_exists` и пустой `post_title`).
2. Разметка — по §8.2: `<section class="yk-section yk-calc-section" id="calc">` → `.yk-container.yk-container--wide` → `.yk-section-head` → `.yk-calc-shell` → **предупреждение до виджета** → `[yandex_calc city="{post_title}"]` (один раз) → `.yk-cta.yk-calc-mobile-cta` → методика → `.yk-calc-note`.
3. Плагин и его HTML/CSS/JS не изменять; внутренности `#calc-yandex-eda` не стилизовать.
4. Тексты — только из черновика 1.2 (блок 2) с сохранением оговорок; числа ставок в текст не выносить (N-13).
5. Не подключать partial к шаблону/реестру на этапе его создания (только файл + отчёт); проверки — как для hero (`php -l`, stub-тесты, статическая проверка отсутствия подключения).

Открытые решения (не блокируют написание partial): O-1 (формула H2), O-6 (модификатор плашки), O-7 (дублирование дисклеймера).

---

**Статус:** аудит выполнен в режиме read-only; изменения в код, ACF, БД, настройки WordPress, плагин и partials не вносились; создан только этот отчёт.

