import { useEffect } from "react";
import {
  Check,
  Compass,
  MapPin,
  Menu,
  Route,
  Calculator as Calc,
} from "lucide-react";
import {
  calc,
  catalog,
  docs,
  income,
  info,
  nav,
  published,
  site,
  start,
  transport,
  url,
} from "./data";
import { articles } from "./articles";
import {
  Catalog,
  Crumbs,
  Footer,
  Header,
  Link,
  Art,
  Notice,
  CityPicker,
  defaultCalc,
} from "./ui";
import {
  Editorial,
  Final,
  Guide,
  Materials,
  Partner,
  Questions,
} from "./Sections";
import Calculator from "./Calculator";
export const paths = [
  "/",
  catalog,
  ...published.map((c) => url(c)!),
  ...Object.keys(articles),
  "/design-system/",
  "/404/",
];
export function meta(path: string) {
  const city = published.find((c) => url(c) === path),
    article = Object.hasOwnProperty.call(articles, path)
      ? articles[path]
      : undefined;
  const title = city
    ? `Работа курьером Яндекс Еды в ${city.prep}`
    : (article?.heading ??
      (path === "/"
        ? "Работа курьером Яндекс Еды в вашем городе"
        : path === catalog
          ? "Работа курьером по городам России"
          : path === "/design-system/"
            ? "Дизайн-система"
            : "Страница не найдена"));
  return {
    city,
    article,
    title: title + " — " + site.brand,
    description:
      city?.intro ??
      article?.lead ??
      (path === "/"
        ? "Независимый гид по доставке: города, документы, способы передвижения и пример расчёта дохода."
        : title + ". Навигация по материалам " + site.brand + "."),
  };
}
function Design() {
  return (
    <>
      <h1>Дизайн-система</h1>
      <section>
        <h2>Знак и цвет</h2>
        <div className="actions brandSamples">
          <img width="52" height="52" src="/logo.svg" alt="Цветной знак" />
          <img width="52" height="52" src="/mono.svg" alt="Монохромный знак" />
          <div className="brand dark">
            <img width="38" height="38" src="/logo.svg" alt="" />
            {site.brand}
          </div>
        </div>
        <div className="swatches">
          {[
            "paper",
            "white",
            "cream",
            "yellow",
            "mint",
            "peach",
            "blue",
            "ink",
          ].map((t) => (
            <div key={t} style={{ background: `var(--${t})` }}>
              {
                (
                  {
                    paper: "Фон",
                    white: "Белый",
                    cream: "Крем",
                    yellow: "Акцент",
                    mint: "Мята",
                    peach: "Персик",
                    blue: "Небо",
                    ink: "Графит",
                  } as Record<string, string>
                )[t]
              }
            </div>
          ))}
        </div>
        <h2>Типографика</h2>
        <h3>Onest · Заголовок раздела</h3>
        <p>
          Основной текст 16–18 px ·{" "}
          <a className="inline" href="/">
            Ссылка
          </a>
        </p>
        <small>
          Пояснение · Отступы 4 / 8 / 12 / 16 / 24 / 32 / 48 / 64 / 88
        </small>
      </section>
      <section>
        <h2>Тест длинных названий</h2>
        <div className="grid3">
          {[
            "Санкт-Петербург",
            "Новосибирск",
            "Нижний Новгород",
            "Набережные Челны",
            "Ростов-на-Дону",
            "Петропавловск-Камчатский",
          ].map((t) => (
            <h3 key={t}>{t}</h3>
          ))}
        </div>
      </section>
      <section>
        <h2>Навигация и действия</h2>
        <div className="actions">
          <Link href={calc}>Расчёт</Link>
          <Link href={catalog} style="dark">
            Каталог
          </Link>
          <CityPicker />
          <button disabled className="btn">
            Недоступно
          </button>
        </div>
        <div className="actions">
          <Compass />
          <MapPin />
          <Check />
          <Menu />
          <Route />
          <Calc />
        </div>
        <Notice>
          На узком экране меню переходит в диалог, карточки и расчёт
          складываются в колонку. Проверьте Tab, выбор формата и ошибку ввода
          суммы.
        </Notice>
      </section>
      <Calculator />
      <Questions />
    </>
  );
}
function Missing() {
  return (
    <div className="split intro">
      <div>
        <b>404</b>
        <h1>Кажется, мы свернули не туда</h1>
        <p>Такой страницы нет или она была перемещена.</p>
        <div className="actions">
          <Link href="/">На главную</Link>
          <Link href={catalog} style="secondary">
            Выбрать город
          </Link>
          <a href={defaultCalc}>Рассчитать доход →</a>
        </div>
      </div>
      <Art early id={15} />
    </div>
  );
}
function Information({ path, anchor }: { path: string; anchor: string }) {
  const { heading, pic, lead, rows } = articles[path];
  const short = path === "/contacts/" || path === "/privacy-policy/";
  return (
    <>
      <div className={"intro " + (pic ? "split" : "")}>
        <div>
          <h1>{heading}</h1>
          <p>{lead}</p>
          {path === start && <Link href={catalog}>Выбрать город</Link>}
        </div>
        {pic && <Art early id={pic} />}
      </div>
      {path === transport && <Calculator first />}
      <section className={path === start ? "timeline" : ""}>
        <Editorial rows={rows} />
      </section>
      {path === income && <Calculator formats={false} />}
      {path === start && (
        <section className="panel trust">
          <h2>Перед регистрацией</h2>
          {[
            "Я проверил город и способ доставки",
            "Мне понятны график, расходы и условия договора",
            "Я знаю, кому передаю данные",
          ].map((t) => (
            <label className="check" key={t}>
              <input type="checkbox" />
              {t}
            </label>
          ))}
          <Partner />
        </section>
      )}
      {[income, start, docs].includes(path) && <Questions />}
      {!short && (
        <>
          <Materials exclude={path} />
          <Final anchor={anchor} />
        </>
      )}
    </>
  );
}
export default function App({
  path = location.pathname.replace(/\/?$/, "/"),
}: {
  path?: string;
}) {
  const { city, article, title, description } = meta(path),
    design = path === "/design-system/",
    home = path === "/",
    anchor =
      home || city || design || path === transport || path === income
        ? calc
        : defaultCalc;
  useEffect(() => {
    document.title = title;
    document
      .querySelector("meta[name=description]")
      ?.setAttribute("content", description);
    if (location.hash)
      document
        .getElementById(location.hash.slice(1))
        ?.scrollIntoView({ behavior: "instant" });
  }, [title, description]);
  return (
    <>
      <Header city={city} anchor={anchor} />
      <main className="wrap" id="main">
        {!home && (
          <Crumbs
            city={city}
            title={
              city?.name ??
              [...nav, ...info].find((n) => n[0] === path)?.[1] ??
              (design ? "Дизайн-система" : "404")
            }
          />
        )}
        {home || city ? (
          <Guide city={city} />
        ) : article ? (
          <Information path={path} anchor={anchor} />
        ) : path === catalog ? (
          <>
            <Catalog />
            <Materials />
          </>
        ) : design ? (
          <Design />
        ) : (
          <Missing />
        )}
      </main>
      <Footer anchor={anchor} />
    </>
  );
}
