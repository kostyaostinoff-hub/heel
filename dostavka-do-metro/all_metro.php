<?
$title = 'Изготовление печатей с доставкой до метро';
$desc = 'Изготовление печатей, штампов, факсимиле с доставкой до любого метро. Заказать доставку печатей до любого метро или курьером до вашего адреса.';
?>
<!doctype html>
<html>
<? include_once('../php-templates/head.php') ?>
<body>
<? include_once('../php-templates/header.php') ?>
<main>
    <article class="wrapper">
        <?
        $text_for_block = '<p>Изготовление только из <span>РЕЗИНЫ</span>. Доставка до <span>любого метро!</span></p>';
        include_once('../php-templates/text-block.php') ?>
        <section>
            <h1>Изготовление печатей, штампов - Доставка до всех метро!</h1>
            <p>
            Срочное изготовление и доставка печатей и штампов до вашего метро! Время доставки от 1 часа. Скорость доставки зависит от выбора варианта доставки, сложности изготовления и загруженности курьеров. <br>Подробная информация о доставке и пунктах самовывоза находится в разделе <a href="/dostavka-pechatej">«Доставка печатей»</a>.
            </p>
            <table class="main_table t_align_center">
                <tbody>
                <tr>
                    <th class="width33">1-2 дня</th>
                    <th class="width33">от 3 ч.</th>
                    <th class="width33">от 20 мин.</th>
                </tr>
                <tr class="maincolor_text">
                    <td><s>От 500 р.</s></td>
                    <td><s>От 700 р.</s></td>
                    <td><s>От 900 р.</s></td>
                </tr>
                <tr class="highlighted_text">
                    <td>От 350 р.</td>
                    <td>От 550 р.</td>
                    <td>От 750 р.</td>
                </tr>
                </tbody>
            </table>
            <h2>Форма заказа на изготовление до метро:</h2>
            <div class="page_card_index">
                <a href="/pechati/" class="no_decor">
                    <section class="page_card shadow_box">
                        <h3>Печати</h3>
                        <div>
                            <div class="page_card_img_wrapper"><img src="/media/img/index_page_cards/izgotovlenie_pechatej.jpg" alt=""></div>
                            <p>Мы изготавливаем различные печати для ИП, ООО, ЗАО, врачей и др. Минимальное время изготовления - 30 минут. </p>
                        </div>
                    </section>
                </a>
                <a href="/stamp/" class="no_decor">
                    <section class="page_card shadow_box">
                        <h3>Штампы</h3>
                        <div><div class="page_card_img_wrapper"><img src="/media/img/index_page_cards/izgotovlenie_shtampov.jpg" alt=""></div>
                            <p>Мы можем изготовить штамп по Вашему макету, либо Вы можете выбрать макет из имеющихся у нас образцов.</p>
                        </div>
                    </section>
                </a>
                <a href="/izgotovlenie-faksimile" class="no_decor">
                    <section class="page_card shadow_box">
                        <h3>Факсимиле</h3>
                        <div><div class="page_card_img_wrapper"><img src="/media/img/index_page_cards/izgotovlenie_faksimile.jpg" alt=""></div>
                            <p>Для изготовления факсимиле необходима подпись. Мы сделаем штамп, оттиски с которого будут идентичны подписи.</p>
                        </div>
                    </section>
                </a>
            </div>
            <div class="page_card_delivery">
                <a href="/dostavka-pechatej" class="no_decor">
                    <section class="page_card shadow_box">
                        <h3>Доставка</h3>
                        <div>
                            <div class="page_card_img_wrapper"><img src="/media/img/index_page_cards/dostavka.png" alt=""></div>
                            <div>
                                <p>Доставка от 1 часа! Доставка печатей и штампов осуществляется ежедневно, без праздников и выходных. Доставка за МКАД и по России рассчитывается индивидуально. Самовывоз доступен из двух офисов компании.</p>
                                <p class="price_text"><b>От 200р.</b></p>
                            </div>
                        </div>
                    </section>
                </a>
            </div>
            <div>
                <h3>Доставка осуществляется до следующих метро:</h3>
                <table class="width100 table_metro">
                    <tbody>
                    <?
                    $g = 3;
                    foreach ($names as $key => $values) {
                        switch ($g) {
                            case 3:
                                $g = 0;
                                echo '<tr><td><a href="'. $key .'">' . $key . '</a></td>';
                                break;
                            case 2:
                                echo '<td><a href="'. $key .'">' . $key . '</a></td></tr>';
                                break;
                            default:
                                echo '<td><a href="'. $key .'">' . $key . '</a></td>';
                                break;
                        }
                        $g++;
                    }
                    switch($g) {
                        case 3:
                            //do nothing, table over;
                            break;
                        case 2:
                            //need 1 more cell
                            echo '<tr></tr></tr>';
                            break;
                        case 1:
                            echo '<tr></tr><tr></tr></tr>';
                            break;
                    }
                    ?>
                    </tbody>
                </table>

            </div>
        </section>
    </article>
</main>
<? include_once('../php-templates/footer.php') ?>
</body>
</html>