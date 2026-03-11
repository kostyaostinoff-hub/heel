<!doctype html>
<html>
<? include_once('../php-templates/head.php') ?>
<body>
<? include_once('../php-templates/header.php') ?>
<main>
    <article class="wrapper">
        <? include_once('../php-templates/advantages.php') ?>
        <section>
            <div>
                <h1 class="title">Изготовление Шуточных штампов</h1>
                <p>
                    Наличие под рукой штампа с заранее нанесенной шуточной резолюцией, ответом, реакцией на ситуацию
                    порой решает многие проблемы. Особенно, когда хочется красиво и сочно высказаться, как говориться,
                    «припечатать». В таком случае оптимальным решением будет заказ <b>шуточного штампа</b> с забавным
                    выражением или изображением. Заказать такие штампы можно практически на любой случай жизни, которая
                    с применением подобных канцелярских изделий значительно становится более позитивной.
                </p>
            </div>
            <form action="/form-handler.php" enctype="multipart/form-data" method="post">
                <?
                $info_text = 'Пожалуйста, дождитесь полной загрузки для взаимодействия с формой!';
                include('../php-templates/form/info.php');
                $info_text = 'В конце страницы будет таблица для проверки заказа.';
                include('../php-templates/form/info.php');
                ?>
                <fieldset>
                    <legend>Форма заказа на изготовление шуточных штампов</legend>
                    <fieldset>
                        <legend>Выберите размер штампа</legend>
                        <div class="input_radio">
                            <input type="radio" name="stamp_size_putevoy" value="17x46 мм" checked id="stamp_size_1">
                            <label for="stamp_size_1">17x46 мм</label>
                        </div>
                        <div class="input_radio">
                            <input type="radio" name="stamp_size_putevoy" value="21x57 мм" id="stamp_size_2">
                            <label for="stamp_size_2">21x57 мм</label>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Выберите время изготовления:</legend>
                        <table class="main_table t_align_center table_no_border">
                            <tbody>
                            <tr>
                                <? include_once('../php-templates/form/time_to_make_table.php') ?>
                            </tr>
                            <tr class="maincolor_text bold" id="prices_in_table">
                                <td>400 р.</td>
                                <td>600 р.</td>
                                <td>800 р.</td>
                            </tr>
                            <tr>
                                <td colspan="3">Цена указана за клише без оснастки</td>
                            </tr>
                            </tbody>
                        </table>
                    </fieldset>

                    <fieldset>
                        <legend>Выберите количество клише (по нашему или своему макету)</legend>
                        <? include_once('../php-templates/form/outputItems.php');
                        // sry, this shit is everywhere
                        $imp = [
                            [
                                "name" => "Штамп: Всё фигня переделывай №1
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "1.png"
                            ],
                            [
                                "name" => "Штамп: Халтура переделать! №2
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "2.png"
                            ],
                            [
                                "name" => "Штамп: Залипуха переделать №3
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "3.png"
                            ],
                            [
                                "name" => "Штамп: Всё херня переделывай №4
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "4.png"
                            ],
                            [
                                "name" => "Штамп: Это всё фигня переделать №5
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "5.png"
                            ],
                            [
                                "name" => "Штамп: Это всё ху*ня переделывай №6
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "6.png"
                            ],
                            [
                                "name" => "Штамп: Всё ху*ня переделывай №7
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "7.png"
                            ],
                            [
                                "name" => "Штамп: Это всё херня переделать №8
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "8.png"
                            ],
                            [
                                "name" => "Штамп: Норм одобрено №9
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "9.png"
                            ],
                            [
                                "name" => "Штамп: А вот теперь хорошо №10
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "10.png"
                            ],
                            [
                                "name" => "Штамп: А вот теперь заеб*сь №11
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "11.png"
                            ],
                            [
                                "name" => "Штамп: Всё заеб*сь утверждаю №12
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "12.png"
                            ],
                            [
                                "name" => "Штамп: Всё хорошо утверждаю №13
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "13.png"
                            ],
                            [
                                "name" => "Штамп: Мудрый начальник отправляет на доработку №14
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "14.png"
                            ],
                            [
                                "name" => "Штамп: Начальник доволен молодец №15
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "15.png"
                            ],
                            [
                                "name" => "Штамп: Ваш рейтинг падает №16
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "16.png"
                            ],
                            [
                                "name" => "Штамп: Ваш рейтинг растёт №17
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "17.png"
                            ],
                            [
                                "name" => "Штамп: Перед прочтением сжечь №18
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "18.png"
                            ],
                            [
                                "name" => "Штамп: После прочтения сжечь №19
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "19.png"
                            ],
                            [
                                "name" => "Штамп: Мудрый начальник одобряет №20
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "20.png"
                            ],
                            [
                                "name" => "Штамп: Наградить товарища №21
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "21.png"
                            ],
                            [
                                "name" => "Штамп: Расстрелять №22
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "22.png"
                            ],
                            [
                                "name" => "Штамп: Уволить №23
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "23.png"
                            ],
                            [
                                "name" => "Штамп: Лечить электричеством пока не образумится №24
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "24.png"
                            ],
                            [
                                "name" => "Штамп: Всех в зад №25
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "25.png"
                            ],
                            [
                                "name" => "Штамп: Подвергнуть телесным наказаниям №26
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "26.png"
                            ],
                            [
                                "name" => "Штамп: Внимание! включайте мозги №27
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "27.png"
                            ],
                            [
                                "name" => "Штамп: В топку №28
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "28.png"
                            ],
                            [
                                "name" => "Штамп: Частная собственность №29
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "29.png"
                            ],
                            [
                                "name" => "Штамп: Идите вы: в бухгалтерию, от куда пришли, к шефу, с миром №30
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "30.png"
                            ],
                            [
                                "name" => "Штамп: Очень ценная информация №31
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "31.png"
                            ],
                            [
                                "name" => "Штамп: Тема е*ли раскрыта полностью №32
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "32.png"
                            ],
                            [
                                "name" => "Штамп: Boss №33
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "33.png"
                            ],
                            [
                                "name" => "Штамп: Насяльника №34
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "34.png"
                            ],
                            [
                                "name" => "Штамп: Одобрено №35
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "35.png"
                            ],
                            [
                                "name" => "Штамп: Отказано №36
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "36.png"
                            ],
                            [
                                "name" => "Штамп: Утверждено №37
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "37.png"
                            ],
                            [
                                "name" => "Штамп: Кот наплакал №38
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "38.png"
                            ],
                            [
                                "name" => "Штамп: Зачет №39
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "39.png"
                            ],
                            [
                                "name" => "Штамп: Зачётно №40
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "40.png"
                            ],
                            [
                                "name" => "Штамп: На доработку №41
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "41.png"
                            ],
                            [
                                "name" => "Штамп: Что за бред?! №42
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "42.png"
                            ],
                            [
                                "name" => "Штамп: Норм так, пойдет! №43
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "43.png"
                            ],
                            [
                                "name" => "Штамп: Дайте две! №44
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "44.png"
                            ],
                            [
                                "name" => "Штамп: Денег нет! №45
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "45.png"
                            ],
                            [
                                "name" => "Штамп: Шедеврально! №46
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "46.png"
                            ],
                            [
                                "name" => "Штамп: Чешитесь бубликом №47
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "47.png"
                            ],
                            [
                                "name" => "Штамп: Ржунимагу! №48
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "48.png"
                            ],
                            [
                                "name" => "Штамп: Где виза начальника?! №49
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "49.png"
                            ],
                            [
                                "name" => "Штамп: Не возражаю
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "50.png"
                            ],
                            [
                                "name" => "Штамп: Денег нет! Но вы держитесь! №51
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "51.png"
                            ],
                            [
                                "name" => "Штамп: К выполнению №52
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "52.png"
                            ],
                            [
                                "name" => "Штамп: ХХХвалю за труды №53
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "53.png"
                            ],
                            [
                                "name" => "Штамп: Что за хрень?! Разберитесь! №54
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "54.png"
                            ],
                            [
                                "name" => "Штамп: Фтопку! №55
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "55.png"
                            ],
                            [
                                "name" => "Штамп: Эта бумага всё стерпит №56
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "56.png"
                            ],
                            [
                                "name" => "Штамп: Готично №57
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "57.png"
                            ],
                            [
                                "name" => "Штамп: Включи мозг! №58
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "58.png"
                            ],
                            [
                                "name" => "Штамп: магистр бухгалтерии №59
",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "59.png"
                            ],
                            [
                                "name" => "Штамп: Минус премия! №60",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "60.png"
                            ],
                            [
                                "name" => "Штамп: Ничо так... №61",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "61.png"
                            ],
                            [
                                "name" => "Штамп: Аминь! №62",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "62.png"
                            ],
                            [
                                "name" => "Штамп: Восторг! №63",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "63.png"
                            ],
                            [
                                "name" => "Штамп: Финансовая богиня №64",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "64.png"
                            ],
                            [
                                "name" => "Штамп: Стяни еб**о №65",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "65.png"
                            ],
                            [
                                "name" => "Штамп: Гламурьненко... №66",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "66.png"
                            ],
                            [
                                "name" => "Штамп: Да вы с ума сошли! №67",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "67.png"
                            ],
                            [
                                "name" => "Штамп: Это не ко мне! №68",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "68.png"
                            ],
                            [
                                "name" => "Штамп: Одобряю! №69",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "69.png"
                            ],
                            [
                                "name" => "Штамп: Залипуха переделать №70",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "70.png"
                            ],
                            [
                                "name" => "Штамп: Это всё ху*ня переделывай №71",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "71.png"
                            ],
                            [
                                "name" => "Штамп: Всё ху*ня переделывай №72",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "72.png"
                            ],
                            [
                                "name" => "Штамп: Это всё фигня переделать №73",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "73.png"
                            ],
                            [
                                "name" => "Штамп: Всё фигня переделывай №74",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "74.png"
                            ],
                            [
                                "name" => "Штамп: Всё херня переделывай №75",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "75.png"
                            ],
                            [
                                "name" => "Штамп: А вот теперь заеб*сь №76",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "76.png"
                            ],
                            [
                                "name" => "Штамп: Всё заеб*сь утверждаю №77",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "77.png"
                            ],
                            [
                                "name" => "Штамп: А вот теперь хорошо №78",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "78.png"
                            ],
                            [
                                "name" => "Штамп: Всё хорошо утверждаю №79",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "79.png"
                            ],
                            [
                                "name" => "Штамп: Это всё херня переделать №80",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "80.png"
                            ],
                            [
                                "name" => "Штамп: Мудрый начальник отправляет на доработку №81",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "81.png"
                            ],
                            [
                                "name" => "Штамп: Мудрый начальник одобряет №82",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "82.png"
                            ],
                            [
                                "name" => "Штамп: Начальник доволен! Молодец! №83",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "83.png"
                            ],
                            [
                                "name" => "Штамп: Просто супер, но переделайте №84",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "84.png"
                            ],
                            [
                                "name" => "Штамп: Норм. Одобрено! №85",
                                "price" => "400 р.", "data-price" => 'data-price0="400" data-price1="600" data-price2="800"',
                                "image" => "85.png"
                            ],

                        ];
                        $imp_1 = $imp;
                        $imp_2 = $imp;
                        for($i = 0; $i<count($imp); $i++) {
                            $imp_1[$i]['name'] .= ' 17x46';
                            $imp_2[$i]['name'] .= ' 21x57';
                        }
                        ?>
                        <style>
                            .big_imp .item_wrapper .img_wrap {
                                max-width: 100%;
                                display: flex;
                                flex: 1;
                            }

                            .big_imp .item_wrapper {
                                flex-basis: 20%
                            }

                            .big_imp .item_wrapper:not(:nth-child(6n)) {
                                margin-right: 0
                            }

                            @media screen and (max-width: 800px) {
                                .big_imp .item_wrapper {
                                    flex-basis: 33%
                                }
                            }

                            @media screen and (max-width: 600px) {
                                .big_imp .item_wrapper {
                                    flex-basis: 50%
                                }
                            }

                        </style>
                        <div class="imprint_container">
                            <div class="item_container big_imp" id="big_imp_first">
                                <? outputItem('imprint', $imp_1, '/media/img/stamps/stamp/jokes/') ?>
                            </div>
                            <div class="item_container big_imp" id="big_imp_second" style="display: none">
                                <? outputItem('imprint', $imp_2, '/media/img/stamps/stamp/jokes/') ?>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Выберите оснастку</legend>
                        <div class="item_container osnastka_container">
                            <?
                            $auto = [
                                'colop_c30',
                                'shiny-S-843',
                                'standart_stamp',
                                'stamp_without',
                            ];
                            outputItem('osnastka', $auto);
                            ?>
                        </div>
                        <div class="item_container osnastka_container" style="display:none;">
                            <?
                            $pocket = [
                                'colop_c40',
                                'shiny-S-844',
                                'standart_stamp',
                                'stamp_without',
                            ];
                            outputItem('osnastka', $pocket);
                            ?>
                        </div>

                    </fieldset>
                    <? include_once('../php-templates/form/pay_and_delivery.php') ?>
                </fieldset>

            </form>
        </section>
        <section>
            <div class="longread" id="text_for_bottom">
                <!-- Start text -->
                <h2>
                    Какими бывают штампы-приколы
                </h2>
                <p>
                    Заказать изготовление или <b>купить</b> готовую <b>шуточную печать</b> не составит труда, гораздо
                    сложнее выбрать из широкого ассортимента образцов подписей и изображений. Помимо многообразия
                    сюжетов <b>шуточных штампов для друзей</b>, коллег, начальников, членов семьи изделия могут быть
                    заказаны в разных размерах и для разного типа оснасток – ручных и автоматических:
                </p>
                <ul>
                    <li>
                        круглые 39-миллиметровые <b>шуточные печати для руководителей</b> очень точно имитируют
                        настоящие по
                        форме, но не по содержанию. В качестве надписей могут быть использованы хвалебные или, напротив,
                        ругательные изречения, сопровождаемые соответствующими символами или изображениями.
                    </li>
                    <li>
                        <b>шуточные печати для поздравлений</b> могут быть изготовлены в виде квадратов, в таком случае
                        допустимый размер оснасток варьирует – 38х38, 40х40, 41х41 мм;
                    </li>
                    <li>
                        если необходимо проштамповать, например, поздравления, то идеально подойдут прямоугольные
                        варианты с размерами сторон 58х38 мм;
                    </li>
                    <li>
                        для распространенных месседжей или сюжетных картинок на <b>смешных штампах для приколов</b>
                        выбирают в
                        широком диапазоне размеров, где предложены разновеликие по геометрическим параметрам виды
                        оснасток - 45х16, 74х35 мм и т. п.
                    </li>
                    <li>
                        хорошо понятные аббревиатуры или ясно говорящие жесты не требуют много площади, а поэтому вполне
                        можно обойтись менее внушительными по размеру вариантами смешных штампов – от 10х10 мм до 38х38
                        мм.
                    </li>
                </ul>
                <p>
                    <b>Купить печать с юмором</b> можно на день рождения, профессиональный праздник, для упаковки
                    подарков, для
                    открыток, для наложения резолюций на заявлениях, отчетах, докладах и прочих документах. Приятным
                    подарком станет <b>набор шуточных печатей</b> для разных жизненных ситуаций.
                </p>
                <h2>
                    Как заказать смешной штамп
                </h2>
                <p>Возможно три варианта. </p>
                <p>Первый таков: вы пересылаете на электронную почту готовый макет, с которым будут работать
                    исполнители, точно следуя техническому заданию, где указаны размеры оснастки, форма печати, цвет
                    штемпельной подушки (допустимы монохромные и полихромные варианты). Макет должен быть представлен в
                    виде цифрового изображения с качеством 300-600 точек на дюйм и в формате pdf, png, jpg, tiff, cdr,
                    bmp, gif.</p>
                <p>
                    Второй. Можно недорого <b>заказать изготовление макета шуточных печатей</b>, используя словесное
                    описание,
                    эскизный вариант в виде наброска от руки или скачанную откуда-либо картинку. К такому заказу также
                    следует приложить техническое задание с указанием точных параметров <b>смешной печати по заказу</b>.
                </p>
                <p>
                    Третий вариант подразумевает <b>изготовление шуточных штампов по готовому образцу</b>. В этом случае
                    возможно изменить цвет штемпеля, чтобы, например, <b>заказать смешные печати с поздравлениями</b>.
                    Для
                    этого выбираете в каталоге образец и сообщаете об этом исполнителю.
                </p>
                <h2>Сроки изготовления</h2>
                <p>
                    На самом деле сроки указаны в названии компании: Печать за час. По сути, так и происходит, если вы
                    решили <b>заказать шуточные печати к празднику</b> и уже выбрали образец из числа представленных в
                    каталоге. В подобных случаях не будет потрачено время на обсуждение и изготовление макета, выбор
                    оснастки и прочие важные мелочи, достаточно указать номер образца, чтобы практически через час
                    <b>купить</b> одну или <b>комплект шуточных печатей</b>.
                </p>
                <h2>Гарантии качества</h2>
                <p>
                    Если говорим, что у нас можно <b>недорого заказать производство шуточных печатей</b>, то это не
                    означает,
                    что в результате получите изделие, которое прослужит недолго или будет доставлять проблемы в
                    эксплуатации. Вовсе нет! Качество <b>смешных штампов</b> на разные случаи жизни ничем не отличается
                    от
                    надежности настоящих печатей: мы работаем с высококачественной резиной и не рассматриваем полимеры в
                    качестве основы. Элементы оснастки получаем от проверенных партнеров, а все работы по макетированию
                    и изготовлению выполняют квалифицированные мастера. Поэтому <b>недорого купить шуточный штамп</b> на
                    деле
                    означает получить тысячи оттисков отличного качества.
                </p>
                <p>
                    Для того чтобы заказать и <b>купить шуточные печати для корпоратива</b>, друзей, руководителя в
                    надлежащем
                    качестве, каждый член коллектива компании принимает участие в обсуждении ТЗ, подготовке макета,
                    выборе и утверждении образца, проработке шрифтов, подборе картинки и цветовой гаммы штемпельной
                    подушки. Результат ответственного подхода к делу на каждом этапе – смешная, но при этом полезная и
                    приятная вещь.
                </p>
                <h2>
                    Дополнительные услуги
                </h2>
                <p>
                    Возможна доставка смешного штампа по адресу, к дате, событию.
                </p>
                <!-- End text-->
            </div>
            <div class="gradient_for_bottom_text" id="gradient_for_bottom"></div>
            <div id="readmore">Читать далее</div>
        </section>
        <script>
            assignTabsTheirBlocks('osn_tabs', 'osnastka_container', 'tab_active');
        </script>
    </article>
</main>
<? include_once('../php-templates/footer.php') ?>
</body>
</html>