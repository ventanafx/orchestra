import {
  ArrowRight,
  ArrowUpRight,
  Calculator as Calc,
  Bike,
  ClipboardCheck,
  Route,
  MapPin,
  Compass,
  ShieldCheck,
  Smartphone,
  PackageCheck,
  Wallet,
  Navigation,
} from "lucide-react";
import { Accordion, Art, CityLinks, CitySearch, Link, Notice } from "./ui";
import Calculator from "./Calculator";
import {
  calc,
  catalog,
  conditions,
  disclosure,
  docs,
  faq,
  income,
  nav,
  partnerText,
  site,
  start,
  track,
  transport,
  type City,
  type Rows,
} from "./data";
import { articles } from "./articles";
export function HomeHero() {
  return (
    <>
      <div className="homehero">
        <div className="copy">
          <div className="eyebrow">
            <Compass size={18} />
            Независимый гид по работе
          </div>
          <h1>
            Работа курьером
            <br />
            Яндекс Еды
            <br />
            <span>
              в вашем городе
              <svg
                viewBox="0 0 500 20"
                preserveAspectRatio="none"
                aria-hidden="true"
              >
                <path
                  d="M3 14 Q170 -8 455 6 L498 12 Q505 16 488 16 Q310 9 8 20 Q-2 20 3 14"
                  fill="var(--yellow)"
                />
              </svg>
            </span>
          </h1>
          <p>
            Узнайте, как устроена работа курьером, сравните способы доставки и
            оцените возможный доход.
          </p>
          <CitySearch />
          <CityLinks />
        </div>
        <Art id={1} early alt="Велокурьер и пеший курьер на городской улице" />
      </div>
      <nav className="shortcuts" aria-label="Быстрые переходы">
        {[Calc, Bike, ClipboardCheck, Route].map((Icon, i) => (
          <a key={i} href={[calc, transport, "#conditions", start][i]}>
            <i>
              <Icon />
            </i>
            {
              [
                "Рассчитать доход",
                "Сравнить транспорт",
                "Узнать условия",
                "Как начать",
              ][i]
            }
            <ArrowUpRight size={19} />
          </a>
        ))}
      </nav>
      <div className="disclosure">
        <ShieldCheck size={17} />
        {disclosure}
      </div>
    </>
  );
}
function CityHero({ city }: { city: City }) {
  return (
    <div className="split intro cityhero">
      <div>
        <div className="eyebrow">
          <MapPin size={18} />
          {city.name}
        </div>
        <h1>Работа курьером Яндекс Еды в {city.prep}</h1>
        <p>{city.intro}</p>
        <div className="actions">
          <Link href={calc}>Рассчитать доход</Link>
          <Link href="#begin" style="secondary">
            Как стать курьером
          </Link>
        </div>
      </div>
      <Art early id={2} alt="Велокурьер с термосумкой" />
    </div>
  );
}
function Process() {
  return (
    <section className="panel process">
      <h2>Как проходит доставка заказа</h2>
      <div className="steps">
        {[Smartphone, PackageCheck, Navigation, Wallet].map((Icon, i) => (
          <div key={i}>
            <i>
              <Icon />
            </i>
            <h3>
              {
                [
                  "Начало работы",
                  "Получение заказа",
                  "Доставка клиенту",
                  "Вознаграждение",
                ][i]
              }
            </h3>
            <p>
              {
                [
                  "Проверьте график, связь и готовность к работе в приложении.",
                  "Уточните адрес и номер заказа. При получении проверьте упаковку.",
                  "Выберите безопасный путь и следуйте инструкции по передаче.",
                  "Проверьте начисления и сравните их с условиями договора.",
                ][i]
              }
            </p>
          </div>
        ))}
      </div>
    </section>
  );
}
export function Questions({
  city,
  prep = false,
}: {
  city?: City;
  prep?: boolean;
}) {
  return (
    <section id={prep ? "conditions" : "faq"} className="split questions">
      <div>
        <h2>
          {prep ? "Что стоит узнать перед началом работы" : "Остались вопросы?"}
        </h2>
        <Art id={prep ? 6 : 12} />
      </div>
      <Accordion rows={prep ? conditions : [...(city?.faq ?? []), ...faq]} />
    </section>
  );
}
function Begin({ city }: { city?: City }) {
  return (
    <section id="begin" className="panel dark">
      <h2>Как начать работать курьером{city ? " в " + city.prep : ""}</h2>
      <div className="steps">
        {(city
          ? [
              "Уточните условия и доступные способы доставки.",
              "Подготовьте сведения для оформления.",
              "Проверьте адрес внешней страницы регистрации.",
              "Следуйте инструкциям площадки.",
            ]
          : [
              "Выберите город и откройте материалы о работе в нём.",
              "Изучите требования и сравните способы доставки.",
              "Если регистрация доступна, проверьте условия на внешней площадке.",
            ]
        ).map((t, i) => (
          <div key={t}>
            <strong>0{i + 1}</strong>
            {t}
          </div>
        ))}
      </div>
      <div className="actions">
        <Link href={city ? "#registration" : catalog}>
          {city ? "Проверить переход" : "Выбрать свой город"} <ArrowRight />
        </Link>
        <a href={start}>Подробнее об оформлении →</a>
      </div>
    </section>
  );
}
function Audience() {
  return (
    <section>
      <h2>Какой формат занятости вы рассматриваете?</h2>
      <div className="bento">
        {[
          "Вместе с учёбой",
          "Подработка",
          "Первый опыт",
          "На своём авто",
          "Основная занятость",
        ].map((t, i) => (
          <article key={t}>
            <div>
              <h3>{t}</h3>
              <p>
                {
                  [
                    "Оставьте время на дорогу с занятий и подготовку к экзаменам.",
                    "Уточните, есть ли подходящие часы по вечерам или в выходные.",
                    "Пройдите маршрут заранее, проверьте вес сумки и заряд телефона.",
                    "Сравните затраты на бензин, парковку и износ с ожидаемой суммой.",
                    "Составьте бюджет на случай перерыва в работе. Учтите дни отдыха.",
                  ][i]
                }
              </p>
            </div>
            <Art id={7 + i} />
          </article>
        ))}
      </div>
      <Notice>
        Что стоит оценить заранее: нагрузку, погоду, личные ограничения,
        расходы, время в дороге и доступный график.
      </Notice>
    </section>
  );
}
export function Materials({ exclude = "" }: { exclude?: string }) {
  return (
    <section>
      <h2>Разбираемся в работе курьера</h2>
      <div className="reading">
        {[income, docs, transport, start]
          .filter((h) => h !== exclude)
          .map((h) => (
            <a key={h} href={h}>
              <Art id={articles[h].pic ?? 10} />
              {articles[h].heading}
              <ArrowUpRight />
            </a>
          ))}
      </div>
    </section>
  );
}
function Trust() {
  return (
    <section className="panel trust">
      <ShieldCheck size={48} />
      <h2>Помогаем разобраться в работе курьером</h2>
      <p>
        {site.brand} — независимый гид, а не работодатель. {disclosure} Мы
        сравниваем способы доставки и показываем расчёты по вашим данным.
        Условия могут меняться — уточняйте их до оформления.
      </p>
      <p>{partnerText}</p>
      <a className="inline" href="/about/">
        Подробнее о проекте →
      </a>
    </section>
  );
}
export function Partner({ city }: { city?: City }) {
  const { partner } = site;
  const href =
    city && Object.prototype.hasOwnProperty.call(partner.cityOverrides, city.id)
      ? partner.cityOverrides[city.id]
      : partner.defaultUrl;
  return (
    <div id="registration">
      {href && href.startsWith("https://") ? (
        <>
          <small>{partnerText}</small>
          <a
            href={href}
            target="_blank"
            rel="sponsored noopener"
            className="btn dark"
            onClick={() => {
              track("registration_click");
              track("workle_outbound_click");
            }}
          >
            Перейти к регистрации <ArrowUpRight />
          </a>
        </>
      ) : (
        <>
          <small>
            Партнёрская регистрация пока не подключена в демонстрационной
            версии.
          </small>
          <div className="actions">
            <button disabled className="btn">
              Перейти к регистрации ↗
            </button>
            <Link style="dark" href={city ? "#conditions" : catalog}>
              {city ? "Изучить условия" : "Выбрать город"}
            </Link>
          </div>
        </>
      )}
    </div>
  );
}
export function Final({ city, anchor }: { city?: City; anchor: string }) {
  return (
    <section className="panel final">
      <div>
        <h2>
          {city
            ? `Рассматриваете работу курьером в ${city.prep}?`
            : "Начните со своего города"}
        </h2>
        <p>
          {city
            ? "Ещё раз проверьте актуальные условия перед переходом."
            : "Изучите местные условия, сравните способы доставки и оцените возможный доход."}
        </p>
        {city ? (
          <Partner city={city} />
        ) : (
          <div className="actions">
            <Link style="dark" href={catalog}>
              Выбрать город <ArrowRight />
            </Link>
            <Link style="secondary" href={anchor}>
              Рассчитать доход
            </Link>
          </div>
        )}
      </div>
      <Art id={city ? 16 : 15} />
    </section>
  );
}
export function Editorial({
  rows,
  local = false,
}: {
  rows: Rows;
  local?: boolean;
}) {
  return (
    <div className="editorial">
      <details open className="toc">
        <summary>Содержание</summary>
        {rows.map(([t], i) => (
          <a key={i} href={"#part" + i}>
            {t}
          </a>
        ))}
      </details>
      <article>
        {rows.map(([t, p, href], i) => {
          const Heading = local ? "h3" : "h2";
          return (
            <div key={t} id={"part" + i}>
              <Heading>{t}</Heading>
              <p>{p}</p>
              {href && (
                <a className="inline" href={href}>
                  {nav.find((n) => n[0] === href)?.[1] ?? "Контакты"} →
                </a>
              )}
            </div>
          );
        })}
      </article>
    </div>
  );
}
function Local({ city: c }: { city: City }) {
  if (!c.local?.length) return null;
  return (
    <section id="local">
      <Art id={c.picture ?? 13} />
      <h2>Что стоит проверить перед началом работы в {c.prep}</h2>
      <Notice>Это вопросы для проверки, а не подтверждённые требования.</Notice>
      <Editorial local rows={c.local} />
      {c.source && (
        <a className="inline" target="_blank" rel="noopener" href={c.source}>
          Где искать разъяснения: Московский транспорт ↗
        </a>
      )}
    </section>
  );
}
export function Guide({ city }: { city?: City }) {
  return (
    <>
      {city ? <CityHero city={city} /> : <HomeHero />}
      <Calculator pageCity={city} />
      <Process />
      <Questions prep />
      {!city && (
        <section className="split find">
          <Art id={13} />
          <div>
            <h2>Найдите свой город</h2>
            <CitySearch />
            <CityLinks />
          </div>
        </section>
      )}
      <Begin city={city} />
      <Audience />
      {city ? (
        <Local city={city} />
      ) : (
        <>
          <Materials />
          <Trust />
        </>
      )}
      <Questions city={city} />
      <Final city={city} anchor={calc} />
    </>
  );
}
