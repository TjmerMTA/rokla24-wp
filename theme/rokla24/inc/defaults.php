<?php
/**
 * Default content of every editable field (shown until the owner changes it in the Customizer).
 * rk_defaults()    — Ukrainian texts and everything shared by both languages (links, pictures, phones).
 * rk_defaults_ru() — Russian twins of the texts; each key here gets a "…_ru" field in the Customizer.
 * Image values starting with "img:" point to files in assets/img of the theme.
 * List fields: one line = "Name | link | picture"; a line starting with "-" belongs to the line above.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rk_defaults() {
	static $d = null;
	if ( null !== $d ) {
		return $d;
	}
	$d = array(
		// Contacts and header.
		'phone'            => '0800605605',
		'phone_label'      => '0-800-605-605',
		'phone2'           => '+380956945076',
		'phone2_label'     => '(095) 69-45-076',
		'email'            => 'info@rokla24.com.ua',
		'site_label'       => 'www.rokla24.com.ua',
		'lead_email'       => '',
		'logo_main'        => 'ROKLA',
		'logo_accent'      => '24',
		'callback_btn'     => 'Передзвоніть мені',
		'search_ph'        => 'Шукати в каталозі',
		'meta_title'       => 'ROKLA24 — складська техніка HELI, EP, JAC: навантажувачі, рокли, штабелери',
		'meta_description' => 'Навантажувачі, рокли, штабелери та підйомники HELI, EP, JAC, NIULI, GOODSENSE. Продаж, оренда, сервіс і запчастини по всій Україні.',

		'nav_main'         => "Про компанію | /pro-kompaniyu/\nКаталог | /katalog/ | mega\nКомплектуючі | /komplektuyuchi/\nСервіс | /servis/\n- Сервісне обслуговування | /servis/\n- Ремонт складської техніки | /remont/\n- Комплектуючі | /komplektuyuchi/\nОренда | /orenda/\nПокупцям | /pokuptsyam/\n- Гарантія | /garantiya/\n- Оплата і доставка | /oplata-i-dostavka/\n- Обмін і повернення | /obmin-i-povernennya/\n- Договір публічної оферти | /oferta/\n- Угода користувача | /ugoda-korystuvacha/\n- Блог | /blog/\nКонтакти | #contacts",
		// Catalog mega menu (client mockup 02.12): lines without sub-items — 9 tiles; lines with «-» sub-items — two big blocks
		// (4th column — Lucide icon of the red label). Picture: file in assets/img or a full address from the Media Library.
		'catalog_list'     => "Гідравлічні візки | /katalog/gidravlichni-vizky/ | mm-gidravlichni-vizky.webp\nЕлектричні візки | /katalog/elektrychni-vizky/ | mm-elektrychni-vizky.webp\nДвоколісні візки | /katalog/dvokolisni-vizky/ | mm-dvokolisni-vizky.webp\nГідравлічні столи | /katalog/gidravlichni-stoly/ | mm-gidravlichni-stoly.webp\nПідйомники | /katalog/pidiomnyky/ | mm-pidiomnyky.webp\nПідйомні столи | /katalog/pidiomni-stoly/ | m3.jpg\nКолеса і ролики для візків (рокл) | /katalog/kolesa-i-roliky/ | mm-kolesa-i-roliky.webp\nПлатформні візки | /katalog/platformni-vizky/ | mm-platformni-vizky.webp\nВисокопідйомні рокли | /katalog/vysokopidiomni-rokly/ | mm-vysokopidiomni-rokly.webp\nШтабелери | /katalog/shtabelery/ | mm-shtabelery.webp | boxes\n- Гідравлічні штабелери | /katalog/gidravlichni-shtabelery/\n- Електричні штабелери | /katalog/elektrychni-shtabelery/\n- Напівелектричні штабелери | /katalog/napivelektrychni-shtabelery/\nВилкові навантажувачі | /katalog/navantazhuvachi/ | mm-navantazhuvachi.webp | forklift\n- Дизельні навантажувачі | /katalog/dyzelni-navantazhuvachi/\n- Газобензинові навантажувачі | /katalog/gazobenzynovi-navantazhuvachi/\n- Електричні навантажувачі | /katalog/elektrychni-navantazhuvachi/",
		'brands_list'      => "EP Equipment | /brendy/ep-equipment/ | brand-ep.png\nJAC | /brendy/jac/ | brand-jac.png\nHELI | /brendy/heli/ | brand-heli.png\nNIULI | /brendy/niuli/ | brand-niuli.png\nGOODSENSE | /brendy/goodsense/ | brand-goodsense.png",
		'brands_title'     => 'Бренди',
		'catalog_all'      => 'Весь каталог',

		// Hero slides (client texts and photos 02.12, «Первый блок»).
		'hero_1_title'     => 'HELI — №7 у світовому ТОП-10!',
		'hero_1_text'      => 'Завод Anhui HELI Co., Ltd. входить до десятки світових лідерів із виробництва навантажувальної техніки. Надійність, перевірена в 150 країнах.',
		'hero_1_btn'       => 'Перейти до каталогу',
		'hero_1_url'       => '/katalog/',
		'hero_1_img'       => 'img:skladska-tehnika-heli-top-rokla24.webp',
		'hero_1_alt'       => 'Лінійка складської техніки HELI — асортимент ROKLA24',
		'hero_2_title'     => 'Електронавантажувачі з літій-іонною батареєю',
		'hero_2_text'      => 'Оптимальне рішення для роботи в кілька змін із мінімальними витратами. АКБ не потребує обслуговування, швидка зарядка за 2–2,5 години.',
		'hero_2_btn'       => 'Перейти до каталогу',
		'hero_2_url'       => '/katalog/elektrychni-navantazhuvachi/',
		'hero_2_img'       => 'img:elektronavantazhuvach-heli-li-ion-rokla24.webp',
		'hero_2_alt'       => 'Електронавантажувач HELI з літій-іонною батареєю на складі ROKLA24',
		'hero_3_title'     => 'ROKLA24 — надійний постачальник техніки HELI в Україні',
		'hero_3_text'      => 'Прямі поставки, власний сервіс та оригінальні запчастини. Підбираємо складську техніку під будь-які завдання вашого бізнесу.',
		'hero_3_btn'       => 'Дізнатися більше',
		'hero_3_url'       => '/pro-kompaniyu/',
		'hero_3_img'       => 'img:postachalnyk-skladskoi-tehniky-heli-rokla24.webp',
		'hero_3_alt'       => 'Складська техніка HELI біля логістичного центру компанії ROKLA24',
		'hero_4_title'     => 'Позашляховий навантажувач 4WD',
		'hero_4_text'      => 'Спецтехніка підвищеної прохідності з високим кліренсом для впевненої роботи на будівельних майданчиках, ґрунті та бездоріжжі.',
		'hero_4_btn'       => 'Дізнатися більше',
		'hero_4_url'       => '/katalog/dyzelni-navantazhuvachi/',
		'hero_4_img'       => 'img:pozashlyahovyj-navantazhuvach-heli-4wd-rokla24.webp',
		'hero_4_alt'       => 'Позашляховий повнопривідний навантажувач HELI 4WD в роботі — ROKLA24',
		'hero_5_title'     => 'Навантажувачі в лізинг та розстрочку — оновлення парку без навантаження на бюджет',
		'hero_5_text'      => 'Гнучкі партнерські програми фінансування та швидке погодження умов для вашого підприємства.',
		'hero_5_btn'       => 'Дізнатися більше',
		'hero_5_url'       => '/lizyng/',
		'hero_5_img'       => 'img:navantazhuvach-heli-g2-lizyng-rokla24.webp',
		'hero_5_alt'       => 'Вилочний електронавантажувач HELI серії G2 на складі — ROKLA24',

		// Four tiles under the slider.
		'feat_1_title'     => 'Підібрати навантажувач',
		'feat_1_text'      => 'Зручний пошук навантажувача для будь-яких завдань',
		'feat_1_url'       => '/katalog/navantazhuvachi/',
		'feat_2_title'     => 'Сервіс',
		'feat_2_text'      => 'Записатися на сервісне обслуговування',
		'feat_2_url'       => '/servis/',
		'feat_3_title'     => 'Підбір запчастин',
		'feat_3_text'      => 'Оригінальні запчастини для техніки Heli',
		'feat_3_url'       => '/komplektuyuchi/',
		'feat_4_title'     => 'Отримати консультацію',
		'feat_4_text'      => 'Замовити зворотний дзвінок або звʼязатися з консультантом',
		'feat_4_url'       => '#form',

		// HELI block: video, text, two banners.
		'heli_title'       => 'Складська техніка HELI',
		'heli_video'       => 'TiueiEcwCBA',
		'heli_text'        => 'Світовий ринок вантажопідйомної техніки представлений тисячами виробників, але лише одиниці з них мають досвід виробництва понад 50 років, Heli — серед них. Складська техніка Heli відома в усьому світі, і вже понад 15 років ми постачаємо її на український ринок. За цей час сформувалася висока впізнаваність бренду в Україні, а вилкові навантажувачі та підйомне обладнання для складів завоювали довіру сотень клієнтів. Машинобудівні та металургійні підприємства, майданчики будматеріалів, деревообробні цехи, склади продуктів харчування, логістичні центри, супермаркети — на всіх цих обʼєктах працює складська навантажувальна техніка Heli.',
		'heli_b1_title'    => 'Техніка HELI — ідеальний вибір для ефективної логістики',
		'heli_b1_btn'      => 'Дізнатися більше',
		'heli_b1_url'      => '/brendy/heli/',
		'heli_b1_img'      => 'img:logistychnyj-centr-rokla24-tehnika-heli.webp',
		'heli_b1_alt'      => 'Логістичний комплекс HELI та вилочні навантажувачі — постачальник ROKLA24',
		'heli_b2_title'    => 'ROKLA24 — офіційний дилер HELI в Україні',
		'heli_b2_btn'      => 'Дізнатися більше',
		'heli_b2_url'      => '/pro-kompaniyu/',
		'heli_b2_img'      => 'img:skladskyj-kompleks-navantazhuvachi-rokla24.webp',
		'heli_b2_alt'      => 'Складський комплекс та техніка компанії ROKLA24',
		'heli_video_alt'   => 'Відео: складська техніка HELI — ROKLA24',

		// Assortment slider: the title; the categories come from the catalog.
		'as_title'         => 'Асортимент складської техніки HELI',

		// Category tiles (2 big + 3 small).
		'cat_more'         => 'Читати далі',
		'cat_hover'        => 'Перейти до каталогу',
		'cat_1_title'      => 'Вилкові навантажувачі',
		'cat_1_text'       => 'Найпопулярніша складська техніка з дуже широкими можливостями. Різні типи приводу, великий діапазон вантажопідйомності та висоти підйому.',
		'cat_1_url'        => '/katalog/navantazhuvachi/',
		'cat_1_img'        => 'img:cat1.jpg',
		'cat_2_title'      => 'Річтраки',
		'cat_2_text'       => 'Вантажопідйомна техніка для складу, призначена лише для внутрішньоскладських робіт на рівному покритті. Працює у вузьких проходах і на великій висоті.',
		'cat_2_url'        => '/katalog/richtraky/',
		'cat_2_img'        => 'img:cat2.jpg',
		'cat_3_title'      => 'Електровізки',
		'cat_3_text'       => 'Застосовуються для переміщення палетованих вантажів усередині складу та під час завантаження транспорту.',
		'cat_3_url'        => '/katalog/elektrychni-vizky/',
		'cat_3_img'        => 'img:cat3.jpg',
		'cat_4_title'      => 'Електроштабелери',
		'cat_4_text'       => 'Маневрена, компактна складська техніка, за допомогою якої вантажі ставлять на стелажі.',
		'cat_4_url'        => '/katalog/elektrychni-shtabelery/',
		'cat_4_img'        => 'img:cat4.jpg',
		'cat_5_title'      => 'Складські тягачі',
		'cat_5_text'       => 'Це не класична складська техніка, а технологічний транспорт для буксирування візків і причепів.',
		'cat_5_url'        => '/katalog/tyagachi/',
		'cat_5_img'        => 'img:cat5.jpg',

		// New products, why HELI, clients, reviews.
		'news_title'       => 'Новинки техніки HELI',
		'news_more'        => 'Детальніше',
		'why_title'        => 'Чому HELI',
		'why_1'            => 'Heli — це високотехнологічний парк, що включає машинобудівні заводи та власний науково-дослідний центр',
		'why_2'            => 'Особлива увага приділяється якості продукції: підприємство сертифіковане за ISO9001 та ISO14001, техніка відповідає вимогам європейських стандартів',
		'why_3'            => 'Широкий асортимент дозволяє підібрати й купити складську техніку, що відповідає всім вимогам внутрішньої логістики підприємства',
		'why_4'            => 'У 2020 році Heli увійшла до ТОП-7 світових виробників, і її позиції зростають щороку',
		'why_5'            => 'Компанія державного рівня, яка вже 30 років посідає 1 місце в Китаї серед інших виробників',
		'why_6'            => 'Навантажувальна техніка для складу Heli імпортується у понад 150 країн світу, в Європі відкрито офіційний дистрибуційний центр',
		'why_7'            => 'Гарантія на вилкові навантажувачі — до 2 років',
		'why_8'            => 'На ринку з 1958 року, досвід виробництва — понад 60 років',
		'clients_title'    => 'Наші постійні клієнти',
		'client_1_img'     => 'img:client1.jpg',
		'client_1_alt'     => 'АТБ',
		'client_2_img'     => 'img:client2.jpg',
		'client_2_alt'     => 'Comfy',
		'client_3_img'     => 'img:client3.jpg',
		'client_3_alt'     => 'Дарниця',
		'client_4_img'     => 'img:client4.jpg',
		'client_4_alt'     => 'Епіцентр',
		'client_5_img'     => 'img:client5.jpg',
		'client_5_alt'     => 'Галичина',
		'reviews_title'    => 'Відгуки',

		// Numbers strip.
		'nums_bg'          => 'img:heli-1.jpg',
		'num_1_value'      => 'ROKLA24',
		'num_1_label'      => "провідний постачальник\nскладської техніки\nв Україні",
		'num_2_value'      => '10+',
		'num_2_label'      => "років на ринку\nскладської\nтехніки",
		'num_3_value'      => '5000+',
		'num_3_label'      => "задоволених\nклієнтів",
		'num_4_value'      => '1000+',
		'num_4_label'      => "одиниць техніки\nв наявності",
		'num_5_value'      => '5',
		'num_5_label'      => "сервісних\nцентрів\nпо Україні",
		'num_6_value'      => '24/7',
		'num_6_label'      => "підтримка\nі консультації",

		// Service and form.
		'svc_title'        => 'Сервісне обслуговування',
		'svc_img'          => 'img:service.jpg',
		'svc_banner'       => 'Довірте свою техніку професіоналам — звертайтеся в компанію ROKLA24',
		'svc_btn'          => 'Дізнатися більше',
		'svc_url'          => '/servis/',
		'svc_text'         => "Для нашої компанії продаж складської техніки не закінчується на етапі реалізації. На підприємстві працює окремий виробничий підрозділ, мета якого — гарантійна технічна підтримка, технічне обслуговування та, за потреби, ремонт складської техніки Heli.\n\nФахівці сервісної служби пройшли необхідне навчання з обслуговування вилкових навантажувачів Heli, що підтверджено сертифікатом виробника.\n\nБудучи ексклюзивним дилером, лише компанія ROKLA24 має авторизоване право займатися просуванням, продажем і сервісним обслуговуванням складської техніки Heli на території України. Купівля навантажувачів в офіційного дилера — запорука успішних інвестицій в ефективність складу та впевненість у подальшому професійному сервісному супроводі.",
		'form_title'       => 'Поставте ваше питання',
		'form_lead'        => 'Заповніть дані, і наш менеджер звʼяжеться з вами',
		'form_ok'          => 'Дякуємо! Менеджер звʼяжеться з вами найближчим часом.',

		// Contacts.
		'contacts_title'   => 'Контакти',
		'cities'           => "Запоріжжя | (095) 69-45-076 | Запоріжжя\nКиїв | (095) 69-45-076 | Київ\nДніпро | (095) 69-45-076 | Дніпро\nОдеса | (095) 69-45-076 | Одеса\nЛьвів | (095) 69-45-076 | Львів\nХарків | (095) 69-45-076 | Харків\nВінниця | (095) 69-45-076 | Вінниця",
		'tel_word'         => 'тел:',

		// Product card: common conditions.
		'card_phone'       => '+38 093 177 5631',
		'telegram'         => 'https://t.me/',
		'card_delivery'    => "Курʼєром по місту, Нова Пошта / транспортні компанії по Україні",
		'card_payment'     => 'Безготівкова з ПДВ, карткою, розрахунок для ФОП / ТОВ',
		'card_warranty'    => '',
		'card_price_note'  => 'з ПДВ',
		'card_related'     => 'Дивіться також',

		// Footer.
		'footer_text'      => 'Складська техніка та рішення для складу',
		'f_catalog_title'  => 'Каталог',
		'f_catalog'        => "Гідравлічні візки | /katalog/gidravlichni-vizky/\nЕлектричні візки | /katalog/elektrychni-vizky/\nГідравлічні штабелери | /katalog/gidravlichni-shtabelery/\nНапівелектричні штабелери | /katalog/napivelektrychni-shtabelery/\nЕлектричні штабелери | /katalog/elektrychni-shtabelery/\nДвоколісні візки | /katalog/dvokolisni-vizky/\nГідравлічні столи | /katalog/gidravlichni-stoly/\nНавантажувачі вилкові | /katalog/navantazhuvachi/",
		'f_clients_title'  => 'Клієнтам',
		'f_clients'        => "Про нас | /pro-kompaniyu/\nБлог | /blog/\nКонтакти | #contacts\nГарантія | /garantiya/\nОплата і доставка | /oplata-i-dostavka/\nОбмін і повернення | /obmin-i-povernennya/\nДоговір публічної оферти | /oferta/\nУгода користувача | /ugoda-korystuvacha/",
		'f_service_title'  => 'Сервіс',
		'f_service'        => "Сервісне обслуговування | /servis/\nРемонт техніки | /remont/\nПостачання запчастин | /komplektuyuchi/\nВиїзний сервіс | /servis/vyiznyi/\nРегламентне ТО | /servis/to/",
		'f_rent_title'     => 'Оренда',
		'f_rent'           => 'Оренда техніки для складу | /orenda/',
		'f_dealer_title'   => 'Офіційний дилер',
		'f_consult'        => 'Консультація менеджера',
		'f_cities'         => 'Київ | Харків | Дніпро | Одеса | Львів',
		'f_service_note'   => 'Власний сервіс у Києві, Харкові, Дніпрі, Одесі та Львові',
		'f_delivery'       => 'Доставка по всій Україні',
		'soc_youtube'      => 'https://www.youtube.com/',
		'soc_facebook'     => 'https://www.facebook.com/',
		'soc_instagram'    => 'https://www.instagram.com/',
		'soc_linkedin'     => 'https://www.linkedin.com/',
	);
	return $d;
}

function rk_defaults_ru() {
	static $d = null;
	if ( null !== $d ) {
		return $d;
	}
	$d = array(
		'callback_btn'     => 'Перезвоните мне',
		'search_ph'        => 'Искать в каталоге',
		'meta_title'       => 'ROKLA24 — складская техника HELI, EP, JAC: погрузчики, роклы, штабелеры',
		'meta_description' => 'Погрузчики, роклы, штабелеры и подъёмники HELI, EP, JAC, NIULI, GOODSENSE. Продажа, аренда, сервис и запчасти по всей Украине.',
		'nav_main'         => "О компании | /pro-kompaniyu/\nКаталог | /katalog/ | mega\nКомплектующие | /komplektuyuchi/\nСервис | /servis/\n- Сервисное обслуживание | /servis/\n- Ремонт складской техники | /remont/\n- Комплектующие | /komplektuyuchi/\nАренда | /orenda/\nПокупателям | /pokuptsyam/\n- Гарантия | /garantiya/\n- Оплата и доставка | /oplata-i-dostavka/\n- Обмен и возврат | /obmin-i-povernennya/\n- Договор публичной оферты | /oferta/\n- Пользовательское соглашение | /ugoda-korystuvacha/\n- Блог | /blog/\nКонтакты | #contacts",
		'catalog_list'     => "Гидравлические тележки | /katalog/gidravlichni-vizky/ | mm-gidravlichni-vizky.webp\nЭлектрические тележки | /katalog/elektrychni-vizky/ | mm-elektrychni-vizky.webp\nДвухколесные тележки | /katalog/dvokolisni-vizky/ | mm-dvokolisni-vizky.webp\nГидравлические столы | /katalog/gidravlichni-stoly/ | mm-gidravlichni-stoly.webp\nПодъемники | /katalog/pidiomnyky/ | mm-pidiomnyky.webp\nПодъемные столы | /katalog/pidiomni-stoly/ | m3.jpg\nКолеса и ролики для тележек (рокл) | /katalog/kolesa-i-roliky/ | mm-kolesa-i-roliky.webp\nПлатформенные тележки | /katalog/platformni-vizky/ | mm-platformni-vizky.webp\nВысокоподъемные роклы | /katalog/vysokopidiomni-rokly/ | mm-vysokopidiomni-rokly.webp\nШтабелеры | /katalog/shtabelery/ | mm-shtabelery.webp | boxes\n- Гидравлические штабелеры | /katalog/gidravlichni-shtabelery/\n- Электрические штабелеры | /katalog/elektrychni-shtabelery/\n- Полуэлектрические штабелеры | /katalog/napivelektrychni-shtabelery/\nВилочные погрузчики | /katalog/navantazhuvachi/ | mm-navantazhuvachi.webp | forklift\n- Дизельные погрузчики | /katalog/dyzelni-navantazhuvachi/\n- Газобензиновые погрузчики | /katalog/gazobenzynovi-navantazhuvachi/\n- Электрические погрузчики | /katalog/elektrychni-navantazhuvachi/",
		'brands_title'     => 'Бренды',
		'catalog_all'      => 'Весь каталог',

		'hero_1_title'     => 'HELI — №7 в мировом ТОП-10!',
		'hero_1_text'      => 'Завод Anhui HELI Co., Ltd. входит в десятку мировых лидеров по производству погрузочной техники. Надежность, проверенная в 150 странах.',
		'hero_1_btn'       => 'Перейти в каталог',
		'hero_1_alt'       => 'Линейка складской техники HELI — ассортимент ROKLA24',
		'hero_2_title'     => 'Электропогрузчики с литий-ионной батареей',
		'hero_2_text'      => 'Оптимальное решение для работы в несколько смен с минимальными расходами. АКБ не требует обслуживания, быстрая зарядка за 2–2,5 часа.',
		'hero_2_btn'       => 'Перейти в каталог',
		'hero_2_alt'       => 'Электропогрузчик HELI с литий-ионной батареей на складе ROKLA24',
		'hero_3_title'     => 'ROKLA24 — надежный поставщик техники HELI в Украине',
		'hero_3_text'      => 'Прямые поставки, собственный сервис и оригинальные запчасти. Подбираем складскую технику под любые задачи вашего бизнеса.',
		'hero_3_btn'       => 'Узнать подробнее',
		'hero_3_alt'       => 'Складская техника HELI возле логистического центра компании ROKLA24',
		'hero_4_title'     => 'Внедорожный погрузчик 4WD',
		'hero_4_text'      => 'Спецтехника повышенной проходимости с высоким клиренсом для уверенной работы на строительных площадках, грунте и бездорожье.',
		'hero_4_btn'       => 'Узнать подробнее',
		'hero_4_alt'       => 'Внедорожный полноприводный погрузчик HELI 4WD в работе — ROKLA24',
		'hero_5_title'     => 'Погрузчики в лизинг и рассрочку — обновление парка без нагрузки на бюджет',
		'hero_5_text'      => 'Гибкие партнерские программы финансирования и быстрое согласование условий для вашего предприятия.',
		'hero_5_btn'       => 'Узнать подробнее',
		'hero_5_alt'       => 'Вилочный электропогрузчик HELI серии G2 на складе — ROKLA24',

		'feat_1_title'     => 'Подобрать погрузчик',
		'feat_1_text'      => 'Удобный поиск погрузчика для любых задач',
		'feat_2_title'     => 'Сервис',
		'feat_2_text'      => 'Записаться на сервисное обслуживание',
		'feat_3_title'     => 'Подбор запчастей',
		'feat_3_text'      => 'Оригинальные запчасти для техники Heli',
		'feat_4_title'     => 'Получить консультацию',
		'feat_4_text'      => 'Заказать обратный звонок или связаться с консультантом',

		'heli_title'       => 'Складская техника HELI',
		'heli_text'        => 'Мировой рынок грузоподъемной техники представлен тысячами производителей, но только единицы из них имеют опыт производства свыше 50 лет, Heli из их числа. Складская техника Heli известна во всем мире, и вот уже более 15-ти лет мы поставляем ее на украинский рынок. За это время сформировалась высокая узнаваемость бренда в Украине, а вилочные погрузчики и подъемное оборудование для складов завоевали доверие сотен клиентов. Машиностроительные и металлургические предприятия, площадки стройматериалов, деревообрабатывающие цеха, склады продуктов питания, логистические центры, супермаркеты — на всех этих объектах представлена складская погрузочная техника Heli.',
		'heli_b1_title'    => 'Техника HELI — идеальный выбор для эффективной логистики',
		'heli_b1_btn'      => 'Узнать подробнее',
		'heli_b1_alt'      => 'Логистический комплекс HELI и вилочные погрузчики — поставщик ROKLA24',
		'heli_b2_title'    => 'ROKLA24 — официальный дилер HELI в Украине',
		'heli_b2_btn'      => 'Узнать подробнее',
		'heli_b2_alt'      => 'Складской комплекс и техника компании ROKLA24',
		'heli_video_alt'   => 'Видео: складская техника HELI — ROKLA24',

		'as_title'         => 'Ассортимент складской техники HELI',

		'cat_more'         => 'Читать дальше',
		'cat_hover'        => 'Перейти в каталог',
		'cat_1_title'      => 'Вилочные погрузчики',
		'cat_1_text'       => 'Наиболее популярная складская техника, возможности которой очень широки. Различные типы привода, значительный диапазон грузоподъемности и высоты подъема.',
		'cat_2_title'      => 'Ричтраки',
		'cat_2_text'       => 'Грузоподъемная техника для склада, предназначенная только для внутрискладских работ на ровном покрытии. Работает в узких проходах и на большой высоте.',
		'cat_3_title'      => 'Электротележки',
		'cat_3_text'       => 'Применяются для перемещения паллетированных грузов внутри склада и при погрузке транспорта.',
		'cat_4_title'      => 'Электроштабелеры',
		'cat_4_text'       => 'Маневренная, компактная складская техника, с помощью которой грузы ставят на стеллажи.',
		'cat_5_title'      => 'Складские тягачи',
		'cat_5_text'       => 'Это не классическая складская техника, а технологический транспорт для буксировки тележек и прицепов.',

		'news_title'       => 'Новинки техники HELI',
		'news_more'        => 'Подробнее',
		'why_title'        => 'Почему HELI',
		'why_1'            => 'Heli — это высокотехнологический парк, который включает машиностроительные заводы и собственный научно-исследовательский центр',
		'why_2'            => 'Особое внимание уделяется качеству выпускаемой продукции, предприятие сертифицировано по ISO9001 и ISO14001, техника отвечает требованиям европейских стандартов',
		'why_3'            => 'Широкий ассортимент позволяет подобрать и купить складскую технику, которая подойдет под все требования внутренней логистики предприятия',
		'why_4'            => 'В 2020 году Heli вошла в ТОП-7 мировых производителей, и ее позиции растут из года в год',
		'why_5'            => 'Компания государственного уровня, которая уже 30 лет занимает 1 место в Китае среди других производителей',
		'why_6'            => 'Погрузочная техника для склада Heli импортируется более чем в 150 стран мира, в Европе открыт официальный дистрибуционный центр',
		'why_7'            => 'Гарантия на вилочные погрузчики до 2 лет',
		'why_8'            => 'На рынке с 1958 года, опыт производства превышает 60 лет',
		'clients_title'    => 'Наши постоянные клиенты',
		'reviews_title'    => 'Отзывы',

		'num_1_label'      => "ведущий поставщик\nскладской техники\nв Украине",
		'num_2_label'      => "лет на рынке\nскладской\nтехники",
		'num_3_label'      => "довольных\nклиентов",
		'num_4_label'      => "единиц техники\nв наличии",
		'num_5_label'      => "сервисных\nцентров\nпо Украине",
		'num_6_label'      => "поддержка\nи консультации",

		'svc_title'        => 'Сервисное обслуживание',
		'svc_banner'       => 'Доверьте свою технику профессионалам — обращайтесь в компанию ROKLA24',
		'svc_btn'          => 'Узнать подробнее',
		'svc_text'         => "Для нашей компании продажа складской техники не заканчивается на этапе реализации. В рамках предприятия действует отдельное производственное подразделение, целью которого является гарантийная техническая поддержка, техническое обслуживание и, при необходимости, ремонт складской техники Heli.\n\nСпециалисты сервисной службы прошли необходимое обучение сервисному обслуживанию вилочных погрузчиков Heli, которое подтверждается сертификатом производителя.\n\nЯвляясь эксклюзивным дилером, только компания ROKLA24 имеет авторизированное право заниматься продвижением, продажей и сервисным обслуживанием складской техники Heli на территории Украины. Покупка погрузчиков у официального дилера — залог успешных инвестиций в эффективность склада и уверенность в дальнейшем профессиональном сервисном сопровождении.",
		'form_title'       => 'Задайте ваш вопрос',
		'form_lead'        => 'Заполните данные, и наш менеджер свяжется с вами',
		'form_ok'          => 'Спасибо! Менеджер свяжется с вами в ближайшее время.',

		'contacts_title'   => 'Контакты',
		'cities'           => "Запорожье | (095) 69-45-076 | Запоріжжя\nКиев | (095) 69-45-076 | Київ\nДнепр | (095) 69-45-076 | Дніпро\nОдесса | (095) 69-45-076 | Одеса\nЛьвов | (095) 69-45-076 | Львів\nХарьков | (095) 69-45-076 | Харків\nВинница | (095) 69-45-076 | Вінниця",
		'tel_word'         => 'тел:',

		'card_delivery'    => 'Курьером по городу, Новая Почта / транспортные компании по Украине',
		'card_payment'     => 'Безналичная с НДС, картой, расчет для ФЛП / ООО',
		'card_warranty'    => '',
		'card_price_note'  => 'с НДС',
		'card_related'     => 'Смотрите также',

		'footer_text'      => 'Складская техника и решения для склада',
		'f_catalog_title'  => 'Каталог',
		'f_catalog'        => "Гидравлические тележки | /katalog/gidravlichni-vizky/\nЭлектрические тележки | /katalog/elektrychni-vizky/\nГидравлические штабелеры | /katalog/gidravlichni-shtabelery/\nПолуэлектрические штабелеры | /katalog/napivelektrychni-shtabelery/\nЭлектрические штабелеры | /katalog/elektrychni-shtabelery/\nДвухколесные тележки | /katalog/dvokolisni-vizky/\nГидравлические столы | /katalog/gidravlichni-stoly/\nПогрузчики вилочные | /katalog/navantazhuvachi/",
		'f_clients_title'  => 'Клиентам',
		'f_clients'        => "Про нас | /pro-kompaniyu/\nБлог | /blog/\nКонтакты | #contacts\nГарантия | /garantiya/\nОплата и доставка | /oplata-i-dostavka/\nОбмен и возврат | /obmin-i-povernennya/\nДоговор публичной оферты | /oferta/\nСоглашение пользователя | /ugoda-korystuvacha/",
		'f_service_title'  => 'Сервис',
		'f_service'        => "Сервисное обслуживание | /servis/\nРемонт техники | /remont/\nПоставка запчастей | /komplektuyuchi/\nВыездной сервис | /servis/vyiznyi/\nРегламентное ТО | /servis/to/",
		'f_rent_title'     => 'Аренда',
		'f_rent'           => 'Аренда техники для склада | /orenda/',
		'f_dealer_title'   => 'Официальный дилер',
		'f_consult'        => 'Консультация менеджера',
		'f_cities'         => 'Киев | Харьков | Днепр | Одесса | Львов',
		'f_service_note'   => 'Собственный сервис в Киеве, Харькове, Днепре, Одессе и Львове',
		'f_delivery'       => 'Доставка по всей Украине',
	);
	return $d;
}
