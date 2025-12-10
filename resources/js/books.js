import * as bootstrap from 'bootstrap';


// ==== твой массив книг ====
export const books = [
  {
    id: 'ice-fire',
    title: 'Лед и пламя',
    modalHtml: `
      <p>
        Небольшое племя людей выживает на далёкой планете, где днём стоит
        испепеляющая жара, а ночью смертельный мороз. Из-за чудовищной
        <span class="popover-link"
              data-bs-toggle="popover"
              data-bs-trigger="hover focus"
              title="Радиация"
              data-bs-content="Излучение звезды настолько сильно, что человеческая жизнь сжимается до нескольких дней.">
          радиации
        </span>
        жизнь людей длится всего восемь суток, а мысли и чувства ускорены во много раз.
      </p>
      <p>
        Герои пытаются понять свой мир и найти способ вырваться из замкнутого круга
        коротких жизней — или хотя бы придать этим дням смысл.
      </p>
    `,
  },
  {
    id: 'roadside-picnic',
    title: 'Пикник на обочине',
    modalHtml: `
      <p>
        На Земле появляются таинственные Зоны, где нарушаются известные законы
        физики. Внутри Зон разбросаны артефакты неизвестного происхождения, за
        которыми охотятся
        <span class="popover-link"
              data-bs-toggle="popover"
              data-bs-trigger="hover focus"
              title="Сталкеры"
              data-bs-content="Нелегальные проводники, рискующие жизнью ради редких артефактов.">
          сталкеры
        </span>.
      </p>
      <p>
        Главный герой, Рэдрик Шухарт, не раз ходил в Зону и знает её смертоносные
        ловушки. Но последняя вылазка вынуждает его задуматься, что важнее —
        деньги, желание изменить судьбу или безопасность близких.
      </p>
    `,
  },
  {
    id: 'mysterious-island',
    title: 'Таинственный остров',
    modalHtml: `
      <p>
        Во время Гражданской войны в США пятеро человек и собака совершают побег
        на воздушном шаре и оказываются на необитаемом острове. Им приходится
        с нуля строить цивилизацию: добывать еду, оружие, развивать науку и
        технику.
      </p>
      <p>
        Постепенно они замечают, что на острове происходят странные спасения и
        «случайные» совпадения. Кажется, за ними кто-то наблюдает и незаметно
        помогает…
      </p>
    `,
  },
  {
    id: 'around-world',
    title: 'Вокруг света за 80 дней',
    modalHtml: `
      <p>
        Филеас Фогг заключает пари, что обогнёт Землю за 80 дней. В путь он
        отправляется вместе со своим слугой Жаном Паспарту.
      </p>
      <p>
        На их пути возникают задержки поездов, штормы, погоня детектива и масса
        приключений. Каждая потерянная минута увеличивает риск проиграть пари,
        ставкой в котором является половина состояния Фогга.
      </p>
    `,
  },
  {
    id: 'alchemist',
    title: 'Алхимик',
    modalHtml: `
      <p>
        Род де К. проклят: каждый потомок умирает в возрасте 32 лет. Последний
        наследник живёт в полуразрушенном замке и ожидает свою дату смерти,
        изучая старинные записи и пытаясь понять природу проклятия.
      </p>
      <p>
        Прошлое рода неожиданно накладывается на настоящее, и герой сталкивается
        с человеком, который знает о его семье гораздо больше, чем должен.
      </p>
    `,
  },
];


let currentIndex = 0;


// ==== ФУНКЦИЯ ПОКАЗА МОДАЛКИ ====
export function showBookModal(id) {
  const bookIndex = books.findIndex(b => b.id === id);
  currentIndex = bookIndex >= 0 ? bookIndex : 0;

  const book = books[currentIndex];

  document.getElementById('bookModalTitle').textContent = book.title;
  document.getElementById('bookModalBody').innerHTML = book.modalHtml;

  // Активируем popover
  document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
    new bootstrap.Popover(el);
  });
}


// ==== НАВИГАЦИЯ СТРЕЛКАМИ ВПРАВО / ВЛЕВО ====
function setupKeyboardNavigation() {
  document.addEventListener('keydown', (evt) => {
    // навигация работает ТОЛЬКО если модалка открыта
    if (!document.body.classList.contains('modal-open')) return;

    if (evt.key === 'ArrowRight') {
      currentIndex = (currentIndex + 1) % books.length;
      showBookModal(books[currentIndex].id);
    } 
    
    else if (evt.key === 'ArrowLeft') {
      currentIndex = (currentIndex - 1 + books.length) % books.length;
      showBookModal(books[currentIndex].id);
    }
  });
}

// Запускаем навигацию
setupKeyboardNavigation();