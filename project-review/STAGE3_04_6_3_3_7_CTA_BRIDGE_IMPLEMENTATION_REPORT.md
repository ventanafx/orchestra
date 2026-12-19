# STAGE 3-04.6.3.3.7 — CTA BRIDGE CSS: отчёт о реализации

**Дата:** 19.12.2026. **Область:** только `assets/css/main.css` (`kadence-child`). **Реализовано:** `4.8 CTA BRIDGE` (17 правил) в разделе `4. COMPONENTS`.

---

## 1. Состояние `main.css` до и после

| Параметр | До | После |
|---|---|---|
| Размер | 21 680 Б | 25 927 Б (+4 247) |
| Строк | 660 | 804 (+144) |
| SHA-256 (первые 16) | `F20F071FDB227B92` | `941CD7F745135DDC` |
| Разделы | … · 4 COMPONENTS (4.1–4.7) · 5 MOTION | то же + **4.8 CTA BRIDGE** |
| Токены `--yk-*` | 87 / 91 | 87 / 91 — без изменений |
| `@media`-блоков | 5 | **6** (+ `min-width: 560px` для мобильной CTA) |

Эталон «до»: `%TEMP%\yk36337_main_before.css` (21 680 Б, SHA `F20F071FDB227B92`).

## 2. Точный diff

1. **Баннер (стр. 4):** `Stage 3-04.6.3.3.6: COMPONENTS — media` → `Stage 3-04.6.3.3.7: COMPONENTS — CTA bridge`.
2. **Вставка `4.8. CTA BRIDGE` (стр. 641–784, 144 строки)** — между концом `4.7 MEDIA` и заголовком `5. MOTION`.

Ключевые правила (в файле — многострочно, с комментариями):

```css
.yk-scope .yk-cta { margin-top: var(--yk-gap-block); text-align: center; }
.yk-scope .yk-cta-wrap { margin: 0; }
.yk-scope .yk-cta-btn {
  display: inline-flex; align-items: center; justify-content: center; gap: 8px;
  min-height: var(--yk-btn-h); padding: 12px 24px;
  border: 1px solid var(--yk-accent); border-radius: var(--yk-radius-sm);
  font: inherit; font-size: var(--yk-fs-body); font-weight: var(--yk-fw-bold); line-height: 1.2;
  color: var(--yk-ink); background: var(--yk-accent);
  box-shadow: none; transform: none; transition: none; cursor: pointer;
  text-decoration: none; text-align: center;
}
.yk-scope .yk-cta-btn.yk-cta-secondary { border-color: var(--yk-dark); background: var(--yk-dark); color: var(--yk-ink-inverse); }
.yk-scope a.yk-cta-btn:hover  { border-color: var(--yk-accent-hover); background: var(--yk-accent-hover); color: var(--yk-ink); box-shadow: none; transform: none; }
.yk-scope a.yk-cta-btn:active { border-color: var(--yk-accent-press); background: var(--yk-accent-press); color: var(--yk-ink); }
.yk-scope a.yk-cta-btn.yk-cta-secondary:hover,
.yk-scope a.yk-cta-btn.yk-cta-secondary:active { border-color: var(--yk-dark-2); background: var(--yk-dark-2); color: var(--yk-ink-inverse); }
.yk-scope .yk-cta-large .yk-cta-btn { min-height: var(--yk-btn-h-lg); padding: 14px 32px; font-size: var(--yk-fs-lead); }
.yk-scope .yk-cta-small .yk-cta-btn { min-height: 40px; padding: 8px 16px; font-size: var(--yk-fs-sm); }
.yk-scope .yk-cta-icon, .yk-scope .yk-cta-arrow { font-size: var(--yk-icon); line-height: 1; transition: none; }
.yk-scope .yk-cta-btn .yk-cta-arrow { transform: none; }
.yk-scope .yk-cta-note { margin-top: 8px; font-size: var(--yk-fs-xs); color: var(--yk-ink-3); }
.yk-scope .yk-cta-btn[aria-disabled="true"],
.yk-scope .yk-cta-btn.yk-cta-btn--disabled {
  border-color: var(--yk-disabled-border); background: var(--yk-disabled-bg); color: var(--yk-disabled-ink);
  cursor: not-allowed; box-shadow: none; transform: none; transition: none;
}
.yk-scope .yk-cta-btn[aria-disabled="true"]:hover,
.yk-scope .yk-cta-btn.yk-cta-btn--disabled:hover {
  border-color: var(--yk-disabled-border); background: var(--yk-disabled-bg); color: var(--yk-disabled-ink);
  box-shadow: none; transform: none;
}
.yk-scope .yk-cta .yk-cta-btn { width: 100%; }
@media (min-width: 560px) { .yk-scope .yk-cta .yk-cta-btn { width: auto; } }
```

**Итого:** 144 добавленных строки + 1 заменённая (баннер). Обратная сборка: файл без блока 4.8 и со строкой баннера 3.3.6 **побайтно равен исходному** (21 518 = 21 518 символов).

## 3. Фактическая разметка шорткода и места вызова

**Вывод `[yk_cta_button]` (`inc/affiliate.php:228–246`):**
```html
<div class="yk-cta-wrap yk-cta-{size}">
  <!-- валидный URL -->
  <a href="…" class="yk-cta-btn yk-cta-{color}" target="_blank" rel="nofollow sponsored noopener" data-event="affiliate_click">
    <span class="yk-cta-icon">🚀</span> ТЕКСТ <span class="yk-cta-arrow">→</span>
  </a>
  <!-- пустой/невалидный URL -->
  <span class="yk-cta-btn yk-cta-{color} yk-cta-btn--disabled" aria-disabled="true">
    <span class="yk-cta-icon">🚀</span> ТЕКСТ <span class="yk-cta-arrow">→</span>
  </span>
  <div class="yk-cta-note">Регистрация онлайн, первый слот уже на этой неделе</div>
</div>
```
Defaults: `size=large`, `color=primary`, текст «Устроиться курьером в Яндекс Еду». `target`/`rel` формируются в PHP — не менялись.

**Вызовы в partials (3 места, обёрнуты в `div.yk-cta`):**

| Файл:строка | Шорткод | Итоговые классы |
|---|---|---|
| `calculator.php:49` (обёртка :117) | `[yk_cta_button text="Оставить заявку"]` | `yk-cta-large yk-cta-primary` |
| `steps.php:128` (обёртка :166) | `[yk_cta_button text="Оставить заявку" size="large"]` | `yk-cta-large yk-cta-primary` |
| `final-cta.php:58` (обёртка :72) | `[yk_cta_button text="Оставить заявку" size="large"]` | `yk-cta-large yk-cta-primary` |

---

## 4. Существующие стили `conversion.css` (7–57) и перекрытие

| Правило (строка) | Значение legacy | Перекрытие в `.yk-scope` |
|---|---|---|
| `.yk-cta-wrap` (7) | margin 24px 0; center | `.yk-scope .yk-cta-wrap` (0,2,0): `margin: 0` |
| `.yk-cta-btn` (11) | `#FFD700` / белый текст / 16×32 / 18px / radius 8 / тень | `.yk-scope .yk-cta-btn` (0,2,0) |
| `.yk-cta-btn:hover` (29) | `translateY(-2px)`, `#e6c200`, тень, `#fff` | `.yk-scope a.yk-cta-btn:hover` (0,3,1) + сбросы `transform/box-shadow` |
| `.yk-cta-btn.yk-cta-secondary` (35) | `#1a73e8` | `.yk-scope .yk-cta-btn.yk-cta-secondary` (0,3,0) → графит `--yk-dark` |
| `.yk-cta-secondary:hover` (39) | `#1557b0` | `.yk-scope a.yk-cta-btn.yk-cta-secondary:hover` (0,4,1) |
| `.yk-cta-icon` (43) | 20px | `.yk-scope .yk-cta-icon` (0,2,0) → `--yk-icon` |
| `.yk-cta-arrow` (46) | 20px + transition | `.yk-scope .yk-cta-arrow` (0,2,0): `--yk-icon`, `transition: none` |
| `.yk-cta-btn:hover .yk-cta-arrow` (50) | `translateX(4px)` | `.yk-scope .yk-cta-btn .yk-cta-arrow` (0,3,0): `transform: none` (равная специфичность, позже в каскаде → перекрывает) |
| `.yk-cta-note` (53) | 14px, `#666` | `.yk-scope .yk-cta-note` (0,2,0): `--yk-fs-xs`, `--yk-ink-3` |

Правил `.yk-cta-btn--disabled` в legacy нет; `.yk-cta-primary` в legacy без отдельных правил. `.yk-btn` не дублируется (у шорткода свои классы; PHP не меняется).

## 5. Новые селекторы и назначение (17 правил)

| # | Селектор | Строка | Назначение |
|---|---|---|---|
| 1 | `.yk-scope .yk-cta` | 655 | обёртка шорткода в секциях: `margin-top: var(--yk-gap-block)`, центр |
| 2 | `.yk-scope .yk-cta-wrap` | 660 | сброс legacy margin |
| 3 | `.yk-scope .yk-cta-btn` | 664 | база (primary): accent bg / ink text, `--yk-btn-h`, radius-sm, `--yk-fw-bold`, `--yk-fs-body`, сброс тени/трансформа/перехода |
| 4 | `.yk-scope .yk-cta-btn.yk-cta-secondary` | 688 | графит: `--yk-dark` + `--yk-ink-inverse` |
| 5 | `.yk-scope a.yk-cta-btn:hover` | 695 | hover активной ссылки → `--yk-accent-hover` |
| 6 | `.yk-scope a.yk-cta-btn:active` | 703 | active → `--yk-accent-press` |
| 7 | `.yk-scope a.yk-cta-btn.yk-cta-secondary:hover` | 709 | hover вторичной → `--yk-dark-2` |
| 8 | `.yk-scope a.yk-cta-btn.yk-cta-secondary:active` | 715 | active вторичной → `--yk-dark-2` |
| 9 | `.yk-scope .yk-cta-large .yk-cta-btn` | 722 | large: `--yk-btn-h-lg`, `--yk-fs-lead`, padding 14×32 |
| 10 | `.yk-scope .yk-cta-small .yk-cta-btn` | 728 | small: 40px, `--yk-fs-sm`, padding 8×16 |
| 11 | `.yk-scope .yk-cta-icon, .yk-scope .yk-cta-arrow` | 735–736 | `--yk-icon`, `line-height: 1`, `transition: none` |
| 12 | `.yk-scope .yk-cta-btn .yk-cta-arrow` | 742 | сброс legacy hover-сдвига стрелки (`transform: none`) |
| 13 | `.yk-scope .yk-cta-note` | 747 | подпись: `--yk-fs-xs`, `--yk-ink-3` (O-6.2-5) |
| 14 | `.yk-scope .yk-cta-btn[aria-disabled="true"], .yk-cta-btn--disabled` | 754–755 | disabled: `--yk-disabled-*`, `cursor: not-allowed`, без тени/трансформа/перехода |
| 15 | `…[aria-disabled="true"]:hover, …--disabled:hover` | 765–766 | сброс legacy `.yk-cta-btn:hover` на `span` (фон/тень/трансформ/цвет) |
| 16 | `.yk-scope .yk-cta .yk-cta-btn` | 775 | мобильная ширина: `width: 100%` (O-6.2-2) |
| 17 | `.yk-scope .yk-cta .yk-cta-btn` в `@media (min-width: 560px)` | 779–783 | ≥560: `width: auto` |

`.yk-cta-medium` — без отдельного правила: базовые размеры `--yk-btn-h`/padding уже соответствуют medium.

---

## 6. Проверка активного и неактивного CTA

**Активный CTA** (`<a class="yk-cta-btn yk-cta-primary">` внутри `.yk-scope`):
- фон `--yk-accent` (#FFD84D), текст `--yk-ink` (#1F1B18) → контраст ≈ 12,4:1 (legacy был 1,5:1 — белый на #FFD700);
- hover → `--yk-accent-hover`, active → `--yk-accent-press`; тень/сдвиг legacy отключены;
- `target="_blank"`, `rel="nofollow sponsored noopener"`, `data-event` — из PHP, не изменялись;
- focus — outline из BASE (`.yk-scope :focus-visible`), bridge не добавляет `outline`/`box-shadow` на `:focus`.

**Неактивный CTA** (`<span class="yk-cta-btn yk-cta-primary yk-cta-btn--disabled" aria-disabled="true">`):
- фон `--yk-disabled-bg`, рамка `--yk-disabled-border`, текст `--yk-disabled-ink`, `cursor: not-allowed`;
- `:hover` сбрасывает legacy-окраску/тень/трансформ (специфичность (0,4,0) > legacy (0,2,0));
- `span` не фокусируется, `href` отсутствует (ветка `#` в шорткоде не предусмотрена — `affiliate.php:229–245`) — визуально и функционально не выглядит ссылкой.

## 7. Мобильная ширина

- В `< 560px`: `.yk-scope .yk-cta .yk-cta-btn { width: 100%; }` — CTA на всю ширину обёртки секции (DS §8: mobile CTA на всю ширину; O-6.2-2).
- `≥ 560px`: `width: auto` (инлайн-кнопка).
- Вне `.yk-cta` (например, если шорткод вызван в контенте) — ширина по контенту на всех экранах.
- Горизонтального скролла нет: `width: 100%` внутри `.yk-container`/`.yk-cta` с `box-sizing: border-box` (BASE).

## 8. Проверки (раздел «Проверки» задания)

| # | Проверка | Результат |
|---|---|---|
| 1 | Активный CTA соответствует новой ДС | **OK** — accent/ink (12,4:1), hover/active из палитры, `--yk-radius-sm`, размеры от токенов; см. §6 |
| 2 | Неактивный CTA не выглядит ссылкой | **OK** — disabled-палитра, `not-allowed`, hover сброшен, нет `href`, `span` не фокусируется |
| 3 | Все новые селекторы ограничены `.yk-scope` | **OK** — 17/17 начинаются с `.yk-scope` |
| 4 | Старые CTA вне `.yk-scope` не затронуты | **OK** — `conversion.css` не менялся; файл без блока 4.8 и строки баннера побайтно равен исходному (21 518 = 21 518); legacy-селекторы без `.yk-scope` не совпадают |
| 5 | Мобильное отображение по CSS | **OK** — `width: 100%` <560, `auto` ≥560; `.yk-cta` margin-top `--yk-gap-block`, центр |
| 6 | Нет дублей и конфликтов специфичности | **OK** — новых дублирующихся селекторов нет (проверка: только два разных блока `@media (min-width: 1024px)` — токены и media-hero, не дубль); перекрытия legacy выстроены по специфичности (§4), `!important` не нужен |
| 7 | CSS синтаксически корректен | **OK** — Node: глубина 0, `{}` 81/81, 352 декларации, 6 `@media`, пустых блоков 0, `;;` 0 |
| 8 | Токены не изменены | **OK** — 87 до / 87 после, 0 отличий |
| 9 | Предыдущие разделы сохранены побайтно | **OK** — 21 518 = 21 518 (после исключения блока 4.8 и строки баннера) |
| 10 | MOTION не изменён и последний | **OK** — `5. MOTION` стр. 785–787, `@media` стр. 794, файл заканчивается `}` (стр. 802) |
| 11 | Изменён только разрешённый файл | **OK** — скан mtime: только `assets/css/main.css` (25 927 Б, 15:51:35); эталон «до» — в `%TEMP%`; PHP/JS/DS/preview/плагин/ACF/БД/настройки не тронуты |
| 12 | HTTP-проверки | **OK** — `main.css` → 200 (25 927 Б), содержит `.yk-scope .yk-cta`, `.yk-cta-btn`, `yk-cta-btn--disabled`, `a.yk-cta-btn:hover`, `5. MOTION`; главная, `/rabota-kurerom/`, `/rabota-kurerom/moskva/` → 200 |

## 9. Открытые вопросы и ограничения

- **O-4.8-1 (визуальный).** `.yk-cta` получил `margin-top: var(--yk-gap-block)` и центрирование; в калькуляторе (`.yk-cta.yk-calc-mobile-cta`) возможен иной отступ — уточнить на секционном этапе calc.
- **O-4.8-2.** `transition: none` на bridge-элементах: motion намеренно не добавлялся (MOTION в этом этапе не изменяется, O-6.2-4); состояния применяются мгновенно, legacy-переходы нейтрализованы.
- **O-4.8-3.** Для `--secondary` нет отдельного press-токена — `:active` = `--yk-dark-2` (как hover).
- **O-4.8-4.** `.yk-cta-small` — высота 40px (литерал; в partials не используется). `.yk-cta-medium` — базовые размеры.
- **O-4.8-5.** `--yk-fs-lead` для `--yk-cta-large` — по шкале DS (аналогично `.yk-btn--lg`).
- **Визуальная проверка невозможна** до интеграции `.yk-scope` (partials не рендерятся) — проверены разметка, специфичность и отдача по HTTP.
- Кэш: версия `yk-main-css` в `inc/assets.php` осталась `0.1.0` — локально жёсткая перезагрузка.

## 10. Изменённые файлы

| Файл | Изменение |
|---|---|
| `app\public\wp-content\themes\kadence-child\assets\css\main.css` | баннер этапа + вставка `4.8 CTA BRIDGE` (стр. 641–784) |
| `Референс\STAGE3_04_6_3_3_7_CTA_BRIDGE_IMPLEMENTATION_REPORT.md` | создан этот отчёт |

Других изменений в проекте нет.

## 11. Итоговый вердикт

**Готово.** Реализован `4.8 CTA BRIDGE` (17 scoped-правил): обёртка `.yk-cta`, bridge-классы шорткода (primary/secondary, large/small, hover/active, disabled, note, icon/arrow), мобильная ширина `100%`→`auto`; legacy-стили `conversion.css` не изменены и действуют вне `.yk-scope`; токены, предыдущие разделы и MOTION не изменены; MOTION последний. Все 12 проверок выполнены.

**Остановка:** prose и другие компоненты не начинались. Жду проверки отчёта и отдельного разрешения.