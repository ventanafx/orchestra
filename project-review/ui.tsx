import { useState, useRef, useEffect, useId, type ReactNode } from "react";
import {
  ArrowRight,
  ArrowUp,
  ArrowUpRight,
  Calculator,
  ChevronDown,
  MapPin,
  Menu,
  X,
  Search,
  Plus,
  Info,
} from "lucide-react";
import {
  site,
  catalog,
  cities,
  calc,
  nav,
  info,
  disclosure,
  partnerText,
  matches,
  published,
  url,
  modes,
  demoUrl,
  track,
  transport,
  type City,
  type Rows,
} from "./data";
export function Art({
  id,
  early = false,
  alt = "",
}: {
  id: number;
  early?: boolean;
  alt?: string;
}) {
  return (
    <img
      className={"art art" + id}
      width={id <= 2 ? 1200 : id <= 5 ? 900 : 600}
      height={id <= 2 ? 936 : 600}
      loading={early ? "eager" : "lazy"}
      fetchPriority={early ? "high" : "auto"}
      src={`/img/${id}.webp`}
      srcSet={
        id <= 2 ? `/img/${id}s.webp 700w, /img/${id}.webp 1400w` : undefined
      }
      sizes={id <= 2 ? "(max-width:760px) 100vw, 680px" : undefined}
      alt={alt}
    />
  );
}
export function Link({
  href,
  children,
  style = "",
}: {
  href: string;
  children: ReactNode;
  style?: string;
}) {
  return (
    <a href={href} className={"btn " + style}>
      {children}
    </a>
  );
}
export function Notice({ children }: { children: ReactNode }) {
  return (
    <div className="notice">
      <Info size={21} />
      <div>{children}</div>
    </div>
  );
}
export function Accordion({ rows }: { rows: Rows }) {
  return (
    <div className="accordion">
      {rows.map(([q, a, link]) => (
        <details
          key={q}
          onToggle={(e) => {
            if (e.currentTarget.open) track("conditions_open");
          }}
        >
          <summary>
            {q}
            <Plus />
          </summary>
          <p>
            {a}{" "}
            {link && (
              <a className="inline" href={link}>
                Подробнее →
              </a>
            )}
          </p>
        </details>
      ))}
    </div>
  );
}
export function CityLinks({ all = true }: { all?: boolean }) {
  return (
    <div className="quick">
      {published.map((c) => (
        <a key={c.id} href={url(c)}>
          {c.name}
        </a>
      ))}
      {all && (
        <a href={catalog}>
          Все города <ArrowRight size={16} />
        </a>
      )}
    </div>
  );
}
export function CitySearch({
  onPick,
  filter,
}: {
  onPick?: (c: City) => void;
  filter?: (q: string) => void;
}) {
  const [q, set] = useState(""),
    [open, show] = useState(false),
    [active, select] = useState(-1),
    input = useRef<HTMLInputElement>(null),
    root = useRef<HTMLDivElement>(null),
    id = useId();
  const list = matches(q, onPick ? cities.filter((c) => c.demo) : cities);
  function change(v: string) {
    set(v);
    filter?.(v);
    show(true);
    select(-1);
  }
  function choose(c: City) {
    track("city_select");
    if (onPick) onPick(c);
    else if (c.published || c.demo) location.assign(url(c) ?? demoUrl(c));
  }
  function go() {
    if (list[active]) choose(list[active]);
    else if (list.length === 1 || (q.trim() && list.length)) choose(list[0]);
    else {
      input.current?.focus();
      show(true);
    }
  }
  useEffect(() => {
    function out(e: PointerEvent) {
      if (!root.current?.contains(e.target as Node)) show(false);
    }
    document.addEventListener("pointerdown", out);
    return () => document.removeEventListener("pointerdown", out);
  }, []);
  return (
    <div
      className="searchbox"
      ref={root}
      onBlur={(e) => {
        if (!e.currentTarget.contains(e.relatedTarget)) show(false);
      }}
    >
      <div className="search">
        <MapPin />
        <input
          type="text"
          role="combobox"
          ref={input}
          aria-label="Город"
          aria-controls={id}
          aria-autocomplete="list"
          aria-expanded={open}
          aria-activedescendant={open && active >= 0 ? id + active : undefined}
          placeholder="Введите ваш город"
          autoComplete="off"
          value={q}
          onChange={(e) => change(e.target.value)}
          onFocus={() => {
            show(true);
            track("city_search_start");
          }}
          onClick={() => show(true)}
          onKeyDown={(e) => {
            if (e.key === "Escape" && open) {
              e.preventDefault();
              show(false);
            }
            if (e.key === "Enter") {
              e.preventDefault();
              go();
            }
            if (
              e.key.startsWith("Arrow") &&
              ["Up", "Down"].includes(e.key.slice(5)) &&
              list.length
            ) {
              e.preventDefault();
              show(true);
              let next =
                e.key === "ArrowDown"
                  ? (active + 1) % list.length
                  : active <= 0
                    ? list.length - 1
                    : active - 1;
              select(next);
              requestAnimationFrame(() =>
                document
                  .getElementById(id + next)
                  ?.scrollIntoView({ block: "nearest" }),
              );
            }
          }}
        />
        {q && (
          <button
            className="icon"
            aria-label="Очистить поиск"
            onClick={() => {
              change("");
              input.current?.focus();
            }}
          >
            <X size={18} />
          </button>
        )}
        <button className="btn" onClick={go}>
          <Search size={19} />
          Найти
        </button>
      </div>
      {open && (
        <div className="suggest">
          <div id={id} role="listbox" aria-label="Города">
            {list.map((c, i) => (
              <button
                type="button"
                tabIndex={-1}
                role="option"
                id={id + i}
                aria-selected={active === i}
                key={c.id}
                onMouseDown={(e) => e.preventDefault()}
                onClick={() => choose(c)}
              >
                <span>
                  {c.name}
                  {cities.some((x) => x !== c && x.name === c.name) &&
                    " · " + c.region}
                  {!c.published && !onPick && (
                    <small>
                      Материал о городе пока не подготовлен.
                      {c.demo && " Открыть демонстрационный расчёт"}
                    </small>
                  )}
                </span>
                <ArrowRight size={18} />
              </button>
            ))}
          </div>
          {!list.length && (
            <div className="empty" role="status">
              <b>Город не найден</b>
              <p>Проверьте написание или откройте полный каталог.</p>
              <button
                className="inline"
                onClick={() => {
                  change("");
                  input.current?.focus();
                }}
              >
                Очистить поиск
              </button>{" "}
              · <a href={catalog}>Все города</a>
            </div>
          )}
        </div>
      )}
    </div>
  );
}
export function Modal({
  title,
  close,
  children,
}: {
  title: string;
  close: () => void;
  children: ReactNode;
}) {
  const ref = useRef<HTMLDialogElement>(null);
  useEffect(() => {
    const d = ref.current!;
    const trigger = document.activeElement;
    d.showModal();
    return () => {
      d.close();
      if (trigger instanceof HTMLElement)
        trigger.focus({ preventScroll: true });
    };
  }, []);
  return (
    <dialog
      ref={ref}
      aria-label={title}
      onCancel={close}
      onClick={(e) => {
        if (e.target === ref.current) close();
      }}
    >
      <div>
        <div className="row">
          <h3>{title}</h3>
          <button className="icon" aria-label="Закрыть" onClick={close}>
            <X />
          </button>
        </div>
        {children}
      </div>
    </dialog>
  );
}
export function CityPicker({
  city,
  onPick,
}: {
  city?: City;
  onPick?: (c: City) => void;
}) {
  const [open, set] = useState(false);
  return (
    <>
      <button
        onClick={() => set(true)}
        aria-haspopup="dialog"
        aria-expanded={open}
        aria-label={city ? "Выбрать город: " + city.name : "Выбрать город"}
        className={onPick ? "field row" : "location"}
      >
        <MapPin size={20} />
        <span>{city?.name ?? "Выбрать город"}</span>
        <ChevronDown size={16} />
      </button>
      {open && (
        <Modal title="Выберите город" close={() => set(false)}>
          <CitySearch
            onPick={
              onPick
                ? (c) => {
                    onPick(c);
                    set(false);
                  }
                : undefined
            }
          />
          <div className="choices">
            {cities
              .filter((c) => !onPick || c.demo)
              .map((c) =>
                onPick ? (
                  <button
                    key={c.id}
                    onClick={() => {
                      onPick(c);
                      track("city_select");
                      set(false);
                    }}
                  >
                    {c.name}
                    {city === c ? " ✓" : ""}
                  </button>
                ) : (
                  <CityRow key={c.id} city={c} />
                ),
              )}
          </div>
          {!onPick && (
            <a href={catalog} className="inline">
              Все города →
            </a>
          )}
        </Modal>
      )}
    </>
  );
}
function Brand() {
  return (
    <a href="/" className="brand">
      <img width="42" height="42" src="/logo.svg" alt="" />
      {site.brand}
    </a>
  );
}
export function Header({ city, anchor }: { city?: City; anchor: string }) {
  const [open, set] = useState(false);
  const links = nav.map(([href, title]) => (
    <a key={href} href={href}>
      {title}
    </a>
  ));
  const action = (
    <Link href={anchor}>
      <Calculator size={19} />
      Рассчитать доход
    </Link>
  );
  return (
    <>
      <a className="skip" href="#main">
        К содержанию
      </a>
      <header id="top">
        <div className="wrap row">
          <Brand />
          <nav>{links}</nav>
          <div className="actions">
            <CityPicker city={city} />
            {action}
            <button
              className="icon mobile"
              aria-label="Меню"
              aria-expanded={open}
              onClick={() => set(true)}
            >
              <Menu />
            </button>
          </div>
        </div>
      </header>
      {open && (
        <Modal title="Меню" close={() => set(false)}>
          <nav className="choices" onClick={() => set(false)}>
            {links}
            <a href="/about/">О проекте</a>
            {action}
          </nav>
        </Modal>
      )}
    </>
  );
}
export function Footer({ anchor }: { anchor: string }) {
  return (
    <footer>
      <div className="wrap">
        <div className="foot">
          <div>
            <Brand />
            <p>{disclosure}</p>
          </div>
          {[
            [
              ...nav.filter((_, i) => i !== 2 && i !== 4),
              [anchor, "Калькулятор"],
            ],
            modes.map((m, i) => [transport + "#mode" + i, m]),
            [
              ...published.map((c) => [url(c)!, c.name]),
              [catalog, "Все города"],
            ],
            info,
          ].map((links, i) => (
            <div key={i}>
              <b>{["О работе", "Транспорт", "Города", "Информация"][i]}</b>
              {links.map(([href, t]) => (
                <a key={t} href={href}>
                  {t}
                </a>
              ))}
            </div>
          ))}
        </div>
        <div className="row base">
          <span>
            © {new Date().getFullYear()} {site.brand}
          </span>
          <span>{partnerText}</span>
          <a href="#top" aria-label="Наверх" className="icon">
            <ArrowUp />
          </a>
        </div>
      </div>
    </footer>
  );
}
export function Crumbs({ title, city }: { title: string; city?: City }) {
  return (
    <nav className="crumbs" aria-label="Хлебные крошки">
      <a href="/">Главная</a> /{" "}
      {city && (
        <>
          <a href={catalog}>Города</a> /{" "}
        </>
      )}
      <span>{title}</span>
    </nav>
  );
}
function CityRow({ city: c }: { city: City }) {
  return c.published ? (
    <a href={url(c)}>
      {c.name}
      <ArrowUpRight />
    </a>
  ) : (
    <div>
      {c.name}
      <small>Материал о городе пока не подготовлен</small>
      {c.demo && (
        <a className="inline" href={demoUrl(c)}>
          Открыть демонстрационный расчёт →
        </a>
      )}
    </div>
  );
}
export function Catalog() {
  const [q, set] = useState("");
  useEffect(() => track("city_catalog_open"), []);
  const results = matches(q),
    letters = [...new Set(results.map((c) => c.name[0]))].sort();
  return (
    <>
      <div className="intro split">
        <div>
          <h1>Работа курьером по городам России</h1>
          <p>
            Выберите город, чтобы изучить материалы и посмотреть пример расчёта.
          </p>
          <CitySearch filter={set} />
          <CityLinks all={false} />
        </div>
        <Art early id={13} />
      </div>
      <section>
        <Notice>
          В демоверсии пять городов. Наличие материала или расчёта не означает,
          что в городе открыт набор.
        </Notice>
        {!q && (
          <>
            <h2>Города с подробными материалами</h2>
            <div className="grid3">
              {published.map((c) => (
                <a className="cityCard" key={c.id} href={url(c)}>
                  <Art id={c.picture ?? 13} />
                  <h3 className="row">
                    {c.name}
                    <ArrowUpRight />
                  </h3>
                </a>
              ))}
            </div>
          </>
        )}
      </section>
      <section>
        <h2>{q ? "Результаты поиска" : "Все города"}</h2>
        {!letters.length && (
          <p>
            Город не найден. Проверьте написание или{" "}
            <a className="inline" href={catalog}>
              очистите поиск
            </a>
            .
          </p>
        )}
        <div className="actions">
          {letters.map((l) => (
            <Link key={l} href={"#letter" + l}>
              {l}
            </Link>
          ))}
        </div>
        {letters.map((l) => (
          <div className="letter" key={l} id={"letter" + l}>
            <h3>{l}</h3>
            <div className="choices">
              {results
                .filter((c) => c.name.startsWith(l))
                .sort((a, b) => a.name.localeCompare(b.name, "ru"))
                .map((c) => (
                  <CityRow city={c} key={c.id} />
                ))}
            </div>
          </div>
        ))}
      </section>
    </>
  );
}
export const defaultCalc = "/" + calc;
