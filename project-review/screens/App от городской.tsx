import { useState } from "react";
import {
  ArrowUpRight,
  ArrowDown,
  MapPin,
  ChevronDown,
  Footprints,
  Bike,
  CarFront,
  Info,
  Plus,
  Minus,
  Check,
  Smartphone,
  ShoppingBag,
  Route,
  Wallet,
  User,
  Files,
  Clock,
  Backpack,
  KeyRound,
  CalendarDays,
  Menu,
  X,
  MessageCircle,
  MessageSquare,
} from "lucide-react";
import "@fontsource-variable/manrope";
const nav = ["Доход", "Форматы", "Условия", "Как начать", "Вопросы"],
  ids = ["income", "formats", "terms", "start", "faq"],
  modes = ["Пешком", "Вело", "Авто"],
  icons = [Footprints, Bike, CarFront];
const cards = [
  [
    "walk",
    "Пеший курьер",
    "Вариант для тех, кто хочет доставлять заказы без собственного транспорта.",
    "Не нужен автомобиль или велосипед",
    "Важно учитывать погоду",
    "Потребуется много ходить",
  ],
  [
    "bike",
    "Велосипед или самокат",
    "Для тех, кому нравится передвигаться по городу на двух колёсах.",
    "Нужен подходящий транспорт",
    "Важно соблюдать правила движения",
    "Учитывайте расходы на обслуживание",
  ],
  [
    "car",
    "Автокурьер",
    "Вариант для водителей, которые рассматривают доставку на автомобиле.",
    "Нужны документы на автомобиль",
    "Учитывайте пробки и парковку",
    "Важно вычитать расходы на топливо",
  ],
];
const journey = [
  [
    "Начало смены",
    "Подготовьте смартфон и проверьте доступные варианты работы в приложении.",
  ],
  [
    "Получение заказа",
    "Изучите информацию о заказе и заберите его в указанном месте.",
  ],
  ["Доставка", "Следуйте по маршруту и передайте заказ получателю."],
  ["Вознаграждение", "Проверьте начисления и условия выплат."],
];
const conditions = [
  [
    "Кто может стать курьером",
    "Перед регистрацией проверьте актуальные требования к возрасту, гражданству и выбранному формату сотрудничества. Они могут отличаться в зависимости от условий подключения.",
  ],
  [
    "Необходимые документы",
    "Уточните перечень документов у партнёра. Для доставки на автомобиле отдельно проверьте требования к документам водителя и транспорта.",
  ],
  [
    "График и совмещение",
    "Сравните доступное время доставки с расписанием учёбы или основной работы. Уточните правила выбора и отмены смен.",
  ],
  [
    "Выплаты и налоги",
    "Проверьте периодичность выплат, порядок начислений и налоговые обязательства для своего формата сотрудничества.",
  ],
  [
    "Экипировка и смартфон",
    "Уточните условия получения и возврата термосумки и требования приложения к смартфону.",
  ],
];
const steps = [
  [
    "Оставьте заявку",
    "Перейдите к регистрации через партнёрскую программу и заполните необходимые сведения на внешнем сайте.",
  ],
  [
    "Пройдите оформление",
    "Следуйте полученным инструкциям, подготовьте документы и ознакомьтесь с правилами сотрудничества.",
  ],
  [
    "Подготовьтесь к работе",
    "Проверьте необходимые городские требования, экипировку и доступные варианты начала доставки.",
  ],
];
const goals = [
  [
    "Совмещать с учёбой",
    "Сопоставьте расписание занятий, время на дорогу и доступные часы для подработки.",
  ],
  [
    "Получать дополнительный доход",
    "Оцените, сколько времени сможете выделить на доставку после основной работы или в выходные.",
  ],
  [
    "Начать без опыта",
    "Разберитесь в маршрутах, требованиях и работе с приложением.",
  ],
  [
    "Использовать автомобиль",
    "Сравните предполагаемые начисления с расходами на поездки.",
  ],
  [
    "Рассмотреть основную занятость",
    "Оцените нагрузку и возможную изменчивость дохода.",
  ],
];
const topics = [
  [
    "Городские требования",
    "Городские требования и КИС «АРТ»",
    "Перед началом работы в Москве проверьте актуальные требования к курьерам, порядок регистрации в городских информационных системах и правила использования экипировки. Официальные условия необходимо уточнить для вашего формата доставки.",
  ],
  [
    "Экипировка",
    "Внешний вид и экипировка",
    "Уточните требования к одежде, термосумке и другим элементам экипировки. Обратите внимание на правила использования и обслуживания необходимого оборудования.",
  ],
  [
    "Велосипед и самокат",
    "Велосипед и средства индивидуальной мобильности",
    "При планировании маршрутов учитывайте наличие велодорожек, пешеходных зон, переходов и участков с ограничениями движения. Для электрического транспорта заранее продумайте возможность подзарядки.",
  ],
  [
    "Автомобиль",
    "Что учитывать автокурьеру",
    "Поездки по Москве могут включать платную парковку, пробки, сложные подъезды к зданиям и время на поиск разрешённого места остановки.",
  ],
  [
    "Планирование расходов",
    "Как оценить реальные расходы",
    "Сопоставьте продолжительность работы с затратами на дорогу, обслуживание транспорта, мобильную связь и другие необходимые расходы.",
  ],
  ["Полезные источники", "Полезные источники", ""],
];
const faq = [
  [
    "Это официальный сайт Яндекса?",
    "Нет. Это независимый информационный проект, который помогает разобраться в условиях доставки. Регистрация предполагается через партнёрскую программу Workle.",
  ],
  [
    "Можно ли начать без опыта?",
    "Уточните требования к опыту при подключении. До первого заказа изучите приложение и правила передачи заказов.",
  ],
  [
    "Какой смартфон понадобится?",
    "Проверьте совместимость операционной системы с приложением для курьеров. В дороге важны стабильный интернет, геолокация и заряд батареи.",
  ],
  ["Можно ли совмещать доставку с учёбой?", conditions[2][1]],
  [
    "Сколько можно заработать за месяц?",
    "Доход зависит от заказов, графика и условий сотрудничества. В калькуляторе показан только пример, а не прогноз.",
  ],
  [
    "Нужен ли собственный транспорт?",
    "Для пешей доставки транспорт не нужен. Для других форматов уточните возможность аренды и её стоимость.",
  ],
  [
    "С какого возраста можно работать курьером?",
    "Возрастные требования зависят от формата подключения. Уточните их перед регистрацией.",
  ],
  [
    "Есть ли дополнительные бонусы?",
    "Проверьте наличие действующих программ и условия участия в приложении или у партнёра.",
  ],
  [
    "Гарантирует ли заявка начало работы?",
    "Нет. После подачи заявки необходимо пройти оформление и получить подтверждение.",
  ],
];
const legal = [
  ["О проекте", faq[0][1]],
  [
    "Контакты",
    "По вопросам оформления обращайтесь к партнёру на сайте Workle. Контакты редакции пока не опубликованы.",
  ],
  [
    "Партнёрская модель",
    "При переходе по партнёрским ссылкам проект может получать вознаграждение. Это не гарантирует начало работы.",
  ],
  [
    "Политика конфиденциальности",
    "Страница не запрашивает имя, телефон и другие контактные данные. Настройки калькулятора остаются в браузере до перезагрузки. На внешних сайтах действуют их собственные правила обработки данных.",
  ],
];
function Logo() {
  return (
    <a className="logo" href="#">
      <svg viewBox="0 0 42 42">
        <g
          fill="none"
          stroke="currentColor"
          strokeWidth="3.3"
          strokeLinecap="round"
          strokeLinejoin="round"
        >
          <path d="M10 30l7-12 6 7 9-15m-11 2 11-2 1 11" />
        </g>
        <circle cx="10" cy="30" r="3.4" />
      </svg>
      КурьерЛегко
    </a>
  );
}
function Label({ children }: { children: React.ReactNode }) {
  return <div className="label">{children}</div>;
}
function Rows({
  data,
  initial = -1,
  kind = "",
}: {
  data: string[][];
  initial?: number;
  kind?: string;
}) {
  const [open, set] = useState(initial);
  return (
    <div className={"rows " + kind}>
      {data.map(([q, a], i) => {
        const I = [User, Files, Clock, Wallet, Backpack][i],
          on = open === i;
        return (
          <div key={q}>
            <button aria-expanded={on} onClick={() => set(on ? -1 : i)}>
              {kind === "conditions" && <I />}
              {q}
              <span>{on ? <Minus /> : <Plus />}</span>
            </button>
            {on && <p>{a}</p>}
          </div>
        );
      })}
    </div>
  );
}
function Range({
  title,
  value,
  max,
  limits,
  set,
}: {
  title: string;
  value: number;
  max: number;
  limits: string[];
  set: (v: number) => void;
}) {
  return (
    <div className="range">
      <label>
        {title}
        <input
          type="number"
          aria-label={title}
          min={1}
          max={max}
          value={value}
          onChange={(e) =>
            set(Math.min(max, Math.max(1, Math.round(+e.target.value))))
          }
        />
      </label>
      <input
        aria-label={title}
        type="range"
        min={1}
        max={max}
        value={value}
        onChange={(e) => set(+e.target.value)}
        style={{
          background: `linear-gradient(90deg,#ffda36 ${((value - 1) / (max - 1)) * 100}%,#eaeae5 0)`,
        }}
      />
      <small>
        {limits[0]}
        <span>{limits[1]}</span>
      </small>
    </div>
  );
}
function Calculator({
  mode,
  choose,
  city,
  join,
}: {
  mode: number;
  choose: (v: number) => void;
  city: React.ReactNode;
  join: () => void;
}) {
  const [days, d] = useState(6),
    [hours, h] = useState(8),
    [friends, f] = useState(1),
    [hint, toggle] = useState(false);
  const sample = mode === 2 && days === 6 && hours === 8;
  return (
    <section id="income">
      <div className="center">
        <Label>Калькулятор дохода</Label>
        <h2>
          Сколько можно зарабатывать
          <br /> курьером в Москве?
        </h2>
        <p>
          Выберите способ доставки и график работы,
          <br /> чтобы оценить возможный доход за четыре недели.
        </p>
      </div>
      <div className="calc paper">
        <div className="settings">
          <div className="between">
            <h3>Ваши параметры</h3>
            {city}
          </div>
          <b>Способ доставки</b>
          <div className="switch">
            {icons.map((I, i) => (
              <button
                key={i}
                aria-pressed={mode === i}
                onClick={() => choose(i)}
              >
                <I />
                {modes[i]}
              </button>
            ))}
          </div>
          <Range
            title="Дней в неделю"
            value={days}
            set={d}
            limits={["1 день", "7 дней"]}
            max={7}
          />
          <Range
            title="Часов в день"
            value={hours}
            set={h}
            limits={["1 час", "12 часов"]}
            max={12}
          />
          <div className="between bonus">
            <button onClick={() => toggle(!hint)}>
              Бонус за приглашение друзей <Info size={17} />
            </button>
            <div>
              <button
                aria-label="Уменьшить"
                onClick={() => f(Math.max(0, friends - 1))}
              >
                <Minus />
              </button>
              {friends}
              <button aria-label="Увеличить" onClick={() => f(friends + 1)}>
                <Plus />
              </button>
            </div>
          </div>
          <small>
            Дополнительные бонусы учитываются отдельно от дохода за доставку.{" "}
            {hint &&
              "Укажите количество друзей. Условия бонусов уточните у партнёра."}
          </small>
        </div>
        <div className="result">
          <div className="between">
            Возможный доход <small>За 28 дней</small>
          </div>
          <div aria-live="polite">
            {sample ? (
              <strong>173 440 ₽</strong>
            ) : (
              <h3>
                {["Пешая доставка", "Велодоставка", "Автодоставка"][mode]}
              </h3>
            )}
            {sample ? (
              "Демонстрационный пример расчёта"
            ) : (
              <button
                className="reset"
                onClick={() => {
                  d(6);
                  h(8);
                  choose(2);
                  f(1);
                }}
              >
                Тарифы не указаны. Вернуть пример ↺
              </button>
            )}
          </div>
          <div className="stats">
            <div>
              <h2>{days * 4}</h2>
              {days === 6 ? "рабочих дня" : "дней работы"}
            </div>
            <div>
              <h2>{days * 4 * hours}</h2>часов за период
            </div>
          </div>
          <div>До вычета расходов и налогов</div>
          <button className="btn dark" onClick={join}>
            Стать курьером <ArrowUpRight />
          </button>
          <small>
            Расчёт ориентировочный.
            <br />
            Не является гарантией заработка.
          </small>
        </div>
      </div>
      <Rows
        kind="notes"
        data={[
          [
            "Как рассчитывается результат?",
            "Дни в неделю умножаются на четыре, а затем на часы в день. Денежная сумма показана только для исходного примера и не рассчитывается по тарифам.",
          ],
          [
            "Что не входит в расчёт?",
            "Налоги, топливо, парковка, связь, обслуживание транспорта и дополнительные бонусы.",
          ],
          ["От чего зависит результат?", faq[4][1]],
          [
            "Какие данные используются?",
            "Выбранный формат, дни и часы работы. Актуальные данные о тарифах и заказах не подключены.",
          ],
        ]}
      />
    </section>
  );
}
export default function App() {
  const [mode, choose] = useState(2),
    [modal, show] = useState<string[] | null>(null),
    [menu, toggle] = useState(false),
    [active, select] = useState(0);
  const cities = ["Москва", "Санкт-Петербург", "Казань", "Екатеринбург"];
  const cityList = () =>
    show(["Города", "Сейчас доступна информация о работе в Москве."]);
  const city = (
    <button className="city" onClick={cityList}>
      <MapPin />
      Москва
      <ChevronDown size={16} />
    </button>
  );
  const join = () =>
    show([
      "Регистрация через Workle",
      "Партнёрская ссылка для подачи заявки пока не подключена. Ознакомиться с условиями можно на официальном сайте для курьеров.",
    ]);
  const register = (dark = false) => (
    <button className={"btn " + (dark ? "dark" : "yellow")} onClick={join}>
      Перейти к регистрации <ArrowUpRight />
    </button>
  );
  const links = (names: string[]) =>
    names.map((n, i) => (
      <a href={"#" + ids[i]} key={n} onClick={() => toggle(false)}>
        {n}
      </a>
    ));
  const source = (
    <a
      target="_blank"
      rel="noreferrer"
      href="https://eda.yandex.ru/partner/rabota/"
    >
      Официальная информация для курьеров <ArrowUpRight />
    </a>
  );
  return (
    <>
      <header>
        <div className="wrap">
          <Logo />
          <nav className={menu ? "visible" : ""}>{links(nav)}</nav>
          {city}
          <a className="btn dark" href="#start">
            Стать курьером <ArrowUpRight />
          </a>
          <button
            className="menu"
            aria-label="Меню"
            onClick={() => toggle(!menu)}
          >
            {menu ? <X /> : <Menu />}
          </button>
        </div>
      </header>
      <main className="wrap">
        <div className="crumb">
          <a href="#">Главная</a> / <button onClick={cityList}>Города</button> /{" "}
          <span>Москва</span>
        </div>
        <div className="hero panel">
          <img src="/hero.png" alt="Курьер на велосипеде на фоне Москвы" />
          <div>
            <Label>Работа и подработка</Label>
            <h1>
              Работа курьером
              <br />
              Яндекс Еды
              <br />
              <mark>в Москве</mark>
            </h1>
            <p>
              Выберите удобный способ доставки, разберитесь
              <br className="desktop" /> в условиях и оцените возможный доход.
            </p>
            <div className="actions">
              <a href="#income" className="btn yellow">
                Рассчитать доход <ArrowDown />
              </a>
              <a className="btn white" href="#start">
                Как стать курьером
              </a>
            </div>
            <div className="transport">
              {icons.map((I, i) => (
                <a href="#income" key={i} onClick={() => choose(i)}>
                  <I />
                  {["Пешком", "На велосипеде", "На автомобиле"][i]}
                </a>
              ))}
            </div>
          </div>
        </div>
        <div className="disclaimer">
          <Info size={17} />
          Независимый информационный проект. Не является официальным сайтом
          Яндекса.
        </div>
        <Calculator {...{ mode, choose, city, join }} />
        <section id="formats">
          <Label>Способы доставки</Label>
          <h2>
            Три формата работы.
            <br />
            Выберите свой
          </h2>
          <p>
            У каждого способа доставки свои особенности, требования и расходы.
          </p>
          <div className="trio formats">
            {cards.map(([pic, title, text, ...list], i) => (
              <article className="paper" key={pic}>
                <img src={"/" + pic + ".jpg"} alt="" />
                <b>
                  0{i + 1} / {modes[i]}
                </b>
                <h3>{title}</h3>
                <p>{text}</p>
                {list.map((t) => (
                  <div key={t}>
                    <Check />
                    {t}
                  </div>
                ))}
                <a href="#income" onClick={() => choose(i)}>
                  Рассчитать доход <ArrowUpRight />
                </a>
              </article>
            ))}
          </div>
        </section>
        <section className="flow panel">
          <Label>От заказа до клиента</Label>
          <h2>Как устроена работа курьера</h2>
          <div className="route">
            <svg viewBox="0 0 900 90">
              <path
                d="M0 45Q80 -14 150 45T300 45T450 45T600 45T750 45T900 45"
                stroke="#776827"
                fill="none"
                strokeDasharray="6 7"
                strokeWidth="2"
              />
            </svg>
            {journey.map(([title, text], i) => {
              const I = [Smartphone, ShoppingBag, Route, Wallet][i];
              return (
                <article key={title}>
                  <div>
                    <I />
                    <b>{i + 1}</b>
                  </div>
                  <h4>{title}</h4>
                  <p>{text}</p>
                </article>
              );
            })}
          </div>
        </section>
        <section id="terms" className="split">
          <div>
            <Label>Перед началом работы</Label>
            <h2>
              Условия
              <br />и требования
            </h2>
            <p>
              Что стоит уточнить до подачи заявки
              <br /> и какие документы могут понадобиться.
            </p>
            <img src="/docs.jpg" alt="Документы и экипировка" />
          </div>
          <div>
            <Rows kind="conditions paper" data={conditions} initial={0} />
            <aside>
              <Info />
              <div>
                Условия могут меняться. Перед регистрацией проверьте актуальную
                информацию на официальных ресурсах сервиса.
                <a href="#topic5">
                  Посмотреть источники <ArrowUpRight />
                </a>
              </div>
            </aside>
          </div>
        </section>
        <section className="panel dark" id="start">
          <Label>Первые шаги</Label>
          <h2>
            Как стать курьером
            <br />в Москве?
          </h2>
          <p>От знакомства с условиями до первых доставок.</p>
          <div className="trio">
            {steps.map(([t, s], i) => (
              <article key={t}>
                <h2>0{i + 1}</h2>
                <h3>{t}</h3>
                <p>{s}</p>
              </article>
            ))}
          </div>
          <Rows data={[["Особенности оформления в Москве", topics[0][2]]]} />
          <div className="actions">
            {register()}
            <small>
              Переход через партнёрскую программу Workle.
              <br />
              Подача заявки не гарантирует начало работы.
            </small>
          </div>
        </section>
        <section>
          <div className="center">
            <Label>Ваши цели</Label>
            <h2>Кому подойдёт работа курьером?</h2>
            <p>
              У каждого свои причины рассматривать доставку.
              <br />
              Посмотрите, что важно учитывать именно вам.
            </p>
          </div>
          <div className="bento">
            {goals.map(([t, s], i) => {
              const I = [Route, KeyRound, CalendarDays][i - 2];
              return (
                <article key={t}>
                  {i < 2 ? (
                    <img alt="" src={i ? "/wallet.jpg" : "/study.jpg"} />
                  ) : (
                    <I />
                  )}
                  <h3>{t}</h3>
                  <p>{s}</p>
                </article>
              );
            })}
          </div>
          <aside>
            <Info />
            <div>
              <h4>Когда стоит рассмотреть другие варианты?</h4>Если вам
              необходим фиксированный доход, строго определённый график или
              работа без физической нагрузки, заранее оцените, насколько
              доставка соответствует вашим ожиданиям.
            </div>
          </aside>
        </section>
        <section id="moscow">
          <div className="panel skyline">
            <img src="/city.jpg" alt="Московский Кремль и Москва-Сити" />
            <div>
              <Label>
                <MapPin /> Москва
              </Label>
              <h2>
                Особенности работы
                <br />в столице
              </h2>
              <p>
                Городская инфраструктура, правила передвижения и требования,
                которые стоит проверить перед стартом.
              </p>
            </div>
          </div>
          <div className="editorial">
            <div className="paper">
              <h4>В этом разделе</h4>
              {topics.map(([t], i) => (
                <a
                  key={t}
                  className={active === i ? "current" : ""}
                  onClick={() => select(i)}
                  href={"#topic" + i}
                >
                  0{i + 1} — {t}
                </a>
              ))}
            </div>
            <div>
              {topics.map(([, t, s], i) => (
                <article id={"topic" + i} key={t}>
                  <h3>{t}</h3>
                  {s ? (
                    <p>{s}</p>
                  ) : (
                    <>
                      <a
                        href="https://transport.mos.ru/"
                        target="_blank"
                        rel="noreferrer"
                      >
                        Московский транспорт — официальный ресурс{" "}
                        <ArrowUpRight />
                      </a>
                      {source}
                    </>
                  )}
                </article>
              ))}
            </div>
          </div>
        </section>
        <section className="split" id="faq">
          <div>
            <Label>Вопросы и ответы</Label>
            <h2>
              Остались
              <br />
              вопросы?
            </h2>
            <p>Собрали ответы на то, что важно знать перед подачей заявки.</p>
            <div className="chat">
              <MessageSquare />
              <MessageCircle />
              <strong>?</strong>
            </div>
          </div>
          <Rows kind="questions" data={faq} />
        </section>
        <section className="panel final">
          <img src="/end.jpg" alt="Курьер с телефоном" />
          <div>
            <h2>
              Рассматриваете
              <br />
              работу курьером
              <br />в Москве?
            </h2>
            <p>
              Познакомьтесь с актуальными условиями
              <br />и перейдите к оформлению заявки.
            </p>
            {register(true)}
            <small>Переход через партнёрскую программу Workle.</small>
          </div>
        </section>
      </main>
      <footer>
        <div className="wrap">
          <div className="columns">
            <div>
              <Logo />
              <p>
                Независимый информационно-партнёрский проект о работе курьером.
                Не является официальным сайтом Яндекса.
              </p>
            </div>
            <div>
              <b>О работе</b>
              {links([
                "Калькулятор дохода",
                "Способы доставки",
                "Условия работы",
                "Как стать курьером",
                "Частые вопросы",
              ])}
            </div>
            <div>
              <b>Города</b>
              <a href="#moscow">Москва</a>
              {cities.slice(1).map((c) => (
                <button
                  key={c}
                  onClick={() =>
                    show([c, "Материалы по этому городу пока не опубликованы."])
                  }
                >
                  {c}
                </button>
              ))}
              <button onClick={cityList}>Все города →</button>
            </div>
            <div>
              <b>Информация</b>
              {legal.map((v) => (
                <button key={v[0]} onClick={() => show(v)}>
                  {v[0]}
                </button>
              ))}
            </div>
          </div>
          <small>
            Сайт носит информационный характер. При переходе по партнёрским
            ссылкам проект может получать вознаграждение. Условия сотрудничества
            и размер дохода зависят от действующих правил программы и
            индивидуальных обстоятельств.
          </small>
          <div className="between">
            © 2026 КурьерЛегко <span>Независимый информационный ресурс</span>
          </div>
        </div>
      </footer>
      {modal && (
        <div className="overlay" onClick={() => show(null)}>
          <dialog open onClick={(e) => e.stopPropagation()}>
            <button aria-label="Закрыть" onClick={() => show(null)}>
              <X />
            </button>
            <h3>{modal[0]}</h3>
            <p>{modal[1]}</p>
            {modal[0] === 'О проекте' && <a href="/KurierLegko.png" download>Скачать макет страницы (PNG) <ArrowDown /></a>}
            {modal[0] === "Города" ? (
              <a href="#moscow" onClick={() => show(null)}>
                Москва →
              </a>
            ) : modal[0].includes("Workle") ? (
              source
            ) : null}
          </dialog>
        </div>
      )}
    </>
  );
}
