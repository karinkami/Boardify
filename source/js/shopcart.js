const games = [
  {
      "id": 0,
      "title": "Колонизаторы",
      "image": "https://vsedrugoeshop.ru/upload/ammina.optimizer/jpg-webp/q80/upload/iblock/57b/57b9f24d9552aff08dac13f05f71daf7/M1576_1000x1000.webp",
      "genre": "Стратегическая",
      "price": 3990,
      "minpeople": 3,
      "maxpeople": 4,
      "mintime": 30,
      "maxtime": 150,
      "age": 16,
      "descLong": "\"Колонизаторы\" - настольная стратегическая игра, в которой игроки принимают роль колонизаторов, исследующих и колонизирующих новые земли. Игроки торгуют ресурсами, строят поселения и взаимодействуют с другими игроками в поисках победы. Игра привлекает любителей глубоких стратегических игр и предлагает множество тактических возможностей."
  },
  {
      "id": 1,
      "title": "Монополия",
      "image": "https://ir-1.ozone.ru/s3/multimedia-4/wc500/6482663956.jpg",
      "genre": "Стратегическая",
      "price": 1140,
      "minpeople": 2,
      "maxpeople": 8,
      "mintime": 30,
      "maxtime": 180,
      "age": 16,
      "descLong": "\"Монополия\" - классическая настольная игра, в которой игроки перемещаются по игровой доске, покупают недвижимость, строят дома и отели, а также выманивают деньги у своих соперников. Цель игры - обогатиться, управлять своими финансами и выводить других игроков из игры."
  },
  {
      "id": 2,
        "title": "НУАР",
        "image": "https://main-cdn.sbermegamarket.ru/big2/hlr-system/-16/934/522/113/281/552/100022753676b0.jpg",
        "genre": "Ролевая",
        "price": 1140,
        "minpeople": 2,
        "maxpeople": 9,
        "mintime": 20,
        "maxtime": 50,
        "age": 16,
        "descLong": "\"НУАР\" - это карточное противостояние хитрых нарушителей закона и находчивых стражей порядка, увлекающее компанию вдумчивых игроков от 2 до 9 человек. Путайте следы, блефуйте, маскируйтесь, чтобы безнаказанно провернуть свои грязные делишки, если играете за обаятельного преступника. А встав на сторону закона, смело допрашивайте свидетелей и жертв, вербуйте новых агентов и не поддавайтесь на пустые провокации, чтобы быстро поймать подозреваемого. В этой игре информация о местоположении противника — ваше самое мощное оружие, потому, собирая ее, вам необходимо использовать свои логику, проницательность и память на полную. Режимы этой карточной настольной игры для детей и взрослых вас приятно удивят — ведь здесь есть как режимы для двоих игроков, так и для большой компании, включая режим столкновения команда на команду."
    },
  {
      "id": 3,
      "title": "UNO",
      "image": "https://ir.ozone.ru/s3/multimedia-b/wc500/6631963031.jpg",
      "genre": "Карточная",
      "price": 200,
      "minpeople": 2,
      "maxpeople": 10,
      "mintime": 20,
      "maxtime": 60,
      "age": 12,
      "descLong": "\"UNO\" - это карточная игра, в которой игроки избавляются от своих карт, сопоставляя их с предыдущими по цвету, цифре или выполняя специальные действия, такие как \"переворот направления\" или \"взять две карты\". Целью игры является избавление от всех карт в руке."
  },
  {
      "id": 4,
      "title": "Каркассон",
      "image": "https://ir.ozone.ru/s3/multimedia-m/wc500/6008635162.jpg",
      "genre": "Стратегическая",
      "price": 3523,
      "minpeople": 2,
      "maxpeople": 5,
      "mintime": 30,
      "maxtime": 90,
      "age": 16,
      "descLong": "\"Каркассон\" - настольная игра, в которой игроки поочередно кладут плитки для создания ландшафта, размещают своих фигурок и соревнуются за контроль над городами, дорогами и фермами. Игра предлагает комбинацию стратегического планирования и взаимодействия с другими игроками."
  },
  {
    "id": 5,
    "title": "Мафия",
    "image": "https://ir-3.ozone.ru/multimedia/wc1000/1008764296.jpg",
    "genre": "Ролевая",
    "price": 353,
    "minpeople": 2,
    "maxpeople": 5,
    "mintime": 30,
    "maxtime": 90,
    "age": 16,
    "descLong": "\"Мафия\" -  это игра об обмане и дедукции.  Граждане должны вычислить и обезвредить скрывающихся среди них мафиози, прежде чем те уничтожат всех. Ночь.  Убийство.  День.  Голосование.  В игре Мафия напряжение растет с каждой минутой, пока не станет ясно, кто же на самом деле управляет городом."
},
{
  "id": 6,
  "title": "Jenga",
  "image": "https://ir-3.ozone.ru/s3/multimedia-r/wc1000/6875092107.jpg",
  "genre": "Стратегическая",
  "price": 739,
  "minpeople": 2,
  "maxpeople": 12 ,
  "mintime": 30,
  "maxtime": 100,
  "age": 18,
  "descLong": "\"Jenga\" -  это игра на выдержку и точность. Jenga начинается с идеально сложенной башни из 54 деревянных брусков.  Игроки по очереди вынимают по одному бруску из нижних ярусов,  стараясь не нарушить равновесие.  Вытащенный брусок кладется сверху башни,  постепенно увеличивая её высоту и сложность.  Игра продолжается до тех пор, пока башня не рухнет."
},
{
  "id": 7,
  "title": "Иманджинариум",
  "image": "https://ir-2.ozone.ru/s3/multimedia-f/wc1000/6615454047.jpg",
  "genre": "Стратегическая",
  "price": 1468,
  "minpeople": 2,
  "maxpeople": 7 ,
  "mintime": 30,
  "maxtime": 100,
  "age": 16,
  "descLong": "\"Иманджинариум\" -  это увлекательная игра, где вы сможете проверить свою фантазию и интуицию.  Каждый игрок загадывает слово и выбирает из своей руки карту, которая, по его мнению, лучше всего подходит к этому слову.  Остальные игроки пытаются угадать, какая карта соответствует загаданному слову,  развивая своё воображение и умение понимать мысли других."
},
{
  "id": 8,
  "title": "Записки призрака",
  "image": "https://ir-2.ozone.ru/s3/multimedia-k/wc1000/6495868268.jpg",
  "image": "source/img/gameImg/88.webp",
  "genre": "Детективная",
  "price": 1790,
  "minpeople": 2,
  "maxpeople": 12 ,
  "mintime": 30,
  "maxtime": 60,
  "age": 12,
  "descLong": "Письма призрака» — детективная настольная игра с тайными ролями на дедукцию, блеф и ассоциативное мышление. Игроки выступают в роли детективов и пытаются раскрыть запутанное преступление. Полиция Сайдвуда обнаружила улики, которые могут указывать на мотив, место и способ убийства, но только 3 из них являются истинными. Один из игроков становится «призраком жертвы» и помогает детективам раскрыть дело. Единственный способ общения между призраком и остальными игроками — мистический почтовый ящик, в который детективы на закате кладут карты с изображениями различных улик. Ночью призрак оставляет там в качестве подсказок только те из них, которые могут ассоциироваться с истинными уликами, остальные же карты исчезают.Анализируя оставленные призраком подсказки и исчезнувшие карты, детективам нужно вычислить 3 истинные улики."
    
},
{
  "id": 9,
  "title": "Мачи Коро",
  "image": "https://ir-2.ozone.ru/multimedia/wc1000/1025563933.jpg",
  "genre": "Cтратегическая",
  "price": 1290,
  "minpeople": 2,
  "maxpeople": 5 ,
  "mintime": 30,
  "maxtime": 45,
  "age": 16,
  "descLong": "Мачи Коро — это увлекательная карточная игра, в которой игроки соревнуются в строительстве собственных городов.  Цель игры — накопить больше денег, чем другие игроки, к концу партии.  Это достигается путём разумного использования карт зданий, каждое из которых приносит доход определённым образом. Мачи Коро привлекает своей простотой правил, быстрым темпом игры и высокой переиграваемостью — каждый раз стратегия развития города может быть совершенно иной."
},
{
  "id": 10,
  "title": "ALIAS",
  "image": "https://ir-2.ozone.ru/s3/multimedia-b/wc1000/6212091095.jpg",
  "genre": "Логическая",
  "price": 863,
  "minpeople": 4,
  "maxpeople": 6 ,
  "mintime": 60,
  "maxtime": 120,
  "age": 12,
 "descLong": "ALIAS — это увлекательная и захватывающая настольная игра, в которой игроки проявляют свою смекалку и обширный словарный запас. Каждый игрок попадает в роль описывающего и больше всего времени на его ходе следует объяснить как можно больше слов своим товарищам по команде. Но есть одна загвоздка - он должен сделать это, используя только слова, которые не слишком близки к данному слову и не являются его синонимами. Это подразумевает творческий подход и проявление логического мышления, чтобы найти запутанные пути объяснения слова."
  
},
{
  "id": 11,
  "title": "Ticket to Ride",
  "image": "https://ir-2.ozone.ru/s3/multimedia-1-t/wc1000/7076376173.jpg",
  "genre": "Стратегическая",
  "price": 1500,
  "minpeople": 2,
  "maxpeople": 5 ,
  "mintime": 30,
  "maxtime": 60,
  "age": 12,
  "descLong": "Ticket to Ride — эзахватывающая настольная игра, которая перенесет вас в золотую эпоху железнодорожных перевозок. В этой игре вы станете настоящим железнодорожным магнатом, соревнуясь с другими игроками за возможность проложить пути. Вы будете соединять города железнодорожными перевалами, строить подземные туннели, использовать паромные переправы и прокладывать маршруты по Европейскому континенту. Благодаря своей простоте и увлекательному сюжету, Ticket to Ride Europe станет идеальной игрой как для опытных геймеров, так и для новичков."
}
  
  
]
;
var total = 0;
// Function that runs when the web page is opened
function onPageLoad() {
  // Check if localStorage is empty
  const container = document.getElementById("cartContainer")
  if (localStorage.length === 0) {
    var emptyDiv = document.createElement('div');
    emptyDiv.classList.add("col-lg-8");
    emptyDiv.classList.add("mx-auto");
    emptyDiv.innerHTML = `<p class="lead m-4">Корзина пуста</p>`;
    container.appendChild(emptyDiv);
  } else {
    
    var html = ``;
    var newDiv = document.createElement('div');
    newDiv.classList.add("row")
    html += `
    <div class="col-md-8 order-md-last mx-auto mt-md-4" id="list">
    <h4 class="d-flex justify-content-between align-items-center mb-3">
      <span class="text-primary">Корзина</span>
      <span class="badge bg-primary rounded-pill" id="itemCount">${localStorage.length}</span>
    </h4>
    <ul class="list-group mb-3">
    `;
    
    
    // Iterate through localStorage items and add an HTML element for each item
    Object.keys(localStorage).forEach(function(key){
      var itemCount = parseInt(localStorage.getItem(key));
      var price = games[parseInt(key)].price;
      var itemName = games[parseInt(key)].title;
      total += price * itemCount;
      html += `
      <li class="list-group-item d-flex justify-content-between lh-sm" id="el${key}">
      <h6 class="my-0">${itemName}</h6>
        <div class="d-flex flex-column flex-md-row align-items-end">
        <a onclick="addToCart(${key})">
          <button class="btn btn-primary btn-sm rounded-circle ms-2 me-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
              <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
            </svg>
          </button>
        </a>
          <h6 class="text-body-secondary" id="count${key}">${itemCount}</h6>
          <a onclick="removeFromCart(${key})">
          <button class="btn btn-primary btn-sm rounded-circle ms-2 me-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-dash-circle" viewBox="0 0 16 16">
              <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
              <path d="M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8"/>
            </svg>
          </button>
          </a>
          <span class="text-body-secondary ml-auto" id="price${key}">${price * itemCount} ₽</span>
        </div>
      </li>
      `;
   });

   html += `
   <li class="list-group-item d-flex justify-content-between">
      <span>Итого </span>
      <strong id="total">${total} ₽</strong>
      </li>
    </ul>
    <div class="d-flex align-items-center justify-content-center">
      <button class="btn btn-warning btn-lg m-5 p-3 w-75"> Купить </button>
    </div>
    </div>
    
   `;
   newDiv.innerHTML = html;
   container.appendChild(newDiv);
  }
}

// Call the onPageLoad function when the web page is opened
window.onload = onPageLoad;

function addToCart(id) {
    var count = parseInt(localStorage.getItem(id.toString())) + 1;
    localStorage.setItem(id.toString(), count.toString());
    const element = document.getElementById(`count${id}`);
    element.innerHTML = count;
    var price = games[parseInt(id)].price;
    total += price;
    const elTotal = document.getElementById("total");
    const elPrice = document.getElementById(`price${id}`);
    elPrice.innerHTML = `${price * count} ₽`;
    elTotal.innerHTML = `${total} ₽`;
}

function removeFromCart(id) {
  var price = games[parseInt(id)].price;
  if (localStorage.getItem(id.toString()) === "1") {
      localStorage.removeItem(id.toString());
      const element = document.getElementById(`el${id}`);
      element.remove();
      const itemCount = document.getElementById("itemCount");
      itemCount.innerHTML = localStorage.length;
      if (localStorage.length === 0) {
        const container = document.getElementById("cartContainer")
        const list = document.getElementById("list");
        list.remove();
        var emptyDiv = document.createElement('div');
        emptyDiv.classList.add("col-lg-8");
        emptyDiv.classList.add("mx-auto");
        emptyDiv.innerHTML = `<p class="lead m-4">Корзина пуста</p>`;
        container.appendChild(emptyDiv);
      }
  }
  else {
      var count = parseInt(localStorage.getItem(id.toString())) - 1
      localStorage.setItem(id.toString(), count.toString());
      const element = document.getElementById(`count${id}`);
      element.innerHTML = count;
      const elPrice = document.getElementById(`price${id}`);
      elPrice.innerHTML = `${price * count} ₽`;
  }
  total -= price;
  const elTotal = document.getElementById("total");
  elTotal.innerHTML = `${total} ₽`;
}
