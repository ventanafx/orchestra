# STAGE 3-04.6.3.1 — BASE CSS: отчёт о реализации

**Дата:** 19.12.2026. **Область:** только `assets/css/main.css` (дочерняя тема `kadence-child`). **Реализовано:** шаг 1 плана §13 (BASE CSS: баннер, focus-стратегия, `prefers-reduced-motion`). Компоненты, секции и CTA BRIDGE не реализовывались.

---

## 1. Состояние `main.css` до и после

| Параметр | До | После |
|---|---|---|
| Размер | 9 032 Б | 10 437 Б |
| Строк | 260 | 289 (+29) |
| SHA-256 (первые 16) | `127C6FF34A984C63` | `FD8D02F677BB899F` |
| Разделы | 3 (TOKENS, BASE, LAYOUT) | 4 (+ MOTION) |
| `@media`-блоков | 2 (768, 1024 — overrides токенов) | 3 (+ `prefers-reduced-motion: reduce`) |
| Токенов `--yk-*` | 87 уникальных / 91 определение | 87 / 91 — **без изменений** |
| Focus-правил | 1 (2 селектора) | 1 (4 селектора, один блок объявлений) |
| `!important` | 0 | 0 (1 упоминание в комментарии) |

Резервная копия исходника: `%TEMP%\yk3631_main_before.css` (вне проекта).

## 2. Точный перечень изменений

Изменены **три места**; остальной текст файла (токены, BASE-примитивы, LAYOUT) не тронут.

### 2.1. Баннер (стр. 1–22)

- строка 4: `Stage 6.1: base foundation only (… rev 1.0)` → `Stage 3-04.6.3.1: BASE CSS (… rev. 1.1; Q-CSS-1…12)`;
- в список разделов добавлен пункт `4. MOTION — prefers-reduced-motion for the .yk-scope tree (keep last)`;
- строка с правилом про шаблоны завершена `;`, добавлены 3 строки конвенции: *«SECTION 4 (MOTION) must remain the LAST block of this file: future component sections are added ABOVE it…»*.

### 2.2. Focus-стратегия (стр. 208–220)

Было:
```css
/* Focus ring for future components (does not remove the browser outline
   elsewhere on the site). */
.yk-scope:focus-visible,
.yk-scope :focus-visible {
  outline: 2px solid var(--yk-focus);
  outline-offset: 2px;
}
```
Стало (комментарий + селекторы):
```css
/* Focus strategy (Q-CSS-1): ONE mechanism only — outline (never add a second
   box-shadow ring). … (пояснения по legacy и .yk-cta-btn) */
.yk-scope :focus-visible,
.yk-btn:focus-visible,
a.yk-chip:focus-visible,
.yk-faq__q:focus-visible {
  outline: 2px solid var(--yk-focus);
  outline-offset: 2px;
}
```
- объявления не изменились — тот же единственный механизм `outline` (2 px, offset 2 px, `var(--yk-focus)`);
- `.yk-scope:focus-visible` удалён: `.yk-scope` — нефокусируемый wrapper-`div`, правило было инертным (подтверждено в 3-04.6.2.1 §3);
- добавлены 3 нескоупленных селектора компонентов (Q-CSS-1): фокус виден независимо от наличия `.yk-scope`; эти классы в legacy-разметке отсутствуют;
- `.yk-cta-btn` не добавлен (легаси не меняем, Q-CSS-2); внутри `.yk-scope` он покрыт первым селектором.

### 2.3. Новый раздел 4. MOTION (стр. 270–287, вставлен после `.yk-stack`)

```css
/* ==========================================================================
   4. MOTION — prefers-reduced-motion (KEEP THIS SECTION LAST)
   ========================================================================== */
@media (prefers-reduced-motion: reduce) {
  .yk-scope,
  .yk-scope *,
  .yk-scope *::before,
  .yk-scope *::after {
    animation: none;
    transition: none;
  }
}
```
- ограничено деревом `.yk-scope`; вне scope ничего не меняется;
- отключается только движение (`animation`, `transition`); раскладка, цвета и состояния (`:hover`, `:focus-visible`, `[open]`, `[aria-disabled]`) работают и применяются мгновенно;
- сам калькулятор (`#calc-yandex-eda`) не затрагивается (ID-специфичность плагина выше `.yk-scope *`).

### 2.4. Сводка diff

`Compare-Object` (до/после): **41 строка** — 35 добавленных (в т.ч. 2 пустых в конце) и 6 удалённых/заменённых; net +29 строк. Изменения только в трёх местах выше; определения токенов не менялись (сверка «имя → значение»: 87/87, расхождений 0).

---

## 3. Проверки (раздел 6 задания)

| # | Проверка | Метод | Результат |
|---|---|---|---|
| 1 | CSS синтаксически корректен | Node-скрипт (комментарии удалены): баланс `{}`; PowerShell-подсчёт; проверка пустых блоков, `;;`, `var()` | **OK**: `{}` 18/18, глубина 0, деклараций 114, `@media` 3, пустых блоков 0, `;;` 0, пустых `var()` 0 |
| 2 | Все существующие токены сохранены | Извлечение пар «имя → значение» из до/после и сравнение | **OK**: 87 уникальных токенов до и после, расхождений **0**; 91 определение (4 намеренных медиа-override сохранены) |
| 3 | Нет непреднамеренных глобальных селекторов | Список селекторов верхнего уровня + поиск «голых» селекторов | **OK**: сверху только `:root`, `@media`, `.yk-*`; единственный элементный — `a.yk-chip:focus-visible` (утверждён Q-CSS-1). `button/input/select/textarea/img/svg/video` — только контекстно внутри `.yk-scope` (были и раньше). `body`, `h1…h6`, `p`, `a` (без класса), `li`, `table` — отсутствуют |
| 4 | Нет дублирующихся focus-колец | Подсчёт правил/свойств | **OK**: одно focus-правило, один механизм — `outline` (1 объявление) + `outline-offset` (1); `box-shadow` в правилах отсутствует (единственное вхождение слова — в комментарии); второго кольца нет |
| 5 | Focus-visible имеет достаточную видимость | Расчёт контраста `--yk-focus` (#1F6FE0) | **OK**: ≈4,47:1 на `--yk-bg` (#FDF7EC), ≈4,76:1 на белом, ≈3,59:1 на `--yk-dark` — везде ≥ 3:1 (WCAG 2.1 SC 1.4.11 для UI-компонентов); толщина 2 px, offset 2 px |
| 6 | `prefers-reduced-motion` не отключает необходимые переходы/состояния | Разбор объявлений блока и взаимодействия | **OK**: обнуляются только `animation` и `transition`; `display`, `visibility`, `[open]` у `<details>`, `:hover`, `:focus-visible`, `[aria-disabled]` не затрагиваются — состояния применяются мгновенно; JS-зависимостей нет; виджет калькулятора не затронут |
| 7 | Стили не затрагивают legacy-разметку | Grep классов в `page-templates/page-city.php`, `archive-yc_city.php`, `includes/content-pages.php`, `page-templates/page-calculator.php`; HTTP-проверка | **OK**: ни один из `yk-scope`, `yk-btn`, `yk-chip`, `yk-faq__q`, `yk-visually-hidden`, `yk-container`, `yk-section`, `yk-grid`, `yk-stack` в legacy не встречается; `conversion.css` не изменён; главная / `/rabota-kurerom/` / `/rabota-kurerom/moskva/` → HTTP 200; `main.css` по HTTP → 200 (10 437 Б), в отдаваемом файле есть `prefers-reduced-motion` и `a.yk-chip:focus-visible` |
| 8 | Нет `!important` | Grep | **OK**: 1 вхождение — в комментарии-правиле баннера (стр. 13); в объявлениях — 0 |
| 9 | Нет внешних URL и импортов | Grep `url(`, `@import`, `http(s)://`, `@font-face` | **OK**: 0 / 0 / 0 / 0 |
| 10 | Изменения ограничены разрешённым файлом | Скан файлов проекта по mtime | **OK**: за период этапа изменён только `assets/css/main.css` (10 437 Б, 11:51); бэкап — в `%TEMP%` (вне проекта) |

## 4. Подтверждение неизменности остальных файлов

Не изменялись: `assets/css/conversion.css`, `style.css`, `assets/js/main.js`, `assets/js/calculator.js`, все PHP-файлы темы (`functions.php`, `inc/*`, `template-parts/city/*`, `page-templates/*`, `single-yc_city.php`, `archive-yc_city.php`), `inc/assets.php`, `design-preview/design-system-preview.html`, `Референс/DESIGN_SYSTEM_SPEC.md`, плагин `kurier-calculator` и его 3 патча, ACF-схема и данные, база данных, настройки WordPress.

Новых файлов в проекте, кроме настоящего отчёта, не создавалось. PHP-шаблоны не трогались — `.yk-scope` в разметку не добавлялся.

---

## 5. Известные ограничения

1. **Кэш браузера.** Версия `yk-main-css` в `inc/assets.php` осталась `0.1.0` (PHP вне области этапа) — браузер может отдать старый CSS. Локально: жёсткая перезагрузка / DevTools «Disable cache». Обновление версии — отдельным согласованным шагом (O-5).
2. **Специфичность `prefers-reduced-motion`.** Правило `.yk-scope` / `.yk-scope *` имеет специфичность (0,1,0). Оно перекрывает будущие компонентные правила `transition:` той же специфичности **только пока раздел 4 остаётся последним** в файле (зафиксировано комментарием и баннером). Правила с большей специфичностью (например, `.yk-scope .yk-cta-btn:hover` (0,3,0)) его перекроют: на этапах компонентов/BRIDGE нужно либо учитывать это и добавлять парные reduced-motion переопределения, либо не задавать transition на повышенной специфичности.
3. **`.yk-scope` в разметке отсутствует** (Q9, интеграция — позже). Поэтому правила, завязанные на `.yk-scope` (шрифт/`box-sizing`/focus внутри scope/reduced-motion), до интеграции не применяются. Нескоупленные focus-правила `.yk-btn`, `a.yk-chip`, `.yk-faq__q` заработают сразу, как только появятся partials (сейчас новые секции не рендерятся).
4. **Компоненты не стилизованы** — это следующие этапы (§13 отчёта 3-04.6.2): общие компоненты, hero, calculator, formats, steps, conditions, content-zone/local, audience, FAQ, final CTA; CTA BRIDGE — отдельный этап.
5. **Валидация CSS** — структурная (Node-скрипт + regex, без специализированного линтера: stylelint в окружении не установлен).
6. **Косметика:** в конце файла остались две пустые строки (после закрывающей `}` раздела MOTION).
7. **FAQ focus:** при реализации FAQ проверить отсутствие обрезки кольца (`outline-offset: 2px`) у `summary` внутри `details` (зафиксировано в 3-04.6.2.1 §3).

## 6. Итоговый вердикт

**BASE CSS реализован, все 10 проверок раздела 6 пройдены.** Изменён только `assets/css/main.css` (9 032 → 10 437 Б, 260 → 289 строк); содержимое — три точечные правки: баннер (rev 1.1 / раздел 4), focus-стратегия (один `outline`, 4 согласованных селектора), новый раздел MOTION (`prefers-reduced-motion` для `.yk-scope`). Токены и остальные правила не изменялись; legacy-страницы не затронуты.

**Остановка:** этап завершён; общие компоненты, CTA BRIDGE и секции не начинались. Жду проверки отчёта и отдельного разрешения на следующий шаг.