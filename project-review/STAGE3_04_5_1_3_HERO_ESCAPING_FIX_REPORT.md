# STAGE3_04_5_1_3_HERO_ESCAPING_FIX_REPORT.md — корректировка экранирования ссылок Hero

**Этап:** 3-04.5.1.3 — использование `esc_url()` для `href` якорных ссылок Hero.
**Дата:** 18.12.2026.
**Изменённый файл:** `wp-content/themes/kadence-child/template-parts/city/hero.php` (5 451 → 5 449 Б; строк 126 → 126).
**Созданный файл:** этот отчёт.
Другие файлы не изменялись; Hero к шаблону не подключался; миграции не запускались; БД, ACF и настройки WordPress не затрагивались.

---

## 1. Что изменено

В `template-parts/city/hero.php` в двух ссылках-якорях функция экранирования `href` заменена с `esc_attr()` на `esc_url()`:

- строка 105: `esc_attr( '#calc' )` → `esc_url( '#calc' )`;
- строка 108: `esc_attr( '#steps' )` → `esc_url( '#steps' )`.

Иных изменений нет: разметка, классы, условия, тексты, структура, H1, лид, изображение/заглушка и контракт `$args['post']` не тронуты.

---

## 2. Точный diff

```diff
--- a/wp-content/themes/kadence-child/template-parts/city/hero.php
+++ b/wp-content/themes/kadence-child/template-parts/city/hero.php
@@ -102,10 +102,10 @@
                 <?php if ( $calc_enabled || $steps_enabled ) : ?>
                     <div class="yk-hero__actions">
                         <?php if ( $calc_enabled ) : ?>
-                            <a class="yk-btn yk-btn--primary yk-btn--lg" href="<?php echo esc_attr( '#calc' ); ?>">Рассчитать доход</a>
+                            <a class="yk-btn yk-btn--primary yk-btn--lg" href="<?php echo esc_url( '#calc' ); ?>">Рассчитать доход</a>
                         <?php endif; ?>
                         <?php if ( $steps_enabled ) : ?>
-                            <a class="yk-btn yk-btn--outline yk-btn--lg" href="<?php echo esc_attr( '#steps' ); ?>">Как стать курьером</a>
+                            <a class="yk-btn yk-btn--outline yk-btn--lg" href="<?php echo esc_url( '#steps' ); ?>">Как стать курьером</a>
                         <?php endif; ?>
                     </div>
                 <?php endif; ?>
```

Построчное сравнение снимка «до» и файла «после»: отличаются ровно **2 строки — 105 и 108**; остальные 124 строки идентичны (длина файла уменьшилась на 2 байта: 5 451 → 5 449 Б).

---

## 3. Результаты проверок

| № | Проверка | Результат |
|---|---|---|
| 1 | `php -l template-parts/city/hero.php` | **No syntax errors detected** |
| 2 | Обе ссылки используют `esc_url()` | подтверждено: стр. 105 — `esc_url( '#calc' )`, стр. 108 — `esc_url( '#steps' )`; вхождений `esc_attr( '#…' )` больше нет |
| 3 | Точный diff | изменены только строки 105 и 108 (замена функции экранирования); иных различий нет |
| 4 | Остальные части файла | идентичны исходной версии (124 строки совпадают; количество строк 126 = 126) |
| 5 | Stub-рендер (`ok`-режим, эмуляция `esc_url()` для фрагментов `#…`, как в WP) | `h1_count=1`, `chips=1`, `actions=yes`, **`link_calc=yes`**, **`link_steps=yes`** (`href="#calc"`, `href="#steps"` присутствуют); контракт: `no_args=0`, `post_missing=0`, `stdClass=0`, `page=0` |
| 6 | Прочие файлы | не изменялись: mtime `inc/sections.php` 10:31 (3-04.4.2), `template-tags.php` 0:52, `page-city.php` 17.12 23:39; изменён только `hero.php` (15:12) |

**Примечание:** реальный WordPress `esc_url( '#calc' )` сохраняет фрагмент-якорь без изменений; проверка с 실제 WP/HTTP не выполнялась — сервисы Local остановлены (как и на предыдущих этапах). Stub-эмуляция подтверждает, что атрибуты `href` выводятся как `#calc` / `#steps`.

---

## 4. Изменённые файлы

| Файл | Изменение |
|---|---|
| `wp-content/themes/kadence-child/template-parts/city/hero.php` | стр. 105 и 108: `esc_attr()` → `esc_url()` для `href` якорей (5 451 → 5 449 Б) |
| `Референс/STAGE3_04_5_1_3_HERO_ESCAPING_FIX_REPORT.md` | этот отчёт (новый файл) |

---

**Статус:** этап 3-04.5.1.3 выполнен; Hero к шаблону не подключался; другие файлы не изменялись.
