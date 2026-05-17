<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Название сайта</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
     <link rel="icon" href="assets/img/image03.png" type="image/png">
</head>
<body>
    <nav class="navbar bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.html">
      <img src="assets/img/image03.png" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
      Название сайта
    </a>
    <ul class="nav justify-content-end">
  <li class="nav-item">
    <a class="nav-link active" aria-current="page" href="register.html">Зарегистрироваться</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="login.html">Войти</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="orders.html">Сформировать заявку</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="user_dashboard.html">Мои заявки</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="admin.html">Админ панель</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="logout.html">Выход</a>
  </li>
    </ul>
    </div>
    </nav>
    <h1>Админ-панель</h1>
    <table class="table" table-responsive>
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Адрес</th>
      <th scope="col">Телефон</th>
      <th scope="col">Вид чего-то</th>
      <th scope="col">Дата</th>
      <th scope="col">Время</th>
      <th scope="col">Оплата</th>
      <th scope="col">Статус</th>
      <th scope="col">Действие</th>
      <th scope="col">Причина</th>
    </tr>
  </thead>
  <tbody class="table-group-divider">
    <tr>
      <th scope="row">1</th>
      <td>Титова, 26</td>
      <td>89003002010</td>
      <td>...</td>
      <td>16-05-2026</td>
      <td>18:00</td>
      <td>наличные</td>
      <td>новая</td>
      <td>
        <select class="form-select" aria-label="Default select example">
  <option selected>Статус</option>
  <option value="1">Выполнено</option>
  <option value="2">Идет процесс</option>
</select>
</td>
 <td>
<div class="mb-3">
  <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
</div>
<button type="button" class="btn btn-outline-info">Отправить</button>
      </td>

    </tr>
    <tr>
      <th scope="row">2</th>
      <td>Титова, 26</td>
      <td>89003002010</td>
      <td>...</td>
      <td>16-05-2026</td>
      <td>18:00</td>
      <td>наличные</td>
      <td>новая</td>
      <td>
        <select class="form-select" aria-label="Default select example">
  <option selected>Статус</option>
  <option value="1">Выполнено</option>
  <option value="2">Идет процесс</option>
</select>
</td>
 <td>
<div class="mb-3">
  <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
</div>
<button type="button" class="btn btn-outline-info">Отправить</button>
      </td>
    </tr>
   
  </tbody>
</table>
    <script src="assets/js/bootstrap.bundle.min.js"></script>  
</body>
</html>