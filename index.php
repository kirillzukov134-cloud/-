<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <title>Document</title>
</head>
<body>
    <div class="container mt-4 text-center">
        <form id="FormID">
            <label>Содержание:</label>
            <br><input type="text"  name="title" id="#" placeholder="Введите содержание">
            <br><label>Контент:</label>
            <br><textarea name="content" id="#" rows="3" placeholder="Введите контент"></textarea>
            <br><button type="submit" id="#" class="btn btn-success">Добавить</button>
        </form>
    </div>
<script>
    document.querySelector('#FormID').addEventListener('submit', async(event) => {
        event.preventDefault();
        const Data = new FormData(event.target);
        let result = await fetch('./getPosts.php', {
            method: 'POST',
            body: Data
        });
        alert("Успех");
        location.reload();
    });
</script>
<div class="text-center">
    <div class="container mt-5 crud-header">
        <div class="container special-box">
            <div class="card-header text-dark">
                <h1 class="mb-0">Список записей</h5>
            </div>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr class="table-row">
                        <th>Содержание</th>
                        <th>Контент</th>
                    </tr>
                </thead>
            <tbody>
                <?php 
                $pdo = new PDO("mysql:host=localhost;dbname=TestAjax", 'root', '');
                $result = $pdo->query("SELECT * FROM posts");
                while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    echo '<tr>';
                    echo '<th>' . $row['title'] . '</th>';
                    echo '<th>' . $row['content'] . '</th>';
                    echo '</tr>';
                }
                ?>
            </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
