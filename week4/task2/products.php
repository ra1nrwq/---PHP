<?php
session_start();

// Инициализация массива товаров
if(!isset($_SESSION['products'])){
    $_SESSION['products'] = [
        ['product_id'=>101,'name'=>'Laptop','price'=>85000,'in_stock'=>true],
        ['product_id'=>102,'name'=>'Smartphone','price'=>15000,'in_stock'=>true],
        ['product_id'=>103,'name'=>'Headphones','price'=>5000,'in_stock'=>false],
        ['product_id'=>104,'name'=>'Monitor','price'=>32000,'in_stock'=>true],
        ['product_id'=>105,'name'=>'Keyboard','price'=>4500,'in_stock'=>true],
    ];
}

$products = &$_SESSION['products'];

$action = $_GET['action'] ?? 'list';

// Функции
function showProducts($products){
    echo "<table border='1' cellpadding='5'><tr><th>ID</th><th>Название</th><th>Цена</th><th>Наличие</th></tr>";
    foreach($products as $p){
        echo "<tr>
        <td>{$p['product_id']}</td>
        <td>{$p['name']}</td>
        <td>".number_format($p['price'],0,'',' ')." тг.</td>
        <td>".($p['in_stock']?'В наличии':'Нет в наличии')."</td>
        </tr>";
    }
    echo "</table>";
    echo "<br><a href='index.php'>← Вернуться в меню</a>";
}

function checkProductAvailability($products, $id){
    foreach($products as $p){
        if($p['product_id']==$id){
            return "Товар найден: {$p['name']}";
        }
    }
    return "Товар с ID $id не найден";
}

function applyDiscount($products, $percent){
    $new = [];
    foreach($products as $p){
        $prod = $p;
        if($prod['in_stock']){
            $prod['price'] = round($prod['price']*(1-$percent/100));
        }
        $new[] = $prod;
    }
    return $new;
}

function getProductNames($products){
    return array_column($products,'name');
}

function sortProductsByPrice(&$products){
    $prices = array_column($products,'price');
    array_multisort($prices, SORT_ASC, $products);
}

// Обработка действий
echo "<h2>Каталог товаров</h2>";

switch($action){
    case 'list':
        showProducts($products);
        break;

    case 'check':
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $id = intval($_POST['id']);
            echo checkProductAvailability($products,$id)."<br>";
            echo "<a href='products.php?action=check'>← Проверить другой ID</a><br>";
            echo "<a href='index.php'>← Меню</a>";
        } else {
            echo "<form method='post'>
                Введите ID товара: <input type='number' name='id' required>
                <input type='submit' value='Проверить'>
            </form>";
            echo "<a href='index.php'>← Вернуться в меню</a>";
        }
        break;

    case 'discount':
        $percent = 15; // скидка
        $products_on_sale = applyDiscount($products,$percent);
        echo "<h3>Список товаров со скидкой $percent%:</h3>";
        showProducts($products_on_sale);
        break;

    case 'names':
        $names = getProductNames($products);
        echo "<h3>Список названий товаров:</h3><ul>";
        foreach($names as $n){
            echo "<li>$n</li>";
        }
        echo "</ul><a href='index.php'>← Вернуться в меню</a>";
        break;

    case 'sort':
        sortProductsByPrice($products);
        echo "<h3>Товары, отсортированные по цене по возрастанию:</h3>";
        showProducts($products);
        break;

    default:
        echo "<a href='index.php'>← Вернуться в меню</a>";
        break;
}
