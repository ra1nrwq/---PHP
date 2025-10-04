<?php
session_start();
require 'data.php';

// Сохраняем студентов в сессии, чтобы изменения сохранялись при навигации
if(!isset($_SESSION['students'])){
    $_SESSION['students'] = $students;
}

$students = &$_SESSION['students'];

$action = $_GET['action'] ?? 'list';

// Функция для отображения таблицы студентов
function showStudents($students){
    if(empty($students)) { echo "Студентов нет.<br>"; return; }
    echo "<table border='1' cellpadding='5'><tr><th>ID</th><th>Имя</th><th>Фамилия</th><th>Специальность</th><th>Группа</th><th>Ср. балл</th></tr>";
    foreach($students as $s){
        echo "<tr>
        <td>{$s['id']}</td>
        <td>{$s['firstName']}</td>
        <td>{$s['lastName']}</td>
        <td>{$s['major']}</td>
        <td>{$s['group']}</td>
        <td>{$s['average_score']}</td>
        </tr>";
    }
    echo "</table>";
    echo "<br><a href='index.php'>← Вернуться в меню</a>";
}

// Обработка действий
echo "<h2>Система управления студентами</h2>";

switch($action){
    case 'list':
        echo "<h3>Список студентов:</h3>";
        showStudents($students);
        break;

    case 'search':
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $lname = $_POST['lastName'];
            $found = array_filter($students, fn($s)=>strcasecmp($s['lastName'],$lname)==0);
            if($found) showStudents($found);
            else echo "Студент с фамилией '$lname' не найден.<br><a href='students.php?action=search'>Назад</a>";
        } else {
            echo "<form method='post'>
                Введите фамилию студента: <input type='text' name='lastName' required>
                <input type='submit' value='Найти'>
            </form>";
            echo "<a href='index.php'>← Вернуться в меню</a>";
        }
        break;

    case 'sort':
        usort($students, fn($a,$b)=>$b['average_score'] <=> $a['average_score']);
        echo "<h3>Студенты, отсортированные по среднему баллу:</h3>";
        showStudents($students);
        break;

    case 'filter_major':
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $major = $_POST['major'];
            $filtered = array_filter($students, fn($s)=>strcasecmp($s['major'],$major)==0);
            showStudents($filtered);
        } else {
            echo "<form method='post'>
                Введите специальность: <input type='text' name='major' required>
                <input type='submit' value='Фильтровать'>
            </form>";
            echo "<a href='index.php'>← Вернуться в меню</a>";
        }
        break;

    case 'filter_group':
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $group = $_POST['group'];
            $filtered = array_filter($students, fn($s)=>strcasecmp($s['group'],$group)==0);
            showStudents($filtered);
        } else {
            echo "<form method='post'>
                Введите группу: <input type='text' name='group' required>
                <input type='submit' value='Фильтровать'>
            </form>";
            echo "<a href='index.php'>← Вернуться в меню</a>";
        }
        break;

    case 'average':
        $avg = array_sum(array_column($students,'average_score'))/count($students);
        echo "Общий средний балл: ".round($avg,2)."<br>";
        echo "<a href='index.php'>← Вернуться в меню</a>";
        break;

    case 'add':
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $id = max(array_column($students,'id')) + 1;
            $students[] = [
                'id'=>$id,
                'firstName'=>$_POST['firstName'],
                'lastName'=>$_POST['lastName'],
                'major'=>$_POST['major'],
                'group'=>$_POST['group'],
                'average_score'=>floatval($_POST['average_score'])
            ];
            echo "Студент успешно добавлен!<br>";
            echo "<a href='students.php?action=list'>Смотреть список</a>";
        } else {
            echo "<form method='post'>
                Имя: <input type='text' name='firstName' required><br>
                Фамилия: <input type='text' name='lastName' required><br>
                Специальность: <input type='text' name='major' required><br>
                Группа: <input type='text' name='group' required><br>
                Средний балл: <input type='number' step='0.1' name='average_score' required><br>
                <input type='submit' value='Добавить студента'>
            </form>";
            echo "<a href='index.php'>← Вернуться в меню</a>";
        }
        break;

    case 'delete':
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $id = intval($_POST['id']);
            foreach($students as $key=>$s){
                if($s['id']==$id){
                    unset($students[$key]);
                    echo "Студент с ID $id удалён.<br>";
                    break;
                }
            }
            echo "<a href='students.php?action=list'>Смотреть список</a>";
        } else {
            echo "<form method='post'>
                Введите ID студента для удаления: <input type='number' name='id' required>
                <input type='submit' value='Удалить'>
            </form>";
            echo "<a href='index.php'>← Вернуться в меню</a>";
        }
        break;

    default:
        echo "<a href='index.php'>← Вернуться в меню</a>";
        break;
}
